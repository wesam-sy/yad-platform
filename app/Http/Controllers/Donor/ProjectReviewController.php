<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Models\Donor;
use App\Models\ProjectReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'project_id' => ['required','integer','exists:projects,id'],
            'rating'     => ['required','integer','min:1','max:5'],
            'comment'    => ['nullable','string','max:500'],
        ]);

        $donor = Donor::where('user_id', Auth::id())->firstOrFail();

        // upsert: تقييم واحد لكل مشروع لكل متبرع
        ProjectReview::updateOrCreate(
            ['donor_id' => $donor->id, 'project_id' => $request->project_id],
            ['rating' => $request->rating, 'comment' => $request->comment]
        );

        return back()->with('success', 'تم حفظ تقييمك ✅');
    }
}