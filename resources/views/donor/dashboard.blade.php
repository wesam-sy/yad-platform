{{-- resources/views/donor/dashboard.blade.php --}}
@extends('layouts.public')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/donor-dashboard.css') }}">
@endpush

@section('title', 'لوحة المتبرع')

@section('content')
    <div class="donor-page" dir="rtl">

        {{-- Top Header --}}
        <section class="donor-hero">
            <div class="donor-container">
                <div class="donor-hero__row">
                    <div>
                        <h1 class="donor-hero__title">لوحة المتبرع</h1>
                        <p class="donor-hero__subtitle">
                            تابع تبرعاتك، وقيّم المشاريع، وقدّم طلب إضافة مشروع غير موجود.
                        </p>
                    </div>

                    <div class="donor-hero__actions">
                        <a class="btn btn-primary" href="{{ route('projects.index') }}">
                            تبرع الآن
                        </a>

                        <a class="btn btn-outline" href="{{ route('impact.index') }}">
                            صفحة الأثر
                        </a>

                        {{-- زر تسجيل الخروج --}}
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline">
                                تسجيل الخروج
                            </button>
                        </form>
                    </div>
                </div>

                @php
                    $totalAmount = (float) ($stats['total_amount'] ?? 0);
                    $paidAmount = (float) ($stats['paid_amount'] ?? 0);
                    $pendingAmount = (float) ($stats['pending_amount'] ?? 0);

                    $totalCount = (int) ($stats['total_count'] ?? 0);
                    $paidCount = (int) ($stats['paid_count'] ?? 0);
                    $pendingCount = (int) ($stats['pending_count'] ?? 0);

                    $paidRatio = $totalAmount > 0 ? (int) round(($paidAmount / $totalAmount) * 100) : 0;

                    $uniqueProjects = (int) ($uniqueProjectsCount ?? 0);
                    $lastProjectName = $lastPaidDonation?->project?->name;
                @endphp

                {{-- Summary cards --}}
                <div class="donor-metrics">
                    <article class="metric">
                        <div class="metric__label">إجمالي المدفوع</div>
                        <div class="metric__value metric__value--green">{{ number_format($paidAmount, 2) }}</div>
                        <div class="metric__hint">{{ $paidCount }} عملية</div>
                    </article>

                    <article class="metric">
                        <div class="metric__label">بانتظار الدفع</div>
                        <div class="metric__value metric__value--amber">{{ number_format($pendingAmount, 2) }}</div>
                        <div class="metric__hint">{{ $pendingCount }} عملية</div>
                    </article>

                    <article class="metric">
                        <div class="metric__label">مشاريع دعمتها</div>
                        <div class="metric__value">{{ number_format($uniqueProjects) }}</div>
                        <div class="metric__hint">{{ $lastProjectName ? 'آخر دعم: ' . $lastProjectName : 'لا يوجد بعد' }}
                        </div>
                    </article>

                    <article class="metric metric--wide">
                        <div class="metric__label">نسبة “المدفوع”</div>
                        <div class="progress">
                            <div class="progress__bar" style="width: {{ $paidRatio }}%"></div>
                        </div>
                        <div class="metric__hint">{{ $paidRatio }}%</div>
                    </article>
                </div>
            </div>
        </section>

        <div class="donor-container donor-gap">

            {{-- Alerts --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>تحقق من المدخلات:</strong>
                    <ul class="alert__list">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Profile card --}}
            <section class="panel">
                <div class="panel__head">
                    <h2 class="panel__title">مرحباً {{ $user->name }} 👋</h2>
                    <div class="chips">
                        <span class="chip">
                            النوع المفضل: {{ $donorProfile->preferred_donation_type ?? 'غير محدد' }}
                        </span>
                        <span class="chip {{ ($donorProfile->is_recurring_donor ?? false) ? 'chip--ok' : 'chip--warn' }}">
                            تبرع دوري: {{ ($donorProfile->is_recurring_donor ?? false) ? 'نعم' : 'لا' }}
                        </span>
                    </div>
                </div>

                <div class="panel__body panel__body--muted">
                    {{ $paidCount ? 'شكرًا لدعمك! استمرّ في صنع أثر حقيقي.' : 'ابدأ أول تبرع لك واصنع أثر.' }}
                </div>
            </section>

            {{-- Recommended projects --}}
            <section class="panel">
                <div class="panel__head">
                    <h2 class="panel__title">اقتراحات لك</h2>
                    <a class="link" href="{{ route('projects.index') }}">عرض كل المشاريع</a>
                </div>

                @php $recs = $recommendedProjects ?? collect(); @endphp

                @if($recs->count())
                    <div class="cards">
                        @foreach($recs->take(3) as $p)
                            @php
                                $target = (float) ($p->total_budget ?? 0);
                                $col = (float) ($p->collected_amount ?? 0);
                                $pct = $target > 0 ? min(100, (int) round(($col / $target) * 100)) : 0;
                            @endphp
                            <article class="card">
                                <div class="card__top">
                                    <div>
                                        <h3 class="card__title">{{ $p->name }}</h3>
                                        <div class="card__meta">{{ $p->category ?? 'مشروع' }}</div>
                                    </div>
                                    <span class="badge">{{ $pct }}%</span>
                                </div>

                                <p class="card__desc">
                                    {{ \Illuminate\Support\Str::limit($p->description ?? '', 120) }}
                                </p>

                                <div class="progress progress--thin">
                                    <div class="progress__bar" style="width: {{ $pct }}%"></div>
                                </div>

                                <div class="card__actions">
                                    <a class="btn btn-primary btn-sm"
                                        href="{{ route('donations.create', ['project' => $p->id]) }}">تبرع</a>
                                    <a class="btn btn-outline btn-sm" href="{{ route('projects.show', $p->id) }}">تفاصيل</a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="empty">لا توجد اقتراحات حالياً. جرّب تصفح المشاريع واختر ما يناسبك.</div>
                @endif
            </section>

            {{-- Donations + inline project review --}}
            <section class="panel">
                <div class="panel__head">
                    <h2 class="panel__title">آخر تبرعاتك</h2>
                    <a class="link" href="{{ route('projects.index') }}">استعراض المشاريع</a>
                </div>

                @if(empty($donations) || $donations->count() === 0)
                    <div class="empty">لا يوجد لديك تبرعات بعد. ابدأ الآن من صفحة المشاريع.</div>
                @else
                    <div class="table-wrap">
                        <table class="donor-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>المشروع</th>
                                    <th>المبلغ</th>
                                    <th>الحالة</th>
                                    <th>طريقة الدفع</th>
                                    <th>المرجع</th>
                                    <th>التاريخ</th>
                                    <th>إجراء</th>
                                    <th>تقييم المشروع</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($donations as $d)
                                    @php
                                        $status = $d->status ?? 'pending_payment';

                                        $statusLabel = match ($status) {
                                            'paid' => 'مدفوع',
                                            'pending_payment', 'pending' => 'بانتظار الدفع',
                                            'failed' => 'فشل',
                                            'canceled', 'cancelled' => 'ملغي',
                                            default => $status,
                                        };

                                        $statusClass = match ($status) {
                                            'paid' => 'pill--ok',
                                            'pending_payment', 'pending' => 'pill--warn',
                                            'failed' => 'pill--bad',
                                            'canceled', 'cancelled' => 'pill--muted',
                                            default => 'pill--muted',
                                        };

                                        $method = $d->payment_method ?? '-';
                                        $methodLabel = match ($method) {
                                            'local_wallet' => 'محفظة محلية',
                                            'international' => 'دولي',
                                            default => $method,
                                        };
                                    @endphp

                                    <tr>
                                        <td>{{ $d->id }}</td>

                                        <td>
                                            @if($d->project)
                                                <a class="link" href="{{ route('projects.show', $d->project->id) }}">
                                                    {{ $d->project->name }}
                                                </a>
                                            @else
                                                <span class="muted">غير معروف</span>
                                            @endif
                                        </td>

                                        <td class="strong">{{ number_format((float) $d->amount, 2) }}</td>

                                        <td><span class="pill {{ $statusClass }}">{{ $statusLabel }}</span></td>

                                        <td>{{ $methodLabel }}</td>

                                        <td class="muted">
                                            {{ $d->payment_reference ? \Illuminate\Support\Str::limit($d->payment_reference, 24) : '—' }}
                                        </td>

                                        <td class="muted">{{ optional($d->created_at)->format('Y-m-d H:i') }}</td>

                                        <td>
                                            @if($d->project_id)
                                                <a class="btn btn-outline btn-xs"
                                                    href="{{ route('donations.create', ['project' => $d->project_id]) }}">
                                                    تبرع مرة أخرى
                                                </a>
                                            @else
                                                <span class="muted">—</span>
                                            @endif
                                        </td>

                                        {{-- Review --}}
                                        <td>
                                            @if($d->project_id && $d->status === 'paid')
                                                <form method="POST" action="{{ route('donor.reviews.store') }}" class="review-form">
                                                    @csrf
                                                    <input type="hidden" name="project_id" value="{{ $d->project_id }}">

                                                    <select name="rating" required>
                                                        <option value="">اختر التقييم</option>
                                                        <option value="5">5 ⭐</option>
                                                        <option value="4">4 ⭐</option>
                                                        <option value="3">3 ⭐</option>
                                                        <option value="2">2 ⭐</option>
                                                        <option value="1">1 ⭐</option>
                                                    </select>

                                                    <textarea name="comment" rows="2" placeholder="تعليق (اختياري)"></textarea>

                                                    <button class="btn btn-primary btn-xs" type="submit">حفظ</button>
                                                </form>
                                            @else
                                                <span class="muted">متاح بعد الدفع</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($donations, 'links'))
                        <div class="pager">
                            {{ $donations->links() }}
                        </div>
                    @endif
                @endif
            </section>

            {{-- General feedback --}}
            <section class="panel">
                <div class="panel__head">
                    <h2 class="panel__title">قيّم تجربتك في المنصة</h2>
                    <span class="panel__hint">تقييم عام للمنصة (اختياري)</span>
                </div>

                <form method="POST" action="{{ route('donor.feedback.store') }}" class="form">
                    @csrf

                    <div class="form-row">
                        <label>التقييم</label>
                        <div class="stars">
                            @for($i = 5; $i >= 1; $i--)
                                <label class="star">
                                    <input type="radio" name="rating" value="{{ $i }}" @checked(old('rating') == $i)>
                                    <span>{{ $i }}⭐</span>
                                </label>
                            @endfor
                        </div>
                    </div>

                    <div class="form-row">
                        <label>ملاحظات</label>
                        <textarea name="message" rows="3"
                            placeholder="مثلاً: أريد إيصال PDF لكل تبرع…">{{ old('message') }}</textarea>
                    </div>

                    <button class="btn btn-dark" type="submit">إرسال</button>
                </form>
            </section>

            {{-- Suggest new project --}}
            <section class="panel">
                <div class="panel__head">
                    <h2 class="panel__title">طلب إضافة مشروع غير موجود</h2>
                    <span class="panel__hint">إذا ما لقيت مشروعك في القائمة</span>
                </div>

                <form method="POST" action="{{ route('donor.suggestions.store') }}" class="form">
                    @csrf
                    <input type="hidden" name="type" value="new_project">

                    <div class="form-grid">
                        <div class="form-row">
                            <label>اسم المشروع *</label>
                            <input name="project_name" value="{{ old('project_name') }}" required>
                        </div>

                        <div class="form-row">
                            <label>التصنيف</label>
                            <input name="category" value="{{ old('category') }}">
                        </div>

                        <div class="form-row">
                            <label>المبلغ المستهدف</label>
                            <input type="number" step="0.01" name="target_amount" value="{{ old('target_amount') }}">
                        </div>

                        <div class="form-row">
                            <label>رابط المشروع</label>
                            <input name="project_url" value="{{ old('project_url') }}" placeholder="https://...">
                        </div>
                    </div>

                    <div class="form-row">
                        <label>وصف المشروع *</label>
                        <textarea name="project_description" rows="4" required>{{ old('project_description') }}</textarea>
                    </div>

                    <div class="form-grid form-grid--3">
                        <div class="form-row">
                            <label>اسم جهة التواصل</label>
                            <input name="contact_name" value="{{ old('contact_name') }}">
                        </div>
                        <div class="form-row">
                            <label>رقم التواصل</label>
                            <input name="contact_phone" value="{{ old('contact_phone') }}">
                        </div>
                        <div class="form-row">
                            <label>إيميل التواصل</label>
                            <input type="email" name="contact_email" value="{{ old('contact_email') }}">
                        </div>
                    </div>

                    <button class="btn btn-primary" type="submit">إرسال الطلب</button>
                </form>
            </section>

        </div>
    </div>
@endsection