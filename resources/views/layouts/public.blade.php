@php
    $locale = app()->getLocale();
    $isRtl = in_array($locale, ['ar', 'fa', 'ur']);
@endphp

<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', __('layout.meta_title'))</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="{{ __('layout.meta_desc') }}">
    <meta name="keywords" content="{{ __('layout.meta_keywords') }}">
    <meta name="robots" content="index, follow">

    {{-- خط كايرو --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

    {{-- CSS الأساسي --}}
    <link rel="stylesheet" href="{{ asset('assets/css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/layout.css') }}">

    {{-- CSS اختياري: سلايدر الواجهة الرئيسية --}}
    @if (file_exists(public_path('assets/css/hero-slider.css')))
        <link rel="stylesheet" href="{{ asset('assets/css/hero-slider.css') }}">
    @endif

    {{-- CSS خاص بكل صفحة --}}
    @stack('styles')
</head>

<body class="@yield('body_class', 'home-body')">

   {{-- الهيدر العام --}}
@unless (trim((string) ($__env->yieldContent('hide_public_header'))))
<header class="main-header header-glass header-jood" role="banner">

    <!-- Right: Logo -->
    <a href="{{ route('home') }}" class="brand">
        <img src="{{ asset('assets/img/logo.png') }}" alt="{{ __('layout.brand_logo_alt') }}" class="site-logo">
        <div class="brand-text">
            <span class="logo-title">{{ __('layout.brand_title') }}</span>
            <span class="logo-subtitle">{{ __('layout.brand_subtitle') }}</span>
        </div>
    </a>

    <!-- Center: Nav (Desktop) -->
    <nav class="main-nav nav-jood js-nav" aria-label="{{ __('layout.nav.aria') }}">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
            {{ __('layout.nav.home') }}
        </a>

        <a href="{{ route('impact.index') }}" class="{{ request()->routeIs('impact.index') ? 'active' : '' }}">
            {{ __('layout.nav.impact') }}
        </a>

        <a href="{{ route('projects.index') }}" class="{{ request()->routeIs('projects.index') ? 'active' : '' }}">
            {{ __('layout.nav.projects') }}
        </a>

        <div class="nav-dropdown">
            <button class="nav-dropdown-toggle" type="button" aria-haspopup="true" aria-expanded="false">
                {{ __('layout.nav.beneficiaries') }} ▾
            </button>
            <div class="nav-dropdown-menu" role="menu">
                <a href="{{ route('beneficiary.request.create') }}" role="menuitem">
                    {{ __('layout.nav.submit_request') }}
                </a>
                <a href="{{ route('beneficiary.request.track') }}" role="menuitem">
                    {{ __('layout.nav.track_request') }}
                </a>
            </div>
        </div>

        <div class="nav-dropdown">
            <button class="nav-dropdown-toggle" type="button" aria-haspopup="true" aria-expanded="false">
                {{ __('layout.nav.about') }} ▾
            </button>
            <div class="nav-dropdown-menu" role="menu">
                <a href="{{ route('home') }}#how-it-works" role="menuitem">{{ __('layout.nav.how') }}</a>
                <a href="{{ route('home') }}#reports" role="menuitem">{{ __('layout.nav.transparency') }}</a>
                <a href="{{ route('home') }}#partners" role="menuitem">{{ __('layout.nav.partners') }}</a>
                <a href="{{ route('home') }}#contact" role="menuitem">{{ __('layout.nav.contact') }}</a>
            </div>
        </div>
    </nav>

    <!-- Left: Actions -->
    <div class="header-actions header-actions-jood">

        {{-- ✅ زر تبديل اللغة --}}
        @php $nextLocale = $locale === 'ar' ? 'en' : 'ar'; @endphp
        <form method="POST" action="{{ route('locale.switch') }}" style="display:inline;">
            @csrf
            <input type="hidden" name="locale" value="{{ $nextLocale }}">
            <button type="submit"
                    class="chip-btn chip-outline"
                    lang="{{ $nextLocale }}"
                    dir="{{ $nextLocale === 'ar' ? 'rtl' : 'ltr' }}">
                {{ strtoupper($nextLocale) }}
            </button>
        </form>

        @guest
            <a class="chip-btn chip-primary" href="{{ route('auth.choice') }}">{{ __('layout.nav.login') }}</a>
        @endguest

        @auth
            @if(auth()->user()->hasRole('beneficiary'))
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="chip-btn chip-outline">{{ __('layout.nav.logout') }}</button>
                </form>

            @elseif(auth()->user()->hasRole('admin'))
                <a class="chip-btn chip-primary" href="{{ route('admin.dashboard') }}">{{ __('layout.nav.admin') }}</a>

            @elseif(auth()->user()->hasRole('donor'))
                <a class="chip-btn chip-primary" href="{{ route('donor.dashboard') }}">{{ __('layout.nav.donor') }}</a>

            @elseif(auth()->user()->hasRole('partner'))
                <a class="chip-btn chip-primary" href="{{ route('partners.dashboard') }}">{{ __('layout.nav.partner') }}</a>

            @else
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="chip-btn chip-outline">{{ __('layout.nav.logout') }}</button>
                </form>
            @endif
        @endauth

        <!-- ✅ زر الهامبرغر (Tablet/Mobile) -->
        <button class="nav-toggle js-nav-toggle" aria-label="{{ __('layout.nav.mobile_toggle') }}" aria-expanded="false" type="button">
            <span class="nav-toggle-line"></span>
            <span class="nav-toggle-line"></span>
            <span class="nav-toggle-line"></span>
        </button>
    </div>
</header>

{{-- ✅ Overlay --}}
<div class="nav-overlay js-nav-overlay" aria-hidden="true"></div>

{{-- ✅ Side Drawer --}}
<aside class="side-nav js-side-nav" aria-label="{{ __('layout.nav.aria') }}">
    <div class="side-nav__header">
        <span class="side-nav__title">{{ __('layout.nav.aria') }}</span>
        <button class="side-nav__close js-nav-close" type="button" aria-label="إغلاق القائمة">✕</button>
    </div>

    <nav class="side-nav__content js-side-nav-content">
        {{-- سيتم نسخ روابط الناف تلقائيًا هنا --}}
    </nav>
</aside>
@endunless


    {{-- مساحة اختيارية للـ Hero --}}
    @yield('hero')

    <main>
        @yield('content')
    </main>

    {{-- الفوتر العام --}}
    @unless (trim((string) ($__env->yieldContent('hide_public_footer'))))
        <footer class="main-footer">
            <div class="footer-top">
                <div class="footer-col">
                    <h4>{{ __('layout.footer.about_title') }}</h4>
                    <p>{{ __('layout.footer.about_desc') }}</p>
                </div>

                <div class="footer-col">
                    <h4>{{ __('layout.footer.links_title') }}</h4>
                    <ul>
                        <li><a href="{{ route('auth.choice') }}">{{ __('layout.footer.link_auth') }}</a></li>
                        <li><a href="#reports">{{ __('layout.footer.link_reports') }}</a></li>
                        <li><a href="{{ route('terms') }}">{{ __('layout.footer.link_terms') }}</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h4>{{ __('layout.footer.apps_title') }}</h4>
                    <ul>
                        <li><a href="#">{{ __('layout.footer.ios') }}</a></li>
                        <li><a href="#">{{ __('layout.footer.android') }}</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <span>© 2025 {{ __('layout.brand_title') }}</span>
            </div>
        </footer>
    @endunless

    {{-- JavaScript الأساسي --}}
    <script src="{{ asset('assets/js/public-layout.js') }}" defer></script>

    {{-- JavaScript اختياري: سلايدر الواجهة الرئيسية --}}
    @if (file_exists(public_path('assets/js/hero-slider.js')))
        <script src="{{ asset('assets/js/hero-slider.js') }}" defer></script>
    @endif

    {{-- سكربتات إضافية لكل صفحة --}}
    @stack('scripts')

</body>
</html>