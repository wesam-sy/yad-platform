<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use App\Models\Donor;
use App\Models\Project;
use App\Models\ProjectReview;
use App\Models\DonorSuggestion;
use Illuminate\Support\Facades\Auth;

class DonorDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ملف المتبرع
        $donorProfile = Donor::where('user_id', $user->id)->first();
        if (!$donorProfile) {
            return redirect()
                ->route('donor.register')
                ->with('error', 'لا يوجد ملف متبرع مرتبط بحسابك. الرجاء إكمال تسجيل المتبرع.');
        }

        // تبرعات المتبرع (آخر 10) + علاقات
        $donations = Donation::query()
            ->with(['project', 'donationType'])
            ->where('donor_id', $donorProfile->id)
            ->latest()
            ->paginate(10);

        // آخر تبرع مدفوع (حتى تستخدمه في الواجهة)
        $lastPaidDonation = Donation::query()
            ->with('project')
            ->where('donor_id', $donorProfile->id)
            ->where('status', 'paid')
            ->orderByDesc('paid_at')
            ->orderByDesc('id')
            ->first();

        // إحصائيات بعملية واحدة (أداء أفضل)
        $statsRow = Donation::query()
            ->selectRaw("
                COUNT(*) as total_count,
                COALESCE(SUM(amount),0) as total_amount,

                COALESCE(SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END),0) as paid_amount,
                COALESCE(SUM(CASE WHEN status = 'paid' THEN 1 ELSE 0 END),0) as paid_count,

                COALESCE(SUM(CASE WHEN status IN ('pending_payment','pending') THEN amount ELSE 0 END),0) as pending_amount,
                COALESCE(SUM(CASE WHEN status IN ('pending_payment','pending') THEN 1 ELSE 0 END),0) as pending_count
            ")
            ->where('donor_id', $donorProfile->id)
            ->first();

        $stats = [
            'total_amount'   => (float) ($statsRow->total_amount ?? 0),
            'paid_amount'    => (float) ($statsRow->paid_amount ?? 0),
            'pending_amount' => (float) ($statsRow->pending_amount ?? 0),

            'total_count'    => (int) ($statsRow->total_count ?? 0),
            'paid_count'     => (int) ($statsRow->paid_count ?? 0),
            'pending_count'  => (int) ($statsRow->pending_count ?? 0),
        ];

        /**
         * المشاريع التي دعمها المتبرع (مدفوع)
         * + متوسط التقييمات وعددها من project_reviews
         */
        $supportedProjects = Project::query()
            ->whereHas('donations', function ($q) use ($donorProfile) {
                $q->where('donor_id', $donorProfile->id)->where('status', 'paid');
            })
            ->withAvg('reviews as avg_rating', 'rating')
            ->withCount('reviews')
            ->latest()
            ->limit(6)
            ->get();

        /**
         * اقتراح مشاريع (مثال بسيط)
         * - أحدث مشاريع in_progress
         * - نستبعد المشاريع اللي المتبرع دعمها مسبقًا (اختياري ومفيد)
         */
        $supportedProjectIds = Donation::query()
            ->where('donor_id', $donorProfile->id)
            ->whereNotNull('project_id')
            ->pluck('project_id')
            ->unique()
            ->toArray();

        $recommendedProjects = Project::query()
            ->where('status', 'in_progress')
            ->when(count($supportedProjectIds) > 0, function ($q) use ($supportedProjectIds) {
                $q->whereNotIn('id', $supportedProjectIds);
            })
            ->withAvg('reviews as avg_rating', 'rating')
            ->withCount('reviews')
            ->latest()
            ->limit(6)
            ->get();

        // آخر اقتراحات المتبرع (إذا جدولك موجود وموديلك موجود)
        $suggestions = DonorSuggestion::query()
            ->where('donor_id', $donorProfile->id)
            ->latest()
            ->limit(5)
            ->get();

        // آخر تقييمات المتبرع
        $myReviews = ProjectReview::query()
            ->with('project')
            ->where('donor_id', $donorProfile->id)
            ->latest()
            ->limit(5)
            ->get();

        return view('donor.dashboard', compact(
            'user',
            'donorProfile',
            'donations',
            'stats',
            'lastPaidDonation',
            'supportedProjects',
            'recommendedProjects',
            'suggestions',
            'myReviews'
        ));
    }
}