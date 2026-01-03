@extends('layouts.public')

@section('title', 'حالة طلبك - يد تعطي ويد تبني')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/beneficiary-track-result.css') }}">
@endpush

@section('content')

<section class="auth-page beneficiary-track-result-page">

    {{-- خلفية ناعمة (اختياري) --}}
    <div class="auth-bg-circle circle-1"></div>
    <div class="auth-bg-circle circle-2"></div>

    <div class="auth-card">
        <div class="auth-header">
            <h1>تفاصيل حالة طلبك</h1>
            <p>يمكنك هنا معرفة حالة طلب الدعم والملاحظات المسجّلة من الفريق.</p>
        </div>

        @php
            $statusKey = $requestModel->status ?? 'pending';

            $statusLabel = match($statusKey) {
                'pending'      => 'بانتظار المراجعة',
                'under_review' => 'تحت المراجعة',
                'approved'     => 'مقبول',
                'rejected'     => 'مرفوض',
                default        => 'بانتظار المراجعة',
            };

            // ✅ كلاس للستايل الجديد (Premium)
            $pillClass = match($statusKey) {
                'approved'     => 'is-approved',
                'rejected'     => 'is-rejected',
                'under_review' => 'is-pending',
                'pending'      => 'is-pending',
                default        => 'is-pending',
            };
        @endphp

        {{-- ملخص الطلب --}}
        <div class="track-block track-block-summary">

            <div class="track-row">
                <div class="track-title">رقم الطلب</div>
                <div class="track-value">#{{ $requestModel->id }}</div>
            </div>

            <div class="track-row">
                <div class="track-title">حالة الطلب</div>
                <div class="track-value">
                    <span class="track-status-badge {{ $pillClass }}">
                        {{ $statusLabel }}
                    </span>
                </div>
            </div>

        </div>

        {{-- بيانات مقدم الطلب --}}
        <div class="track-block">
            <h3 class="track-title" style="margin-bottom:10px;">بياناتك الأساسية</h3>

            <div class="track-row">
                <div class="track-title">الاسم</div>
                <div class="track-value">{{ $requestModel->name }}</div>
            </div>

            <div class="track-row">
                <div class="track-title">رقم الجوال</div>
                <div class="track-value">{{ $requestModel->phone }}</div>
            </div>

            @if($requestModel->city)
                <div class="track-row">
                    <div class="track-title">المدينة</div>
                    <div class="track-value">{{ $requestModel->city }}</div>
                </div>
            @endif
        </div>

        {{-- نوع الطلب --}}
        <div class="track-block">
            <h3 class="track-title" style="margin-bottom:10px;">نوع الطلب</h3>

            <div class="track-row">
                <div class="track-title">نوع الدعم</div>
                <div class="track-value">
                    @switch($requestModel->request_type)
                        @case('project') دعم مشروع صغير @break
                        @case('money') دعم مالي طارئ @break
                        @case('tools') أدوات / معدات @break
                        @case('training') دورة تدريبية @break
                        @default أخرى
                    @endswitch
                </div>
            </div>

            <div class="track-row">
                <div class="track-title">تاريخ التقديم</div>
                <div class="track-value">{{ $requestModel->created_at?->format('Y-m-d H:i') }}</div>
            </div>
        </div>

        {{-- وصف الحالة --}}
        <div class="track-block">
            <h3 class="track-title" style="margin-bottom:10px;">وصف الحالة الذي قمت بكتابته</h3>
            <p class="track-description">{{ $requestModel->description }}</p>
        </div>

        {{-- ملاحظات الإدارة --}}
        @if($requestModel->admin_notes)
            <div class="track-notes">
                <h3 class="track-title" style="margin-bottom:10px;">ملاحظات من فريق المنصة</h3>
                <p class="track-description">{{ $requestModel->admin_notes }}</p>
            </div>
        @endif

        {{-- أزرار --}}
        <div class="track-actions">
            <a href="{{ route('beneficiary.request.track') }}" class="btn outline">
                تتبّع طلب آخر
            </a>
            <a href="{{ route('home') }}" class="btn primary">
                العودة للصفحة الرئيسية
            </a>
        </div>

    </div>
</section>

@endsection