@extends('layouts.public')

@section('title', 'تبرع لمشروع: ' . $project->name)

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/donation-create.css') }}">
@endpush

@section('content')

<section class="modules-section donation-create-section">
    <h2>التبرع لمشروع: {{ $project->name }}</h2>

    <p class="section-subtitle">
        اختر مبلغ التبرع وطريقة الدفع المناسبة. يمكنك استخدام محافظ محلية داخل اليمن أو بطاقات دولية (Visa/Mastercard/Apple Pay) حسب بوابة الدفع.
    </p>

    <div class="donation-project-card">
        <h3>{{ $project->name }}</h3>
        @if($project->location)
            <p>الموقع: {{ $project->location }}</p>
        @endif
        <p>{{ \Illuminate\Support\Str::limit($project->description, 150) }}</p>
    </div>

    <form method="POST"
          action="{{ route('donations.store') }}"
          class="settings-form"
          id="donation-form"
          data-local-action="{{ route('donations.store') }}"
          data-stripe-action="{{ route('donations.stripe.checkout') }}">
        @csrf

        <input type="hidden" name="project_id" value="{{ $project->id }}">

        <div class="form-group">
            <label>قيمة التبرع</label>
            <input type="number" name="amount" step="0.01" min="1" value="{{ old('amount', 100) }}" required>
            @error('amount')
                <div style="color:#b91c1c; font-size:0.8rem;">{{ $message }}</div>
            @enderror
        </div>

        @if($donationTypes->count())
            <div class="form-group">
                <label>نوع التبرع (اختياري)</label>
                <select name="donation_type_id">
                    <option value="">بدون تحديد</option>
                    @foreach($donationTypes as $type)
                        <option value="{{ $type->id }}" @selected(old('donation_type_id') == $type->id)>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
                @error('donation_type_id')
                    <div style="color:#b91c1c; font-size:0.8rem;">{{ $message }}</div>
                @enderror
            </div>
        @endif

        <hr style="margin:12px 0; border:none; border-top:1px dashed #e5e7eb;">

        <div class="form-group">
            <label>طريقة الدفع</label>
            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:6px;">
                <label style="display:inline-flex; align-items:center; gap:6px; padding:6px 10px; border:1px solid #e5e7eb; border-radius:999px; background:#fff; cursor:pointer;">
                    <input type="radio" name="payment_method" value="local_wallet"
                           {{ old('payment_method', 'local_wallet') === 'local_wallet' ? 'checked' : '' }}>
                    محافظ محلية (اليمن)
                </label>

                <label style="display:inline-flex; align-items:center; gap:6px; padding:6px 10px; border:1px solid #e5e7eb; border-radius:999px; background:#fff; cursor:pointer;">
                    <input type="radio" name="payment_method" value="international"
                           {{ old('payment_method') === 'international' ? 'checked' : '' }}>
                    بطاقات دولية (Visa / Mastercard / Apple Pay)
                </label>
            </div>

            @error('payment_method')
                <div style="color:#b91c1c; font-size:0.8rem;">{{ $message }}</div>
            @enderror

            <p style="margin-top:6px; font-size:0.82rem; color:#6b7280;">
                ملاحظة: المحافظ المحلية سيتم تسجيلها كـ <strong>بانتظار الدفع</strong> حتى يتم التحقق يدويًا.
                أما Stripe فسيتم تأكيد الدفع تلقائيًا عبر Webhook.
            </p>
        </div>

        {{-- خيارات المحافظ المحلية --}}
        <div id="local-wallet-fields" style="margin-top:10px;">
            <div class="form-group">
                <label>اختر المحفظة</label>
                <select name="wallet_provider">
                    <option value="">— اختر —</option>
                    <option value="jib"      @selected(old('wallet_provider') === 'jib')>جيب جوالي</option>
                    <option value="onecash"  @selected(old('wallet_provider') === 'onecash')>ون كاش</option>
                    <option value="kuraimi"  @selected(old('wallet_provider') === 'kuraimi')>الكريمي (محفظة/تحويل)</option>
                    <option value="other"    @selected(old('wallet_provider') === 'other')>محفظة أخرى</option>
                </select>
                @error('wallet_provider')
                    <div style="color:#b91c1c; font-size:0.8rem;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>رقم جوالك في المحفظة (اختياري)</label>
                <input type="text" name="wallet_phone" value="{{ old('wallet_phone') }}" placeholder="مثال: 77xxxxxxx">
                @error('wallet_phone')
                    <div style="color:#b91c1c; font-size:0.8rem;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>رقم العملية / مرجع التحويل (مهم للتأكيد)</label>
                <input type="text" name="payment_reference" value="{{ old('payment_reference') }}"
                       placeholder="أدخل رقم العملية كما يظهر في المحفظة">
                @error('payment_reference')
                    <div style="color:#b91c1c; font-size:0.8rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="background:#f9fafb; border:1px solid #e5e7eb; border-radius:12px; padding:10px 12px; font-size:0.85rem; color:#374151;">
                <strong>تعليمات الدفع (تخصيصها لاحقاً):</strong>
                <ul style="margin-top:6px; padding-right:18px;">
                    <li>حوّل مبلغ التبرع إلى رقم/حساب المنصة في المحفظة.</li>
                    <li>بعد التحويل أدخل <strong>رقم العملية</strong> أعلاه لتأكيد التبرع.</li>
                </ul>
            </div>
        </div>

        {{-- خيارات الدفع الدولي --}}
        <div id="international-fields" style="margin-top:10px; display:none;">
            <div class="form-group">
                <label>بوابة الدفع</label>
                <select name="gateway" id="gateway-select">
                    <option value="">— اختر —</option>
                    <option value="stripe" @selected(old('gateway') === 'stripe')>Stripe (Visa/Mastercard/Apple Pay حسب الإعداد)</option>
                    <option value="paypal" @selected(old('gateway') === 'paypal')>PayPal (لاحقًا)</option>
                </select>
                @error('gateway')
                    <div style="color:#b91c1c; font-size:0.8rem;">{{ $message }}</div>
                @enderror
            </div>

            <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:12px; padding:10px 12px; font-size:0.85rem; color:#1f2937;">
                <strong>ملاحظة:</strong>
                <p style="margin-top:6px;">
                    عند اختيار Stripe سيتم تحويلك تلقائيًا لصفحة دفع آمنة (Checkout).
                </p>
            </div>
        </div>

        <div style="margin-top:14px; display:flex; gap:8px; flex-wrap:wrap;">
            <button type="submit" class="btn primary">
                متابعة التبرع
            </button>

            <a href="{{ route('projects.show', $project->id) }}" class="btn outline">
                إلغاء والعودة للمشروع
            </a>
        </div>
    </form>

    <script>
        (function () {
            const form = document.getElementById('donation-form');
            if (!form) return;

            const localBox = document.getElementById('local-wallet-fields');
            const intlBox  = document.getElementById('international-fields');
            const gatewaySelect = document.getElementById('gateway-select');

            const localAction  = form.getAttribute('data-local-action');
            const stripeAction = form.getAttribute('data-stripe-action');

            function syncUI() {
                const selected = form.querySelector('input[name="payment_method"]:checked');
                const method = selected ? selected.value : 'local_wallet';

                if (method === 'international') {
                    if (intlBox) intlBox.style.display = '';
                    if (localBox) localBox.style.display = 'none';
                } else {
                    if (localBox) localBox.style.display = '';
                    if (intlBox) intlBox.style.display = 'none';
                }
            }

            function syncActionBeforeSubmit() {
                const selected = form.querySelector('input[name="payment_method"]:checked');
                const method = selected ? selected.value : 'local_wallet';

                if (method === 'international') {
                    // حالياً ندعم Stripe فقط
                    const gw = gatewaySelect ? gatewaySelect.value : 'stripe';
                    if (!gw) {
                        alert('يرجى اختيار بوابة الدفع الدولية (Stripe).');
                        return false;
                    }
                    if (gw !== 'stripe') {
                        alert('حالياً بوابة الدفع المدعومة هي Stripe فقط. اختر Stripe للتجربة.');
                        return false;
                    }
                    form.action = stripeAction;
                } else {
                    form.action = localAction;
                }

                return true;
            }

            form.querySelectorAll('input[name="payment_method"]').forEach(r => {
                r.addEventListener('change', syncUI);
            });

            form.addEventListener('submit', function (e) {
                const ok = syncActionBeforeSubmit();
                if (!ok) e.preventDefault();
            });

            syncUI();
        })();
    </script>
</section>

@endsection