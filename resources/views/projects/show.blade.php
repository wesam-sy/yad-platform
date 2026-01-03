@extends('layouts.public')

@section('title', ($project->name ?? __('project_details.common.project')) . ' - ' . __('project_details.meta_title_suffix'))

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/pages/project-details.css') }}">
@endpush

@section('content')

@php
    $imgs = is_array($project->main_image)
        ? $project->main_image
        : (empty($project->main_image) ? [] : (json_decode($project->main_image, true) ?: []));

    $firstImg = $imgs[0] ?? null;
@endphp

<section class="modules-section project-details-section">
    <div class="project-details-header">
        <h1>{{ $project->name }}</h1>

        <p class="project-type">
            {{ $project->category ?? __('project_details.common.small_project') }}

            @if(optional($project->projectType)->name)
                — {{ optional($project->projectType)->name }}
            @endif
        </p>

        @if($project->location)
            <p class="project-location">
                📍 {{ $project->location }}
            </p>
        @endif
    </div>

    <div class="project-details-grid">
        <div class="project-main-column">

            @if($firstImg)
                <div class="project-main-image-wrapper">
                    <img
                        id="mainProjectImage"
                        src="{{ asset('storage/' . $firstImg) }}"
                        alt="{{ __('project_details.images.main_alt', ['name' => $project->name]) }}"
                        class="project-main-image"
                        loading="lazy"
                    >
                </div>

                @if(count($imgs) > 1)
                    <div class="project-thumbs" style="display:flex; gap:8px; flex-wrap:wrap; margin-top:10px;">
                        @foreach($imgs as $img)
                            <button
                                type="button"
                                class="project-thumb-btn"
                                onclick="document.getElementById('mainProjectImage').src='{{ asset('storage/' . $img) }}'"
                                style="padding:0;border:none;background:transparent;cursor:pointer;"
                                aria-label="{{ __('project_details.images.change_aria') }}"
                            >
                                <img
                                    src="{{ asset('storage/' . $img) }}"
                                    alt=""
                                    style="width:70px;height:70px;object-fit:cover;border-radius:10px;border:1px solid #e5e7eb;"
                                    loading="lazy"
                                >
                            </button>
                        @endforeach
                    </div>
                @endif
            @endif

            <h2>{{ __('project_details.sections.description_title') }}</h2>
            <p class="project-description">
                {{ $project->description ?: __('project_details.sections.no_description') }}
            </p>

            @if($project->start_date || $project->end_date)
                <div class="project-dates">
                    @if($project->start_date)
                        <span>{{ __('project_details.dates.start') }}: {{ $project->start_date }}</span>
                    @endif
                    @if($project->end_date)
                        <span>{{ __('project_details.dates.end') }}: {{ $project->end_date }}</span>
                    @endif
                </div>
            @endif
        </div>

        <aside class="project-side-column">
            <div class="project-funding-card">
                <h3>{{ __('project_details.funding.title') }}</h3>

                <div class="funding-row">
                    <span>{{ __('project_details.funding.target') }}:</span>
                    <strong>{{ number_format($target, 2) }}</strong>
                </div>

                <div class="funding-row">
                    <span>{{ __('project_details.funding.collected') }}:</span>
                    <strong>{{ number_format($collected, 2) }}</strong>
                </div>

                @php
                    $percentValue = is_numeric($percent) ? (float) $percent : 0.0;
                    $percentLabel = number_format($percentValue, 2);

                    $progressWidth = 0.0;
                    if ($percentValue > 0 && $percentValue < 1) {
                        $progressWidth = 1.0;
                    } else {
                        $progressWidth = $percentValue;
                    }
                @endphp

                <div class="funding-progress">
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $progressWidth }}%;"></div>
                    </div>

                    <span class="progress-percent">{{ $percentLabel }}%</span>

                    @if($percentValue > 0 && $percentValue < 1)
                        <div style="margin-top:6px; font-size:0.8rem; color:#6b7280;">
                            {{ __('project_details.funding.less_than_1') }}
                        </div>
                    @endif
                </div>

                <div class="project-status">
                    <span>{{ __('project_details.status.label') }}:</span>
                    <strong>{{ $project->status }}</strong>
                </div>

                <a href="{{ route('auth.choice', ['project' => $project->id]) }}"
                   class="btn primary btn-block">
                    {{ __('project_details.actions.donate') }}
                </a>
            </div>

            <a href="{{ route('projects.index') }}" class="btn outline btn-block" style="margin-top: 12px;">
                {{ __('project_details.actions.back') }}
            </a>
        </aside>
    </div>
</section>

@endsection