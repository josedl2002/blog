@extends('layouts.app')

@section('title', 'Blog — Fundación Pies Descalzos')

@section('content')
    {{-- Hero Section - 2 Columnas con Carrusel --}}
    <section class="hero">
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
                                <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=800&auto=format&fit=crop" 
                                     alt="Proyecto educativo en Colombia" 
                                     class="hero-image-img">
                            </div>
                            <div class="hero-carousel-slide">
                                <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=800&auto=format&fit=crop" 
                                     alt="Voluntariado comunitario" 
                                     class="hero-image-img">
                            </div>
                            <div class="hero-carousel-slide">
                                <img src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?q=80&w=800&auto=format&fit=crop" 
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

    {{-- Sección de Noticias Destacadas --}}
    <section class="news-section">
        <div class="container">
            <div class="section-header">
                <p class="section-kicker">Destacadas</p>
                <h2 class="section-title">Últimas noticias</h2>
            </div>
            <div class="news-grid">
                <article class="news-card">
                    <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=400&auto=format&fit=crop" 
                         alt="Nuevo colegio" 
                         class="news-image">
                    <div class="news-body">
                        <div class="news-meta">
                            <span>12 Ago 2026</span>
                            <span>/ Noticias</span>
                        </div>
                        <h3 class="news-title">Abrimos un nuevo colegio en La Guajira</h3>
                        <p class="news-excerpt">Más de 400 niños y niñas inician su año escolar en una nueva infraestructura educativa con aulas dignas y materiales didácticos.</p>
                        <a href="/blog" class="read-more">Leer más</a>
                    </div>
                </article>

                <article class="news-card">
                    <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=400&auto=format&fit=crop" 
                         alt="Voluntariado" 
                         class="news-image">
                    <div class="news-body">
                        <div class="news-meta">
                            <span>28 Jul 2026</span>
                            <span>/ Proyectos</span>
                        </div>
                        <h3 class="news-title">Voluntariado: 200 jóvenes transforman su comunidad</h3>
                        <p class="news-excerpt">Una jornada de arte y recreación que dejó huella en los barrios de Quibdó, fortaleciendo el tejido social y el desarrollo local.</p>
                        <a href="/blog" class="read-more">Leer más</a>
                    </div>
                </article>

                <article class="news-card">
                    <img src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?q=80&w=400&auto=format&fit=crop" 
                         alt="Alimentación" 
                         class="news-image">
                    <div class="news-body">
                        <div class="news-meta">
                            <span>15 Jul 2026</span>
                            <span>/ Nutrición</span>
                        </div>
                        <h3 class="news-title">Resultados del programa de alimentación escolar</h3>
                        <p class="news-excerpt">Compartimos los logros y aprendizajes de nuestro programa nutricional del último semestre, beneficiando a más de 15,000 estudiantes.</p>
                        <a href="/blog" class="read-more">Leer más</a>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- Donaciones --}}
    <section class="donate-banner">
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