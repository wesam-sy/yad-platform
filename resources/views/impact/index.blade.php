@extends('layouts.public')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/impact.css') }}">
@endpush

@section('title', __('impact.meta_title'))

@section('content')

@php
    $totalDonations      = (float) ($totalDonations ?? 0);
    $paidDonationsCount  = (int)   ($paidDonationsCount ?? 0);
    $fundedProjectsCount = (int)   ($fundedProjectsCount ?? 0);
    $latestDonations     = $latestDonations ?? collect();
    $topProjects         = $topProjects ?? collect();
@endphp

<div class="impact-page">

    <div class="impact-hero">
        <h1>{{ __('impact.hero.title') }}</h1>

        <p>{!! __('impact.hero.desc') !!}</p>

        <p class="impact-note">{!! __('impact.hero.note') !!}</p>
    </div>

    <div class="impact-grid">
        <div class="impact-card">
            <span class="label">{{ __('impact.stats.total_paid.label') }}</span>
            <span class="value">{{ number_format($totalDonations, 2) }}</span>
            <span class="hint">{{ __('impact.stats.total_paid.hint') }}</span>
        </div>

        <div class="impact-card">
            <span class="label">{{ __('impact.stats.count_paid.label') }}</span>
            <span class="value">{{ number_format($paidDonationsCount) }}</span>
            <span class="hint">{{ __('impact.stats.count_paid.hint') }}</span>
        </div>

        <div class="impact-card">
            <span class="label">{{ __('impact.stats.funded_projects.label') }}</span>
            <span class="value">{{ number_format($fundedProjectsCount) }}</span>
            <span class="hint">{{ __('impact.stats.funded_projects.hint') }}</span>
        </div>
    </div>

    <div class="impact-section">
        <div class="impact-section-header">
            <div>
                <h2>{{ __('impact.top_projects.title') }}</h2>
                <div class="sub">{{ __('impact.top_projects.sub') }}</div>
            </div>
            <a class="btn outline btn-sm" href="{{ route('projects.index') }}">
                {{ __('impact.top_projects.view_all') }}
            </a>
        </div>

        @if($topProjects->count() === 0)
            <div class="impact-empty">
                {!! __('impact.top_projects.empty') !!}
            </div>
        @else
            <div class="impact-top-grid">
                @foreach($topProjects as $p)
                    @php
                        $collected = (float) ($p->collected_amount ?? 0);
                        $target    = (float) ($p->total_budget ?? 0);
                        $percent   = $target > 0 ? min(100, (int) round(($collected / $target) * 100)) : 0;
                    @endphp

                    <div class="impact-project">
                        <h3>{{ $p->name }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($p->description ?? '', 140) }}</p>

                        <div class="impact-progress">
                            <div class="row">
                                <span>
                                    {{ __('impact.top_projects.raised') }}:
                                    <strong>{{ number_format($collected, 2) }}</strong>
                                </span>
                                <span><strong>{{ $percent }}%</strong></span>
                            </div>

                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $percent }}%;"></div>
                            </div>
                        </div>

                        <div style="margin-top:10px; display:flex; gap:8px; flex-wrap:wrap;">
                            <a class="btn primary btn-sm" href="{{ route('donations.create', ['project' => $p->id]) }}">
                                {{ __('impact.top_projects.donate') }}
                            </a>

                            <a class="btn outline btn-sm" href="{{ route('projects.show', $p) }}">
                                {{ __('impact.top_projects.details') }}
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="impact-section">
        <div class="impact-section-header">
            <div>
                <h2>{{ __('impact.latest.title') }}</h2>
                <div class="sub">{{ __('impact.latest.sub') }}</div>
            </div>
        </div>

        @if($latestDonations->count() === 0)
            <div class="impact-empty">
                {!! __('impact.latest.empty') !!}
            </div>
        @else
            <div class="impact-table-wrap">
                <table class="dash-table">
                    <thead>
                        <tr>
                            <th>{{ __('impact.latest.table.id') }}</th>
                            <th>{{ __('impact.latest.table.project') }}</th>
                            <th>{{ __('impact.latest.table.amount') }}</th>
                            <th>{{ __('impact.latest.table.date') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestDonations as $d)
                            <tr>
                                <td>{{ $d->id }}</td>
                                <td>{{ $d->project?->name ?? __('impact.latest.dash') }}</td>
                                <td>{{ number_format((float) $d->amount, 2) }}</td>
                                <td>{{ optional($d->created_at)->format('Y-m-d H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection