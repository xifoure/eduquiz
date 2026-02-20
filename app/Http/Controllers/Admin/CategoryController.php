<?php

namespace App\Http\Controllers\Admin; // Perhatikan Namespacenya ada 'Admin'

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\KategoriPelajaran; // Pastikan Model Kategori Anda diimport

class CategoryController extends Controller
{
    /**
     * 1. TAMPILKAN HALAMAN ADMIN
     */
    public function index()
    {
        $categories = KategoriPelajaran::latest()->get();
        // Arahkan ke view folder admin
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * 2. SIMPAN DATA BARU
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'icon' => 'required|string|max:50',
        ]);

        KategoriPelajaran::create([
            'nama' => $request->nama,
            'icon' => $request->icon,
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * 3. UPDATE DATA
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'icon' => 'required|string|max:50',
        ]);

        $category = KategoriPelajaran::findOrFail($id);

        $category->update([
            'nama' => $request->nama,
            'icon' => $request->icon,
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * 4. HAPUS DATA
     */
    public function destroy($id)
    {
        $category = KategoriPelajaran::findOrFail($id);
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
