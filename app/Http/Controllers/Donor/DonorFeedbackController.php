<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Models\DonorFeedback;
use Illuminate\Http\Request;

class DonorFeedbackController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'rating'     => ['nullable', 'integer', 'min:1', 'max:5'],
            'message'    => ['nullable', 'string', 'max:2000'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'donation_id'=> ['nullable', 'exists:donations,id'],
        ]);

        DonorFeedback::create([
            'user_id'    => auth()->id(),
            'rating'     => $data['rating'] ?? null,
            'message'    => $data['message'] ?? null,
            'project_id' => $data['project_id'] ?? null,
            'donation_id'=> $data['donation_id'] ?? null,
        ]);

        return back()->with('success', 'تم إرسال تقييمك/اقتراحك بنجاح ✅');
    }
}