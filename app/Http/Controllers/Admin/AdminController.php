<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\User;
use App\Models\Question;
use App\Models\QuestionBank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        // 1. Total Peserta (Organization + User, TANPA Admin)
        if (Auth::user()->hasRole('admin')) {

            // PERUBAHAN DISINI:
            // Kita cari user yang punya role 'organization' ATAU 'user'
            $totalPeserta = User::whereHas('roles', function($q){
                $q->whereIn('name', ['organization', 'user']);
            })->count();

        } else {
            // Logika untuk Organization Admin (Tetap sama seperti sebelumnya)
            $organizationAdmin = User::whereHas('roles', function($q){
                $q->where('name', 'organization');
            })->where('id', Auth::id())->first();

            if ($organizationAdmin) {
                $totalPeserta = User::with('organization')
                    ->whereHas('organization',function($q) use ($organizationAdmin) {
                    $q->where("admin_id",$organizationAdmin->id);
                    })
                    ->whereHas('roles', function($q){
                        $q->where('name', 'user');
                    })->count();
            } else {
                $totalPeserta = 0;
            }
        }

        // 2. Kuis Aktif
        $kuisAktif = Quiz::count();

        // 3. Total Soal
        $totalBankSoal = QuestionBank::count();

        // 4. Rata-rata Skor
        $rataRataSkor = DB::table('user_quizzes')->avg('final_score');
        $rataRataSkor = $rataRataSkor ?? 0;

        return view('admin.index', compact(
            'totalPeserta',
            'kuisAktif',
            'totalBankSoal',
            'rataRataSkor'
        ));
    }
}
