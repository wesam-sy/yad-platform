<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Donor;
use App\Models\Project;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalUsers    = User::count();
        $totalDonors   = Donor::count();
        $totalProjects = Project::count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalDonors',
            'totalProjects',
        ));
    }
}