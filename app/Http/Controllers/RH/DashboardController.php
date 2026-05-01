<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LeaveRequest;
use App\Models\Departement;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'totalEmployees' => User::count(),
            'totalDepartements' => Departement::count(),
            'pendingLeaves' => LeaveRequest::where('status', 'pending')->count(),
            // Liste rapide des dernières demandes
            'recentLeaves' => LeaveRequest::with('user')->latest()->take(5)->get(),
        ];

        return view('dashboard', compact('data'));
    }
}