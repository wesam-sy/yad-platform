<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnerReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AdminPartnerReportController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status');

        $query = PartnerReport::with('partner', 'project')
            ->orderBy('created_at', 'desc');

        if ($status) {
            $query->where('status', $status);
        }

        $reports = $query->paginate(20);

        return view('admin.partner_reports.index', compact('reports', 'status'));
    }

    public function show(PartnerReport $report)
    {
        $report->load('partner', 'project', 'reviewer');

        return view('admin.partner_reports.show', compact('report'));
    }

    public function approve(Request $request, PartnerReport $report)
    {
        $data = $request->validate([
            'admin_notes' => 'required|string|max:2000',
        ]);

        if ($report->status === 'approved') {
            return back()->with('error', 'هذا التقرير موافَق عليه بالفعل.');
        }

        $report->update([
            'status' => 'approved',
            'admin_notes' => $data['admin_notes'],
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'تمت الموافقة على التقرير.');
    }

    public function reject(Request $request, PartnerReport $report)
    {
        $data = $request->validate([
            'admin_notes' => 'required|string|max:2000',
        ]);

        if ($report->status === 'rejected') {
            return back()->with('error', 'هذا التقرير مرفوض بالفعل.');
        }

        $report->update([
            'status' => 'rejected',
            'admin_notes' => $data['admin_notes'],
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'تم رفض التقرير.');
    }
}