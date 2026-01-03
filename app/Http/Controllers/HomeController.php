<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Partner;
use App\Models\PartnerReport;
use App\Models\Donation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // =========================
        // بيانات الصفحة الحالية
        // =========================
        $projects = Project::query()
            ->withAvg('reviews as avg_rating', 'rating')
            ->withCount('reviews')
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        $partners = Partner::where('is_active', true)
            ->where('is_approved', true)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        $reports = PartnerReport::where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->get();

        // =========================
        // إحصائيات عامة
        // =========================
        $stats = [
            'beneficiaries' => 120,
            'projects' => Project::count(),
            'partners' => Partner::where('is_approved', true)->count(),
        ];

        // =========================
        // إحصائيات التبرعات (للعرض الأولي فقط)
        // =========================
        $period = request('period', 'all'); // today | month | year | all

        $donationsQuery = Donation::query()->where('status', 'paid');

        if ($period === 'today') {
            $donationsQuery->whereDate('created_at', Carbon::today());
        } elseif ($period === 'month') {
            $donationsQuery->whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', Carbon::now()->month);
        } elseif ($period === 'year') {
            $donationsQuery->whereYear('created_at', Carbon::now()->year);
        }

        $totalCollected = (float) (clone $donationsQuery)->sum('amount');

        $projectsDonations = (float) (clone $donationsQuery)
            ->whereNotNull('project_id')
            ->sum('amount');

        $donorsCount = (int) (clone $donationsQuery)
            ->selectRaw("
                COUNT(DISTINCT COALESCE(
                    wallet_phone,
                    stripe_payment_intent,
                    stripe_session_id,
                    payment_reference
                )) AS donors
            ")
            ->value('donors');

        $distributed = 0;

        $donationStats = [
            'period' => $period,
            'total_collected' => $totalCollected,
            'projects_donations' => $projectsDonations,
            'distributed' => $distributed,
            'donors_count' => $donorsCount,
        ];

        return view('home.index', compact(
            'projects',
            'partners',
            'reports',
            'stats',
            'donationStats'
        ));
    }

    /**
     * ✅ API صغير للتحديث السلس (AJAX) مثل جود
     * GET /donation-stats?period=today|month|year|all
     */
    public function donationStats(Request $request)
    {
        $period = $request->get('period', 'all');

        $donationsQuery = Donation::query()->where('status', 'paid');

        if ($period === 'today') {
            $donationsQuery->whereDate('created_at', Carbon::today());
        } elseif ($period === 'month') {
            $donationsQuery->whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', Carbon::now()->month);
        } elseif ($period === 'year') {
            $donationsQuery->whereYear('created_at', Carbon::now()->year);
        }

        $totalCollected = (float) (clone $donationsQuery)->sum('amount');

        $projectsDonations = (float) (clone $donationsQuery)
            ->whereNotNull('project_id')
            ->sum('amount');

        $donorsCount = (int) (clone $donationsQuery)
            ->selectRaw("
                COUNT(DISTINCT COALESCE(
                    wallet_phone,
                    stripe_payment_intent,
                    stripe_session_id,
                    payment_reference
                )) AS donors
            ")
            ->value('donors');

        return response()->json([
            'period' => $period,
            'distributed' => 0,
            'total_collected' => $totalCollected,
            'projects_donations' => $projectsDonations,
            'donors_count' => $donorsCount,
        ]);
    }
}