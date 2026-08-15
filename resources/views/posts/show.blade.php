@extends('layouts.app')

@section('title', $post->title.' — Fundación Pies Descalzos')

@section('content')
    {{-- Hero del Post --}}
    <section class="hero-section">
        <div class="container">
            <div class="max-w-3xl mx-auto">
                <p class="section-kicker">{{ $post->category?->name }}</p>
                <h1 class="text-primary mb-3">{{ $post->title }}</h1>
                <p class="text-text-muted">
                    {{ $post->published_at->translatedFormat('j M Y') }}
                </p>
            </div>
        </div>
    </section>

    {{-- Contenido del Post --}}
    <section class="section-padding">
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
                    <img src="{{ $post->coverImageUrl() }}" alt="{{ $post->title }}">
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

                {{-- Galería --}}
                @if ($post->images->isNotEmpty())
                    <div class="post-gallery">
                        <h2 class="section-title mb-4">Galería</h2>
                        <div class="news-grid">
                            @foreach ($post->images as $image)
                                <figure class="post-gallery-item">
                                    <img src="{{ $post->imageUrl($image->image) }}" alt="{{ $post->title }}" loading="lazy">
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
        <section class="news-section bg-muted" style="padding-top: var(--spacing-section); padding-bottom: var(--spacing-section)">
            <div class="container">
                <div class="section-header">
                    <p class="section-kicker">Sigue leyendo</p>
                    <h2 class="section-title">Artículos relacionados</h2>
                </div>
                <div class="news-grid">
                    @foreach ($relatedPosts as $related)
                        <article class="news-card">
                            <figure class="news-media">
                                <img src="{{ $related->coverImageUrl() }}"
                                     alt="{{ $related->title }}"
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
