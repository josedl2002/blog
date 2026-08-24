@extends('layouts.app')

@section('title', $post->title.' — Fundación Getsemaní')
@section('og_type', 'article')
@section('og_title', $post->title)
@section('og_description', $post->excerpt)
@section('og_image', $post->coverImageUrl())
@section('og_author', $post->author ?? 'Fundación Getsemaní')

@section('content')
    {{-- Hero del Post --}}
    <section class="hero-section band-blue">
        <div class="container">
            <div class="max-w-3xl mx-auto">
                <p class="section-kicker">{{ $post->category?->name }}</p>
                <h1 class="text-primary mb-3">{{ $post->title }}</h1>
                <p class="text-text-muted">
                    @if ($post->author)
                        Por {{ $post->author }} ·
                    @endif
                    {{ $post->published_at->translatedFormat('j M Y') }}
                </p>
            </div>
        </div>
    </section>

    {{-- Contenido del Post --}}
    <section class="section-padding band-gray">
        <div class="container">
            <div class="max-w-3xl mx-auto">
                {{-- Breadcrumb --}}
                <nav class="breadcrumb" aria-label="Ruta de navegación">
                    <a href="{{ route('home') }}">Inicio</a>
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('blog') }}">Blog</a>
                    @if ($post->category)
                        <span aria-hidden="true">/</span>
                        <a href="{{ route('blog', ['categoria' => $post->category->slug]) }}">{{ $post->category->name }}</a>
                    @endif
                    <span aria-hidden="true">/</span>
                    <span aria-current="page">{{ $post->title }}</span>
                </nav>

                {{-- Imagen de portada --}}
                <figure class="post-cover">
                    <img src="{{ $post->coverImageUrl() }}" alt="{{ $post->title }}" width="1200" height="800">
                </figure>

                {{-- Video --}}
                @if ($post->video_type === 'youtube' && $post->videoEmbedUrl())
                    <div class="post-video">
                        <iframe src="{{ $post->videoEmbedUrl() }}"
                                title="{{ $post->title }}"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen></iframe>
                    </div>
                @elseif ($post->video_type === 'file' && $post->videoUrl())
                    <div class="post-video">
                        <video src="{{ $post->videoUrl() }}" controls preload="metadata"></video>
                    </div>
                @endif

                {{-- Cuerpo del post --}}
                <div class="post-content prose">
                    {!! $post->content !!}
                </div>

                {{-- Compartir --}}
                <div class="post-share reveal-up">
                    <span class="post-share-label">Comparte esta historia</span>
                    <div class="post-share-links">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                           target="_blank" rel="noopener" class="share-btn share-facebook"
                           aria-label="Compartir en Facebook">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                            Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}"
                           target="_blank" rel="noopener" class="share-btn share-x"
                           aria-label="Compartir en X">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.9 1.15h3.68l-8.04 9.19L24 22.85h-7.41l-5.8-7.58-6.64 7.58H.47l8.6-9.83L0 1.15h7.59l5.24 6.93zm-1.29 19.5h2.04L6.49 3.24H4.3z"/></svg>
                            X
                        </a>
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($post->title.' '.url()->current()) }}"
                           target="_blank" rel="noopener" class="share-btn share-whatsapp"
                           aria-label="Compartir en WhatsApp">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.89 1.22 3.09.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35zM12.04 21.5a9.38 9.38 0 0 1-4.79-1.31l-.34-.2-3.56.93.95-3.47-.22-.36a9.37 9.37 0 1 1 7.96 4.41zm0-20.5a11.36 11.36 0 0 0-9.7 17.13L.5 24l6.15-1.61a11.36 11.36 0 1 0 5.39-.89z"/></svg>
                            WhatsApp
                        </a>
                    </div>
                </div>

                {{-- Galería --}}
                @if ($post->images->isNotEmpty())
                    <div class="post-gallery reveal-up">
                        <h2 class="section-title mb-4">Galería</h2>
                <div class="news-grid reveal-up">
                            @foreach ($post->images as $image)
                                <figure class="post-gallery-item">
                                    <img src="{{ $post->imageUrl($image->image) }}" alt="{{ $post->title }}" width="1200" height="800" loading="lazy">
                                </figure>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="post-back">
                    <a href="{{ route('blog') }}" class="read-more">Volver al blog</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Posts Relacionados --}}
    @if ($relatedPosts->isNotEmpty())
        <section class="news-section bg-muted band-blue" style="padding-top: var(--spacing-section); padding-bottom: var(--spacing-section)">
            <div class="container">
                <div class="section-header reveal-up">
                    <p class="section-kicker">Sigue leyendo</p>
                    <h2 class="section-title">Artículos relacionados</h2>
                </div>
                <div class="news-grid">
                    @foreach ($relatedPosts as $related)
                        <article class="news-card">
                            <figure class="news-media">
                                <img src="{{ $related->coverImageUrl() }}"
                                     alt="{{ $related->title }}"
                                     width="1200" height="800"
                                     loading="lazy"
                                     class="news-image">
                                @if ($related->category)
                                    <span class="news-category-chip">{{ $related->category->name }}</span>
                                @endif
                            </figure>
                            <div class="news-body">
                                <div class="news-meta">
                                    <span>{{ $related->published_at->translatedFormat('j M Y') }}</span>
                                </div>
                                <h3 class="news-title">
                                    <a href="{{ route('blog.show', $related->slug) }}" class="stretched-link">
                                        {{ $related->title }}
                                    </a>
                                </h3>
                                <p class="news-excerpt">{{ $related->excerpt }}</p>
                                <a href="{{ route('blog.show', $related->slug) }}" class="read-more">Leer más</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
