@extends('layouts.public')

@section('title', 'تسجيل شريك عمل - يد تعطي ويد تبني')
@section('body-class', 'auth-body')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/partners-register.css') }}">
@endpush

@section('content')

    <div class="auth-page partners-register-page">
        <div class="auth-bg-circle circle-1"></div>
        <div class="auth-bg-circle circle-2"></div>
        <div class="auth-bg-circle circle-3"></div>

        <div class="auth-card">
            <div class="auth-header">
                <h1>تسجيل شريك عمل جديد</h1>
                <p>
                    هذا النموذج مخصص لـ <strong>شركات، مؤسسات، وجهات شريكة</strong> ترغب في تنفيذ مشاريع
                    أو تدريب أو تقديم خدمات مع المنصة.
                    إذا كنت <strong>متبرعًا فرديًا</strong> استخدم صفحة المتبرع.
                </p>
            </div>

            {{-- رسائل الأخطاء --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="alert-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- ⚠️ مهم: enctype لرفع الشعار --}}
            <form method="POST"
                  action="{{ route('partners.register.store') }}"
                  enctype="multipart/form-data"
                  class="settings-form">
                @csrf

                {{-- بيانات الشركة --}}
                <div class="form-group">
                    <label>اسم الشركة / الجهة</label>
                    <input type="text" name="company_name" value="{{ old('company_name') }}" required>
                </div>

                <div class="form-group">
                    <label>نوع الشريك (طبيعة الشراكة)</label>
                    <select name="type" required>
                        <option value="">اختر نوع الشراكة</option>
                        <option value="projects"   @selected(old('type') == 'projects')>شريك تنفيذ مشاريع</option>
                        <option value="training"   @selected(old('type') == 'training')>شريك تدريب مهني</option>
                        <option value="equipment"  @selected(old('type') == 'equipment')>شريك معدات وأدوات</option>
                        <option value="media"      @selected(old('type') == 'media')>شريك إعلامي</option>
                        <option value="payment"    @selected(old('type') == 'payment')>بوابة دفع / بنك</option>
                        <option value="other"      @selected(old('type') == 'other')>أخرى</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>شعار الشركة (اختياري)</label>
                    <input type="file" name="logo" accept="image/*">
                </div>

                <div class="form-group">
                    <label>الموقع الإلكتروني (اختياري)</label>
                    <input type="text" name="website" value="{{ old('website') }}" placeholder="https://example.com">
                </div>

                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <input type="text" name="phone" value="{{ old('phone') }}">
                </div>

                <div class="form-group">
                    <label>رقم واتساب (للتواصل)</label>
                    <input type="text" name="whatsapp" value="{{ old('whatsapp') }}">
                </div>

                <div class="form-group">
                    <label>العنوان</label>
                    <input type="text" name="address" value="{{ old('address') }}" placeholder="الدولة / المدينة / الحي">
                </div>

                <div class="form-group">
                    <label>وصف مختصر للشركة (اختياري)</label>
                    <textarea name="description" rows="3">{{ old('description') }}</textarea>
                </div>

                <hr class="form-divider">

                {{-- بيانات مسؤول الحساب / المستخدم --}}
                <div class="form-group">
                    <label>اسم مسؤول التواصل</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person') }}" required>
                </div>

                <div class="form-group">
                    <label>البريد الإلكتروني لمسؤول الحساب</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label>كلمة المرور</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-group">
                    <label>تأكيد كلمة المرور</label>
                    <input type="password" name="password_confirmation" required>
                </div>

                <button type="submit" class="btn primary auth-btn-main partners-register-submit">
                    إنشاء حساب شريك
                </button>

                <p class="form-hint">
                    بعد إرسال الطلب، سيتم مراجعة حساب الشراكة من قبل الإدارة
                    وسيتم تفعيل الحساب بعد الموافقة، أو التواصل معكم في حال الحاجة لمزيد من المعلومات.
                </p>
            </form>
        </div>
    </div>

@endsection