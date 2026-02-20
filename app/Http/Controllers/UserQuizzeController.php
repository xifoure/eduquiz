<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\UserQuiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\QuizDetail;
use App\Models\Question;
use App\Models\Answer;

class UserQuizzeController extends Controller
{
    // --- 1. INDEX (ANTI DOUBLE) ---
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $userId = auth()->id();

        // 1. Ambil Data (Urutkan created_at desc dari database)
        $query = Quiz::with(['category', 'attempts' => function($q) use ($userId) {
            $q->where('user_id', $userId);
        }])->latest(); // Shortcut untuk orderBy('created_at', 'desc')

        $quizzes = $query->get();

        // 2. Mapping Status Dinamis
        // Kita lakukan ini SEBELUM filter agar filter bisa membaca status hasil hitungan waktu
        $quizzes->transform(function ($quiz) {
            $quiz->calculated_status = $quiz->dynamic_status; // (active/upcoming/closed)
            $quiz->attempt_data = $quiz->attempts->first();
            return $quiz;
        });

        // 3. Logika Filter Tab
        if ($status === 'upcoming') {
            $quizzes = $quizzes->where('calculated_status', 'upcoming');
        } elseif ($status === 'active') {
            $quizzes = $quizzes->where('calculated_status', 'active');
        } elseif ($status === 'closed') {
            // HANYA menampilkan yang waktunya sudah habis
            $quizzes = $quizzes->where('calculated_status', 'closed');
        } elseif ($status === 'completed') {
            // Menampilkan yang SUDAH DIKERJAKAN oleh siswa (tidak peduli waktunya habis atau belum)
            $quizzes = $quizzes->filter(function ($quiz) {
                return $quiz->attempt_data && $quiz->attempt_data->is_finished;
            });
        }

        // 4. Sorting / Pengurutan Custom
        // Urutan: Active -> Upcoming -> Closed
        // Jika status sama, urutkan berdasarkan created_at (terbaru)
        $quizzes = $quizzes->sort(function ($a, $b) {
            $weights = [
                'active' => 1,
                'upcoming' => 2,
                'closed' => 3,
            ];

            // Ambil bobot status (default 99 jika completed/lainnya)
            $weightA = $weights[$a->calculated_status] ?? 99;
            $weightB = $weights[$b->calculated_status] ?? 99;

            if ($weightA !== $weightB) {
                return $weightA <=> $weightB; // Sort by Priority Status
            }

            // Jika status sama, yang paling baru dibuat (created_at) ada di atas
            return $b->created_at->timestamp <=> $a->created_at->timestamp;
        });

        return view('student.myquiz.index', [
            'quizzes' => $quizzes->values(), // Reset index array agar rapi saat diloop
            'status' => $status
        ]);
    }

    // --- 2. SHOW (OVERVIEW) ---
    // --- 1. PERBAIKAN TAMPILAN DURASI (SHOW) ---
    public function show($id)
    {
        $user = Auth::user();
        $quiz = Quiz::findOrFail($id);

        // --- UPDATE LOGIKA QUERY ---
        // Kita tambahkan filter: where('user_retry', '>', 0)
        // Artinya: Hanya ambil data jika siswa SUDAH pernah memulai (minimal percobaan ke-1)
        // Data "titipan" admin yang retry-nya 0 tidak akan diambil.
        $attempts = UserQuiz::where('quiz_id', $id)
                    ->where('user_id', $user->id)
                    ->where('user_retry', '>', 0) // <--- INI KUNCINYA
                    ->orderBy('created_at', 'desc')
                    ->get();

        // LOGIKA DURASI TAMPILAN (Menit & Detik)
        $totalSeconds = $quiz->question_count * 30;

        $menit = floor($totalSeconds / 60);
        $detik = $totalSeconds % 60;

        $durationString = $menit . ' Menit';
        if ($detik > 0) {
            $durationString .= ' ' . $detik . ' Detik';
        }

        $quiz->duration_display = $durationString;

        return view('student.myquiz.show', compact('quiz', 'attempts'));
    }

    // --- 2. PERBAIKAN URUTAN RETRY 0 -> 1 (ATTEMPT) ---
    public function attemptQuiz(Request $request, $id)
    {
        $user = Auth::user();
        $quiz = Quiz::findOrFail($id);

        // 1. Cek Sesi (Cari yang belum selesai)
        $attempt = UserQuiz::where('user_id', $user->id)
                    ->where('quiz_id', $id)
                    ->where('is_finished', 0)
                    ->orderBy('created_at', 'desc')
                    ->first();

        // JIKA TIDAK ADA SESI ONGOING -> BUAT BARU (RETRY)
        if (!$attempt) {
            $previousCount = UserQuiz::where('user_id', $user->id)->where('quiz_id', $id)->count();

            // Logika: Jika count 1 (yaitu si retry 0 tadi), maka retry selanjutnya adalah 2
            // Tapi ini untuk kasus normal.
            $attempt = UserQuiz::create([
                'user_id' => $user->id,
                'quiz_id' => $id,
                'final_score' => 0,
                'is_finished' => 0,
                'user_retry' => $previousCount + 1
            ]);
        }
        // JIKA ADA SESI ONGOING (Bisa jadi ini sesi PERTAMA kali dari placeholder admin)
        else {
            // FIX LOGIKA RETRY 0:
            // Jika ketemu sesi, tapi retry-nya masih 0 (bawaan admin), ubah jadi 1.
            if ($attempt->user_retry == 0) {
                $attempt->user_retry = 1;
                $attempt->save();
            }
        }

        // --- LOAD SOAL (Decode JSON Bank ID) ---
        $bankIds = is_array($quiz->question_bank_id)
                    ? $quiz->question_bank_id
                    : (json_decode($quiz->question_bank_id, true) ?? []);

        $questions = Question::with('answers')
                        ->whereIn('question_bank_id', $bankIds)
                        ->paginate(1);

        // --- LOGIKA TIMER ---
        $remainingSeconds = 30;
        $existingAnswer = null;

        if ($questions->isNotEmpty()) {
            $currentQuestion = $questions->items()[0];

            $existingAnswer = QuizDetail::firstOrCreate(
                [
                    'user_quiz_id' => $attempt->id,
                    'question_id'  => $currentQuestion->id
                ],
                [
                    'answer_id' => null,
                    'user_answer' => '-',
                    'score' => 0,
                    'point' => 0,
                    'start_limit' => now(),
                    'end_limit' => now()->addSeconds(30)
                ]
            );

            // Hitung sisa waktu (INT agar bulat)
            $secondsGone = now()->diffInSeconds($existingAnswer->start_limit);
            $remainingSeconds = (int) max(0, 30 - $secondsGone);
        }

        return view('student.myquiz.attempt', compact('quiz', 'questions', 'existingAnswer', 'attempt', 'remainingSeconds'));
    }

    // --- UPDATE 3: SAVE ANSWER (Boleh Kosong) ---
    public function saveAnswer(Request $request, $id)
    {
        // Validasi: answer_id BOLEH KOSONG (nullable)
        $request->validate([
            'question_id' => 'required',
            'answer_id'   => 'nullable', // <-- Ubah jadi nullable
            'next_url'    => 'required'
        ]);

        $user = Auth::user();
        $attempt = UserQuiz::where('user_id', $user->id)->where('quiz_id', $id)->where('is_finished', 0)->first();

        if ($attempt) {
            // Update Jawaban
            QuizDetail::updateOrCreate(
                ['user_quiz_id' => $attempt->id, 'question_id' => $request->question_id],
                [
                    'answer_id'   => $request->answer_id, // Bisa null jika waktu habis
                    'user_answer' => '-',
                    // start_limit JANGAN di-update lagi, biarkan yang lama
                    'end_limit'   => now(),
                    'score'       => 0,
                    'point'       => 0,
                ]
            );
        }

        return redirect($request->next_url);
    }

    // --- 5. FINISH (HITUNG DARI QUIZ DETAIL) ---
    public function finishQuiz($id)
    {
        $user = Auth::user();

        // Ambil sesi terakhir (baik selesai atau belum)
        $attempt = UserQuiz::where('user_id', $user->id)
                    ->where('quiz_id', $id)
                    ->orderBy('updated_at', 'desc')
                    ->first();

        // HANYA HITUNG JIKA BELUM DITANDAI SELESAI
        if ($attempt && $attempt->is_finished == 0) {

            // 1. Ambil semua jawaban detail siswa
            $details = QuizDetail::where('user_quiz_id', $attempt->id)->get();
            $correctCount = 0;

            // 2. Loop setiap jawaban untuk cek Benar/Salah
            foreach ($details as $detail) {
                // Jika user menjawab (answer_id tidak null)
                if ($detail->answer_id) {
                    // Cari data jawaban asli di tabel 'answers'
                    $realAnswer = Answer::find($detail->answer_id);

                    // Cek kolom is_correct di tabel answers
                    if ($realAnswer && $realAnswer->is_correct == 1) {
                        $correctCount++;
                        $detail->score = 1; // Tandai benar di detail
                        $detail->point = 10;
                    } else {
                        $detail->score = 0; // Tandai salah
                        $detail->point = 0;
                    }
                    $detail->save(); // Simpan status benar/salah per soal
                }
            }

            // 3. Hitung Total Soal (Penting: Hitung sesuai jumlah soal di Kuis, bukan Bank Soal)
            // Karena satu kuis mungkin cuma minta 10 soal dari bank yang isinya 100
            $quiz = Quiz::find($id);
            $totalSoalKuis = $quiz->question_count;

            // 4. Rumus Nilai Akhir
            // (Jumlah Benar / Jumlah Soal Kuis) * 100
            if ($totalSoalKuis > 0) {
                $finalScore = round(($correctCount / $totalSoalKuis) * 100);
            } else {
                $finalScore = 0;
            }

            // Hitung Jumlah Salah (Total Soal - Jumlah Benar)
            $totalWrong = $totalSoalKuis - $correctCount;
            // Validasi agar tidak negatif (opsional, untuk keamanan)
            if ($totalWrong < 0) $totalWrong = 0;

            // 5. Simpan ke Rapor (UserQuiz)
            $attempt->final_score = $finalScore;
            $attempt->total_correct = $correctCount;
            $attempt->total_wrong = $totalWrong;
            $attempt->is_finished = 1;
            $attempt->save();
        }

        // Tampilkan Halaman Finish
        $quiz = Quiz::find($id);

        return view('student.myquiz.finish', [
            'quiz' => $quiz,
            'score' => $attempt ? $attempt->final_score : 0,
            'user' => $user
        ]);
    }
    public function reviewQuiz($attempt_id)
    {
        $user = Auth::user();

        // 1. Ambil Data Attempt & Validasi Pemilik
        $attempt = UserQuiz::with(['quiz', 'quiz.category'])->where('id', $attempt_id)
                    ->where('user_id', $user->id)
                    ->firstOrFail();

        // 2. Ambil Detail Jawaban Siswa
        // Kita perlu data Question dan Answers untuk ditampilkan
        $details = QuizDetail::with(['question', 'question.answers'])
                    ->where('user_quiz_id', $attempt->id)
                    ->get();

        return view('student.myquiz.review', compact('attempt', 'details'));
    }
    // --- TAMBAHAN: VERIFIKASI TOKEN ---
    public function verifyToken(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);

        // 1. Validasi Input
        $request->validate([
            'token' => 'required|string'
        ]);

        // 2. Cek Kesesuaian Token
        if (strtoupper($request->token) === strtoupper($quiz->token)) {

            // TOKEN BENAR: Redirect ke Attempt (Mulai Mengerjakan)
            return redirect()->route('student.myquiz.attempt', $id);

        } else {

            // TOKEN SALAH: Kembali dengan pesan error
            return back()->with('error', 'Token yang Anda masukkan salah! Silakan tanya pengawas.');
        }
    }
}
