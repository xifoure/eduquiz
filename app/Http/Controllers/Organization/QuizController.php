<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuestionCategory; // Model Kategori Soal/Mapel
use App\Models\Quiz;             // Model Kuis Utama
// use App\Models\QuizType;      // Model Tipe Ujian (Opsional)
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class QuizController extends Controller
{
    /**
     * 1. Halaman Daftar Kuis (Index)
     * Menangani Tampilan, Pencarian, Filter, dan Sorting
     */
    public function index(Request $request)
    {
        // A. Ambil Data Referensi untuk Dropdown Filter View
        $all_categories = QuestionCategory::all();

        // Cek keberadaan model QuizType agar tidak error jika fitur belum ada
        $all_types = class_exists(\App\Models\QuizType::class) ? \App\Models\QuizType::all() : [];

        // B. Query Utama (Parent: Kategori -> Child: Kuis)
        $categories = QuestionCategory::query()
            // 1. Filter Kategori Induk (Jika user memilih mapel spesifik)
            ->when($request->filled('category_id'), function($q) use ($request) {
                $q->where('id', $request->category_id);
            })
            // 2. Eager Load Kuis dengan Filter & Sorting di dalamnya
            ->with(['quizzes' => function($q) use ($request) {

                // Filter: Pencarian Judul
                if ($request->filled('search')) {
                    $q->where('title', 'like', '%' . $request->search . '%');
                }

                // Filter: Tipe Ujian
                if ($request->filled('quiz_type_id')) {
                    $q->where('quiz_type_id', $request->quiz_type_id);
                }

                // Sorting: Logika Pengurutan
                if ($request->filled('sort')) {
                    switch ($request->sort) {
                        case 'oldest':
                            $q->oldest(); // Terlama dibuat (created_at asc)
                            break;
                        case 'a-z':
                            $q->orderBy('title', 'asc'); // Abjad A-Z
                            break;
                        case 'z-a':
                            $q->orderBy('title', 'desc'); // Abjad Z-A
                            break;
                        case 'latest':
                        default:
                            $q->latest(); // Terbaru (created_at desc)
                            break;
                    }
                } else {
                    $q->latest(); // Default jika tidak ada request sort
                }
            }])
            // 3. (Opsional) Hanya tampilkan kategori yang memiliki kuis sesuai hasil filter
            ->when($request->filled('search') || $request->filled('quiz_type_id'), function($q) use ($request) {
                $q->whereHas('quizzes', function($subQ) use ($request) {
                    if ($request->filled('search')) $subQ->where('title', 'like', '%' . $request->search . '%');
                    if ($request->filled('quiz_type_id')) $subQ->where('quiz_type_id', $request->quiz_type_id);
                });
            })
            ->get();

        return view('organization.quizzes.index', [
            'categories_with_quizzes' => $categories,
            'all_categories'          => $all_categories,
            'all_types'               => $all_types,
        ]);
    }

    /**
     * 2. Halaman Form Buat Kuis (Create)
     */
    public function create()
    {
        $categories = QuestionCategory::all();
        return view('organization.quizzes.create', compact('categories'));
    }

    /**
     * 3. Proses Simpan Kuis Baru (Store)
     */
    public function store(Request $request)
    {
        // Validasi Input
        $request->validate([
            'title'             => 'required|string|max:255',
            'category_id'       => 'required',
            'start_time'        => 'required|date',
            'end_time'          => 'required|date|after:start_time',
            'max_attempts'      => 'required|integer|min:1',
            'source_categories' => 'required|array',
            'total_soal'        => 'required|integer|min:1',
            'question_order'    => 'required|in:random,latest',
        ]);

        DB::beginTransaction(); // Mulai Transaksi Database

        try {
            // A. Buat Header Kuis
            $quiz = Quiz::create([
                'title'        => $request->title,
                'category_id'  => $request->category_id,
                'type'         => 'LATIHAN', // Default
                'status'       => 'Aktif',
                'start_time'   => $request->start_time,
                'end_time'     => $request->end_time,
                'total_soal'   => $request->total_soal,
                'max_attempts' => $request->max_attempts,
                'token'        => strtoupper(substr(md5(time()), 0, 6)), // Generate Token Unik
            ]);

            // B. Ambil Soal dari Bank Soal (QuestionCategory)
            $query = QuestionCategory::whereHas('quiz', function($q) use ($request) {
                $q->whereIn('category_id', $request->source_categories);
            });

            // Urutan Pengambilan Soal
            if ($request->question_order == 'random') {
                $query->inRandomOrder();
            } else {
                $query->latest();
            }

            $sourceQuestions = $query->take($request->total_soal)->get();

            if ($sourceQuestions->isEmpty()) {
                throw new \Exception("Tidak ada soal ditemukan di kategori yang dipilih.");
            }

            // C. Salin Soal ke Kuis Baru
            // Catatan: Pastikan Model untuk 'butir soal' benar.
            // Disini diasumsikan 'QuestionCategory' juga digunakan sebagai tabel soal (sesuai kode Anda sebelumnya)
            // Jika Anda punya model terpisah seperti 'Question', ganti QuestionCategory::create di bawah.
            foreach ($sourceQuestions as $pq) {
                QuestionCategory::create([
                    'quiz_id'        => $quiz->id,
                    'question_text'  => $pq->question_text,
                    'option_a'       => $pq->option_a,
                    'option_b'       => $pq->option_b,
                    'option_c'       => $pq->option_c,
                    'option_d'       => $pq->option_d,
                    'correct_answer' => $pq->correct_answer,
                ]);
            }

            // Update total soal real (jika kurang dari yang diminta)
            $quiz->update(['total_soal' => $sourceQuestions->count()]);

            DB::commit(); // Simpan Transaksi

            return redirect()->route('organization.quizzes.index')
                ->with('success', 'Berhasil membuat kuis dengan ' . $sourceQuestions->count() . ' soal.');

        } catch (\Exception $e) {
            DB::rollBack(); // Batalkan jika error
            return back()->with('error', 'Gagal membuat kuis: ' . $e->getMessage());
        }
    }

    /**
     * 4. Halaman Detail Kuis (Show)
     */
    public function show($id)
    {
        // Pastikan load relasi category dan questions
        $quiz = Quiz::with(['category', 'questions'])->findOrFail($id);
        return view('organization.quizzes.show', compact('quiz'));
    }

    /**
     * 5. Halaman Edit Kuis (Edit)
     */
    public function edit($id)
    {
        $quiz = Quiz::findOrFail($id);
        // Data pendukung untuk dropdown kategori di form edit
        $quizCategories = QuestionCategory::all();

        return view('organization.quizzes.edit', compact('quiz', 'quizCategories'));
    }

    /**
     * 6. Proses Update Kuis (Update)
     * Menangani mapping nama field form ke database
     */
    public function update(Request $request, $id)
    {
        // Validasi nama field sesuai Form (name="quiz_name", name="retry", dll)
        $request->validate([
            'quiz_name'        => 'required|string|max:255',
            'retry'            => 'required|integer|min:1',
            'quiz_category_id' => 'required',
            'start_limit'      => 'required|date',
            'end_limit'        => 'required|date|after:start_limit',
            'quiz_type_id'     => 'nullable',
        ]);

        $quiz = Quiz::findOrFail($id);

        // Update dengan Mapping: Kiri (Database) => Kanan (Input Form)
        $quiz->update([
            'title'        => $request->quiz_name,      // Map quiz_name -> title
            'max_attempts' => $request->retry,          // Map retry -> max_attempts
            'category_id'  => $request->quiz_category_id,
            'start_time'   => $request->start_limit,    // Map start_limit -> start_time
            'end_time'     => $request->end_limit,      // Map end_limit -> end_time

            // Pertahankan status lama jika tidak ada input status baru
            'status'       => $request->status ?? $quiz->status,

            // Optional: Update Type ID jika field tersedia
            // 'quiz_type_id' => $request->quiz_type_id,
        ]);

        return redirect()->route('organization.quizzes.index')
            ->with('success', 'Pengaturan kuis berhasil diperbarui!');
    }

    /**
     * 7. Simpan Soal Manual (Fitur Tambahan)
     */
    public function storeQuestion(Request $request, $quizId)
    {
        $request->validate([
            'question_text'  => 'required',
            'option_a'       => 'required',
            'option_b'       => 'required',
            'option_c'       => 'required',
            'option_d'       => 'required',
            'correct_answer' => 'required|in:A,B,C,D',
        ]);

        QuestionCategory::create([
            'quiz_id'        => $quizId,
            'question_text'  => $request->question_text,
            'option_a'       => $request->option_a,
            'option_b'       => $request->option_b,
            'option_c'       => $request->option_c,
            'option_d'       => $request->option_d,
            'correct_answer' => $request->correct_answer,
        ]);

        return back()
            ->with('manual_mode', true)
            ->with('success', 'Soal berhasil ditambahkan!');
    }

    /**
     * 8. Hapus Kuis (Destroy)
     */
    public function destroy($id)
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->delete(); // Soft delete atau force delete tergantung model

        return redirect()->route('organization.quizzes.index')
            ->with('success', 'Kuis berhasil dihapus.');
    }
}
