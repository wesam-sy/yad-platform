@extends('layouts.public')

@section('title', 'طلب الشراكة قيد المراجعة')

{{-- لإضافة كلاس للـ body إذا كان layouts.public يدعمها عبر @yield('body-class') --}}
@section('body-class', 'auth-body')

@push('styles')
    {{-- غيّر المسار إذا كنت قد قسمت الـ CSS كما اتفقنا --}}
    <link rel="stylesheet" href="{{ asset('assets/css/pages/partners-pending.css') }}">
@endpush

@section('content')

    <div class="auth-page partners-pending-page">

        <div class="auth-card">
            <div class="auth-header">
                <h1>مرحباً {{ $partner->name }}</h1>
                <p>تم استلام طلب الشراكة الخاص بك، وجاري مراجعته من قبل فريق المنصة.</p>
            </div>

            <div class="alert alert-info" style="margin-top:10px;">
                طلب شراكتك قيد المراجعة من قبل إدارة المنصة.
            </div>

            <p class="muted" style="margin-top:10px;">
                سيتم إرسال إشعار أو التواصل مع مسؤول الحساب على البريد:
                <strong>{{ $partner->email }}</strong>
            </p>

            @if($partner->admin_notes)
                <div class="alert alert-warning" style="margin-top:12px;">
                    <strong>ملاحظات من الإدارة:</strong>
                    <p style="margin-top:6px; white-space:pre-wrap;">{{ $partner->admin_notes }}</p>
                </div>
            @endif

            <div class="auth-actions" style="margin-top:16px; display:flex; gap:10px; flex-wrap:wrap;">
                <a href="{{ route('home') }}" class="btn outline">الصفحة الرئيسية</a>

                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn primary" style="cursor:pointer;">تسجيل الخروج</button>
                </form>
            </div>
        </div>

    </div>

@endsection