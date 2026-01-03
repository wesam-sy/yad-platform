<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Donation; // غيّر الاسم لو الموديل عندك اسمه مختلف
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartnerDonorController extends Controller
{
    public function index()
    {
        $partner = Auth::user()->partner;

        if (! $partner) {
            abort(403, 'لا يوجد حساب شريك مرتبط بهذا المستخدم.');
        }

        // نفترض أن عندك علاقة projects في موديل Partner
        $projectIds = $partner->projects()->pluck('id');

        // نفترض أن موديل Donation مربوط بـ Project وبـ المتبرع (donor_name أو user)
        $donations = Donation::with('project')
            ->whereIn('project_id', $projectIds)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('partners.donors.index', compact('partner', 'donations'));
    }
}