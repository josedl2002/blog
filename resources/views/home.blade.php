@extends('layouts.app')

@section('title', 'Fundación Getsemaní — Educación y desarrollo comunitario')
@section('description', 'Fundación Getsemaní transforma vidas mediante educación, nutrición y proyectos comunitarios en las comunidades más vulnerables de Colombia. Conoce nuestras historias y cómo apoyarnos.')

@section('content')
    {{-- Hero Section - 2 Columnas con Carrusel --}}
    <section class="hero band-blue">
        <div class="container">
            <div class="hero-grid">
                <div class="hero-content">
                    <p class="hero-eyebrow">Noticias y novedades</p>
                    <h1 class="text-primary">
                        Historias de transformación y esperanza
                    </h1>
                    <p class="text-text-muted">
                        Descubre las últimas noticias, avances de nuestros proyectos y testimonios
                        de comunidades que hemos acompañado en Colombia.
                    </p>
                    <div class="hero-cta">
                        <a href="/blog" class="btn btn-primary">
                            Explorar todas las notas
                        </a>
                    </div>
                </div>
                <div class="hero-image">
                    <div class="hero-carousel">
                        <!-- Slides -->
                        <div class="hero-carousel-slides">
                            <div class="hero-carousel-slide">
                                <img src="{{ asset('IMG/jovenes-2022.jpg') }}" 
                                     alt="Proyecto educativo en Colombia" 
                                     class="hero-image-img">
                            </div>
                            <div class="hero-carousel-slide">
                                <img src="{{ asset('IMG/foto-fundacion.jpeg') }}" 
                                     alt="Voluntariado comunitario" 
                                     class="hero-image-img">
                            </div>
                            <div class="hero-carousel-slide">
                                <img src="{{ asset('IMG/kits-escolares.jpeg') }}" 
                                     alt="Alimentación escolar" 
                                     class="hero-image-img">
                            </div>
                        </div>

                        <!-- Controles -->
                        <div class="hero-carousel-controls">
                            <button class="prev" aria-label="Slider anterior">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
                            </button>
                            <button class="next" aria-label="Slider siguiente">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                            </button>
                        </div>
                        
                        <!-- Indicadores -->
                        <div class="hero-carousel-dots">
                            <button class="dot active" data-slide="0" aria-label="Slide 1"></button>
                            <button class="dot" data-slide="1" aria-label="Slide 2"></button>
                            <button class="dot" data-slide="2" aria-label="Slide 3"></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Sección de Noticias Destacadas (desde el blog) --}}
    <section class="news-section band-gray">
        <div class="container">
            <div class="section-header">
                <p class="section-kicker">Destacadas</p>
                <h2 class="section-title">Últimas noticias</h2>
            </div>

            @if ($latestPosts->isNotEmpty())
                <div class="home-news-carousel" id="homeNews">
                    <div class="home-news-slides" tabindex="0" aria-label="Noticias recientes, usa las flechas para navegar">
                        @foreach ($latestPosts as $post)
                            <article class="home-news-slide news-card essential-card">
                                <figure class="news-media">
                                    <img src="{{ $post->coverImageUrl() }}"
                                         alt="{{ $post->title }}"
                                         loading="lazy"
                                         class="news-image">
                                    @if ($post->category)
                                        <span class="news-category-chip badge-pill">{{ $post->category->name }}</span>
                                    @endif
                                </figure>
                                <div class="news-body">
                                    <div class="news-meta">
                                        <span>{{ $post->published_at->translatedFormat('j M Y') }}</span>
                                    </div>
                                    <h3 class="news-title">
                                        <a href="{{ route('blog.show', $post->slug) }}" class="stretched-link">
                                            {{ $post->title }}
                                        </a>
                                    </h3>
                                    <p class="news-excerpt">{{ $post->excerpt }}</p>
                                    <a href="{{ route('blog.show', $post->slug) }}" class="read-more">Leer más</a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="home-news-nav">
                        <button type="button" class="prev" data-news-prev aria-label="Noticias anteriores">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
                        </button>
                        <button type="button" class="next" data-news-next aria-label="Noticias siguientes">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                        </button>
                    </div>

                    <div class="home-news-dots" role="tablist" aria-label="Posición de las noticias">
                        @foreach ($latestPosts as $index => $post)
                            <button type="button" class="dot @if ($loop->first) active @endif"
                                    data-news-dot data-slide="{{ $index }}"
                                    aria-label="Ir a noticia {{ $index + 1 }}"></button>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <span class="empty-state-icon" aria-hidden="true">
                        <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 12h.008m4.492 0h.008m4.492 0h.008M4.5 3.75h15a.75.75 0 01.75.75v10.5a.75.75 0 01-.75.75H9.75l-4.5 4.5v-4.5H4.5A.75.75 0 013.75 15V4.5a.75.75 0 01.75-.75z"/>
                        </svg>
                    </span>
                    <p class="text-lg">Pronto publicaremos nuestras historias. Vuelve en unos días.</p>
                    <a href="{{ route('blog') }}" class="btn btn-secondary">Ir al blog</a>
                </div>
            @endif
        </div>
    </section>

    {{-- Donaciones --}}
    <section class="donate-banner band-blue">
        <div class="container">
            <div class="donate-banner-inner">
                <div class="donate-banner-text">
                    <p class="section-kicker">Dona</p>
                    <h2 class="section-title">Con tu apoyo, avanzamos juntos</h2>
                    <p class="text-text-muted">Sé parte del cambio y deja tu huella para que ningún niño o niña se quede atrás.</p>
                </div>
                <a href="{{ route('donar') }}" class="btn btn-donate">Cómo donar</a>
            </div>
        </div>
    </section>
@endsection