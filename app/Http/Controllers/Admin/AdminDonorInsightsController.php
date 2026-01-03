<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DonorSuggestion;
use App\Models\DonorFeedback;
use App\Models\ProjectReview;
use Illuminate\Http\Request;

class AdminDonorInsightsController extends Controller
{
    public function index(Request $request)
{
    $status = $request->get('status'); // ✅ لازم هذا

    $suggestionsQuery = DonorSuggestion::query()
        ->with(['donor.user'])
        ->latest();

    if ($status && in_array($status, ['new','reviewing','done'])) {
        $suggestionsQuery->where('status', $status);
    }

    $suggestions = $suggestionsQuery->paginate(10)->withQueryString();

    // باقي الأكواد...
    $feedback = DonorFeedback::query()
        ->with(['user','project','donation'])
        ->latest()
        ->paginate(10, ['*'], 'feedback_page')
        ->withQueryString();

    $projectReviews = ProjectReview::query()
        ->with(['donor.user','project'])
        ->latest()
        ->paginate(10, ['*'], 'reviews_page')
        ->withQueryString();

    $stats = [
        'suggestions_total' => DonorSuggestion::count(),
        'suggestions_new'   => DonorSuggestion::where('status','new')->count(),
        'feedback_total'    => DonorFeedback::count(),
        'reviews_total'     => ProjectReview::count(),
    ];

    return view('admin.donor_insights.index', compact(
        'suggestions',
        'feedback',
        'projectReviews',
        'stats',
        'status' // ✅ لازم
    ));
}

    public function updateSuggestionStatus(Request $request, DonorSuggestion $suggestion)
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,reviewing,done'],
        ]);

        $suggestion->update(['status' => $data['status']]);

        return back()->with('success', 'تم تحديث حالة الاقتراح ✅');
    }
}