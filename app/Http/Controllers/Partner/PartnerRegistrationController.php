<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Partner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class PartnerRegistrationController extends Controller
{
    /**
     * عرض صفحة التسجيل
     */
    public function create()
    {
        return view('partners.auth.register');
    }

    /**
     * تنفيذ عملية التسجيل
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'company_name'    => 'required|string|max:255',
            'type'            => 'required|string|max:50',   // نوع الشريك
            'website'         => 'nullable|string|max:255',
            'phone'           => 'nullable|string|max:50',
            'whatsapp'        => 'nullable|string|max:50',
            'address'         => 'nullable|string|max:255',
            'description'     => 'nullable|string',
            'contact_person'  => 'required|string|max:255',
            'email'           => 'required|email|unique:users,email',
            'password'        => 'required|string|confirmed|min:6',
            'logo'            => 'nullable|image|max:2048',
        ]);

        // 1️⃣ إنشاء المستخدم (مسؤول الحساب)
        $user = User::create([
            'name'     => $data['contact_person'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'status'   => 'active',
        ]);

        // يعطيه دور شريك عمل
        $user->assignRole('partner');

        // 2️⃣ رفع الشعار (لو موجود)
        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('partners', 'public');
        }

        // 3️⃣ إنشاء سجل الشريك وربطه بالمستخدم
        $partner = Partner::create([
            'user_id'        => $user->id,
            'name'           => $data['company_name'],
            'logo'           => $logoPath,
            'type'           => $data['type'],
            'website'        => $data['website'] ?? null,
            'phone'          => $data['phone'] ?? null,
            'email'          => $data['email'],
            'whatsapp'       => $data['whatsapp'] ?? null,
            'address'        => $data['address'] ?? null,
            'description'    => $data['description'] ?? null,
            'contact_person' => $data['contact_person'],
            'is_active'      => true,
            'is_approved'    => false, // ⬅️ لسه قيد المراجعة
        ]);

        // 4️⃣ نسجل دخوله مباشرة
        Auth::login($user);

        // 5️⃣ نرسله لصفحة شكر / تنبيه
        return redirect()->route('partners.register.thankyou');
    }

    /**
     * صفحة شكر بعد إرسال الطلب
     */
    public function thankyou()
    {
        return view('partners.register_thankyou');
    }
}