<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\UserQuiz;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizHistoryController extends Controller
{
    public function index(Request $request)
    {
        $orgId = Auth::id();

        // Ambil filter dari request (jika ada)
        $filterQuizId = $request->input('quiz_id');

        // Query Dasar: Ambil UserQuiz yang kuisnya dibuat oleh Admin Organisasi ini
        // dan statusnya selesai
        $query = UserQuiz::with(['user', 'quiz', 'details.question.answers', 'details.answer']) // Hapus 'quiz.category' jika bikin berat, cukup 'quiz'
            ->whereHas('quiz', function ($q) use ($orgId) {
                $q->where('user_id', $orgId);
            })
            ->where('is_finished', 1);

        // Jika ada filter dropdown
        if ($filterQuizId) {
            $query->where('quiz_id', $filterQuizId);
        }

        // Ambil data dan urutkan dari yang terbaru
        $historyData = $query->paginate(5);

        // KELOMPOKKAN DATA: Berdasarkan Nama Kuis
        // PERBAIKAN: Menggunakan 'quiz_name' sesuai migrasi database Anda
        $groupedHistory = $historyData->groupBy(function ($item) {
            return $item->quiz->quiz_name ?? 'Kuis Tanpa Nama';
        });

        // Ambil daftar kuis untuk dropdown
        $myQuizzes = Quiz::where('user_id', $orgId)->pluck('quiz_name', 'id');

        // PERBAIKAN DI SINI: Tambahkan 'historyData' ke dalam compact
        return view('organization.history.index', compact('groupedHistory', 'myQuizzes', 'filterQuizId', 'historyData'));
    }

    // Method baru untuk halaman detail full history per kuis
    public function show(Request $request, $quiz_id)
    {
        $orgId = Auth::id();

        // 1. Validasi Kepemilikan Kuis
        $quiz = Quiz::where('id', $quiz_id)
                    ->where('user_id', $orgId)
                    ->firstOrFail();

        // 2. Query Dasar untuk Data Siswa
        $query = UserQuiz::with(['user', 'details.question.answers', 'details.answer'])
                    ->where('quiz_id', $quiz_id)
                    ->where('is_finished', 1);

        // 3. Logika Pencarian (Search Filter)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // 4. Hitung Statistik (Sebelum Pagination)
        // Kita clone $query agar perhitungan tidak mengganggu pagination
        $statsQuery = clone $query;

        $totalParticipants = $statsQuery->count();
        $averageScore      = $totalParticipants > 0 ? round($statsQuery->avg('final_score'), 1) : 0;
        $maxScore          = $statsQuery->max('final_score') ?? 0;
        $minScore          = $statsQuery->min('final_score') ?? 0;

        // Hitung yang lulus (Score >= 70)
        // Clone lagi karena kita perlu filter where tambahan
        $passCount = (clone $query)->where('final_score', '>=', 70)->count();

        $passRate = $totalParticipants > 0
            ? round(($passCount / $totalParticipants) * 100)
            : 0;

        // Bungkus dalam array stats
        $stats = [
            'total_participants' => $totalParticipants,
            'average_score'      => $averageScore,
            'max_score'          => $maxScore,
            'min_score'          => $minScore,
            'pass_rate'          => $passRate,
        ];

        // 5. Ambil Data Akhir (Pagination)
        // withQueryString() penting agar saat klik page 2, filter search tidak hilang
        $attempts = $query->orderBy('final_score', 'desc')
                          ->paginate(20)
                          ->withQueryString();

        return view('organization.history.show', compact('quiz', 'attempts', 'stats'));
    }

    public function export(Request $request, $quiz_id)
    {
        $orgId = Auth::id();

        // 1. Validasi
        $quiz = Quiz::where('id', $quiz_id)
                    ->where('user_id', $orgId)
                    ->firstOrFail();

        // 2. Query Data (Sama persis dengan Show agar hasil search juga ter-export)
        $query = UserQuiz::with(['user'])
                    ->where('quiz_id', $quiz_id)
                    ->where('is_finished', 1);

        // Filter Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Ambil data (get) bukan paginate
        $attempts = $query->orderBy('final_score', 'desc')->get();

        // 3. Buat File CSV
        $filename = "Laporan_Kuis_" . str_replace(' ', '_', $quiz->quiz_name) . "_" . date('Y-m-d') . ".csv";
        $handle = fopen('php://memory', 'w');

        // Header Kolom Excel
        fputcsv($handle, [
            'No',
            'Nama Siswa',
            'Email',
            'Waktu Mulai',
            'Waktu Selesai',
            'Skor Akhir',
            'Status Kelulusan',
            'Benar',
            'Salah'
        ]);

        // Isi Data
        foreach ($attempts as $index => $attempt) {
            fputcsv($handle, [
                $index + 1,
                $attempt->user->name ?? 'User Terhapus',
                $attempt->user->email ?? '-',
                $attempt->created_at->format('Y-m-d H:i:s'),
                $attempt->updated_at->format('Y-m-d H:i:s'),
                $attempt->final_score,
                $attempt->final_score >= 70 ? 'Lulus' : 'Gagal', // Sesuaikan KKM
                $attempt->total_correct,
                $attempt->total_wrong
            ]);
        }

        fseek($handle, 0);

        // 4. Return Download Response
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        return response(stream_get_contents($handle), 200, $headers);
    }
}
