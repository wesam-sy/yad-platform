<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PartnerAuthController extends Controller
{
    /**
     * عرض فورم تسجيل شريك جديد
     */
    public function showRegisterForm()
    {
        return view('partners.auth.register');
    }

    /**
     * حفظ بيانات الشريك وإنشاء User + Partner
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            // بيانات المستخدم (الحساب)
            'contact_person' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',

            // بيانات الشريك
            'company_name' => 'required|string|max:255',
            'type' => 'required|string|max:50', // training, projects, equipment, media, payment, ...
            'phone' => 'nullable|string|max:50',
            'whatsapp' => 'nullable|string|max:50',
            'website' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|max:2048', // 👈 هذا الجديد

        ]);

        // 1) إنشاء User
        $user = User::create([
            'name' => $data['contact_person'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // إضافة دور partner
        if (method_exists($user, 'assignRole')) {
            $user->assignRole('partner');
        }

        // 2) إنشاء Partner مرتبط بهذا الـ User
        $partner = Partner::create([
            'user_id' => $user->id,
            'name' => $data['company_name'],
            'type' => $data['type'],
            'phone' => $data['phone'] ?? null,
            'whatsapp' => $data['whatsapp'] ?? null,
            'website' => $data['website'] ?? null,
            'email' => $data['email'],
            'contact_person' => $data['contact_person'],
            'address' => $data['address'] ?? null,
            'description' => $data['description'] ?? null,
            'is_active' => true,
            'is_approved' => false, // 👈 مهم: حساب الشريك قيد المراجعة
        ]);

        // 3) تسجيل دخوله مباشرة (اختياري)
        Auth::login($user);

        // 4) توجيهه للوحة الشريك مع رسالة
        return redirect()
            ->route('partners.dashboard')
            ->with('success', 'تم إنشاء حساب الشريك بنجاح. حسابك الآن قيد المراجعة من الإدارة.');
    }
}