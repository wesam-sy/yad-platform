@extends('layouts.public')

@section('title', 'متابعة حالة الطلب - يد تعطي ويد تبني')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/beneficiary-track.css') }}">
@endpush

@section('content')

<div class="auth-page beneficiary-track-page">
    {{-- دوائر الخلفية لو حابب نفس ستايل صفحات الأوث --}}
    <div class="auth-bg-circle circle-1"></div>
    <div class="auth-bg-circle circle-2"></div>

    <div class="auth-card">
        <div class="auth-header">
            <h1>متابعة حالة طلبك</h1>
            <p>
                أدخل رقم الجوال الذي استخدمته عند تقديم الطلب،
                ويمكنك إضافة رقم الطلب أو رقم الهوية لتحسين دقة البحث.
            </p>
        </div>

        {{-- رسالة خطأ في حال ما تم العثور على طلب --}}
        @if($errors->has('not_found'))
            <div class="alert alert-danger">
                {{ $errors->first('not_found') }}
            </div>
        @endif

        {{-- باقي الأخطاء العادية --}}
        @if ($errors->any() && !$errors->has('not_found'))
            <div class="alert alert-danger">
                يرجى تصحيح الأخطاء التالية:
                <ul class="alert-list">
                    @foreach($errors->all() as $error)
                        @if($error !== $errors->first('not_found'))
                            <li>{{ $error }}</li>
                        @endif
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('beneficiary.request.track.search') }}" method="POST" class="settings-form">
            @csrf

            <div class="form-group">
                <label>رقم الجوال المستخدم في الطلب *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required>
            </div>

            <div class="form-group">
                <label>رقم الطلب (اختياري)</label>
                <input type="number" name="request_id" value="{{ old('request_id') }}" placeholder="لو تعرف رقم الطلب، اكتبه هنا">
            </div>

            <div class="form-group">
                <label>الرقم الوطني / الهوية (اختياري)</label>
                <input type="text" name="national_id" value="{{ old('national_id') }}">
            </div>

            <button type="submit" class="btn primary auth-btn-main">
                عرض حالة الطلب
            </button>
        </form>

        <div class="auth-footer-links">
            <span>لم تقم بتقديم طلب من قبل؟</span>
            <a href="{{ route('beneficiary.request.create') }}">يمكنك تقديم طلب دعم جديد من هنا.</a>
        </div>
    </div>
</div>

@endsection