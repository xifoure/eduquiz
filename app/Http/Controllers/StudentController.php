<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserQuiz;
use App\Models\Organization; // Menggunakan model Organization sesuai kode asli Anda
use App\Models\Badge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * DASHBOARD UTAMA
     * Menangani logika Active, Pending, dan Search dalam satu method
     */
    public function dashboard(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Cek apakah user sudah punya relasi dengan organisasi
        // Asumsi: Model 'Organization' menyimpan data keanggotaan (user_id, admin_id, status)
        $membership = Organization::where('user_id', $user->id)->first();
         // 1. Total Score & Quiz Count (Sudah ada, tapi kita rapikan querynya)
        $finishedQuizzes = UserQuiz::where('user_id', $user->id)
            ->where('is_finished', true)
            ->get();

        $quizCount = $finishedQuizzes->count();

        // --- KONDISI A: SUDAH BERGABUNG (ACTIVE) ---
        if ($membership && $membership->status == 'active') {

            // 1. Data Kuis yang Selesai (Eager Load 'quiz' untuk judul di Recent Activity)
            $finishedQuizzes = UserQuiz::with('quiz')
                ->where('user_id', $user->id)
                ->where('is_finished', true)
                ->orderBy('updated_at', 'desc') // Urutkan dari yang terbaru
                ->get();

            // 2. Hitung Statistik
            $totalScore = $finishedQuizzes->sum('final_score');
            $quizCount  = $finishedQuizzes->count();
            $averageScore = $quizCount > 0 ? round($totalScore / $quizCount, 1) : 0;

            // 3. Hitung Ranking (Logika Sederhana)
            $higherRankCount = UserQuiz::selectRaw('user_id, SUM(final_score) as total_points')
                ->where('is_finished', true)
                ->groupBy('user_id')
                ->having('total_points', '>', $totalScore)
                ->get()
                ->count();

            $currentRank = $quizCount > 0 ? $higherRankCount + 1 : '-';

            // 4. Data Recent Activity (Ambil 3 Teratas)
            $recentActivities = $finishedQuizzes->take(3);

            // 5. Data Badges
            $allBadges = Badge::orderBy('min_point', 'asc')->get();
            $userBadgeIds = []; // Biarkan kosong, logika visual badge menggunakan Total Score di View

            // --- LOGIKA BADGE/ACHIEVEMENT (Baru) ---

            // Ambil semua badge master data
            $allBadges = \App\Models\Badge::all();

            // Ambil ID badge yang SUDAH didapatkan user (untuk pengecekan di view)
            // Menggunakan pluck agar hasilnya array sederhana [1, 3, 5]
            $userBadgeIds = $user->badges()->pluck('badges.id')->toArray();


            return view('student.index', [
                'state' => 'dashboard',
                'user' => $user,
                'membership' => $membership,
                'totalScore' => $totalScore,
                'quizCount' => $quizCount,
                'averageScore' => $averageScore,
                'currentRank' => $currentRank,
                'allBadges' => $allBadges,
                'userBadgeIds' => $userBadgeIds,
                'recentActivities' => $recentActivities,
            ]);
        }

        // --- KONDISI B: MENUNGGU PERSETUJUAN (PENDING) ---
        if ($membership && $membership->status == 'pending') {
            // Ambil info admin organisasi yang dituju
            $orgAdmin = User::find($membership->admin_id);

            return view('student.index', [
                'state'    => 'pending',
                'user'     => $user,
                'orgAdmin' => $orgAdmin
            ]);
        }

        // --- KONDISI C: BELUM BERGABUNG (SEARCH MODE) ---
        $query = $request->input('organization_query');
        $foundOrg = null;

        if ($query) {
            $originalQuery = trim($query);
            $cleanId = $originalQuery;

            // Logika membersihkan input "ORG-XXXX"
            if (str_starts_with(strtoupper($originalQuery), 'ORG-')) {
                $numberString = str_ireplace('ORG-', '', $originalQuery);
                $cleanId = intval($numberString);
            }

            // Cari Admin Organisasi
            $foundOrg = User::whereHas('roles', function ($q) {
                $q->where('name', 'organization'); // Pastikan role name di DB adalah 'organization' atau 'admin'
            })
            ->where(function ($q) use ($cleanId, $originalQuery) {
                $q->where('id', $cleanId)
                  ->orWhere('name', 'LIKE', "%{$originalQuery}%")
                  ->orWhere('email', 'LIKE', "%{$originalQuery}%");
            })
            ->first();
        }

        return view('student.index', [
            'state' => 'search',
            'user' => $user,
            'totalScore' => round($averageScore ?? 0), // Kirim rata-rata nilai
            'quizCount' => $quizCount,                 // Kirim jumlah kuis selesai
            'rank' => '-',                             // Logika ranking (bisa dikembangkan nanti)
            'organization' => $membership,
            'foundOrg' => $foundOrg,
            'searchQuery' => $query
        ]);
    }

    /**
     * Method untuk memproses join request
     */
    public function join(Request $request)
    {
        $request->validate([
            'admin_id' => 'required|exists:users,id'
        ]);

        $user = Auth::user();

        // Cek apakah sudah pernah request sebelumnya
        $exists = Organization::where('user_id', $user->id)->exists();
        if ($exists) {
            return back()->with('error', 'Anda sudah mengajukan permintaan atau sudah bergabung.');
        }

        // Simpan data ke tabel organizations dengan status PENDING
        Organization::create([
            'user_id'  => $user->id,
            'admin_id' => $request->admin_id,
            'status'   => 'pending'
        ]);

        return redirect()->route('dashboard.user')->with('success', 'Permintaan bergabung berhasil dikirim. Harap tunggu persetujuan Admin.');
    }

    /**
     * Method untuk membatalkan join request
     */
    public function cancelJoin()
    {
        $userId = Auth::id();

        // Cari data organisasi yang statusnya masih 'pending' milik user ini
        $pendingOrg = Organization::where('user_id', $userId)
                        ->where('status', 'pending')
                        ->first();

        if ($pendingOrg) {
            $pendingOrg->delete();
            return redirect()->route('dashboard.user')->with('success', 'Permintaan bergabung berhasil dibatalkan.');
        }

        return back()->with('error', 'Tidak ada permintaan bergabung yang ditemukan.');
    }

    // --- FITUR TAMBAHAN (Leaderboard, History, MyQuiz) ---

    public function leaderboard(Request $request)
    {
        $me = $request->user();
        $leaderboard = []; // Tambahkan logika leaderboard di sini jika diperlukan

        return view('student.leaderboard.leaderboard', compact('leaderboard', 'me'));
    }

    public function history(Request $request)
    {
        $user = $request->user();

        $history = UserQuiz::with('quiz')
            ->where('user_id', $user->id)
            ->where('is_finished', 1)
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('student.history.History', compact('user', 'history'));
    }

    public function myquiz(Request $request)
    {
        $user = Auth::user();
        $status = $request->query('status');

        $query = UserQuiz::with(['quiz.category'])
                    ->where('user_id', $user->id);

        if ($status === 'completed') {
            $query->where('is_finished', true);
        } elseif ($status === 'active') {
            $query->whereHas('quiz', fn($q) => $q->where('quiz_status', 'active'));
        } elseif ($status === 'upcoming') {
            $query->whereHas('quiz', fn($q) => $q->where('quiz_status', 'upcoming'));
        }

        $quizzes = $query->get();

        return view('student.myquiz.index', compact('user', 'quizzes', 'status'));
    }

    // public function showQuiz(UserQuiz $userQuiz)
    // {
    //     abort_if($userQuiz->user_id !== Auth::id(), 403);

    //     $quiz = $userQuiz->quiz()
    //         ->with([
    //             'category',
    //             'questionBank.questions.options'
    //         ])
    //         ->firstOrFail();

    //     return view('student.myquiz.show', compact('userQuiz', 'quiz'));
    // }

    // public function startQuiz(UserQuiz $userQuiz)
    // {
    //     abort_if($userQuiz->user_id !== Auth::id(), 403);

    //     if ($userQuiz->is_finished) {
    //         return redirect()
    //             ->route('student.myquiz.show', $userQuiz)
    //             ->with('error', 'Quiz sudah selesai.');
    //     }

    //     if ($userQuiz->quiz->quiz_status !== 'active') {
    //         abort(403, 'Quiz tidak aktif.');
    //     }

    //     $quiz = $userQuiz->quiz()->with([
    //         'questionBank.questions.options'
    //     ])->first();

    //     return view('student.quiz.play', compact('userQuiz', 'quiz'));
    // }

    // Halaman Detail Badge (Jika diperlukan, sesuai rute 'student.mybadges')
    public function myBadges()
    {
        $user = Auth::user();

        // Logika sederhana untuk halaman detail badge
        $totalPoints = UserQuiz::where('user_id', $user->id)
                               ->where('is_finished', true)
                               ->sum('final_score');

        $allBadges = Badge::orderBy('min_point', 'asc')->get();

        // Hitung progress ke badge berikutnya
        $nextBadge = $allBadges->first(fn($b) => $b->min_point > $totalPoints);
        $pointsNeeded = $nextBadge ? ($nextBadge->min_point - $totalPoints) : 0;
        $progress = 100; // Default max

        if ($nextBadge) {
            $prevBadge = $allBadges->last(fn($b) => $b->min_point <= $totalPoints);
            $min = $prevBadge ? $prevBadge->min_point : 0;
            $max = $nextBadge->min_point;
            if ($max > $min) {
                $progress = (($totalPoints - $min) / ($max - $min)) * 100;
            }
        }

        return view('student.badges.index', compact('allBadges', 'totalPoints', 'nextBadge', 'progress', 'pointsNeeded'));
    }
}
