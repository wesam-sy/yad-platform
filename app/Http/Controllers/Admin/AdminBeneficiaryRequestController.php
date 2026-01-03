<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;    
use App\Models\BeneficiaryRequest;
use App\Models\Beneficiary;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

// ✅ إشعارات القبول والرفض
use App\Notifications\BeneficiaryRequestApproved;
use App\Notifications\BeneficiaryRequestRejected;

class AdminBeneficiaryRequestController extends Controller
{
    /**
     * قائمة الطلبات
     */
    public function index(Request $request)
    {
        $status = $request->get('status');

        $query = BeneficiaryRequest::query()->orderBy('created_at', 'desc');

        if ($status) {
            $query->where('status', $status);
        }

        $requests = $query->paginate(15);

        return view('admin.beneficiary_requests.index', compact('requests', 'status'));
    }

    /**
     * عرض تفاصيل طلب معيّن
     */
    public function show(BeneficiaryRequest $beneficiaryRequest)
    {
        return view('admin.beneficiary_requests.show', [
            'requestModel' => $beneficiaryRequest,
        ]);
    }

    /**
     * ✅ تحويل الطلب إلى "تحت المراجعة"
     */
    public function review(BeneficiaryRequest $beneficiaryRequest)
    {
        if (in_array($beneficiaryRequest->status, ['approved', 'rejected'])) {
            return back()->with('error', 'لا يمكن تعديل الحالة بعد القبول/الرفض.');
        }

        $beneficiaryRequest->update([
            'status'     => 'under_review',
            'handled_by' => auth()->id(),
            'handled_at' => now(),
        ]);

        return back()->with('success', 'تم تحويل الطلب إلى "تحت المراجعة".');
    }

    /**
     * موافقة على الطلب وتحويله لمستفيد رسمي + إرسال إشعار
     */
    public function approve(Request $request, BeneficiaryRequest $beneficiaryRequest)
    {
        if (in_array($beneficiaryRequest->status, ['approved', 'rejected'])) {
            return back()->with('error', 'تم التعامل مع هذا الطلب مسبقاً.');
        }

        $request->validate([
            'admin_notes' => ['nullable', 'string'],
        ]);

        DB::beginTransaction();

        try {
            // تجهيز الإيميل (في حال مش موجود)
            $email = $beneficiaryRequest->email ?: ('request' . $beneficiaryRequest->id . '@no-email.local');

            // التأكد من عدم تكرار الإيميل
            if (User::where('email', $email)->exists()) {
                $email = 'request' . $beneficiaryRequest->id . '+' . time() . '@no-email.local';
            }

            // إنشاء user
            $user = User::create([
                'name'        => $beneficiaryRequest->name,
                'email'       => $email,
                'phone'       => $beneficiaryRequest->phone,
                'national_id' => $beneficiaryRequest->national_id,
                'address'     => $beneficiaryRequest->address,
                'status'      => 'active',
                'password'    => Hash::make('password123'),
            ]);

            // إعطاء الدور beneficiary إن وجد Spatie
            if (method_exists($user, 'assignRole')) {
                $user->assignRole('beneficiary');
            }

            // إنشاء سجل المستفيد الرسمي
            Beneficiary::create([
                'user_id'              => $user->id,
                'family_members_count' => $beneficiaryRequest->family_members_count,
                'monthly_income'       => $beneficiaryRequest->monthly_income,
                'employment_status'    => $beneficiaryRequest->employment_status,
                'priority_score'       => null,
                'created_by'           => auth()->id(),
            ]);

            // تحديث حالة الطلب
            $beneficiaryRequest->update([
                'status'      => 'approved',
                'admin_notes' => $request->input('admin_notes'),
                'handled_by'  => auth()->id(),
                'handled_at'  => Carbon::now(),
            ]);

            DB::commit();

            // ✅ إرسال إشعار للمستفيد (Email/SMS) بدون ما يخرب لو فشل
            try {
                $beneficiaryRequest->notify(new BeneficiaryRequestApproved($beneficiaryRequest));
            } catch (\Throwable $e) {
                // ignore
            }

            return redirect()
                ->route('admin.beneficiary_requests.index')
                ->with('success', 'تمت الموافقة على الطلب وتحويله إلى مستفيد رسمي + إرسال إشعار للمستفيد.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'حدث خطأ أثناء معالجة الطلب: ' . $e->getMessage());
        }
    }

    /**
     * رفض الطلب + إرسال إشعار
     */
    public function reject(Request $request, BeneficiaryRequest $beneficiaryRequest)
    {
        if (in_array($beneficiaryRequest->status, ['approved', 'rejected'])) {
            return back()->with('error', 'تم التعامل مع هذا الطلب مسبقاً.');
        }

        $request->validate([
            'admin_notes' => ['nullable', 'string'],
        ]);

        $beneficiaryRequest->update([
            'status'      => 'rejected',
            'admin_notes' => $request->input('admin_notes'),
            'handled_by'  => auth()->id(),
            'handled_at'  => now(),
        ]);

        // ✅ إرسال إشعار رفض
        try {
            $beneficiaryRequest->notify(new BeneficiaryRequestRejected($beneficiaryRequest));
        } catch (\Throwable $e) {
            // ignore
        }

        return redirect()
            ->route('admin.beneficiary_requests.index')
            ->with('success', 'تم رفض الطلب بنجاح + إرسال إشعار للمستفيد.');
    }
}