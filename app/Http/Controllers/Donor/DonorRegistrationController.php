<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Donor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DonorRegistrationController extends Controller
{
    // عرض نموذج التسجيل
    public function create()
    {
        return view('donor.auth.register');
    }

    // استقبال وحفظ بيانات المتبرع
    public function store(Request $request)
    {
        // 1) التحقق من المدخلات
        $validated = $request->validate([
            'name'                  => ['required', 'string', 'max:150'],
            'email'                 => ['required', 'email', 'max:150', 'unique:users,email'],
            'password'              => ['required', 'confirmed', 'min:8'],
            'phone'                 => ['nullable', 'string', 'max:30'],
            'national_id'           => ['nullable', 'string', 'max:50'],
            'address'               => ['nullable', 'string'],
            'preferred_donation_type' => ['nullable', 'string', 'max:50'],
            'is_recurring_donor'    => ['nullable', 'boolean'],
            'notes'                 => ['nullable', 'string'],
        ]);

        // 2) إنشاء المستخدم
        $user = User::create([
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'password'    => Hash::make($validated['password']),
            'phone'       => $validated['phone'] ?? null,
            'national_id' => $validated['national_id'] ?? null,
            'address'     => $validated['address'] ?? null,
            'status'      => 'active',
        ]);

        // 3) إعطاؤه دور donor
        $user->assignRole('donor');

        // 4) إنشاء سجل في جدول donors
        Donor::create([
            'user_id'               => $user->id,
            'preferred_donation_type' => $validated['preferred_donation_type'] ?? null,
            'is_recurring_donor'    => $validated['is_recurring_donor'] ?? false,
            'notes'                 => $validated['notes'] ?? null,
        ]);

        // 5) تسجيل دخوله مباشرة وتوجيهه للوحة المتبرع
        Auth::login($user);

        return redirect()->route('donor.dashboard');
    }
}