<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class PesertaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status', 'active');

        $currentAdminId = Auth::id();

        $daftarPeserta = User::whereHas('memberOfOrganizations', function($q) use ($currentAdminId, $status) {
                $q->where('admin_id', $currentAdminId)
                ->where('status', $status);
            })
            ->where('id', '!=', $currentAdminId)
            ->when($search, function($query) use ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

            // Hitung jumlah request pending untuk notifikasi badge
        $pendingCount = User::whereHas('memberOfOrganizations', function($q) use ($currentAdminId) {
            $q->where('admin_id', $currentAdminId)->where('status', 'pending');
        })
        ->where('id', '!=', $currentAdminId)
        ->count();

        return view('organization.peserta.index', compact('daftarPeserta', 'search', 'status', 'pendingCount'));
    }



    // --- FITUR BARU: TERIMA PESERTA ---
    public function approve($userId)
    {
        // Cari relasi organization yang statusnya pending
        $org = Organization::where('admin_id', Auth::id())
                    ->where('user_id', $userId)
                    ->where('status', 'pending')
                    ->firstOrFail();

        // Ubah jadi active
        $org->update(['status' => 'active']);

        return redirect()->route('organization.peserta.index')->with('success', 'Peserta berhasil diterima.');
    }

    // --- FITUR BARU: TOLAK PESERTA ---
    public function decline($userId)
    {
        // Cari relasi dan hapus datanya
        $org = Organization::where('admin_id', Auth::id())
                    ->where('user_id', $userId)
                    ->where('status', 'pending')
                    ->firstOrFail();

        $org->delete();

        return back()->with('success', 'Permintaan bergabung ditolak.');
    }

    /**
     * Menampilkan Detail Peserta
     */
    public function show($id)
    {
        $user = User::whereHas('memberOfOrganizations', function($q) {
            $q->where('admin_id', Auth::id());
        })->findOrFail($id);

        return view('organization.peserta.show', compact('user'));
    }

    /**
     * Menampilkan Form Edit Peserta
     */
    public function edit($id)
    {
        $user = User::whereHas('memberOfOrganizations', function($q) {
            $q->where('admin_id', Auth::id());
        })->findOrFail($id);

        return view('organization.peserta.edit', compact('user'));
    }

    /**
     * Update Data Peserta
     */
    public function update(Request $request, $id)
    {
        $user = User::whereHas('memberOfOrganizations', function($q) {
            $q->where('admin_id', Auth::id());
        })->findOrFail($id);

        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'whatsapp' => ['nullable', 'string', 'max:20'], // Sesuaikan nama input
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp, // Simpan ke kolom whatsapp
        ]);

        return redirect()->route('organization.peserta.index')->with('success', 'Data diperbarui.');
    }

    /**
     * FITUR BARU: Keluarkan Peserta (Kick)
     * Hanya menghapus akses dari organisasi ini, akun user TETAP ADA.
     */
    public function kick($id)
    {
        // 1. Cari relasi di tabel organizations berdasarkan admin yg sedang login
        $membership = Organization::where('admin_id', Auth::id())
                ->where('user_id', $id)
                    ->firstOrFail();

        // 2. Hapus hanya relasinya
        $membership->delete();

        return redirect()->route('organization.peserta.index')
                ->with('success', 'Peserta berhasil dikeluarkan dari organisasi.');
    }

    /**
     * Hapus Peserta
     */
    public function destroy($id)
    {
        // Pastikan admin tidak bisa menghapus record yang bukan miliknya
        $orgRelation = Organization::where('admin_id', Auth::id())
                                    ->where('user_id', $id)
                                    ->firstOrFail();

        // Ambil data user-nya
        $user = User::findOrFail($id);

        // Sesuai permintaan agar data di database ikut terhapus/berubah:
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Hapus User (Otomatis menghapus relasi di tabel organization karena Cascade di database)
        $user->delete();

        return redirect()->route('organization.peserta.index')
                         ->with('success', 'Peserta dan data terkait berhasil dihapus permanen.');
    }

    public function export()
    {
        $currentAdminId = Auth::id();
        $peserta = User::whereHas('memberOfOrganizations', function($q) use ($currentAdminId) {
            $q->where('admin_id', $currentAdminId);
        })
        ->where('id', '!=', $currentAdminId)
        ->get();

        $filename = "data-peserta-" . date('Ymd') . ".csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($peserta) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Nama', 'Email', 'No HP', 'Tanggal Bergabung']);
            foreach ($peserta as $p) {
                fputcsv($file, [$p->name, $p->email, $p->no_hp ?? '-', $p->created_at->format('d-m-Y')]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
