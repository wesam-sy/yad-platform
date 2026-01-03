<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectType;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * عرض قائمة المشاريع مع الفلاتر (للزوار والمتبرعين).
     */
    public function index(Request $request)
    {
        $projectTypes = ProjectType::orderBy('name')->get();

        $query = Project::query()
            ->with(['projectType', 'beneficiary'])
            ->withSum([
                'donations as collected_amount' => function ($q) {
                    $q->where('status', 'paid'); // نجمع المدفوع فقط
                }
            ], 'amount');

        // 1) البحث النصي q
        if ($search = $request->get('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhere('location', 'LIKE', "%{$search}%");
            });
        }

        // 2) نوع المشروع project_type
        if ($typeId = $request->get('project_type')) {
            $query->where('project_type_id', $typeId);
        }

        // ✅ (جديد) 2.5) تصنيف المشروع category (مشروع صغير/متوسط/كبير...)
        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }

        // 3) حالة المشروع status
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        } else {
            $query->whereIn('status', ['planned', 'in_progress']);
        }

        // 4) نوع الطلب requested_type (من cases)
        if ($requestedType = $request->get('requested_type')) {
            $query->whereHas('caseModel', function ($q) use ($requestedType) {
                $q->where('requested_type', $requestedType);
            });
        }

        // 5) درجة الاستعجال urgency (من case_evaluations)
        if ($urgency = $request->get('urgency')) {
            $query->whereHas('caseModel.evaluations', function ($q) use ($urgency) {
                $q->where('urgency_level', $urgency);
            });
        }

        // 6) الموقع
        if ($location = $request->get('location')) {
            $query->where('location', 'LIKE', "%{$location}%");
        }

        // 7) الميزانية min / max
        $minBudget = $request->get('min_budget');
        $maxBudget = $request->get('max_budget');

        if ($minBudget !== null && $minBudget !== '') {
            $query->where('total_budget', '>=', (float) $minBudget);
        }

        if ($maxBudget !== null && $maxBudget !== '') {
            $query->where('total_budget', '<=', (float) $maxBudget);
        }

        // 8) الترتيب
        switch ($request->get('sort')) {
            case 'most_needed':
                $query->orderByRaw('COALESCE(total_budget, 0) - COALESCE(collected_amount, 0) DESC');
                break;

            case 'most_funded':
                $query->orderBy('collected_amount', 'DESC');
                break;

            default:
                $query->latest();
                break;
        }

        $projects = $query->paginate(12)->withQueryString();

        return view('projects.index', [
            'projects'     => $projects,
            'projectTypes' => $projectTypes,
            'filters'      => $request->only([
                'q', 'project_type', 'category', 'status', 'requested_type', 'urgency',
                'location', 'min_budget', 'max_budget', 'sort',
            ]),
        ]);
    }

    /**
     * عرض تفاصيل مشروع واحد.
     */
    public function show(Project $project)
    {
        $project->load(['projectType', 'beneficiary']);

        // الهدف
        $target = (float) ($project->total_budget ?? 0);

        // اجمع المدفوع فقط (بدون تحميل كل donations)
        $collected = (float) $project->donations()
            ->where('status', 'paid')
            ->sum('amount');

        // نسبة بكسور (مثلاً 0.01%)
        $percent = 0.0;
        if ($target > 0) {
            $percent = ($collected / $target) * 100;
            $percent = min(100, round($percent, 2)); // منزلتين
        }

        // عرض الشريط: إذا النسبة >0 وأقل من 1، خله يظهر 1% بصرياً
        $progressWidth = 0.0;
        if ($percent > 0 && $percent < 1) {
            $progressWidth = 1.0;
        } else {
            $progressWidth = $percent;
        }

        // ✅ صور المشروع كـ array (لو تحتاجها بالعرض)
        $images = is_array($project->main_image) ? $project->main_image : [];

        return view('projects.show', [
            'project'       => $project,
            'target'        => $target,
            'collected'     => $collected,
            'percent'       => $percent,
            'progressWidth' => $progressWidth,
            'images'        => $images,
        ]);
    }
}