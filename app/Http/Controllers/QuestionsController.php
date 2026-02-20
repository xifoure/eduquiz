<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\QuestionCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionsController extends Controller
{
    public function index()
{
    /** @var \App\Models\User $user */
    $user = Auth::user();
    $categories = QuestionCategory::all();

    if ($user->hasRole('admin')) {
        $questions = Question::with('category')->latest()->paginate(20);
    } else {
        $questions = Question::where('user_id', $user->id)
            ->with('category')
            ->latest()
            ->paginate(20);
    }

    // Ubah di sini: kirim $questions tetapi beri nama 'questionBanks' untuk Blade
    return view($user->hasRole('admin') ? 'admin.questions.index' : 'organization.questions.index', [
        'questionBanks' => $questions,
        'categories' => $categories
    ]);
}

    public function store(Request $request)
    {
        $data = $request->validate([
            'question_text' => 'required',
            'category_id' => 'required|exists:question_categories,id',
            'option_a' => 'required',
            'option_b' => 'required',
            'option_c' => 'required',
            'option_d' => 'required',
            'correct_answer' => 'required|in:a,b,c,d',
        ]);

        // Tambahkan user_id agar tahu siapa pemilik soal ini
        $data['user_id'] = Auth::id();

        Question::create($data);

        return back()->with('success', 'Soal berhasil disimpan ke Bank Soal.');
    }
    public function create()
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    // Kita butuh data kategori untuk dipilih saat membuat soal
    $categories = \App\Models\QuestionCategory::all();

    // Tentukan folder view berdasarkan role
    $view = $user->hasRole('admin') ? 'admin.questions.create' : 'organization.questions.create';

    return view($view, compact('categories'));
}
}

