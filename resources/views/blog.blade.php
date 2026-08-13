@extends('layouts.app')

@section('title', 'Blog — Fundación Pies Descalzos')

@section('content')
    {{-- Hero del Blog --}}
    <section class="hero-section">
        <div class="container">
            <div class="max-w-2xl mx-auto text-center">
                <h1 class="text-4xl font-bold text-primary leading-tight mb-4">
                    Noticias e Historias
                </h1>
                <p class="text-base text-text-muted mb-8">
                    Historias de transformación, avances de nuestros proyectos y novedades de la fundación.
                </p>
            </div>
        </div>
    </section>

    {{-- Grilla de Artículos --}}
    <section class="news-section" style="padding-top: var(--spacing-section); padding-bottom: calc(var(--spacing-section) / 2)">
        <div class="container">
            <div class="news-grid">
                <article class="news-card">
                    <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?q=80&w=600&auto=format&fit=crop" 
                         alt="Nuevo colegio en La Guajira" 
                         class="news-image">
                    <div class="news-body">
                        <div class="news-meta">
                            <span>12 Ago 2026</span>
                            <span>/ Noticias</span>
                        </div>
                        <h3 class="news-title font-semibold">Abrimos un nuevo colegio en La Guajira</h3>
                        <p class="news-excerpt">Más de 400 niños y niñas inician su año escolar en una nueva infraestructura educativa.</p>
                        <a href="#" class="read-more">Leer más</a>
                    </div>
                </article>

                <article class="news-card">
                    <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?q=80&w=600&auto=format&fit=crop" 
                         alt="Voluntariado comunidad" 
                         class="news-image">
                    <div class="news-body">
                        <div class="news-meta">
                            <span>28 Jul 2026</span>
                            <span>/ Proyectos</span>
                        </div>
                        <h3 class="news-title font-semibold">Voluntariado: 200 jóvenes transforman su comunidad</h3>
                        <p class="news-excerpt">Una jornada de arte y recreación que dejó huella en los barrios de Quibdó.</p>
                        <a href="#" class="read-more">Leer más</a>
                    </div>
                </article>

                <article class="news-card">
                    <img src="https://images.unsplash.com/photo-1427504494785-3a9ca7044f45?q=80&w=600&auto=format&fit=crop" 
                         alt="Programa alimentación escolar" 
                         class="news-image">
                    <div class="news-body">
                        <div class="news-meta">
                            <span>15 Jul 2026</span>
                            <span>/ Nutrición</span>
                        </div>
                        <h3 class="news-title font-semibold">Resultados del programa de alimentación escolar</h3>
                        <p class="news-excerpt">Compartimos los logros y aprendizajes de nuestro programa nutricional del último semestre.</p>
                        <a href="#" class="read-more">Leer más</a>
                    </div>
                </article>
            </div>
        </div>
    </section>
@endsection