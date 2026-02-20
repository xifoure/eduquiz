<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DataPenggunaController extends Controller
{
    /**
     * Menampilkan daftar pengguna
     */
    public function index()
    {
        $users = User::whereHas('roles', function($q) {
                $q->whereIn('name', ['user', 'organization']);
            })
            ->with('organizations')
            ->latest()
            ->get();

        $groupedUsers = $users->groupBy(function ($user) {
            /** @var User $user */

            if ($user->hasRole('organization')) return 'mitra';

            $org = $user->organizations->first();
            return $org ? $org->admin_id : 'umum';
        });

        $adminIds = $groupedUsers->keys()->filter(fn($id) => $id !== 'umum' && $id !== 'mitra');
        $orgAdmins = User::whereIn('id', $adminIds)->get()->keyBy('id');

        return view('admin.pengguna.index', compact('groupedUsers', 'orgAdmins'));
    }

    /**
     * Menampilkan Detail User
     */
    public function show($id)
    {
        // Eager load relasi 'organizations' dan 'admin' (pemilik org tersebut)
        // Agar admin bisa melihat "User ini anggota dari Organisasi X yang dikelola oleh Si Y"
        $user = User::with(['organizations.admin', 'roles'])->findOrFail($id);

        return view('admin.pengguna.show', compact('user'));
    }

    /**
     * Menampilkan Form Edit
     */
    public function edit($id)
    {
        /** @var User $user */
        $user = User::findOrFail($id);

        return view('admin.pengguna.edit', compact('user'));
    }

    /**
     * Proses Update Data ke Database
     */
    public function update(Request $request, $id)
    {
        /** @var User $user */
        $user = User::findOrFail($id);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'min:8', 'confirmed'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        // Update Data Dasar
        $user->name = $request->name;
        $user->email = $request->email;

        // Cek dirty state sebelum save
        if($user->isDirty('email')) $user->email_verified_at = null;

        // Update Password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // Update Avatar
        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $user->save();

        return redirect()->route('data-pengguna.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Hapus User Permanen
     */
    public function destroy($id)
    {
        /** @var User $user */
        $user = User::findOrFail($id);

        // Jangan biarkan admin menghapus dirinya sendiri
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        // Hapus foto profil fisik
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->delete();

        return redirect()->route('data-pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
