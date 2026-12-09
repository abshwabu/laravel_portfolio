@extends('layouts.app')

@section('title', 'Home')

@section('content')
    @php
        $siteName = $user?->name ?? 'Abdulaziz Shewabu Redi';
        $siteHandle = $user?->username ?? 'abshwabu';
        $siteTitle = $user?->title ?? 'Full-Stack Software Engineer (Backend-Heavy)';
        $siteTagline = $user?->tagline ?: 'Engineering resilient backend systems & modern web products.';
        $siteBio = $user?->bio ?: 'I design and build scalable web applications, clean APIs, and production-ready platforms with Laravel, PHP, Python, and modern JavaScript.';
        $availability = $user?->availability_status ?: 'Open to roles & select freelance';
        $telegramUrl = $user?->instagram_url ?: ($user?->insta_url ?? '');
    @endphp

    <main>
        {{-- Editorial Split Hero + Interactive Bento Snapshot --}}
        <section class="hero-section">
            <div class="container">
                <div class="hero-grid">
                    <div class="hero-copy">
                        <span class="status-pill">
                            <span class="status-dot" aria-hidden="true"></span>
                            <span>{{ $availability }}</span>
                        </span>

                        <div>
                            <p class="hero-role">{{ $siteTitle }}</p>
                            <h1 class="hero-headline" style="margin-top: 8px;">
                                <span class="accent-gradient">{{ $siteTagline }}</span>
                            </h1>
                        </div>

                        <p class="hero-bio">{{ $siteBio }}</p>

                        <div class="hero-actions">
                            <a href="#selected-work" class="btn btn-primary">
                                <span>Selected Work</span>
                                <x-app-icon name="arrow-right" width="16px" height="16px" />
                            </a>

                            @if ($user?->email)
                                <button type="button" class="btn btn-secondary" data-copy-email="{{ $user->email }}">
                                    <x-app-icon name="copy" width="16px" height="16px" />
                                    <span>Copy Email</span>
                                </button>
                            @endif

                            @if ($user?->resume_path)
                                <a href="{{ asset('storage/' . $user->resume_path) }}" class="btn btn-ghost" target="_blank" rel="noopener noreferrer">
                                    <x-app-icon name="download" width="16px" height="16px" />
                                    <span>Resume</span>
                                </a>
                            @endif
                        </div>

                        <div class="hero-socials" aria-label="Social links">
                            @if ($user?->github_url)
                                <a href="{{ $user->github_url }}" class="social-pill" aria-label="GitHub" target="_blank" rel="noopener noreferrer">
                                    <x-app-icon name="github" width="18px" height="18px" />
                                </a>
                            @endif
                            @if ($user?->linkedin_url)
                                <a href="{{ $user->linkedin_url }}" class="social-pill" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer">
                                    <x-app-icon name="linkedin" width="18px" height="18px" />
                                </a>
                            @endif
                            @if ($telegramUrl)
                                <a href="{{ $telegramUrl }}" class="social-pill" aria-label="Telegram" target="_blank" rel="noopener noreferrer">
                                    <x-app-icon name="telegram" width="18px" height="18px" />
                                </a>
                            @endif
                            @if ($user?->email)
                                <a href="mailto:{{ $user->email }}" class="social-pill" aria-label="Email">
                                    <x-app-icon name="envelope" width="18px" height="18px" />
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="hero-bento">
                        <div class="spotlight-card bento-portrait-card">
                            <div class="bento-portrait-frame">
                                @if ($user?->hero_gif)
                                    <x-picture
                                        :src="'storage/' . $user->hero_gif"
                                        :alt="$siteName"
                                        width="700"
                                        height="480"
                                        :widths="[400, 700]"
                                        sizes="(max-width: 640px) 100vw, 440px"
                                        loading="eager"
                                        fetchpriority="high"
                                        decoding="sync"
                                    />
                                @endif
                                <div class="bento-portrait-overlay">
                                    <div>
                                        <div class="bento-portrait-name">{{ $siteName }}</div>
                                        <div class="bento-portrait-handle">{{ '@' . $siteHandle }}</div>
                                    </div>
                                    <span class="eyebrow-pill" style="background: rgba(255,255,255,0.06); border-color: rgba(255,255,255,0.12); color: #E4E4E7;">
                                        EAT · UTC+3
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="spotlight-card bento-tile">
                            <span class="bento-label">Local Time</span>
                            <div class="bento-clock" id="local-clock" data-tz="Africa/Addis_Ababa">--:--</div>
                            <span class="bento-meta">{{ $user?->location ?? 'Addis Ababa' }}, ET</span>
                        </div>

                        <div class="spotlight-card bento-tile">
                            <span class="bento-label">Engineering Stack</span>
                            <div class="bento-value">{{ $stats['technologies'] ?? 20 }}+ Tools</div>
                            <span class="bento-meta">{{ $stats['experiences'] ?? 3 }} roles · {{ $stats['certificates'] ?? 3 }} certs</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Selected Work --}}
        <section class="section-block" id="selected-work">
            <div class="container">
                <div class="section-header-row reveal">
                    <div>
                        <span class="eyebrow-pill">Selected Work</span>
                        <h2 class="section-title" style="margin-top: 12px;">Projects built for real-world scale</h2>
                        <p class="section-subtitle" style="margin-top: 8px;">
                            Production web platforms, admin systems, and full-stack applications. Click any project to inspect screenshots and details.
                        </p>
                    </div>
                    <a href="{{ route('projects') }}" class="text-link">
                        <span>All projects</span>
                        <x-app-icon name="arrow-right" width="16px" height="16px" />
                    </a>
                </div>

                <div class="projects-grid">
                    @foreach ($projects as $project)
                        <article class="spotlight-card project-card reveal" role="button" tabindex="0"
                            aria-label="View details for {{ $project->title }}"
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
                                    <h3 class="project-title">{{ $project->title }}</h3>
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

        {{-- Engineering Pillars / Builder Focus --}}
        <section class="section-block">
            <div class="container">
                <div class="section-header reveal">
                    <span class="eyebrow-pill" style="align-self: flex-start;">Craft &amp; Focus</span>
                    <h2 class="section-title">How I engineer software</h2>
                </div>

                <div class="pillars-grid">
                    <div class="spotlight-card pillar-card reveal">
                        <span class="pillar-icon">
                            <x-app-icon name="server" width="20px" height="20px" />
                        </span>
                        <h3 class="pillar-title">Backend Systems &amp; APIs</h3>
                        <p class="pillar-desc">
                            Clean domain models, resilient Laravel &amp; PHP architectures, relational database design, and RESTful APIs built to scale without fragility.
                        </p>
                    </div>

                    <div class="spotlight-card pillar-card reveal">
                        <span class="pillar-icon">
                            <x-app-icon name="layers" width="20px" height="20px" />
                        </span>
                        <h3 class="pillar-title">Full-Stack Web Products</h3>
                        <p class="pillar-desc">
                            End-to-end product execution — from Filament admin panels and Livewire workflows to responsive, accessible interfaces with crisp performance.
                        </p>
                    </div>

                    <div class="spotlight-card pillar-card reveal">
                        <span class="pillar-icon">
                            <x-app-icon name="sparkles" width="20px" height="20px" />
                        </span>
                        <h3 class="pillar-title">Independent Builder Mindset</h3>
                        <p class="pillar-desc">
                            Pragmatic shipping, ownership from schema to deployment, and continuous exploration across Python, Node.js, mobile, and modern developer tooling.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- Experience Snapshot --}}
        @if ($experiences->isNotEmpty())
            <section class="section-block" id="experience">
                <div class="container">
                    <div class="section-header-row reveal">
                        <div>
                            <span class="eyebrow-pill">Experience</span>
                            <h2 class="section-title" style="margin-top: 12px;">Where I've shipped</h2>
                        </div>
                        <a href="{{ route('about') }}" class="text-link">
                            <span>Full background &amp; education</span>
                            <x-app-icon name="arrow-right" width="16px" height="16px" />
                        </a>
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
        @endif

        {{-- Tech Stack --}}
        @if ($techStacks->isNotEmpty())
            <section class="section-block" id="stack">
                <div class="container">
                    <div class="section-header reveal">
                        <span class="eyebrow-pill" style="align-self: flex-start;">Tooling</span>
                        <h2 class="section-title">Technologies I work with</h2>
                    </div>

                    <div class="stack-grid reveal">
                        @foreach ($techStacks as $item)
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
        @endif

        {{-- Contact CTA Banner --}}
        <section class="section-block" id="contact">
            <div class="container">
                <div class="spotlight-card cta-banner reveal">
                    <span class="status-pill">
                        <span class="status-dot" aria-hidden="true"></span>
                        <span>Let's build something remarkable</span>
                    </span>
                    <h2 class="cta-title">Looking for a backend-strong full-stack engineer?</h2>
                    <p class="cta-desc">
                        Whether you're hiring for an engineering team, scoping a web platform, or want to collaborate on a product — my inbox is open.
                    </p>
                    <div class="cta-actions">
                        @if ($user?->email)
                            <a href="mailto:{{ $user->email }}" class="btn btn-primary">
                                <x-app-icon name="envelope" width="16px" height="16px" />
                                <span>Email Me</span>
                            </a>
                            <button type="button" class="btn btn-secondary" data-copy-email="{{ $user->email }}">
                                <x-app-icon name="copy" width="16px" height="16px" />
                                <span>{{ $user->email }}</span>
                            </button>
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
        </section>
    </main>

    @include('partials.project-modal')
@endsection
