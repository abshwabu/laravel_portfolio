@extends('layouts.app')

@section('title', 'Certificates')

@section('content')
    <main>
        <section class="section-block" style="padding-top: 56px;">
            <div class="container">
                <div class="section-header reveal">
                    <span class="eyebrow-pill" style="align-self: flex-start;">Credentials</span>
                    <h1 class="section-title" style="font-size: clamp(2.1rem, 4.4vw, 3.3rem);">Certificates</h1>
                    <p class="section-subtitle">
                        Verified technical certifications and continuous learning milestones.
                    </p>
                </div>

                <div class="cert-grid">
                    @foreach ($photos as $photo)
                        @if (! empty($photo->url))
                            <a href="{{ $photo->url }}" target="_blank" rel="noopener noreferrer" aria-label="Verify {{ $photo->title }}">
                                <article class="spotlight-card cert-card reveal">
                                    <div class="cert-img-wrap">
                                        <x-picture
                                            :src="'storage/' . $photo->image"
                                            :alt="$photo->title"
                                            width="480"
                                            height="300"
                                            :widths="[400, 800, 1200]"
                                            sizes="(max-width: 639px) 100vw, (max-width: 959px) 50vw, 340px"
                                            loading="lazy"
                                            decoding="async"
                                        />
                                    </div>
                                    <div class="cert-info">
                                        <h2 class="cert-title">{{ $photo->title }}</h2>
                                        <x-app-icon name="external-link" width="16px" height="16px" />
                                    </div>
                                </article>
                            </a>
                        @else
                            <article class="spotlight-card cert-card reveal">
                                <div class="cert-img-wrap">
                                    <x-picture
                                        :src="'storage/' . $photo->image"
                                        :alt="$photo->title"
                                        width="480"
                                        height="300"
                                        :widths="[400, 800, 1200]"
                                        sizes="(max-width: 639px) 100vw, (max-width: 959px) 50vw, 340px"
                                        loading="lazy"
                                        decoding="async"
                                    />
                                </div>
                                <div class="cert-info">
                                    <h2 class="cert-title">{{ $photo->title }}</h2>
                                </div>
                            </article>
                        @endif
                    @endforeach
                </div>
            </div>
        </section>
    </main>
@endsection
