<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalGuru = User::where('role', 'guru')->count();

        $totalSiswa = User::where('role', 'siswa')->count();

        $totalAdmin = User::where('role', 'admin')->count();

        return view('admin.dashboard', compact(
            'totalGuru',
            'totalSiswa',
            'totalAdmin'
        ));
    }
}