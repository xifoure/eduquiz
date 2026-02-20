<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam; 
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users'   => User::count(),
            'total_quizzes' => Exam::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
