<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PartnerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $partner = $user->partner; // علاقة hasOne في User

        if (! $partner) {
            abort(403, 'لا يوجد حساب شريك مرتبط بهذا المستخدم.');
        }

        // ⬅️ لو ما زال الطلب تحت المراجعة
        if (! $partner->is_approved) {
            return view('partners.pending', compact('partner'));
        }

        $reportsCount   = $partner->reports()->count();
        $pendingCount   = $partner->reports()->where('status', 'pending')->count();
        $approvedCount  = $partner->reports()->where('status', 'approved')->count();

        return view('partners.dashboard', compact(
            'partner',
            'reportsCount',
            'pendingCount',
            'approvedCount'
        ));
    }
}