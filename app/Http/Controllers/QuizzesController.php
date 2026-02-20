<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question; // Pastikan Model Question di-import
use App\Models\UserQuiz;
use App\Models\Organization;
use App\Models\QuestionBank;
use App\Models\QuizCategory; // Tipe Kuis (Ujian/Latihan)
use Illuminate\Http\Request;
use App\Models\QuestionCategory; // Mapel
use Illuminate\Support\Facades\Auth;

class QuizzesController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Ambil Input Filter
        $search = $request->input('search');
        $categoryId = $request->input('category_id');
        $quizTypeId = $request->input('quiz_type_id');
        $sort = $request->input('sort', 'latest');

        // 2. Data untuk Dropdown
        $all_categories = QuestionCategory::all();
        $all_types = QuizCategory::all();

        // 3. Query Utama
        $categories_with_quizzes = QuestionCategory::with([
            'quizzes' => function ($query) use ($user, $search, $quizTypeId, $sort) {
                // Filter User (Jika bukan admin, hanya lihat kuis buatannya sendiri)
                if (!$user->hasRole('admin')) {
                    $query->where('user_id', $user->id);
                }

                // Filter Search Nama Kuis
                if ($search) {
                    $query->where('quiz_name', 'like', '%' . $search . '%');
                }

                // Filter Tipe Kuis
                if ($quizTypeId) {
                    $query->where('quiz_type_id', $quizTypeId);
                }

                // Logic Sorting
                if ($sort == 'oldest') {
                    $query->orderBy('created_at', 'asc');
                } elseif ($sort == 'a-z') {
                    $query->orderBy('quiz_name', 'asc');
                } elseif ($sort == 'z-a') {
                    $query->orderBy('quiz_name', 'desc');
                } else {
                    $query->orderBy('created_at', 'desc');
                }
            }
        ])
        // Filter Kategori Utama (Mapel)
        ->when($categoryId, function($query) use ($categoryId) {
            return $query->where('id', $categoryId);
        })
        // Filter: Jangan tampilkan kategori yang kuisnya kosong setelah difilter
        ->whereHas('quizzes', function ($query) use ($user, $search, $quizTypeId) {
            if (!$user->hasRole('admin')) {
                $query->where('user_id', $user->id);
            }
            if ($search) {
                $query->where('quiz_name', 'like', '%' . $search . '%');
            }
            if ($quizTypeId) {
                $query->where('quiz_type_id', $quizTypeId);
            }
        })->get();

        $view = $user->hasRole('admin') ? 'admin.quizzes.index' : 'organization.quizzes.index';

        return view($view, compact('categories_with_quizzes', 'all_categories', 'all_types'));
    }

    public function create()
    {
        if (Auth::user()->hasRole('admin')) {
            return redirect()->route('quizzes.index')->with('error', 'Admin tidak diizinkan membuat kuis.');
        }

        $categories = QuestionCategory::all();
        $quizCategories = QuizCategory::all(); // Tipe Kuis

        // Tampilkan bank soal milik user ini beserta jumlah soalnya
        $banks = QuestionBank::where('user_id', Auth::id())->withCount('questions')->get();

        return view('organization.quizzes.create', compact('categories', 'banks', 'quizCategories'));
    }

    public function store(Request $request)
    {
        // 1. Validasi Input Standar
        $request->validate([
            'quiz_name'         => 'required|string|max:255',
            'quiz_category_id'  => 'required|exists:question_categories,id', // Mapel
            'quiz_type_id'      => 'required|exists:quiz_categories,id',      // Tipe (Ujian/Latihan)
            'question_bank_ids' => 'required|array|min:1',                    // Array ID Bank
            'question_count'    => 'required|numeric|min:1',
            'start_limit'       => 'required|date',
            'end_limit'         => 'required|date|after:start_limit',
            'retry'             => 'required|numeric|min:1',
            'question_order'    => 'required|in:random,ordered',
        ]);

        // --- 2. VALIDASI JUMLAH SOAL ---

        $bankIds = $request->question_bank_ids;
        $availableQuestions = Question::whereIn('question_bank_id', $bankIds)->count();

        // Jika minta lebih banyak dari stok, tolak
        if ($request->question_count > $availableQuestions) {
            return back()
                ->withInput() // Balikin isian form
                ->withErrors([
                    'question_count' => "Jumlah soal tidak valid! Total soal dari bank yang dipilih hanya {$availableQuestions}, tetapi Anda meminta {$request->question_count}."
                ]);
        }
        // ------------------------------------------------

        // 3. Simpan Kuis
        $quiz = Quiz::create([
            'user_id'           => Auth::id(),
            'quiz_name'         => $request->quiz_name,
            'quiz_category_id'  => $request->quiz_category_id,
            'quiz_type_id'      => $request->quiz_type_id,

            // Simpan Array ID Bank sebagai JSON karena kolom database biasanya string/text
            'question_bank_id'  => json_encode($request->question_bank_ids),

            'question_count'    => $request->question_count,
            'start_limit'       => $request->start_limit,
            'end_limit'         => $request->end_limit,
            'quiz_status'       => 'active',
            'retry'             => $request->retry,
            'token'             => strtoupper(bin2hex(random_bytes(3))),
            'point_setting'     => 100, // Default 100
            'question_order'    => $request->question_order,
        ]);

        // 4. Daftarkan Siswa Otomatis (Assigned Quiz)
        // Cari admin organisasi
        $organizationUser = Organization::with('user')->where('user_id', Auth::id())->first();

        if ($organizationUser) {
            // Cari student yang terdaftar di organisasi tersebut (berdasarkan admin_id yang sama)
            $students = Organization::with('user')->where('admin_id', $organizationUser->admin_id)->get();

            // Daftarkan setiap student
            foreach ($students as $student) {
                // Hindari duplikasi jika script dijalankan ulang (opsional, tapi aman)
                UserQuiz::firstOrCreate(
                    [
                        'user_id' => $student->user_id,
                        'quiz_id' => $quiz->id
                    ],
                    [
                        'is_finished' => 0,
                        'final_score' => 0,
                        'user_retry'  => 0 // Default 0
                    ]
                );
            }
        }

        return redirect()->route('quizzes.index')->with('success', 'Kuis Berhasil Dibuat!');
    }

    public function show($id)
    {
        $user = Auth::user();
        $quiz = Quiz::with(['category', 'user'])->findOrFail($id);

        // Cek Otoritas
        if ($user->hasRole('organization') && $quiz->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke kuis ini.');
        }

        // Decode JSON Bank ID (karena di store kita pakai json_encode)
        $bankIds = is_array($quiz->question_bank_id)
                    ? $quiz->question_bank_id
                    : (json_decode($quiz->question_bank_id, true) ?? []);

        // Ambil Preview Soal
        $questions = Question::whereIn('question_bank_id', $bankIds)
            ->when($quiz->question_order == 'random', function($q) {
                return $q->inRandomOrder();
            })
            ->take($quiz->question_count)
            ->get();

        $view = $user->hasRole('admin') ? 'admin.quizzes.show' : 'organization.quizzes.show';
        return view($view, compact('quiz', 'questions'));
    }

    public function edit($id)
    {
        $quiz = Quiz::findOrFail($id);
        $user = Auth::user();

        if ($user->hasRole('admin')) return redirect()->route('quizzes.index');
        if ($quiz->user_id !== $user->id) abort(403);

        $categories = QuestionCategory::all();
        $banks = QuestionBank::where('user_id', $user->id)->withCount('questions')->get();
        $quizCategories = QuizCategory::all();

        return view('organization.quizzes.edit', compact('quiz', 'categories', 'banks', 'quizCategories'));
    }

    public function update(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);
        $user = Auth::user();

        if ($user->hasRole('admin') || $quiz->user_id !== $user->id) {
            return redirect()->route('quizzes.index');
        }

        // Validasi Update (Tanpa question_count)
        $request->validate([
            'quiz_name'         => 'required|string|max:255',
            'quiz_category_id'  => 'required|exists:question_categories,id',
            'quiz_type_id'      => 'required|exists:quiz_categories,id',
            'retry'             => 'required|numeric|min:1',
            'start_limit'       => 'required|date',
            'end_limit'         => 'required|date|after:start_limit',
        ]);

        $quiz->update([
            'quiz_name'         => $request->quiz_name,
            'quiz_category_id'  => $request->quiz_category_id,
            'quiz_type_id'      => $request->quiz_type_id,
            'retry'             => $request->retry,
            'start_limit'       => $request->start_limit,
            'end_limit'         => $request->end_limit,
        ]);

        return redirect()->route('quizzes.show', $quiz->id)->with('success', 'Kuis Berhasil Diperbarui!');
    }

    public function destroy($id)
    {
        $quiz = Quiz::findOrFail($id);
        $user = Auth::user();

        if ($user->hasRole('admin') || $quiz->user_id !== $user->id) {
            return redirect()->route('quizzes.index')->with('error', 'Anda tidak memiliki otoritas menghapus kuis ini.');
        }

        // Hapus juga data UserQuiz terkait agar bersih (Opsional)
        UserQuiz::where('quiz_id', $quiz->id)->delete();

        $quiz->delete();
        return redirect()->route('quizzes.index')->with('success', 'Kuis berhasil dihapus!');
    }
}
