@extends('layouts.app')

@section('title', 'About')

@section('content')
    @php
        $siteName = $user?->name ?? 'Abdulaziz Shewabu Redi';
        $siteTitle = $user?->title ?? 'Full-Stack Software Engineer (Backend-Heavy)';
        $siteBio = $user?->bio ?: 'Full-stack software engineer focused on scalable backend architectures, clean APIs, and modern web applications.';
        $telegramUrl = $user?->instagram_url ?: ($user?->insta_url ?? '');

        $languageLabels = [
            'am' => 'Amharic',
            'en' => 'English',
            'ar' => 'Arabic',
            'om' => 'Oromo',
            'fr' => 'French',
        ];
        $hobbyLabels = [
            'wrt' => 'Writing',
            'video' => 'Video Editing',
            'Photo' => 'Photography & Editing',
        ];
    @endphp

    <main>
        <section class="section-block" style="padding-top: 56px;">
            <div class="container">
                <div class="section-header reveal">
                    <span class="eyebrow-pill" style="align-self: flex-start;">About Me</span>
                    <h1 class="section-title" style="font-size: clamp(2.1rem, 4.4vw, 3.3rem);">
                        {{ $siteName }}
                    </h1>
                    <p class="hero-role">{{ $siteTitle }}</p>
                </div>

                <div class="about-hero-grid reveal">
                    <div class="spotlight-card about-avatar-card">
                        @if ($user?->hero_gif)
                            <x-picture
                                :src="'storage/' . $user->hero_gif"
                                :alt="$siteName"
                                width="400"
                                height="400"
                                :widths="[400, 700]"
                                sizes="(max-width: 839px) 100vw, 280px"
                                loading="eager"
                                decoding="async"
                            />
                        @endif
                    </div>

                    <div class="spotlight-card" style="padding: 28px; display: flex; flex-direction: column; justify-content: space-between;">
                        <div>
                            <h2 style="font-size: 1.4rem; margin-bottom: 12px;">Background &amp; Engineering Philosophy</h2>
                            <p style="color: var(--text-secondary); line-height: 1.72; font-size: 0.98rem;">
                                {{ $siteBio }}
                            </p>
                        </div>

                        <div class="about-meta-grid">
                            <div class="about-meta-item">
                                <div class="bento-label">Location</div>
                                <div style="font-weight: 600; margin-top: 4px;">{{ $user?->location ?? 'Addis Ababa' }}</div>
                            </div>
                            <div class="about-meta-item">
                                <div class="bento-label">Languages</div>
                                <div style="font-weight: 600; margin-top: 4px;">
                                    {{ collect($user?->languages ?? [])->map(fn ($l) => $languageLabels[$l] ?? strtoupper($l))->implode(', ') ?: 'English, Amharic' }}
                                </div>
                            </div>
                            <div class="about-meta-item">
                                <div class="bento-label">Outside Code</div>
                                <div style="font-weight: 600; margin-top: 4px;">
                                    {{ collect($user?->hobbies ?? [])->map(fn ($h) => $hobbyLabels[$h] ?? $h)->implode(', ') ?: 'Writing, Video, Photo' }}
                                </div>
                            </div>
                        </div>

                        <div class="hero-actions" style="margin-top: 20px;">
                            @if ($user?->email)
                                <button type="button" class="btn btn-primary" data-copy-email="{{ $user->email }}">
                                    <x-app-icon name="copy" width="16px" height="16px" />
                                    <span>Copy Email</span>
                                </button>
                            @endif
                            @if ($user?->resume_path)
                                <a href="{{ asset('storage/' . $user->resume_path) }}" class="btn btn-secondary" target="_blank" rel="noopener noreferrer">
                                    <x-app-icon name="download" width="16px" height="16px" />
                                    <span>Download Resume</span>
                                </a>
                            @endif
                            @if ($user?->linkedin_url)
                                <a href="{{ $user->linkedin_url }}" class="btn btn-ghost" target="_blank" rel="noopener noreferrer">
                                    <x-app-icon name="linkedin" width="16px" height="16px" />
                                    <span>LinkedIn</span>
                                </a>
                            @endif
                            @if ($telegramUrl)
                                <a href="{{ $telegramUrl }}" class="btn btn-ghost" target="_blank" rel="noopener noreferrer">
                                    <x-app-icon name="telegram" width="16px" height="16px" />
                                    <span>Telegram</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Experience --}}
        <section class="section-block" style="padding-top: 16px;" id="experience">
            <div class="container">
                <div class="section-header reveal">
                    <span class="eyebrow-pill" style="align-self: flex-start;">Career</span>
                    <h2 class="section-title">Experience</h2>
                </div>

                <div class="timeline-list">
                    @foreach ($experiences as $experience)
                        <article class="spotlight-card timeline-card reveal">
                            <div>
                                <div class="timeline-date">{{ $experience->start_date }} — {{ $experience->end_date }}</div>
                                @if ($experience->job_type)
                                    <span class="timeline-badge">{{ $experience->job_type }}</span>
                                @endif
                            </div>
                            <div>
                                <h3 class="timeline-role">{{ $experience->role }}</h3>
                                @if ($experience->company_url)
                                    <a href="{{ $experience->company_url }}" class="timeline-company" target="_blank" rel="noopener noreferrer">
                                        {{ $experience->company }} ↗
                                    </a>
                                @else
                                    <span class="timeline-company">{{ $experience->company }}</span>
                                @endif

                                @foreach ($experience->tasks as $taskGroup)
                                    <div class="timeline-tasks-group">
                                        @if ($taskGroup->title)
                                            <h4 class="timeline-subheading">{{ $taskGroup->title }}</h4>
                                        @endif
                                        <ul class="timeline-bullets">
                                            @foreach (explode('.', $taskGroup->tasks ?? '') as $taskItem)
                                                @if (trim($taskItem))
                                                    <li>{{ trim($taskItem) }}.</li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Education --}}
        <section class="section-block" style="padding-top: 16px;" id="education">
            <div class="container">
                <div class="section-header reveal">
                    <span class="eyebrow-pill" style="align-self: flex-start;">Academic</span>
                    <h2 class="section-title">Education</h2>
                </div>

                <div class="timeline-list">
                    @foreach ($educations as $education)
                        <article class="spotlight-card timeline-card reveal">
                            <div>
                                <div class="timeline-date">Degree</div>
                                <span class="timeline-badge">University</span>
                            </div>
                            <div>
                                <h3 class="timeline-role">{{ $education->education_degree }}</h3>
                                <p class="timeline-company">{{ $education->education_location }}</p>
                                @if ($education->achievements)
                                    <div class="timeline-tasks-group">
                                        <h4 class="timeline-subheading">Highlights &amp; Research</h4>
                                        <ul class="timeline-bullets">
                                            @foreach (explode(',', $education->achievements) as $achievement)
                                                @if (trim($achievement))
                                                    <li>{{ trim($achievement) }}</li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Tech Stack --}}
        <section class="section-block" style="padding-top: 16px;" id="tech-stack">
            <div class="container">
                <div class="section-header reveal">
                    <span class="eyebrow-pill" style="align-self: flex-start;">Tooling</span>
                    <h2 class="section-title">Tech Stack</h2>
                </div>

                <div class="stack-grid reveal">
                    @foreach ($techstasks as $item)
                        <a href="{{ $item->url ?: '#' }}" class="stack-chip" @if($item->url) target="_blank" rel="noopener noreferrer" @endif>
                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" width="20" height="20" loading="lazy" decoding="async">
                            @endif
                            <span>{{ $item->name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    </main>
@endsection
