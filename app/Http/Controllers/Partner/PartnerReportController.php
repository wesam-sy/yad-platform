<?php
namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\PartnerReport;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class PartnerReportController extends Controller
{
    public function index(Request $request)
    {
        $partner = Auth::user()->partner;

        if (!$partner) {
            abort(403, 'لا يوجد حساب شريك مرتبط بهذا المستخدم.');
        }

        $status = $request->get('status');

        $query = $partner->reports()
            ->with('project')
            ->orderBy('created_at', 'desc');

        if ($status) {
            $query->where('status', $status);
        }

        $reports = $query->paginate(15);

        return view('partners.reports.index', compact('partner', 'reports', 'status'));
    }

    public function create()
    {
        $partner = Auth::user()->partner;

        if (!$partner) {
            abort(403);
        }

        // المشاريع الممكن ربط التقرير بها (اختياري)
        $projects = Project::orderBy('name')->get();

        return view('partners.reports.create', compact('partner', 'projects'));
    }

    public function store(Request $request)
    {
        $partner = Auth::user()->partner;

        if (!$partner) {
            abort(403);
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            // ✅ خلّينا الملخص مطلوب
            'summary' => 'required|string|min:20',
            'project_id' => 'nullable|exists:projects,id',
        ]);

        $data['partner_id'] = $partner->id;
        $data['status'] = 'pending';

        PartnerReport::create($data);

        return redirect()
            ->route('partners.reports.index')
            ->with('success', 'تم إرسال التقرير للإدارة للمراجعة.');
    }
    public function show(PartnerReport $report)
    {
        $partner = Auth::user()->partner;

        if (!$partner || $report->partner_id !== $partner->id) {
            abort(403, 'لا يمكنك عرض تقرير لا يخص شركتك.');
        }

        // لو حاب تظهر اسم المشروع، التقرير محمّل معه الـ project من الـ relation
        $report->load('project');

        return view('partners.reports.show', compact('partner', 'report'));
    }
}
