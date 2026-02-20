<?php

namespace App\Http\Controllers;

use App\Models\Badge;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BadgeController extends Controller
{
    // =================================================================
    // BAGIAN ADMIN (CRUD BADGE)
    // =================================================================

    public function index()
    {
        $badges = Badge::orderBy('min_point', 'asc')->get();
        return view('admin.badge.index', compact('badges'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'badge_name'  => 'required|string|max:100',
            'min_point'   => 'required|integer|min:0',
            'max_point'   => 'required|integer|gt:min_point',
            'category'    => 'required|in:Yellow,Blue,Green,Teal,Red,Pink,Purple,Indigo,Orange,Slate,Lime',
            'image'       => 'required|string',
            'description' => 'required|string|max:255',
        ]);

        Badge::create($request->all());

        return redirect()->back()->with('success', 'Badge baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'min_point'   => 'required|integer|min:0',
            'max_point'   => 'required|integer|gte:min_point',
            'description' => 'nullable|string|max:255',
            'badge_name'  => 'nullable|string|max:100',
            'image'       => 'nullable|string',
            'category'    => 'nullable|in:Yellow,Blue,Green,Teal,Red,Pink,Purple,Indigo,Orange,Slate,Lime',
        ]);

        $badge = Badge::findOrFail($id);

        $badge->update($request->only([
            'badge_name', 'min_point', 'max_point', 'description', 'image', 'category'
        ]));

        return redirect()->back()->with('success', 'Badge berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $badge = Badge::findOrFail($id);
        $badge->delete();

        return redirect()->back()->with('success', 'Badge berhasil dihapus!');
    }

    // =================================================================
    // BAGIAN ORGANISASI (SUDAH DIPERBAIKI)
    // =================================================================

    public function organizationIndex()
    {
        // 1. Ambil semua badge
        $badges = Badge::orderBy('min_point', 'asc')->get();

        // 2. Query Dasar: User role 'user', hitung poin, dan load relasi 'badges'
        $query = User::role('user')
            ->with('badges')
            ->withSum('userQuizzes as total_points', 'final_score')
            ->orderByDesc('total_points');

        // 3. Leaderboard Widget (Hanya Top 10)
        $leaderboard = (clone $query)->take(10)->get();

        // 4. All Students untuk Modal (Top 100)
        $allStudents = (clone $query)->take(100)->get();

        return view('organization.badge.index', compact('badges', 'leaderboard', 'allStudents'));
    }


}
