<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth; // Tambahkan ini

class AdminUsersController extends Controller
{
    public function index()
    {
        // Pastikan User model memiliki scope atau filter role yang benar
        // Jika error "role not found", pastikan library permission sudah terinstall
        $admins = User::role('admin')->get();

        return view('admin.users.index', compact('admins'));
    }

    public function store(Request $request)
        {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),

                // --- KOLOM WAJIB (JANGAN DIHAPUS) ---
                'address' => '-',
                'whatsapp' => '-',

                // --- HAPUS BAGIAN STATUS (INI PENYEBAB ERROR) ---
                // 'status' => 'active',  <-- Hapus atau komentari baris ini
            ]);

            $user->assignRole('admin');

            return redirect()->back()->with('success', 'Admin baru berhasil ditambahkan!');
        }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // PERBAIKAN DI SINI: Menggunakan Auth::id() agar tidak error
        if ($user->id == Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'Admin berhasil dihapus.');
    }
}
