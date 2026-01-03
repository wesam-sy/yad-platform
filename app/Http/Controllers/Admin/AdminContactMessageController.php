<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class AdminContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $q = ContactMessage::query()->latest();

        if ($request->filled('status')) {
            $q->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $q->where('type', $request->type);
        }

        if ($request->filled('search')) {
            $s = $request->search;

            $q->where(function ($qq) use ($s) {
                $qq->where('name', 'like', "%{$s}%")
                   ->orWhere('phone', 'like', "%{$s}%")
                   ->orWhere('message', 'like', "%{$s}%")
                   ->orWhere('type', 'like', "%{$s}%");
            });
        }

        $messages = $q->paginate(15)->withQueryString();

        // views: resources/views/admin/contact/index.blade.php
        return view('admin.contact.index', compact('messages'));
    }

    public function show(ContactMessage $contactMessage)
    {
        // اجعلها مقروءة بمجرد فتحها (اختياري)
        if ($contactMessage->status === 'new') {
            $contactMessage->update(['status' => 'read']); // إذا ما تبغى read احذفها
        }

        // views: resources/views/admin/contact/show.blade.php
        return view('admin.contact.show', compact('contactMessage'));
    }

    public function updateStatus(Request $request, ContactMessage $contactMessage)
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,read,replied,archived'],
        ]);

        $contactMessage->update($data);

        return back()->with('success', 'تم تحديث الحالة.');
    }

    /**
     * اختياري لاحقاً:
     * (بدلاً من reply بالإيميل) ممكن تخليه "تم التواصل" فقط
     */
    public function reply(Request $request, ContactMessage $contactMessage)
    {
        $request->validate([
            'subject' => ['nullable', 'string', 'max:190'], // خليها اختيارية
            'body'    => ['nullable', 'string', 'min:2'],  // خليها اختيارية
        ]);

        // حالياً: مجرد تسجيل أن الأدمن تواصل/رد
        $contactMessage->update(['status' => 'replied']);

        return back()->with('success', 'تم تسجيل أنه تم التواصل مع المرسل.');
    }
}