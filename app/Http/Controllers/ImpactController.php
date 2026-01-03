<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Project;
use Illuminate\Http\Request;

class ImpactController extends Controller
{
    public function index()
    {
        // 1) إجمالي التبرعات المدفوعة
        $totalDonations = (float) Donation::where('status', 'paid')->sum('amount');

        // 2) عدد التبرعات المدفوعة
        $paidDonationsCount = Donation::where('status', 'paid')->count();

        // 3) عدد المشاريع التي استلمت تبرعات مدفوعة
        $fundedProjectsCount = Project::whereHas('donations', function ($q) {
            $q->where('status', 'paid');
        })->count();

        // 4) أحدث التبرعات (للاستعراض/الشفافية) - بدون بيانات حساسة
        $latestDonations = Donation::with(['project'])
            ->where('status', 'paid')
            ->latest()
            ->take(10)
            ->get(['id', 'project_id', 'amount', 'created_at']);

        // 5) ترتيب المشاريع الأكثر تمويلاً (Top 6)
        $topProjects = Project::query()
            ->withSum(['donations as collected_amount' => function ($q) {
                $q->where('status', 'paid');
            }], 'amount')
            ->orderByDesc('collected_amount')
            ->take(6)
            ->get();

        return view('impact.index', compact(
            'totalDonations',
            'paidDonationsCount',
            'fundedProjectsCount',
            'latestDonations',
            'topProjects'
        ));
    }
}