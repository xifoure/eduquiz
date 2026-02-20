<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class OrgAdminController extends Controller
{
    /**
     * Helper: Mendapatkan ID Admin Utama (Induk) dari user yang sedang login.
     */
    private function getMainAdminId()
    {
        $userId = Auth::id();
        $orgData = Organization::where('user_id', $userId)->first();

        // Jika user ini adalah anggota/co-admin, kembalikan ID bosnya (admin_id).
        // Jika user ini adalah bos (atau data tidak ada), kembalikan ID dia sendiri.
        return $orgData ? $orgData->admin_id : $userId;
    }

    /**
     * Menampilkan DAFTAR SELURUH ADMIN di organisasi ini.
     */
    public function index()
    {
        // 1. Cari Siapa Bos/Admin Utama
        $mainOrgId = $this->getMainAdminId();

        // 2. Ambil semua user yang terhubung ke Admin Utama ini (Satu lingkaran organisasi)
        $memberIds = Organization::where('admin_id', $mainOrgId)
                        ->pluck('user_id');

        // 3. Ambil Data User (Filter hanya yang punya role organization)
        // Kita menghapus filter "where id != currentUserId" agar semua tampil
        $admins = User::whereIn('id', $memberIds)
                      ->role('organization')
                      ->latest()
                      ->get();

        // Kirim $mainOrgId ke view untuk membedakan mana Owner mana Co-Admin
        return view('organization.admins.index', compact('admins', 'mainOrgId'));
    }

    /**
     * Menyimpan admin baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'whatsapp' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 1. Buat User
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp,
            'address' => $request->address,
            'password' => Hash::make($request->password),
        ]);

        // 2. Assign Role
        $user->assignRole('organization');

        // 3. Hubungkan ke Organisasi Utama
        $mainOrgId = $this->getMainAdminId();

        Organization::create([
            'admin_id' => $mainOrgId, // Masuk ke grup Admin Utama
            'user_id' => $user->id
        ]);

        return redirect()->back()->with('success', 'Admin organisasi baru berhasil ditambahkan.');
    }

    /**
     * Menghapus admin (Hapus Permanen).
     */
    public function destroy($id)
    {
        $mainOrgId = $this->getMainAdminId();

        // Cek apakah user yang mau dihapus adalah anggota organisasi ini
        $orgRelation = Organization::where('admin_id', $mainOrgId)
            ->where('user_id', $id)
            ->first();

        if ($orgRelation) {

            // Cegah menghapus diri sendiri
            if ($id == Auth::id()) {
                return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
            }

            // Cegah menghapus Owner (Admin Utama)
            if ($id == $mainOrgId) {
                return redirect()->back()->with('error', 'Anda tidak dapat menghapus Pemilik Organisasi.');
            }

            // 1. Hapus relasi
            $orgRelation->delete();

            // 2. Hapus user permanen
            $user = User::find($id);
            if ($user) {
                $user->syncRoles([]);
                $user->delete();
            }

            return redirect()->back()->with('success', 'Akun admin berhasil dihapus permanen.');
        }

        return redirect()->back()->with('error', 'Gagal menghapus: User tidak ditemukan.');
    }
}
