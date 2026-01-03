<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * حفظ رسالة نموذج التواصل
     */
    public function store(Request $request)
    {
        // التحقق من البيانات
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:150'],
            'phone'       => ['required', 'string', 'min:7', 'max:20'],
            'email'       => ['nullable', 'email', 'max:190'],  // اختياري
            'type'        => ['required', 'string', 'max:50'],
            'message'     => ['required', 'string', 'min:10', 'max:5000'],
            'agree_terms' => ['accepted'], // ⭐ لازم يوافق
        ]);

        // حفظ الرسالة في قاعدة البيانات
        ContactMessage::create([
            'name'    => $validated['name'],
            'phone'   => $validated['phone'],
            'email'   => $validated['email'] ?? null,
            'type'    => $validated['type'],
            'message' => $validated['message'],
            'status'  => 'new',
        ]);

        // الرجوع برسالة نجاح
        return back()->with('success', 'تم استلام رسالتك بنجاح، سنتواصل معك قريباً.');
    }
}