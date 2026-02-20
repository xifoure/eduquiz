<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage; // Pastikan ini ada
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Menampilkan form edit profil.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update informasi profil (Nama, Email, Avatar).
     */
    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,'.Auth::id()],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
        ]);

        $user = $request->user();

        $user->fill($request->only('name', 'email'));

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        if ($request->hasFile('avatar')) {
            // Hapus avatar lama dari storage
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Hapus Avatar.
     */
    public function destroyAvatar(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Cek apakah user memiliki avatar
        if ($user->avatar) {
            // 1. Hapus file fisik dari folder storage (jika ada)
            if (Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // 2. Kosongkan kolom avatar di database
            $user->avatar = null;
            $user->save();
        }

        return back()->with('status', 'avatar-deleted');
    }

    /**
     * Update Password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }

    /**
     * [BARU] Keluar dari Organisasi.
     */
    public function leaveOrganization(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (!$user->hasRole('user')) {
            abort(403, 'Aksi ini hanya untuk akun siswa.');
        }
        // 1. Validasi Password Konfirmasi (Gunakan error bag khusus 'userLeaveOrg')
        $request->validateWithBag('userLeaveOrg', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // 2. Cari data keanggotaan
        $membership = Organization::where('user_id', $user->id)->first();

        if ($membership) {
            // 3. Hapus data keanggotaan
            $membership->delete();
            return back()->with('status', 'organization-left');
        }

        return back()->withErrors(['password' => 'Anda tidak terdaftar dalam organisasi manapun.'], 'userLeaveOrg');
    }

    /**
     * Hapus akun user.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // 1. Validasi Password Konfirmasi
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // 2. Logout user terlebih dahulu
        Auth::logout();

        // 3. TAMBAHAN: Hapus file Avatar dari storage server
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        // 4. Hapus User dari Database
        $user->delete();

        // 5. Invalidate Session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // 6. Redirect ke Halaman Awal
        return Redirect::to('/');
    }
}
