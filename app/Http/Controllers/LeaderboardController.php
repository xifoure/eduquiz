<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LeaderboardController extends Controller
{
    // controller tampilan leaderboard
    public function index(Request $request)
    {
        $type = $request->get('type', 'daily');

        $query = User::select(
            'user.id',
            'user.name',
            DB::raw('SUM(quiz_details.point) as total_point')
        )
        ->join('quiz_details', 'user.id', '=', 'quiz_details.user_id')
        ->groupBy('user.id', 'user.name');

        if ($type === 'daily') {
            $query->whereDate('quiz_details.created_at', Carbon::today());
        } else {
            $query->where('quiz_details.created_at', '>=', Carbon::now()->subDays(7));
        }

        $leaderboard = $query->orderByDesc('total_point')->get();

        return view('leaderboard', compact('leaderboard', 'type'));
    }
}
