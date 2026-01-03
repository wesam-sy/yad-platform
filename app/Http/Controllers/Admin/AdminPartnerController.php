<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminPartnerController extends Controller
{
    /**
     * قائمة الشركاء مع فلتر حسب الحالة
     */
    public function index(Request $request)
    {
        $status = $request->get('status');

        $query = Partner::orderBy('created_at', 'desc');

        if ($status === 'pending') {
            $query->where('is_approved', false);
        } elseif ($status === 'approved') {
            $query->where('is_approved', true)->where('is_active', true);
        } elseif ($status === 'blocked') {
            $query->where('is_approved', true)->where('is_active', false);
        }

        $partners = $query->paginate(20);

        return view('admin.partners.index', compact('partners', 'status'));
    }

    public function create()
    {
        return view('admin.partners.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'type'        => 'required|string|max:50',
            'website'     => 'nullable|string|max:255',
            'phone'       => 'nullable|string|max:50',
            'email'       => 'nullable|email|max:255',
            'whatsapp'    => 'nullable|string|max:50',
            'address'     => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logo'        => 'nullable|image|max:2048',
            'is_active'   => 'nullable|boolean',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('partners', 'public');
        }

        $data['is_active']   = $request->boolean('is_active', true);
        $data['is_approved'] = $request->boolean('is_approved', true);

        Partner::create($data);

        return redirect()->route('admin.partners.index')
            ->with('success', 'تم إضافة الشريك بنجاح.');
    }

    public function edit(Partner $partner)
    {
        return view('admin.partners.edit', compact('partner'));
    }

    public function update(Request $request, Partner $partner)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'type'        => 'required|string|max:50',
            'website'     => 'nullable|string|max:255',
            'phone'       => 'nullable|string|max:50',
            'email'       => 'nullable|email|max:255',
            'whatsapp'    => 'nullable|string|max:50',
            'address'     => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logo'        => 'nullable|image|max:2048',
            'is_active'   => 'nullable|boolean',
            'admin_notes' => 'nullable|string',
        ]);

        if ($request->hasFile('logo')) {
            if ($partner->logo) {
                Storage::disk('public')->delete($partner->logo);
            }
            $data['logo'] = $request->file('logo')->store('partners', 'public');
        }

        $data['is_active'] = $request->boolean('is_active', true);

        $partner->update($data);

        return redirect()->route('admin.partners.index')
            ->with('success', 'تم تحديث بيانات الشريك.');
    }

    public function destroy(Partner $partner)
    {
        if ($partner->logo) {
            Storage::disk('public')->delete($partner->logo);
        }

        $partner->delete();

        return redirect()->route('admin.partners.index')
            ->with('success', 'تم حذف الشريك.');
    }

    /**
     * موافقة على الشريك
     */
    public function approve(Request $request, Partner $partner)
    {
        $partner->update([
            'is_approved' => true,
            'is_active'   => true,
            'admin_notes' => $request->input('admin_notes'),
        ]);

        return back()->with('success', 'تمت الموافقة على الشريك، ويمكنه الآن استخدام لوحة الشريك.');
    }

    /**
     * رفض / حظر الشريك
     */
    public function reject(Request $request, Partner $partner)
    {
        $partner->update([
            'is_approved' => false,
            'is_active'   => false,
            'admin_notes' => $request->input('admin_notes') ?: 'تم رفض طلب الشراكة.',
        ]);

        return back()->with('success', 'تم رفض / إيقاف هذا الشريك.');
    }
}