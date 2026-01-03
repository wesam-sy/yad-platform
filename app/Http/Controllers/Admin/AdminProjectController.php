<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\Project;
use App\Models\ProjectType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('projectType', 'beneficiary')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        $beneficiaries = Beneficiary::with('user')
            ->orderByDesc('id')
            ->get();

        $projectTypes = ProjectType::orderBy('name')->get();

        return view('admin.projects.create', compact('beneficiaries', 'projectTypes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'beneficiary_id'  => ['required', 'exists:beneficiaries,id'],
            'project_type_id' => ['nullable', 'exists:project_types,id'],
            'name'            => ['required', 'string', 'max:200'],
            'description'     => ['nullable', 'string'],

            // ✅ التصنيف
            'category'        => ['nullable', 'string', 'max:100'],

            'location'        => ['nullable', 'string', 'max:255'],
            'total_budget'    => ['nullable', 'numeric', 'min:0'],
            'status'          => ['required', 'in:planned,in_progress,completed,failed,on_hold'],
            'start_date'      => ['nullable', 'date'],
            'end_date'        => ['nullable', 'date', 'after_or_equal:start_date'],

            // ✅ صور متعددة
            'main_image'      => ['nullable', 'array'],
            'main_image.*'    => ['image', 'max:2048'],
        ]);

        // ✅ رفع أكثر من صورة وتخزينها كـ array (JSON في DB)
        if ($request->hasFile('main_image')) {
            $paths = [];
            foreach ($request->file('main_image') as $file) {
                $paths[] = $file->store('projects', 'public');
            }
            $data['main_image'] = $paths;
        }

        Project::create($data);

        return redirect()->route('admin.projects.index')
            ->with('success', 'تم إنشاء المشروع بنجاح.');
    }

    public function edit(Project $project)
    {
        $beneficiaries = Beneficiary::with('user')->orderByDesc('id')->get();
        $projectTypes  = ProjectType::orderBy('name')->get();

        return view('admin.projects.edit', compact('project', 'beneficiaries', 'projectTypes'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $request->validate([
            'beneficiary_id'  => ['required', 'exists:beneficiaries,id'],
            'project_type_id' => ['nullable', 'exists:project_types,id'],
            'name'            => ['required', 'string', 'max:200'],
            'description'     => ['nullable', 'string'],

            // ✅ التصنيف
            'category'        => ['nullable', 'string', 'max:100'],

            'location'        => ['nullable', 'string', 'max:255'],
            'total_budget'    => ['nullable', 'numeric', 'min:0'],
            'status'          => ['required', 'in:planned,in_progress,completed,failed,on_hold'],
            'start_date'      => ['nullable', 'date'],
            'end_date'        => ['nullable', 'date', 'after_or_equal:start_date'],

            // ✅ صور متعددة
            'main_image'      => ['nullable', 'array'],
            'main_image.*'    => ['image', 'max:2048'],

            // ✅ حذف صور مختارة (من edit.blade.php)
            'remove_images'   => ['nullable', 'array'],
            'remove_images.*' => ['string'],
        ]);

        // الصور الحالية
        $existing = is_array($project->main_image) ? $project->main_image : [];

        // ✅ 1) حذف صور محددة
        $remove = $request->input('remove_images', []);
        if (is_array($remove) && count($remove)) {
            // احذف من التخزين
            foreach ($remove as $path) {
                if (in_array($path, $existing, true)) {
                    Storage::disk('public')->delete($path);
                }
            }

            // احذف من القائمة
            $existing = array_values(array_diff($existing, $remove));
            $data['main_image'] = $existing;
        }

        // ✅ 2) إذا رفع صور جديدة: ندمجها مع الصور القديمة بدل الاستبدال
        if ($request->hasFile('main_image')) {
            $paths = [];
            foreach ($request->file('main_image') as $file) {
                $paths[] = $file->store('projects', 'public');
            }

            $data['main_image'] = array_values(array_merge($existing, $paths));
        }

        $project->update($data);

        return redirect()->route('admin.projects.index')
            ->with('success', 'تم تحديث المشروع بنجاح.');
    }

    public function destroy(Project $project)
    {
        // احذف الصور من التخزين قبل حذف المشروع
        $imgs = is_array($project->main_image) ? $project->main_image : [];
        foreach ($imgs as $path) {
            Storage::disk('public')->delete($path);
        }

        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'تم حذف المشروع بنجاح.');
    }
}