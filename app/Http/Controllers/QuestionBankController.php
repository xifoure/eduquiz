<?php

namespace App\Http\Controllers;

use App\Models\QuestionBank;
use App\Models\QuestionCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuestionBankController extends Controller
{
    /**
     * Menampilkan daftar bank soal.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $categories = QuestionCategory::all();
        $authors = [];

        // --- LOGIKA ADMIN (GOD MODE) ---
        if ($user->hasRole('admin')) {
            $query = QuestionBank::with(['author', 'category'])->withCount('questions');

            // Filter Admin
            if ($request->has('search') && $request->search != '') {
                $query->where('name', 'like', '%' . $request->search . '%');
            }
            if ($request->has('category_id') && $request->category_id != '') {
                $query->where('question_category_id', $request->category_id);
            }
            if ($request->has('author_id') && $request->author_id != '') {
                $query->where('user_id', $request->author_id);
            }

            $questionBanks = $query->latest()->paginate(9);
            $authors = User::role('organization')->get();

            return view('admin.question-bank.index', compact('questionBanks', 'categories', 'authors'));
        }

        // --- LOGIKA ORGANISASI (DIPISAH JADI 2 VARIABLE) ---
        else {
            // 1. Ambil Bank Soal Milik SENDIRI ($myBanks)
            $myQuery = QuestionBank::with(['category'])
                ->withCount('questions')
                ->where('user_id', $user->id);

            if ($request->has('search')) {
                $myQuery->where('name', 'like', '%' . $request->search . '%');
            }
            // Pagination pakai nama 'my_page' agar tidak bentrok dengan list publik
            $myBanks = $myQuery->latest()->paginate(6, ['*'], 'my_page');

            // 2. Ambil Bank Soal PUBLIK ($publicBanks)
            // Syarat: Bukan milik sendiri & visibility Public
            $publicQuery = QuestionBank::with(['category', 'author'])
                ->withCount('questions')
                ->where('user_id', '!=', $user->id)
                ->where('visibility', 'public');

            if ($request->has('search')) {
                $publicQuery->where('name', 'like', '%' . $request->search . '%');
            }
            // Pagination pakai nama 'pub_page'
            $publicBanks = $publicQuery->latest()->paginate(6, ['*'], 'pub_page');

            // Kirim $myBanks dan $publicBanks ke View Organisasi
            return view('organization.questions.index', compact('myBanks', 'publicBanks', 'categories'));
        }
    }

    public function create()
    {
        $categories = QuestionCategory::all();

        // Cek role untuk menentukan view mana yang dirender
        if (Auth::user()->hasRole('admin')) {
            return view('admin.question-bank.create', compact('categories'));
        }
        return view('organization.questions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'question_bank_name' => 'required|string|max:255',
            'category_id'        => 'required|exists:question_categories,id',
            'visibility'         => 'required|in:public,private',
            'description'        => 'nullable|string'
        ]);

        $bank = QuestionBank::create([
            'user_id'              => Auth::id(),
            'question_category_id' => $request->category_id,
            'name'                 => $request->question_bank_name,
            'description'          => $request->description,
            'visibility'           => $request->visibility,
            'is_active'            => true
        ]);

        // Tentukan prefix route berdasarkan role
        $routePrefix = Auth::user()->hasRole('admin') ? 'admin.bank-soal' : 'organization.questions';

        // Redirect langsung ke halaman SHOW (Editor), bukan index.
        // Kirim session 'show_choice_modal' untuk memicu Pop-up "Manual vs Excel".
        return redirect()
            ->route($routePrefix . '.show', $bank->id)
            ->with('success', 'Bank soal berhasil dibuat.')
            ->with('show_choice_modal', true);
    }

    /**
     * MENAMPILKAN DETAIL BANK SOAL (EDITOR / PREVIEW)
     * Perbaikan: Menambahkan logika $isEditable
     */
    public function show($id)
    {
        $user = Auth::user();
        // Eager load questions agar sidebar navigasi nomor soal bisa langsung muncul
        $questionBank = QuestionBank::with(['questions.answers', 'category', 'author'])->findOrFail($id);

        // 1. Cek Hak Akses (Security)
        if ($user->hasRole('organization')) {
            // Jika Private & Bukan Milik Sendiri -> TENDANG
            if ($questionBank->user_id != $user->id && $questionBank->visibility == 'private') {
                abort(403, 'Anda tidak memiliki akses ke bank soal ini.');
            }
        }

        // 2. Tentukan Mode: Apakah user ini pemiliknya?
        // Admin selalu true (God Mode). Organisasi true HANYA jika dia pemiliknya.
        $isEditable = $user->hasRole('admin') || ($questionBank->user_id == $user->id);

        // 3. Tentukan View
        if ($user->hasRole('admin')) {
             // Admin view (biasanya full access)
             return view('admin.question-bank.show', compact('questionBank'));
        }

        // Organisasi view (Mengirim variabel $isEditable ke blade)
        return view('organization.questions.show', compact('questionBank', 'isEditable'));
    }

    public function edit($id)
    {
        $questionBank = QuestionBank::findOrFail($id);
        $categories = QuestionCategory::all();

        // Cek kepemilikan
        if (Auth::user()->hasRole('organization') && $questionBank->user_id != Auth::id()) {
            abort(403, 'Unauthorized');
        }

        if (Auth::user()->hasRole('admin')) {
            return view('admin.question-bank.edit', compact('questionBank', 'categories'));
        }
        return view('organization.questions.edit', compact('questionBank', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $questionBank = QuestionBank::findOrFail($id);

        // Cek kepemilikan (Admin bypass)
        if (Auth::user()->hasRole('organization') && $questionBank->user_id != Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $questionBank->update([
            'name' => $request->question_bank_name,
            'question_category_id' => $request->category_id,
            'visibility' => $request->visibility,
            'description' => $request->description,
        ]);

        // Setelah update Metadata (Nama/Kategori), kembali ke Index daftar.
        $route = Auth::user()->hasRole('admin') ? 'admin.bank-soal.index' : 'organization.questions.index';

        return redirect()->route($route)->with('success', 'Informasi bank soal diperbarui.');
    }

    public function destroy($id)
    {
        $questionBank = QuestionBank::findOrFail($id);

        // Cek kepemilikan (Admin bypass)
        if (Auth::user()->hasRole('organization') && $questionBank->user_id != Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $questionBank->delete();

        return back()->with('success', 'Bank soal berhasil dihapus.');
    }

    /**
     * Fitur Copy: Menduplikasi Bank Soal (Milik Sendiri atau Publik) ke Koleksi Saya
     */
    public function duplicate($id)
    {
        $user = Auth::user();

        // 1. Ambil Data Sumber (Beserta Soal & Jawaban)
        $originalBank = QuestionBank::with(['questions.answers'])->findOrFail($id);

        // 2. Validasi: Hanya boleh copy jika milik sendiri ATAU statusnya Public
        if ($originalBank->user_id != $user->id && $originalBank->visibility != 'public') {
            abort(403, 'Anda tidak diizinkan menyalin bank soal ini.');
        }

        // 3. Mulai Transaksi Database
        DB::beginTransaction();
        try {
            // A. Duplikat Wadah (Bank Soal)
            $newBank = $originalBank->replicate();
            $newBank->name = $originalBank->name . ' (Salinan)';
            $newBank->user_id = $user->id; // Set pemilik baru ke user yang login
            $newBank->created_at = now();
            $newBank->updated_at = now();
            $newBank->save();

            // B. Duplikat Isi (Pertanyaan & Jawaban)
            foreach ($originalBank->questions as $question) {
                $newQuestion = $question->replicate();
                $newQuestion->question_bank_id = $newBank->id; // Link ke bank baru
                $newQuestion->created_at = now();
                $newQuestion->updated_at = now();
                $newQuestion->save();

                foreach ($question->answers as $answer) {
                    $newAnswer = $answer->replicate();
                    $newAnswer->question_id = $newQuestion->id; // Link ke pertanyaan baru
                    $newAnswer->created_at = now();
                    $newAnswer->updated_at = now();
                    $newAnswer->save();
                }
            }

            DB::commit(); // Simpan permanen

            return redirect()->route('organization.questions.index')
                ->with('success', 'Bank soal berhasil disalin ke koleksi Anda!');

        } catch (\Exception $e) {
            DB::rollBack(); // Batalkan jika gagal
            return back()->with('error', 'Gagal menyalin: ' . $e->getMessage());
        }
    }
}
