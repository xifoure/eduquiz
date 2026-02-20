<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Quiz;
use App\Models\QuestionBank;
use App\Models\Organization;
use App\Models\UserQuiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrganizationController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // 1. Cari data relasi organisasi
        // Logika: User yang login adalah Admin Organisasi
        // (Asumsi middleware sudah memfilter role)
        $mainOrgId = $userId;

        // -----------------------------------------------------------
        // UPDATE QUERY
        // -----------------------------------------------------------

        // 1. Hitung Peserta (User yang terdaftar di bawah Admin ID ini)
        $totalPeserta = Organization::where('admin_id', $mainOrgId)
                        ->where('user_id', '!=', $mainOrgId) // Kecuali diri sendiri
                        ->where('status', 'active')
                        ->count();

        // 2. Hitung Kuis (Milik Admin)
        //ambil ID-nya untuk dipakai di perhitungan rata-rata
        $myQuizzes = Quiz::where('user_id', $mainOrgId);
        $kuisAktif = $myQuizzes->count();
        $myQuizIds = $myQuizzes->pluck('id'); // Ambil list ID kuis: [1, 2, 5, ...]

        // 3. Hitung Soal (Milik Admin)
        // Di View variabelnya bernama $totalSoal, jadi kita sesuaikan nama variabelnya
        $totalBankSoal = QuestionBank::where('user_id', $mainOrgId)->count();
        $totalSoal = $totalBankSoal;
        // 4. Hitung Rata-rata Skor (FITUR BARU)
        // Cari di tabel UserQuiz, di mana kuisnya adalah milik organisasi ini
        // dan kuisnya sudah selesai dikerjakan.
        $rataRataSkor = UserQuiz::whereIn('quiz_id', $myQuizIds)
                        ->where('is_finished', true) // Pastikan hanya menghitung yang sudah selesai
                        ->avg('final_score'); // Mengambil rata-rata kolom final_score
        $organization = User::find($mainOrgId);
        // Jika belum ada yang mengerjakan, avg() akan return null,
        // View Anda sudah menangani null dengan "?? 0" jadi aman.

        return view('organization.index', compact(
            'totalPeserta',
            'kuisAktif',
            'totalSoal',  // Data hasil perhitungan rata-rata
            'totalSoal',    // Perbaikan nama variabel agar sesuai view
            'totalBankSoal',
            'rataRataSkor',
            'mainOrgId',
            'organization'
        ));
    }
}
