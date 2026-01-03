<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Models\Donor;
use App\Models\DonorSuggestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonorSuggestionController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            // نوع الطلب (اختياري) بس يفيدنا بالتمييز
            'type' => ['nullable', 'in:new_project,general'],

            // بيانات مشروع جديد
            'project_name'        => ['nullable', 'string', 'max:150'],
            'category'            => ['nullable', 'string', 'max:80'],
            'target_amount'       => ['nullable', 'numeric', 'min:1'],
            'project_url'         => ['nullable', 'url', 'max:255'],
            'project_description' => ['nullable', 'string', 'min:10', 'max:5000'],

            // تواصل (اختياري)
            'contact_name'  => ['nullable', 'string', 'max:120'],
            'contact_phone' => ['nullable', 'string', 'max:40'],
            'contact_email' => ['nullable', 'email', 'max:150'],

            // اقتراح عام
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'min:10', 'max:5000'],
        ]);

        $donor = Donor::where('user_id', Auth::id())->firstOrFail();

        $type = $data['type'] ?? 'general';

        // لو هذا طلب "مشروع جديد" لازم اسم ووصف
        if ($type === 'new_project') {
            if (empty($data['project_name']) || empty($data['project_description'])) {
                return back()->with('error', 'اكتب اسم المشروع ووصفه على الأقل.')->withInput();
            }

            $subject = 'اقتراح مشروع جديد';

            // نخزن كل التفاصيل داخل message بشكل مرتب
            $message = "اقتراح مشروع غير موجود في المنصة\n";
            $message .= "----------------------------------\n";
            $message .= "اسم المشروع: " . ($data['project_name'] ?? '-') . "\n";
            $message .= "التصنيف: " . ($data['category'] ?? '-') . "\n";
            $message .= "المبلغ المستهدف: " . (isset($data['target_amount']) ? $data['target_amount'] : '-') . "\n";
            $message .= "رابط المشروع: " . ($data['project_url'] ?? '-') . "\n";
            $message .= "\nوصف المشروع:\n" . ($data['project_description'] ?? '-') . "\n\n";
            $message .= "بيانات التواصل:\n";
            $message .= "الاسم: " . ($data['contact_name'] ?? '-') . "\n";
            $message .= "الجوال: " . ($data['contact_phone'] ?? '-') . "\n";
            $message .= "الإيميل: " . ($data['contact_email'] ?? '-') . "\n";
        } else {
            // اقتراح عام (subject/message من الفورم)
            $subject = $data['subject'] ?? 'اقتراح عام';
            $message = $data['message'] ?? null;

            if (!$message) {
                return back()->with('error', 'اكتب رسالة الاقتراح.')->withInput();
            }
        }

        DonorSuggestion::create([
            'donor_id' => $donor->id,
            'subject'  => $subject,
            'message'  => $message,
            'status'   => 'new',
        ]);

        return back()->with('success', 'تم إرسال اقتراحك بنجاح ✅ وسيتم مراجعته من الإدارة.');
    }
}