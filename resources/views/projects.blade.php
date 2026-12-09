@extends('layouts.app')

@section('title', 'Projects')

@section('content')
    @php
        $keywordMap = [];
        foreach ($projects as $project) {
            foreach (explode(',', $project->keyword ?? '') as $keyword) {
                $trimmed = trim($keyword);
                if ($trimmed === '') {
                    continue;
                }
                $key = strtolower($trimmed);
                if (! isset($keywordMap[$key])) {
                    $keywordMap[$key] = $trimmed;
                }
            }
        }
        $uniqueKeywords = array_values($keywordMap);
        sort($uniqueKeywords, SORT_NATURAL | SORT_FLAG_CASE);
    @endphp

    <main class="project-section">
        <section class="section-block" style="padding-top: 56px;">
            <div class="container">
                <div class="section-header reveal">
                    <span class="eyebrow-pill" style="align-self: flex-start;">Archive</span>
                    <h1 class="section-title" style="font-size: clamp(2.1rem, 4.4vw, 3.3rem);">Projects</h1>
                    <p class="section-subtitle">
                        Selected full-stack platforms, backend systems, and web applications. Explore more open-source work on
                        @if ($user?->github_url)
                            <a href="{{ $user->github_url }}" class="text-link" style="display: inline-flex;" target="_blank" rel="noopener noreferrer">GitHub ↗</a>.
                        @else
                            GitHub.
                        @endif
                    </p>
                </div>

                <div class="project-filter reveal" id="project-filter" role="toolbar" aria-label="Filter projects by technology">
                    <button type="button" class="filter-pill is-active" data-tag="all" aria-pressed="true">All</button>
                    @foreach ($uniqueKeywords as $keyword)
                        <button type="button" class="filter-pill"
                            data-tag="{{ strtolower($keyword) }}" aria-pressed="false">{{ $keyword }}</button>
                    @endforeach
                </div>

                <div class="projects-grid">
                    @foreach ($projects as $project)
                        @php
                            $projectTags = collect(explode(',', $project->keyword ?? ''))
                                ->map(fn ($keyword) => strtolower(trim($keyword)))
                                ->filter()
                                ->implode(',');
                        @endphp
                        <article class="spotlight-card project-card reveal" role="button" tabindex="0"
                            aria-label="View details for {{ $project->title }}"
                            data-tags="{{ $projectTags }}"
                            data-modal-title="{{ $project->title }}"
                            data-modal-image="{{ $project->image }}"
                            data-modal-images="{{ json_encode($project->all_images_data) }}"
                            data-modal-description="{{ $project->description }}"
                            data-modal-tags="{{ $project->keyword }}"
                            data-modal-url="{{ $project->url }}"
                            data-modal-github="{{ $project->github_url }}">
                            <div class="project-thumb-wrap">
                                <x-picture
                                    :src="'storage/' . $project->image"
                                    :alt="$project->title . ' preview'"
                                    class="project-thumb-img"
                                    width="640"
                                    height="400"
                                    :widths="[400, 800, 1200]"
                                    sizes="(max-width: 767px) 100vw, 520px"
                                    loading="lazy"
                                    decoding="async"
                                />
                                @if (count($project->all_images) > 1)
                                    <span class="card-gallery-badge" aria-label="{{ count($project->all_images) }} pictures in gallery">
                                        {{ count($project->all_images) }} shots
                                    </span>
                                @endif
                            </div>

                            <div class="project-body">
                                <div class="project-head">
                                    <h2 class="project-title">{{ $project->title }}</h2>
                                    <div class="project-links">
                                        @if ($project->url)
                                            <a href="{{ $project->url }}" class="project-icon-link" aria-label="Visit {{ $project->title }} live site"
                                                target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()">
                                                <x-app-icon name="external-link" width="15px" height="15px" />
                                            </a>
                                        @endif
                                        @if ($project->github_url)
                                            <a href="{{ $project->github_url }}" class="project-icon-link" aria-label="View {{ $project->title }} on GitHub"
                                                target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()">
                                                <x-app-icon name="github" width="15px" height="15px" />
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <p class="project-desc">{{ $project->description }}</p>

                                <div class="tag-row">
                                    @foreach (explode(',', $project->keyword ?? '') as $keyword)
                                        @if (trim($keyword) !== '')
                                            <span class="tech-tag">{{ trim($keyword) }}</span>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    @include('partials.project-modal')
@endsection
