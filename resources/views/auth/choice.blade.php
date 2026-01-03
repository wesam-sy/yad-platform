@extends('layouts.public')

@section('title', __('auth_choice.meta_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/auth.css') }}">
@endpush

@section('content')

@php
    $locale = app()->getLocale();
    $isRtl = in_array($locale, ['ar', 'fa', 'ur']);
@endphp

<div class="auth-page" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">

    {{-- Background circles --}}
    <div class="auth-bg-circle circle-1"></div>
    <div class="auth-bg-circle circle-2"></div>
    <div class="auth-bg-circle circle-3"></div>

    <div class="auth-card">

        <div class="auth-header">
            <h1>{{ __('auth_choice.header.title') }}</h1>
            <p>{{ __('auth_choice.header.subtitle') }}</p>
        </div>

        <div class="auth-options">

            {{-- Donor --}}
            <div class="auth-option auth-option-donor">
                <div>
                    <div class="auth-option-header">
                        <div class="auth-icon-circle">🤝</div>
                        <div>
                            <h2>{{ __('auth_choice.donor.title') }}</h2>
                            <span>{{ __('auth_choice.donor.subtitle') }}</span>
                        </div>
                    </div>

                    <ul class="auth-option-list">
                        <li>{{ __('auth_choice.donor.li1') }}</li>
                        <li>{{ __('auth_choice.donor.li2') }}</li>
                        <li>{{ __('auth_choice.donor.li3') }}</li>
                    </ul>
                </div>

                <div class="auth-actions">
                    <a href="{{ route('donor.register') }}" class="btn primary auth-btn-main">
                        {{ __('auth_choice.donor.cta_register') }}
                    </a>

                    <a href="{{ route('login') }}" class="auth-link">
                        {{ __('auth_choice.common.have_account') }} <span>{{ __('auth_choice.common.login') }}</span>
                    </a>
                </div>
            </div>

            {{-- Beneficiary --}}
            <div class="auth-option auth-option-organization">
                <div>
                    <div class="auth-option-header">
                        <div class="auth-icon-circle">🧑‍🔧</div>
                        <div>
                            <h2>{{ __('auth_choice.beneficiary.title') }}</h2>
                            <span>{{ __('auth_choice.beneficiary.subtitle') }}</span>
                        </div>
                    </div>

                    <ul class="auth-option-list">
                        <li>{{ __('auth_choice.beneficiary.li1') }}</li>
                        <li>{{ __('auth_choice.beneficiary.li2') }}</li>
                        <li>{{ __('auth_choice.beneficiary.li3') }}</li>
                    </ul>
                </div>

                <div class="auth-actions">
                    <a href="{{ route('beneficiary.request.create') }}" class="btn outline auth-btn-main">
                        {{ __('auth_choice.beneficiary.cta') }}
                    </a>

                    <a href="{{ route('login') }}" class="auth-link">
                        {{ __('auth_choice.common.have_account') }} <span>{{ __('auth_choice.common.login') }}</span>
                    </a>
                </div>
            </div>

            {{-- Partner --}}
            <div class="auth-option auth-option-organization">
                <div>
                    <div class="auth-option-header">
                        <div class="auth-icon-circle">🏢</div>
                        <div>
                            <h2>{{ __('auth_choice.partner.title') }}</h2>
                            <span>{{ __('auth_choice.partner.subtitle') }}</span>
                        </div>
                    </div>

                    <ul class="auth-option-list">
                        <li>{{ __('auth_choice.partner.li1') }}</li>
                        <li>{{ __('auth_choice.partner.li2') }}</li>
                        <li>{{ __('auth_choice.partner.li3') }}</li>
                    </ul>
                </div>

                <div class="auth-actions">
                    <a href="{{ route('partners.register') }}" class="btn outline auth-btn-main">
                        {{ __('auth_choice.partner.cta_register') }}
                    </a>

                    <a href="{{ route('login') }}" class="auth-link">
                        {{ __('auth_choice.partner.have_account') }} <span>{{ __('auth_choice.common.login') }}</span>
                    </a>
                </div>
            </div>

        </div>

        <div class="auth-footer-links">
            <a href="{{ route('home') }}">{{ __('auth_choice.footer.home') }}</a>
            <a href="{{ route('terms') }}">{{ __('auth_choice.footer.terms') }}</a>
        </div>

    </div>
</div>

<div class="auth-footer">
    <span>{{ __('auth_choice.footer.copyright') }}</span>
    <span>{{ __('auth_choice.footer.rights') }}</span>
</div>

@endsection