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

        {{-- Let's Build Together + Free Consulting Calendar --}}
        <section class="section-block" id="contact">
            <div class="container">
                <div class="spotlight-card booking-shell reveal" id="consulting-booking"
                    data-slots-url="{{ route('consultations.slots') }}"
                    data-store-url="{{ route('consultations.store') }}">
                    <div class="booking-intro">
                        <span class="status-pill" style="align-self: flex-start;">
                            <span class="status-dot" aria-hidden="true"></span>
                            <span>Let's build together</span>
                        </span>

                        <h2 class="booking-title">Book a free 30-min consulting call</h2>
                        <p class="booking-desc">
                            Scoping a web application, reviewing a Laravel/backend architecture, or exploring an engineering role? Pick a date and time that works for you — no strings attached.
                        </p>

                        <div class="booking-meta-pills">
                            <span class="eyebrow-pill">30 min</span>
                            <span class="eyebrow-pill">100% Free</span>
                            <span class="eyebrow-pill">EAT · UTC+3</span>
                        </div>

                        <ul class="booking-highlights">
                            <li>Backend &amp; database architecture review</li>
                            <li>MVP scoping, tech stack &amp; timeline planning</li>
                            <li>Full-time, contract, or collaboration chat</li>
                        </ul>

                        <div class="booking-direct">
                            <span class="bento-label">Or reach out directly</span>
                            <div class="booking-direct-actions">
                                @if ($user?->email)
                                    <a href="mailto:{{ $user->email }}" class="btn btn-secondary">
                                        <x-app-icon name="envelope" width="16px" height="16px" />
                                        <span>Email Me</span>
                                    </a>
                                    <button type="button" class="btn btn-ghost" data-copy-email="{{ $user->email }}">
                                        <x-app-icon name="copy" width="16px" height="16px" />
                                        <span>Copy Email</span>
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

                    <div class="booking-widget">
                        <div class="booking-panel" id="booking-form-panel">
                            <div class="cal-header">
                                <h3 class="cal-month-label" id="cal-month-label">Select a date</h3>
                                <div class="cal-nav">
                                    <button type="button" class="icon-btn cal-nav-btn" id="cal-prev" aria-label="Previous month">&lsaquo;</button>
                                    <button type="button" class="icon-btn cal-nav-btn" id="cal-next" aria-label="Next month">&rsaquo;</button>
                                </div>
                            </div>

                            <div class="cal-weekdays" aria-hidden="true">
                                <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
                            </div>
                            <div class="cal-grid" id="cal-grid" role="grid" aria-label="Consulting date calendar"></div>

                            <div class="slots-block">
                                <div class="slots-header">
                                    <span class="bento-label" id="slots-date-label">Available times (EAT)</span>
                                </div>
                                <div class="slots-grid" id="slots-grid"></div>
                            </div>

                            <form class="booking-form" id="booking-form" novalidate>
                                <input type="hidden" name="booking_date" id="booking-date-input">
                                <input type="hidden" name="time_slot" id="booking-slot-input">

                                <div class="booking-form-row">
                                    <label class="field">
                                        <span class="field-label">Your Name</span>
                                        <input type="text" name="name" class="field-input" placeholder="Jane Doe" required autocomplete="name">
                                    </label>
                                    <label class="field">
                                        <span class="field-label">Email</span>
                                        <input type="email" name="email" class="field-input" placeholder="jane@company.com" required autocomplete="email">
                                    </label>
                                </div>

                                <label class="field">
                                    <span class="field-label">Topic</span>
                                    <select name="topic" class="field-input">
                                        <option value="Project Scoping & MVP Consultation">Project Scoping &amp; MVP Consultation</option>
                                        <option value="Backend / Laravel Architecture Review">Backend / Laravel Architecture Review</option>
                                        <option value="Engineering Role / Hiring Chat">Engineering Role / Hiring Chat</option>
                                        <option value="General Technical Consulting">General Technical Consulting</option>
                                    </select>
                                </label>

                                <label class="field">
                                    <span class="field-label">Short Note <span style="color: var(--text-muted);">(optional)</span></span>
                                    <textarea name="notes" class="field-input field-textarea" rows="2" placeholder="Share a link or quick context about what you're building..."></textarea>
                                </label>

                                <p class="booking-error" id="booking-error" hidden></p>

                                <button type="submit" class="btn btn-primary booking-submit" id="booking-submit">
                                    <span>Confirm Free Consulting Call</span>
                                    <x-app-icon name="arrow-right" width="16px" height="16px" />
                                </button>
                            </form>
                        </div>

                        <div class="booking-success" id="booking-success" hidden>
                            <span class="status-pill">
                                <span class="status-dot" aria-hidden="true"></span>
                                <span>Booking Confirmed</span>
                            </span>
                            <h3 class="booking-success-title">You're on the calendar!</h3>
                            <p class="booking-success-meta" id="booking-success-meta"></p>
                            <p class="booking-desc" style="font-size: 0.92rem;">
                                I'll follow up by email with a meeting link ahead of our call.
                            </p>
                            <button type="button" class="btn btn-secondary" id="booking-reset">
                                Book another slot
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    @include('partials.project-modal')

    <script>
        (function () {
            const bookingShell = document.getElementById("consulting-booking");
            if (!bookingShell || bookingShell.dataset.initialized === "1") return;
            bookingShell.dataset.initialized = "1";

            const slotsUrl = bookingShell.dataset.slotsUrl;
            const storeUrl = bookingShell.dataset.storeUrl;
            const calMonthLabel = document.getElementById("cal-month-label");
            const calGrid = document.getElementById("cal-grid");
            const calPrev = document.getElementById("cal-prev");
            const calNext = document.getElementById("cal-next");
            const slotsGrid = document.getElementById("slots-grid");
            const slotsDateLabel = document.getElementById("slots-date-label");
            const bookingForm = document.getElementById("booking-form");
            const bookingDateInput = document.getElementById("booking-date-input");
            const bookingSlotInput = document.getElementById("booking-slot-input");
            const bookingError = document.getElementById("booking-error");
            const bookingSubmit = document.getElementById("booking-submit");
            const bookingFormPanel = document.getElementById("booking-form-panel");
            const bookingSuccess = document.getElementById("booking-success");
            const bookingSuccessMeta = document.getElementById("booking-success-meta");
            const bookingReset = document.getElementById("booking-reset");

            if (!calGrid || !slotsGrid || !bookingForm) return;

            const now = new Date();
            const todayStart = new Date(now.getFullYear(), now.getMonth(), now.getDate());
            const maxDate = new Date(todayStart.getTime() + 60 * 86400000);

            let viewYear = todayStart.getFullYear();
            let viewMonth = todayStart.getMonth();
            let selectedDate = new Date(todayStart.getTime() + 86400000);
            if (selectedDate.getDay() === 0) {
                selectedDate = new Date(selectedDate.getTime() + 86400000);
            }
            let selectedSlot = "";

            function formatIsoDate(d) {
                const y = d.getFullYear();
                const m = String(d.getMonth() + 1).padStart(2, "0");
                const day = String(d.getDate()).padStart(2, "0");
                return `${y}-${m}-${day}`;
            }

            function formatPrettyDate(d) {
                return d.toLocaleDateString("en-US", { weekday: "short", month: "short", day: "numeric" });
            }

            function formatSlotDisplay(slot24) {
                const parts = slot24.split(":");
                const h = parseInt(parts[0], 10);
                const mStr = parts[1] || "00";
                const suffix = h >= 12 ? "PM" : "AM";
                const h12 = h % 12 === 0 ? 12 : h % 12;
                return `${h12}:${mStr} ${suffix}`;
            }

            async function loadSlotsForDate(dateObj) {
                const iso = formatIsoDate(dateObj);
                bookingDateInput.value = iso;
                selectedSlot = "";
                bookingSlotInput.value = "";
                slotsDateLabel.textContent = `Available times · ${formatPrettyDate(dateObj)} (EAT)`;
                slotsGrid.innerHTML = "";

                let slots = ["09:00", "10:30", "13:00", "14:30", "16:00", "17:30"];
                let booked = [];

                try {
                    const res = await fetch(`${slotsUrl}?date=${encodeURIComponent(iso)}`, {
                        headers: { Accept: "application/json" },
                    });
                    if (res.ok) {
                        const data = await res.json();
                        if (Array.isArray(data.slots)) slots = data.slots;
                        if (Array.isArray(data.booked)) booked = data.booked;
                    }
                } catch (e) {
                    // Fallback to default slots
                }

                slots.forEach((slot) => {
                    const btn = document.createElement("button");
                    btn.type = "button";
                    btn.className = "slot-btn";
                    btn.textContent = formatSlotDisplay(slot);
                    btn.dataset.slot = slot;

                    if (booked.includes(slot)) {
                        btn.disabled = true;
                        btn.title = "Already booked";
                    } else if (!selectedSlot) {
                        selectedSlot = slot;
                        bookingSlotInput.value = slot;
                        btn.classList.add("is-selected");
                    }

                    btn.addEventListener("click", () => {
                        selectedSlot = slot;
                        bookingSlotInput.value = slot;
                        slotsGrid.querySelectorAll(".slot-btn").forEach((b) => {
                            b.classList.toggle("is-selected", b.dataset.slot === slot);
                        });
                        bookingError.hidden = true;
                    });

                    slotsGrid.appendChild(btn);
                });
            }

            function renderCalendar() {
                const monthDate = new Date(viewYear, viewMonth, 1);
                calMonthLabel.textContent = monthDate.toLocaleDateString("en-US", {
                    month: "long",
                    year: "numeric",
                });

                calGrid.innerHTML = "";
                const firstDayWeekday = monthDate.getDay();
                const daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();

                for (let i = 0; i < firstDayWeekday; i++) {
                    const empty = document.createElement("span");
                    empty.className = "cal-day-empty";
                    calGrid.appendChild(empty);
                }

                const selectedIso = formatIsoDate(selectedDate);
                const todayIso = formatIsoDate(todayStart);

                for (let day = 1; day <= daysInMonth; day++) {
                    const cellDate = new Date(viewYear, viewMonth, day);
                    const cellIso = formatIsoDate(cellDate);
                    const isPast = cellDate < todayStart;
                    const isTooFar = cellDate > maxDate;
                    const isSunday = cellDate.getDay() === 0;

                    const btn = document.createElement("button");
                    btn.type = "button";
                    btn.className = "cal-day";
                    btn.textContent = String(day);
                    btn.setAttribute("aria-label", formatPrettyDate(cellDate));

                    if (cellIso === todayIso) btn.classList.add("is-today");
                    if (cellIso === selectedIso) btn.classList.add("is-selected");

                    if (isPast || isTooFar || isSunday) {
                        btn.disabled = true;
                    } else {
                        btn.addEventListener("click", () => {
                            selectedDate = cellDate;
                            renderCalendar();
                            loadSlotsForDate(selectedDate);
                        });
                    }

                    calGrid.appendChild(btn);
                }

                calPrev.disabled = viewYear === todayStart.getFullYear() && viewMonth === todayStart.getMonth();
                calNext.disabled = viewYear === maxDate.getFullYear() && viewMonth === maxDate.getMonth();
            }

            calPrev.addEventListener("click", () => {
                viewMonth -= 1;
                if (viewMonth < 0) {
                    viewMonth = 11;
                    viewYear -= 1;
                }
                renderCalendar();
            });

            calNext.addEventListener("click", () => {
                viewMonth += 1;
                if (viewMonth > 11) {
                    viewMonth = 0;
                    viewYear += 1;
                }
                renderCalendar();
            });

            bookingForm.addEventListener("submit", async (event) => {
                event.preventDefault();
                bookingError.hidden = true;

                const formData = new FormData(bookingForm);
                const payload = {
                    name: String(formData.get("name") || "").trim(),
                    email: String(formData.get("email") || "").trim(),
                    booking_date: bookingDateInput.value,
                    time_slot: bookingSlotInput.value,
                    topic: String(formData.get("topic") || "").trim(),
                    notes: String(formData.get("notes") || "").trim(),
                    timezone: Intl.DateTimeFormat().resolvedOptions().timeZone || "Africa/Addis_Ababa",
                };

                if (!payload.booking_date || !payload.time_slot) {
                    bookingError.textContent = "Please select an available date and time slot.";
                    bookingError.hidden = false;
                    return;
                }
                if (payload.name.length < 2 || !payload.email.includes("@")) {
                    bookingError.textContent = "Please enter your name and a valid email address.";
                    bookingError.hidden = false;
                    return;
                }

                bookingSubmit.disabled = true;
                const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                const csrfToken = csrfMeta ? csrfMeta.getAttribute("content") : "";

                try {
                    const res = await fetch(storeUrl, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            Accept: "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                        },
                        body: JSON.stringify(payload),
                    });

                    const data = await res.json();
                    if (!res.ok) {
                        const firstErr = data && data.errors ? Object.values(data.errors).flat()[0] : null;
                        bookingError.textContent = firstErr || (data && data.message) || "Could not complete booking. Please try another slot.";
                        bookingError.hidden = false;
                        return;
                    }

                    bookingSuccessMeta.textContent = `${formatPrettyDate(selectedDate)} · ${formatSlotDisplay(payload.time_slot)} EAT`;
                    bookingFormPanel.hidden = true;
                    bookingSuccess.hidden = false;
                    bookingForm.reset();
                    if (typeof showToast === "function") showToast("Free consulting call booked!");
                } catch (e) {
                    bookingError.textContent = "Network error. Please try again or email directly.";
                    bookingError.hidden = false;
                } finally {
                    bookingSubmit.disabled = false;
                }
            });

            bookingReset.addEventListener("click", () => {
                bookingSuccess.hidden = true;
                bookingFormPanel.hidden = false;
                loadSlotsForDate(selectedDate);
            });

            renderCalendar();
            loadSlotsForDate(selectedDate);
        })();
    </script>
@endsection
