<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserBadgeController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. HITUNG TOTAL POIN DARI HISTORY KUIS
        // Menggunakan relasi userQuizzes yang ada di model User
        $totalPoints = $user->userQuizzes()->sum('final_score');

        // 2. TENTUKAN BADGE SAAT INI (LOGIKA NAIK LEVEL)
        // Cari badge dengan min_point tertinggi yang masih <= total poin user
        $currentBadge = Badge::where('min_point', '<=', $totalPoints)
            ->orderBy('min_point', 'desc')
            ->first();

        // 3. UPDATE BADGE USER DI DATABASE
        // Jika user punya badge baru yang sesuai poin, kita update tabel pivot user_badges
        if ($currentBadge) {
            // Cek apakah badge yang dipegang sekarang berbeda dengan perhitungan baru
            // Kita gunakan first() karena asumsi 1 user 1 rank aktif
            $userActiveBadge = $user->badges()->first();

            if (!$userActiveBadge || $userActiveBadge->id !== $currentBadge->id) {
                // sync() akan menghapus badge lama dan memasukkan badge baru
                $user->badges()->sync([$currentBadge->id => ['is_active' => true]]);
            }
        }

        // 4. TENTUKAN BADGE SELANJUTNYA (TARGET)
        $nextBadge = Badge::where('min_point', '>', $totalPoints)
            ->orderBy('min_point', 'asc')
            ->first();

        // 5. HITUNG PROGRESS KE LEVEL SELANJUTNYA
        $progress = 0;
        $pointsNeeded = 0;

        if ($nextBadge) {
            // Berapa poin lagi sampai ke level depan
            $pointsNeeded = $nextBadge->min_point - $totalPoints;

            // Logika Persentase Progress Bar
            // Rumus: (Poin Saat Ini - Min Poin Level Ini) / (Min Poin Level Depan - Min Poin Level Ini) * 100
            $currentLevelMin = $currentBadge ? $currentBadge->min_point : 0;
            $range = $nextBadge->min_point - $currentLevelMin;

            if ($range > 0) {
                $progress = (($totalPoints - $currentLevelMin) / $range) * 100;
            }
        } else {
            // Jika tidak ada badge selanjutnya (sudah Top Rank)
            $progress = 100;
        }

        // Ambil semua badge untuk ditampilkan di list (biar user tau urutannya)
        $allBadges = Badge::orderBy('min_point', 'asc')->get();

        return view('student.badges.index', compact(
            'allBadges',
            'currentBadge',
            'nextBadge',
            'totalPoints',
            'progress',
            'pointsNeeded'
        ));
    }
}
