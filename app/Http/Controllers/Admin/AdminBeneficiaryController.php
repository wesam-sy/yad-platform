<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use Illuminate\Http\Request;

class AdminBeneficiaryController extends Controller
{
    // قائمة المستفيدين
    public function index(Request $request)
    {
        // في المستقبل ممكن نضيف فلترة حسب المدينة، الحالة الوظيفية، إلخ
        $beneficiaries = Beneficiary::with('user')
            ->latest('id')
            ->paginate(15);

        return view('admin.beneficiaries.index', compact('beneficiaries'));
    }

    // عرض مستفيد واحد
    public function show(Beneficiary $beneficiary)
    {
        $beneficiary->load('user'); // نجيب بيانات المستخدم المرتبط (لو فيه)

        return view('admin.beneficiaries.show', compact('beneficiary'));
    }
}