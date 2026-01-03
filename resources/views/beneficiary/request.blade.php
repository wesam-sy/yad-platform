@extends('layouts.public')

@section('title', 'طلب دعم - يد تعطي ويد تبني')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/beneficiary-request.css') }}">
@endpush

@section('content')

<section class="auth-page beneficiary-request-page">

    {{-- دوائر الخلفية --}}
    <div class="auth-bg-circle circle-1"></div>
    <div class="auth-bg-circle circle-2"></div>
    <div class="auth-bg-circle circle-3"></div>

    <div class="auth-card">
        <div class="auth-header">
            <h1>نموذج طلب دعم</h1>
            <p>
                يرجى تعبئة البيانات التالية بدقة، وسيقوم الفريق بمراجعة طلبك والتواصل معك
                في حال الحاجة لمزيد من المعلومات.
            </p>
        </div>

        @if ($errors->any())
            <div class="form-alert form-alert-danger">
                <strong>يرجى تصحيح الأخطاء التالية:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('beneficiary.request.store') }}" method="POST" class="settings-form">
            @csrf

            <div class="form-group">
                <label>الاسم الكامل *</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label>رقم الهاتف *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required>
            </div>

            <div class="form-group">
                <label>البريد الإلكتروني (اختياري)</label>
                <input type="email" name="email" value="{{ old('email') }}">
            </div>

            <div class="form-group">
                <label>الرقم الوطني / الهوية (اختياري)</label>
                <input type="text" name="national_id" value="{{ old('national_id') }}">
            </div>

            <div class="form-group">
                <label>المدينة</label>
                <input type="text" name="city" value="{{ old('city') }}">
            </div>

            <div class="form-group">
                <label>العنوان التفصيلي</label>
                <textarea name="address" rows="2">{{ old('address') }}</textarea>
            </div>

            <hr class="form-divider">

            <div class="form-group">
                <label>عدد أفراد الأسرة</label>
                <input type="number" name="family_members_count" value="{{ old('family_members_count') }}">
            </div>

            <div class="form-group">
                <label>الدخل الشهري التقريبي</label>
                <input type="number" step="0.01" name="monthly_income" value="{{ old('monthly_income') }}">
            </div>

            <div class="form-group">
                <label>الوضع الوظيفي</label>
                <input type="text" name="employment_status" value="{{ old('employment_status') }}" placeholder="عاطل، يعمل جزئياً، موظف، ...">
            </div>

            <div class="form-group">
                <label>نوع الطلب *</label>
                <select name="request_type" required>
                    <option value="">-- اختر نوع الطلب --</option>
                    <option value="project"  @selected(old('request_type') === 'project')>دعم مشروع صغير</option>
                    <option value="money"    @selected(old('request_type') === 'money')>دعم مالي طارئ</option>
                    <option value="tools"    @selected(old('request_type') === 'tools')>توفير أدوات / معدات</option>
                    <option value="training" @selected(old('request_type') === 'training')>دورة تدريبية</option>
                    <option value="other"    @selected(old('request_type') === 'other')>أخرى</option>
                </select>
            </div>

            <div class="form-group">
                <label>وصف الحالة والاحتياج *</label>
                <textarea name="description" rows="4" required>{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="btn primary auth-btn-main">
                إرسال الطلب
            </button>
        </form>

        <div class="auth-footer-links">
            <span>هل أنت متبرع؟</span>
            <a href="{{ route('auth.choice') }}">يمكنك الدخول من هنا لدعم الحالات.</a>
        </div>
    </div>
</section>

@endsection