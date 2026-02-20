<?php

namespace App\Http\Controllers;

use App\Models\QuestionCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuestionCategoriesController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $categories = QuestionCategory::latest()->get();

        // Admin dan Organization menggunakan view yang berbeda
        $view = $user->hasRole('admin') ? 'admin.categories.index' : 'organization.categories.index';

        return view($view, compact('categories'));
    }

    public function create()
    {
        // Pastikan hanya admin yang bisa menambah kategori
        if (!auth()->user()->hasRole('admin')) {
            abort(403, 'Aksi ini hanya diizinkan untuk Admin.');
        }

        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255|unique:question_categories,name',
            'icon' => 'required',
            'description' => 'nullable|string'
        ]);

        // 2. Simpan HANYA ke tabel QuestionCategory
        QuestionCategory::create([
            'name' => $request->name,
            'description' => $request->description,
            'icon' => $request->icon,
        ]);

        // Tidak ada kode QuizCategory di sini.

        return redirect()->route('kategori-pelajaran.index')->with('success', 'Kategori Soal Berhasil Dibuat!');
    }

    public function edit($id)
    {
        $category = QuestionCategory::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255', // Unique dihapus disini agar tidak error jika nama tidak berubah
            'description' => 'nullable|string',
            'icon' => 'required'
        ]);

        $category = QuestionCategory::findOrFail($id);

        // 2. Update HANYA tabel QuestionCategory
        $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'icon' => $request->icon,
        ]);

        // Tidak ada update ke QuizCategory.

        return redirect()->route('kategori-pelajaran.index')->with('success', 'Kategori Soal Berhasil Diperbarui!');
    }

    public function destroy($id)
    {
        $category = QuestionCategory::findOrFail($id);

        // Hapus HANYA data kategori soal ini
        $category->delete();

        return redirect()->route('kategori-pelajaran.index')->with('success', 'Kategori Soal Berhasil Dihapus!');
    }
}