@extends('layouts.public')

@section('title', 'تم استلام طلبك - يد تعطي ويد تبني')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/beneficiary-thankyou.css') }}">
@endpush

@section('content')

<section class="auth-page beneficiary-thankyou-page">

    <div class="auth-card">
        <div class="auth-header">
            <h1>شكرًا لك</h1>

            <p>
                تم استلام طلبك بنجاح.
                سيقوم الفريق المختص بمراجعة بياناتك والتواصل معك عند الحاجة لمزيد من المعلومات
                أو عند اتخاذ قرار بخصوص طلبك.
            </p>

            {{-- ✅ رقم الطلب + تاريخ التقديم --}}
            @if(isset($requestModel) && $requestModel)
                <p class="thankyou-meta">
                    رقم الطلب: <strong>#{{ $requestModel->id }}</strong>
                    — تاريخ التقديم:
                    <strong>{{ $requestModel->created_at?->format('Y-m-d H:i') }}</strong>
                </p>

                <p class="thankyou-note">
                    سيتم التواصل معك في أقرب وقت عبر <strong>رقم الهاتف</strong>
                    @if($requestModel->email)
                        أو <strong>البريد الإلكتروني</strong>
                    @endif
                    .
                    وسيتم إرسال إشعار تلقائي عند <strong>قبول</strong> أو <strong>رفض</strong> الطلب.
                </p>
            @endif
        </div>

        @if(session('success'))
            <div class="form-alert form-alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="thankyou-actions">
            <a href="{{ route('beneficiary.request.track') }}" class="btn outline">
                متابعة حالة الطلب
            </a>

            <a href="{{ route('home') }}" class="btn primary">
                العودة للصفحة الرئيسية
            </a>
        </div>
    </div>

</section>

@endsection