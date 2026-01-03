@extends('layouts.public')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/pages/projects.css') }}">
@endpush

@section('title', __('projects.meta_title'))

@section('content')
<div class="projects-page">

    @php
        $f = $filters ?? [];
    @endphp

    <section class="page-hero">
        <div class="container">
            <div class="hero-head">
                <h1 class="page-title">{{ __('projects.hero.title') }}</h1>
                <p class="page-subtitle">{{ __('projects.hero.subtitle') }}</p>
            </div>
        </div>
    </section>

    <section class="page-body">
        <div class="container">

            {{-- ✅ Filters --}}
            <section class="filters-shell">
                <details class="filters-details" @if(!empty(array_filter($f))) open @endif>
                    <summary class="btn outline filters-toggle">
                        <span>{{ __('projects.filters.toggle') }}</span>
                        @if(!empty(array_filter($f)))
                            <span class="filters-dot" title="{{ __('projects.filters.active_title') }}"></span>
                        @endif
                    </summary>

                    <div class="filters-card">
                        <form method="GET" action="{{ route('projects.index') }}" class="filters-form">
                            <div class="filters-grid">

                                <div class="form-group">
                                    <label for="q">{{ __('projects.filters.q.label') }}</label>
                                    <input id="q" type="text" name="q"
                                           placeholder="{{ __('projects.filters.q.ph') }}"
                                           value="{{ $f['q'] ?? '' }}">
                                </div>

                                <div class="form-group">
                                    <label for="project_type">{{ __('projects.filters.project_type.label') }}</label>
                                    <select id="project_type" name="project_type">
                                        <option value="">{{ __('projects.filters.all') }}</option>
                                        @foreach($projectTypes as $type)
                                            <option value="{{ $type->id }}" @selected(($f['project_type'] ?? '') == $type->id)>
                                                {{ $type->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="status">{{ __('projects.filters.status.label') }}</label>
                                    <select id="status" name="status">
                                        <option value="">{{ __('projects.filters.status.active_all') }}</option>
                                        <option value="planned" @selected(($f['status'] ?? '') === 'planned')>
                                            {{ __('projects.filters.status.planned') }}
                                        </option>
                                        <option value="in_progress" @selected(($f['status'] ?? '') === 'in_progress')>
                                            {{ __('projects.filters.status.in_progress') }}
                                        </option>
                                        <option value="completed" @selected(($f['status'] ?? '') === 'completed')>
                                            {{ __('projects.filters.status.completed') }}
                                        </option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="requested_type">{{ __('projects.filters.requested_type.label') }}</label>
                                    <select id="requested_type" name="requested_type">
                                        <option value="">{{ __('projects.filters.all') }}</option>
                                        <option value="money" @selected(($f['requested_type'] ?? '') === 'money')>
                                            {{ __('projects.filters.requested_type.money') }}
                                        </option>
                                        <option value="tools" @selected(($f['requested_type'] ?? '') === 'tools')>
                                            {{ __('projects.filters.requested_type.tools') }}
                                        </option>
                                        <option value="training" @selected(($f['requested_type'] ?? '') === 'training')>
                                            {{ __('projects.filters.requested_type.training') }}
                                        </option>
                                        <option value="mixed" @selected(($f['requested_type'] ?? '') === 'mixed')>
                                            {{ __('projects.filters.requested_type.mixed') }}
                                        </option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="urgency">{{ __('projects.filters.urgency.label') }}</label>
                                    <select id="urgency" name="urgency">
                                        <option value="">{{ __('projects.filters.all') }}</option>
                                        <option value="high" @selected(($f['urgency'] ?? '') === 'high')>
                                            {{ __('projects.filters.urgency.high') }}
                                        </option>
                                        <option value="medium" @selected(($f['urgency'] ?? '') === 'medium')>
                                            {{ __('projects.filters.urgency.medium') }}
                                        </option>
                                        <option value="low" @selected(($f['urgency'] ?? '') === 'low')>
                                            {{ __('projects.filters.urgency.low') }}
                                        </option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="location">{{ __('projects.filters.location.label') }}</label>
                                    <input id="location" type="text" name="location"
                                           placeholder="{{ __('projects.filters.location.ph') }}"
                                           value="{{ $f['location'] ?? '' }}">
                                </div>

                                <div class="form-group">
                                    <label for="min_budget">{{ __('projects.filters.min_budget.label') }}</label>
                                    <input id="min_budget" type="number" name="min_budget"
                                           value="{{ $f['min_budget'] ?? '' }}" min="0" step="0.01">
                                </div>

                                <div class="form-group">
                                    <label for="max_budget">{{ __('projects.filters.max_budget.label') }}</label>
                                    <input id="max_budget" type="number" name="max_budget"
                                           value="{{ $f['max_budget'] ?? '' }}" min="0" step="0.01">
                                </div>

                                <div class="form-group">
                                    <label for="sort">{{ __('projects.filters.sort.label') }}</label>
                                    <select id="sort" name="sort">
                                        <option value="latest" @selected(($f['sort'] ?? 'latest') === 'latest')>
                                            {{ __('projects.filters.sort.latest') }}
                                        </option>
                                        <option value="most_needed" @selected(($f['sort'] ?? '') === 'most_needed')>
                                            {{ __('projects.filters.sort.most_needed') }}
                                        </option>
                                        <option value="most_funded" @selected(($f['sort'] ?? '') === 'most_funded')>
                                            {{ __('projects.filters.sort.most_funded') }}
                                        </option>
                                    </select>
                                </div>

                            </div>

                            <div class="filters-actions">
                                <button type="submit" class="btn primary">{{ __('projects.filters.apply') }}</button>
                                <a href="{{ route('projects.index') }}" class="btn outline">{{ __('projects.filters.clear') }}</a>
                            </div>
                        </form>
                    </div>
                </details>
            </section>

            {{-- ✅ Projects --}}
            <section class="projects-section" aria-label="{{ __('projects.list.aria') }}">
                <div class="projects-grid">

                    @forelse ($projects as $project)
                        @php
                            $target = (float) ($project->total_budget ?? 0);
                            $collected = (float) ($project->collected_amount ?? 0);
                            $percent = $target > 0 ? min(100, round(($collected / $target) * 100)) : 0;

                            $imgs = is_array($project->main_image)
                                ? $project->main_image
                                : (empty($project->main_image) ? [] : (json_decode($project->main_image, true) ?: []));
                            $firstImg = $imgs[0] ?? null;
                        @endphp

                        <article class="project-card">

                            <a class="project-media"
                               href="{{ route('projects.show', $project->id) }}"
                               aria-label="{{ __('projects.card.view_project_aria', ['name' => $project->name]) }}">
                                @if($firstImg)
                                    <img src="{{ asset('storage/' . $firstImg) }}"
                                         alt="{{ __('projects.card.image_alt', ['name' => $project->name]) }}"
                                         loading="lazy">
                                @else
                                    <div class="project-media-placeholder" aria-hidden="true">
                                        {{ __('projects.card.no_image') }}
                                    </div>
                                @endif

                                <span class="project-badge">
                                    {{ $project->category ?? __('projects.common.small_project') }}
                                </span>
                            </a>

                            <div class="project-body">
                                <h3 class="project-title">
                                    <a href="{{ route('projects.show', $project->id) }}">
                                        {{ $project->name }}
                                    </a>
                                </h3>

                                <p class="project-desc">
                                    {{ \Illuminate\Support\Str::limit($project->description ?? '', 140) }}
                                </p>

                                @if($project->location)
                                    <p class="project-meta">
                                        <span class="meta-label">{{ __('projects.card.location') }}:</span>
                                        <span class="meta-value">{{ $project->location }}</span>
                                    </p>
                                @endif

                                <div class="project-progress" aria-label="{{ __('projects.card.progress_aria') }}">
                                    <div class="progress-top">
                                        <span>{{ __('projects.card.target') }}: <strong>{{ number_format($target, 2) }}</strong></span>
                                        <span>{{ __('projects.card.raised') }}: <strong>{{ number_format($collected, 2) }}</strong></span>
                                    </div>

                                    <div class="progress-bar" role="progressbar"
                                         aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
                                        <div class="progress-fill" style="width: {{ $percent }}%"></div>
                                    </div>

                                    <div class="progress-bottom">
                                        <span class="progress-percent">{{ $percent }}%</span>
                                    </div>
                                </div>

                                <div class="project-actions">
                                    <a href="{{ route('projects.show', $project->id) }}" class="btn outline btn-sm">
                                        {{ __('projects.card.details') }}
                                    </a>

                                    <a href="{{ route('donations.create', ['project' => $project->id]) }}" class="btn primary btn-sm">
                                        {{ __('projects.card.donate_now') }}
                                    </a>
                                </div>
                            </div>

                        </article>
                    @empty
                        <div class="empty-state">
                            <h3>{{ __('projects.empty.title') }}</h3>
                            <p>{{ __('projects.empty.desc') }}</p>
                            <a href="{{ route('projects.index') }}" class="btn outline">{{ __('projects.empty.view_all') }}</a>
                        </div>
                    @endforelse

                </div>

                @if($projects->hasPages())
                    <div class="pagination-wrapper">
                        {{ $projects->links() }}
                    </div>
                @endif
            </section>

        </div>
    </section>
</div>
@endsection