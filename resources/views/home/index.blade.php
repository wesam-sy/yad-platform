@extends('layouts.public')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/home.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/hero-slider.css') }}">
@endpush

@section('title', __('home.meta_title'))

@section('hero')
    <section class="hero-slider hero-jood" aria-label="{{ __('home.slider.aria') }}">
        <div class="hero-slider__viewport">
            <div class="hero-slider__slides" id="heroSlides"></div>

            <button class="hero-slider__nav hero-slider__nav--prev" type="button"
                aria-label="{{ __('home.slider.prev') }}">‹</button>
            <button class="hero-slider__nav hero-slider__nav--next" type="button"
                aria-label="{{ __('home.slider.next') }}">›</button>

            <div class="hero-slider__dots" id="heroDots" aria-label="{{ __('home.slider.dots') }}"></div>
        </div>

        <script type="application/json" id="heroSliderData">
    {!! json_encode(__('home.slider.slides'), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}
            </script>
    </section>
@endsection

@section('content')

    {{-- شريط مميزات المنصة --}}
    <section class="stats-strip features-strip" aria-label="{{ __('home.features.aria') }}">

        <div class="feature-card">
            <div class="feature-icon">
                <img src="{{ asset('assets/img/features/sustainability.jpg') }}"
                    alt="{{ __('home.features.sustainability.title') }}">
            </div>
            <h3 class="feature-title">{{ __('home.features.sustainability.title') }}</h3>
            <p class="feature-desc">{{ __('home.features.sustainability.desc') }}</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">
                <img src="{{ asset('assets/img/features/dashboard.jpeg') }}"
                    alt="{{ __('home.features.dashboards.title') }}">
            </div>
            <h3 class="feature-title">{{ __('home.features.dashboards.title') }}</h3>
            <p class="feature-desc">{{ __('home.features.dashboards.desc') }}</p>
        </div>

        <div class="feature-card">
            <div class="feature-icon">
                <img src="{{ asset('assets/img/features/reports.webp') }}" alt="{{ __('home.features.reports.title') }}">
            </div>
            <h3 class="feature-title">{{ __('home.features.reports.title') }}</h3>
            <p class="feature-desc">{{ __('home.features.reports.desc') }}</p>
        </div>

    </section>

    {{-- كيف تعمل المنصة --}}
    <section class="modules-section" id="how-it-works" aria-labelledby="how-it-works-title">
        <h2 id="how-it-works-title">{{ __('home.how.title') }}</h2>
        <p class="section-subtitle">{{ __('home.how.subtitle') }}</p>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3>{{ __('home.how.steps.0.title') }}</h3>
                <p>{{ __('home.how.steps.0.desc') }}</p>
            </div>

            <div class="step-card">
                <div class="step-number">2</div>
                <h3>{{ __('home.how.steps.1.title') }}</h3>
                <p>{{ __('home.how.steps.1.desc') }}</p>
            </div>

            <div class="step-card">
                <div class="step-number">3</div>
                <h3>{{ __('home.how.steps.2.title') }}</h3>
                <p>{{ __('home.how.steps.2.desc') }}</p>
            </div>
        </div>
    </section>

    {{-- ===== إحصائيات التبرعات ===== --}}
    <section class="jood-stats" id="donation-stats">

        <div class="jood-stats__head">
            <div class="jood-stats__title">
                <h2>{{ __('home.stats.title') }}</h2>
                <p>{{ __('home.stats.subtitle') }}</p>
            </div>

            @php $p = $donationStats['period'] ?? 'all'; @endphp

            <div class="jood-stats__tabs" role="tablist" aria-label="{{ __('home.stats.tabs_aria') }}"
                data-endpoint="{{ route('donation.stats') }}">

                <button type="button" class="tab {{ $p === 'today' ? 'active' : '' }}" data-period="today">
                    {{ __('home.stats.tabs.today') }}
                </button>

                <button type="button" class="tab {{ $p === 'month' ? 'active' : '' }}" data-period="month">
                    {{ __('home.stats.tabs.month') }}
                </button>

                <button type="button" class="tab {{ $p === 'year' ? 'active' : '' }}" data-period="year">
                    {{ __('home.stats.tabs.year') }}
                </button>

                <button type="button" class="tab {{ $p === 'all' ? 'active' : '' }}" data-period="all">
                    {{ __('home.stats.tabs.all') }}
                </button>
            </div>
        </div>

        <div class="jood-stats__cards">
            <article class="jood-card">
                <span class="jood-ico">💸</span>
                <div class="jood-card__body">
                    <div class="jood-card__label">{{ __('home.stats.cards.distributed') }}</div>
                    <div class="jood-card__value" id="stat-distributed">
                        {{ number_format($donationStats['distributed'] ?? 0) }}</div>
                    <div class="jood-card__unit">{{ __('home.common.currency') }}</div>
                </div>
            </article>

            <article class="jood-card">
                <span class="jood-ico">📊</span>
                <div class="jood-card__body">
                    <div class="jood-card__label">{{ __('home.stats.cards.total') }}</div>
                    <div class="jood-card__value" id="stat-total">
                        {{ number_format($donationStats['total_collected'] ?? 0) }}</div>
                    <div class="jood-card__unit">{{ __('home.common.currency') }}</div>
                </div>
            </article>

            <article class="jood-card">
                <span class="jood-ico">🏗️</span>
                <div class="jood-card__body">
                    <div class="jood-card__label">{{ __('home.stats.cards.projects') }}</div>
                    <div class="jood-card__value" id="stat-projects">
                        {{ number_format($donationStats['projects_donations'] ?? 0) }}</div>
                    <div class="jood-card__unit">{{ __('home.common.currency') }}</div>
                </div>
            </article>

            <article class="jood-card">
                <span class="jood-ico">👥</span>
                <div class="jood-card__body">
                    <div class="jood-card__label">{{ __('home.stats.cards.donors') }}</div>
                    <div class="jood-card__value" id="stat-donors">{{ number_format($donationStats['donors_count'] ?? 0) }}
                    </div>
                    <div class="jood-card__unit">{{ __('home.common.donor_unit') }}</div>
                </div>
            </article>
        </div>
    </section>

    {{-- فرص التبرع --}}
    <section class="modules-section" id="campaigns" aria-labelledby="campaigns-title">

        <div class="section-head">
            <h2 id="campaigns-title">{{ __('home.campaigns.title') }}</h2>

            <div class="campaigns-actions">
                <a href="{{ route('projects.index') }}" class="btn primary">
                    {{ __('home.campaigns.view_all') }}
                </a>
            </div>
        </div>

        <p class="section-subtitle">{{ __('home.campaigns.subtitle') }}</p>

        <div class="campaigns-slider" aria-label="{{ __('home.campaigns.aria') }}">
            <button class="campaigns-nav campaigns-nav--prev" type="button"
                aria-label="{{ __('home.slider.prev') }}">‹</button>

            <div class="campaigns-viewport" id="campaignsViewport">
                <div class="campaigns-track" id="campaignsTrack">

                    @forelse($projects as $project)

                        @php
                            $projectUrl = route('projects.show', $project);

                            $imgs = is_array($project->main_image)
                                ? $project->main_image
                                : (empty($project->main_image)
                                    ? []
                                    : (json_decode($project->main_image, true) ?: []));

                            $firstImg = $imgs[0] ?? null;

                            $target = (float) ($project->total_budget ?? 0);
                            $raised = (float) ($project->collected_amount ?? 0);
                            $percent = $target > 0 ? min(100, round(($raised / $target) * 100)) : 0;
                        @endphp

                        <article class="module-card campaign-card" data-href="{{ $projectUrl }}">
                            <span class="campaign-badge">{{ $project->category ?? __('home.common.small_project') }}</span>

                            @if($firstImg)
                                <img src="{{ asset('storage/' . $firstImg) }}"
                                    alt="{{ __('home.campaigns.project_image_alt', ['name' => $project->name]) }}"
                                    class="campaign-image" loading="lazy" decoding="async">
                            @else
                                <div class="campaign-image campaign-image--placeholder" aria-hidden="true"></div>
                            @endif

                            <h3>{{ $project->name ?? __('home.common.unnamed_project') }}</h3>

                            <p>
                                {{ \Illuminate\Support\Str::limit($project->description ?? __('home.common.project_fallback_desc'), 120) }}
                            </p>

                            {{-- ⭐ تقييم المشروع --}}
                            @php
                                $avg = (float) ($project->avg_rating ?? 0);
                                $count = (int) ($project->reviews_count ?? 0);
                                $stars = (int) round($avg);
                            @endphp

                            <div class="mt-2">
                                @if($count > 0)
                                    <div class="flex items-center gap-2">
                                        <div class="text-yellow-500 text-sm">
                                            {{ str_repeat('★', $stars) }}{{ str_repeat('☆', 5 - $stars) }}
                                        </div>
                                        <div class="text-xs text-gray-600">
                                            {{ number_format($avg, 1) }}/5 — {{ $count }} تقييم
                                        </div>
                                    </div>
                                @else
                                    <div class="text-xs text-gray-500">
                                        لا يوجد تقييمات بعد
                                    </div>
                                @endif
                            </div>

                            <div class="progress-row" aria-label="{{ __('home.campaigns.progress_aria') }}">

                                <div class="progress-row" aria-label="{{ __('home.campaigns.progress_aria') }}">
                                    <div class="progress-info">
                                        <span>{{ __('home.campaigns.target') }}: {{ number_format($target) }}</span>
                                        <span>{{ __('home.campaigns.raised') }}: {{ number_format($raised) }}</span>
                                    </div>

                                    <div class="progress-bar" aria-hidden="true">
                                        <div class="progress-fill" style="width: {{ $percent }}%;"></div>
                                    </div>

                                    <span class="progress-percent">{{ $percent }}%</span>
                                </div>

                                <a href="{{ $projectUrl }}" class="btn primary btn-sm">
                                    {{ __('home.campaigns.support') }}
                                </a>
                        </article>

                    @empty
                        <p>{{ __('home.campaigns.empty') }}</p>
                    @endforelse

                </div>
            </div>

            <button class="campaigns-nav campaigns-nav--next" type="button"
                aria-label="{{ __('home.slider.next') }}">›</button>
        </div>

        <div class="campaigns-dots" id="campaignsDots" aria-label="{{ __('home.slider.dots') }}"></div>

    </section>

    {{-- شركاء العمل --}}
    <section class="modules-section" id="partners" aria-labelledby="partners-title">
        <h2 id="partners-title">{{ __('home.partners.title') }}</h2>
        <p class="section-subtitle">{{ __('home.partners.subtitle') }}</p>

        <div class="modules-grid partners-grid">
            @forelse($partners as $partner)
                <article class="module-card partner-card">
                    @if($partner->logo)
                        <div class="partner-logo-wrapper">
                            <img src="{{ asset('storage/' . $partner->logo) }}"
                                alt="{{ __('home.partners.partner_logo_alt', ['name' => $partner->name]) }}" class="partner-logo"
                                loading="lazy">
                        </div>
                    @endif

                    <h3 class="partner-name">{{ $partner->name }}</h3>

                    @if($partner->description)
                        <p class="partner-description">
                            {{ \Illuminate\Support\Str::limit($partner->description, 120) }}
                        </p>
                    @endif

                    @if($partner->website)
                        <a href="{{ $partner->website }}" target="_blank" rel="noopener" class="dash-card-link">
                            {{ __('home.partners.visit_site') }}
                        </a>
                    @endif
                </article>
            @empty
                <p>{{ __('home.partners.empty') }}</p>
            @endforelse
        </div>
    </section>

    {{-- الشفافية والتقارير --}}
    <section class="transparency-section" id="reports" aria-labelledby="reports-title">
        <div class="transparency-content">

            <div class="transparency-header">
                <div>
                    <h2 id="reports-title">{{ __('home.reports.title') }}</h2>
                    <p>{{ __('home.reports.desc') }}</p>
                </div>

                @if($reports->count())
                    <span class="transparency-count">
                        {{ $reports->count() }} {{ __('home.reports.count_label') }}
                    </span>
                @endif
            </div>

            @if($reports->count())
                <div class="reports-slider" aria-label="{{ __('home.reports.aria') }}">
                    <button class="reports-nav reports-nav--prev" type="button"
                        aria-label="{{ __('home.slider.prev') }}">‹</button>

                    <div class="reports-viewport" id="reportsViewport">
                        <div class="reports-track" id="reportsTrack">
                            @foreach($reports as $report)
                                @php
                                    $statusClass = 'status-soon';
                                    $statusText = __('home.reports.status.under_review');

                                    if ($report->status === 'approved') {
                                        $statusClass = 'status-done';
                                        $statusText = __('home.reports.status.approved');
                                    } elseif ($report->status === 'rejected') {
                                        $statusClass = 'status-in';
                                        $statusText = __('home.reports.status.rejected');
                                    }
                                @endphp

                                <article class="report-card report-slide">
                                    <header class="report-card-header">
                                        <div class="report-partner-avatar">
                                            {{ \Illuminate\Support\Str::substr($report->partner?->name ?? __('home.common.partner'), 0, 1) }}
                                        </div>

                                        <div>
                                            <h3 class="report-title">{{ $report->title ?: __('home.reports.default_title') }}</h3>
                                            <p class="report-partner-name">
                                                {{ $report->partner?->name ?? __('home.common.partner') }}</p>
                                        </div>

                                        <span class="status-badge {{ $statusClass }}">
                                            {{ $statusText }}
                                        </span>
                                    </header>

                                    <div class="report-meta">
                                        <span>
                                            🧩 {{ __('home.reports.project') }}:
                                            <strong>{{ $report->project?->name ?? __('home.reports.no_project') }}</strong>
                                        </span>
                                        <span>
                                            📅 {{ __('home.reports.date') }}:
                                            <strong>{{ $report->created_at->format('Y-m-d') }}</strong>
                                        </span>
                                    </div>

                                    <p class="report-summary">
                                        {{ \Illuminate\Support\Str::limit($report->summary ?: __('home.reports.no_summary'), 140) }}
                                    </p>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    <button class="reports-nav reports-nav--next" type="button"
                        aria-label="{{ __('home.slider.next') }}">›</button>
                </div>

                <div class="reports-dots" id="reportsDots" aria-label="{{ __('home.slider.dots') }}"></div>
            @else
                <p class="no-reports-text">{{ __('home.reports.empty') }}</p>
            @endif

        </div>
    </section>

    {{-- تواصل معنا --}}
    <section class="modules-section" id="contact" aria-labelledby="contact-title">
        <h2 id="contact-title">{{ __('home.contact.title') }}</h2>

        <div class="contact-grid">
            <form class="contact-form" method="POST" action="{{ route('contact.store') }}">
                @csrf

                <div class="form-group">
                    <label for="contact-name">{{ __('home.contact.form.name') }}</label>
                    <input id="contact-name" name="name" type="text" placeholder="{{ __('home.contact.form.name_ph') }}"
                        value="{{ old('name') }}">
                    @error('name') <small class="error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="contact-phone">{{ __('home.contact.form.phone') }}</label>
                    <input id="contact-phone" name="phone" type="tel" placeholder="{{ __('home.contact.form.phone_ph') }}"
                        value="{{ old('phone') }}">
                    @error('phone') <small class="error">{{ $message }}</small> @enderror
                </div>

                <div class="form-group">
                    <label for="contact-email">{{ __('home.contact.form.email') }}</label>
                    <input id="contact-email" name="email" type="email" value="{{ old('email') }}">
                </div>

                <div class="form-group">
                    <label for="contact-type">{{ __('home.contact.form.type') }}</label>
                    <select id="contact-type" name="type">
                        <option>{{ __('home.contact.form.type_general') }}</option>
                        <option>{{ __('home.contact.form.type_partnership') }}</option>
                        <option>{{ __('home.contact.form.type_donation_issue') }}</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="contact-message">{{ __('home.contact.form.message') }}</label>
                    <textarea id="contact-message" name="message" rows="4">{{ old('message') }}</textarea>
                    @error('message') <small class="error">{{ $message }}</small> @enderror
                </div>

                <button type="submit" class="btn primary">{{ __('home.contact.form.submit') }}</button>
            </form>

            <aside class="contact-info-card" aria-label="{{ __('home.contact.card_aria') }}">
                <h3>{{ __('home.contact.card.title') }}</h3>
                <p>{{ __('home.contact.card.desc') }}</p>

                <ul>
                    <li>📞 {{ __('home.contact.card.li1') }}</li>
                    <li>⏱️ {{ __('home.contact.card.li2') }}</li>
                    <li>🔒 {{ __('home.contact.card.li3') }}</li>
                </ul>

                <h3>{{ __('home.contact.card.q_title') }}</h3>
                <ul>
                    <li>💰 {{ __('home.contact.card.q1') }}</li>
                    <li>🤲 {{ __('home.contact.card.q2') }}</li>
                    <li>🤝 {{ __('home.contact.card.q3') }}</li>
                    <li>⚠️ {{ __('home.contact.card.q4') }}</li>
                </ul>

                <h3>{{ __('home.contact.card.why_title') }}</h3>
                <ul>
                    <li>🤝 {{ __('home.contact.card.why1') }}</li>
                    <li>⏱️ {{ __('home.contact.card.why2') }}</li>
                    <li>📞 {{ __('home.contact.card.why3') }}</li>
                    <li>🔒 {{ __('home.contact.card.why4') }}</li>
                </ul>
            </aside>
        </div>
    </section>

    @push('scripts')
        <script src="{{ asset('assets/js/hero-slider.js') }}" defer></script>
        <script src="{{ asset('assets/js/home.js') }}" defer></script>
    @endpush

@endsection