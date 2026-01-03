<?php

namespace App\Http\Controllers;

use App\Models\BeneficiaryRequest;
use Illuminate\Http\Request;

class BeneficiaryRequestController extends Controller
{
    // عرض نموذج الطلب
    public function create()
    {
        return view('beneficiary.request');
    }

    // حفظ الطلب
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'phone'                 => ['required', 'string', 'max:30'],
            'email'                 => ['nullable', 'email', 'max:255'],
            'national_id'           => ['nullable', 'string', 'max:50'],
            'city'                  => ['nullable', 'string', 'max:100'],
            'address'               => ['nullable', 'string', 'max:255'],
            'family_members_count'  => ['nullable', 'integer', 'min:0'],
            'monthly_income'        => ['nullable', 'numeric', 'min:0'],
            'employment_status'     => ['nullable', 'string', 'max:50'],
            'request_type'          => ['required', 'string', 'max:50'],
            'description'           => ['required', 'string'],
        ]);

        // ✅ احفظ الطلب واحتفظ بالنتيجة
        $req = BeneficiaryRequest::create($data);

        return redirect()
            ->route('beneficiary.request.thankyou')
            ->with('success', 'تم استلام طلبك بنجاح، وسيتم مراجعته من قبل الفريق خلال الفترة القادمة.')
            ->with('thankyou_request_id', $req->id); // ✅ نرسل رقم الطلب للثانكيو
    }

    // صفحة شكراً بعد ارسال الطلب
    public function thankyou()
    {
        $id = session('thankyou_request_id');
        $requestModel = $id ? BeneficiaryRequest::find($id) : null;

        return view('beneficiary.thankyou', compact('requestModel'));
    }

    // فورم التتبع
    public function trackForm()
    {
        return view('beneficiary.track');
    }

    // نتيجة التتبع
    public function trackSearch(Request $request)
    {
        $data = $request->validate([
            'phone'       => ['required', 'string', 'max:30'],
            'request_id'  => ['nullable', 'integer'],
            'national_id' => ['nullable', 'string', 'max:50'],
        ]);

        $query = BeneficiaryRequest::query()
            ->where('phone', $data['phone']);

        if (!empty($data['request_id'])) {
            $query->where('id', $data['request_id']);
        } elseif (!empty($data['national_id'])) {
            $query->where('national_id', $data['national_id']);
        }

        $requestModel = $query->latest()->first();

        if (!$requestModel) {
            return back()
                ->withErrors(['not_found' => 'لم يتم العثور على طلب مطابق للبيانات المدخلة.'])
                ->withInput();
        }

        return view('beneficiary.track_result', compact('requestModel'));
    }
}