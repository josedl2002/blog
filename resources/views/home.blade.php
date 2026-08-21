@extends('layouts.app')

@section('title', 'Fundación Getsemaní — Educación y desarrollo comunitario')
@section('description', 'Fundación Getsemaní transforma vidas mediante educación, nutrición y proyectos comunitarios en las comunidades más vulnerables de Colombia. Conoce nuestras historias y cómo apoyarnos.')

@section('content')
    {{-- Hero Section - 2 Columnas con Carrusel --}}
    <section class="hero band-blue">
        <div class="container">
            <div class="hero-grid">
                <div class="hero-content">
                    <p class="hero-eyebrow">Educación y desarrollo comunitario</p>
                    <h1 class="hero-title">
                        Historias de <span class="hero-title-accent">transformación</span> y esperanza
                    </h1>
                    <p class="text-text-muted">
                        Acompañamos a las familias más vulnerables de Colombia con educación de calidad,
                        nutrición y proyectos comunitarios. Ningún niño o niña se queda atrás.
                    </p>
                    <div class="hero-cta">
                        <a href="{{ route('donar') }}" class="btn btn-accent btn-lg">Donar ahora</a>
                        <a href="{{ route('quienes-somos') }}" class="btn btn-outline btn-lg">Conócenos</a>
                    </div>
                    <ul class="hero-points">
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>
                            Programas en 8 regiones del país
                        </li>
                        <li>
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 12l2 2 4-4"/><circle cx="12" cy="12" r="10"/></svg>
                            Transparencia en cada aporte
                        </li>
                    </ul>
                </div>
                <div class="hero-image">
                    <div class="hero-carousel">
                        <div class="hero-carousel-slides">
                            <div class="hero-carousel-slide active">
                                <img src="{{ asset('IMG/jovenes-2022.jpg') }}"
                                     alt="Niños y niñas en un proyecto educativo de la fundación"
                                     width="1200" height="800"
                                     class="hero-image-img">
                            </div>
                            <div class="hero-carousel-slide">
                                <img src="{{ asset('IMG/foto-fundacion.jpeg') }}"
                                     alt="Voluntarios comunitarios de la fundación"
                                     width="1200" height="800"
                                     class="hero-image-img">
                            </div>
                            <div class="hero-carousel-slide">
                                <img src="{{ asset('IMG/kits-escolares.jpeg') }}"
                                     alt="Entrega de kits escolares"
                                     width="1200" height="800"
                                     class="hero-image-img">
                            </div>
                        </div>

                        <div class="hero-carousel-controls">
                            <button class="prev" aria-label="Imagen anterior">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
                            </button>
                            <button class="next" aria-label="Imagen siguiente">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
                            </button>
                        </div>

                        <div class="hero-carousel-dots">
                            <button class="dot active" data-slide="0" aria-label="Slide 1"></button>
                            <button class="dot" data-slide="1" aria-label="Slide 2"></button>
                            <button class="dot" data-slide="2" aria-label="Slide 3"></button>
                        </div>
                    </div>
                    <div class="hero-stat-chip" aria-hidden="true">
                        <strong>+280,000</strong>
                        <span>beneficiarios impactados</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. Barra de confianza / indicadores rápidos --}}
    <section class="trust-bar" aria-label="Nuestro impacto en cifras">
        <div class="container trust-bar-inner reveal-up">
            <div class="trust-item">
                <strong>+280,000</strong>
                <span>Beneficiados</span>
            </div>
            <div class="trust-item">
                <strong>+20</strong>
                <span>Colegios</span>
            </div>
            <div class="trust-item">
                <strong>+13</strong>
                <span>Años de historia</span>
            </div>
            <div class="trust-item">
                <strong>+8</strong>
                <span>Regiones</span>
            </div>
        </div>
    </section>

    {{-- 3. Misión / quiénes somos --}}
    <section class="section-padding">
        <div class="container">
            <div class="mission-home">
                <figure class="mission-home-media reveal-up">
                    <img src="{{ asset('IMG/foto-fundacion.jpeg') }}"
                         alt="Comunidad beneficiada por la fundación"
                         width="1200" height="800"
                         loading="lazy">
                    <span class="badge-pill mission-home-badge">Sobre nosotros</span>
                </figure>
                <div class="mission-home-content reveal-up">
                    <p class="section-kicker">Quiénes somos</p>
                    <h2 class="section-title">Una fundación que transforma vidas</h2>
                    <p class="text-text-muted leading-relaxed">
                        Somos una organización dedicada a la educación de calidad y al desarrollo comunitario
                        de las familias más vulnerables de Colombia, garantizando acceso a educación, nutrición
                        y oportunidades para todas las edades.
                    </p>
                    <div class="mission-home-cards">
                        <article class="essential-card">
                            <h3 class="mission-title">Nuestra Misión</h3>
                            <p class="text-text-muted leading-relaxed mb-0">
                                Garantizar educación pública de calidad para la niñez colombiana, fortaleciendo
                                proyectos pedagógicos, nutricionales y comunitarios en alianza con las familias.
                            </p>
                        </article>
                        <article class="essential-card">
                            <h3 class="mission-title">Nuestra Visión</h3>
                            <p class="text-text-muted leading-relaxed mb-0">
                                Un país donde ninguna niña o niño se quede atrás y la educación sea el motor del
                                desarrollo social y la construcción de paz.
                            </p>
                        </article>
                    </div>
                    <a href="{{ route('quienes-somos') }}" class="btn btn-outline">Conoce más sobre nosotros</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. Programas --}}
    <section class="section-padding bg-muted">
        <div class="container">
            <div class="section-header text-center reveal-up" style="margin-left:auto;margin-right:auto">
                <p class="section-kicker">Qué hacemos</p>
                <h2 class="section-title">Nuestros programas</h2>
                <p class="text-text-muted">Líneas de trabajo que transforman comunidades cada día.</p>
            </div>
            <div class="programs-grid reveal-up">
                <article class="program-card">
                    <span class="program-icon" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 002-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 00-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"/></svg>
                    </span>
                    <h3 class="program-title">Comedor Comunitario GOSEN</h3>
                    <p class="program-text">Nutrición para niños, adultos mayores y habitantes de calle de los estratos más vulnerables.</p>
                </article>
                <article class="program-card">
                    <span class="program-icon" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
                    </span>
                    <h3 class="program-title">Escuela de Música</h3>
                    <p class="program-text">Formación en instrumentos y canto como herramienta de paz y expresión comunitaria.</p>
                </article>
                <article class="program-card">
                    <span class="program-icon" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                    </span>
                    <h3 class="program-title">Club JOPE</h3>
                    <p class="program-text">Adolescentes de 12 a 18 años en danza, baile urbano y teatro, con acompañamiento integral.</p>
                </article>
                <article class="program-card">
                    <span class="program-icon" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
                    </span>
                    <h3 class="program-title">Los Timoteos</h3>
                    <p class="program-text">Apoyo a niños en alimentación, vestido, salud y academia como puente con sus familias.</p>
                </article>
                <article class="program-card">
                    <span class="program-icon" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    </span>
                    <h3 class="program-title">Baile Urbano</h3>
                    <p class="program-text">Formación artística para 50 jóvenes como herramienta de construcción de paz.</p>
                </article>
                <article class="program-card">
                    <span class="program-icon" aria-hidden="true">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 01-2 2H7a2 2 0 01-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 010-5C9 2 12 2 12 2s3 0 4.5 1a2.5 2.5 0 010 5"/></svg>
                    </span>
                    <h3 class="program-title">Un Regalo de Navidad</h3>
                    <p class="program-text">Campaña navideña de donación de ropa, juguetes y calzado para niños de sectores vulnerables.</p>
                </article>
            </div>
        </div>
    </section>

    {{-- 5. Impacto en números --}}
    <section class="impact-band" aria-label="Impacto de la fundación en cifras">
        <div class="container">
                <div class="section-header text-center reveal-up" style="margin-left:auto;margin-right:auto">
                    <p class="section-kicker impact-kicker">Nuestro impacto</p>
                <h2 class="section-title impact-title">Resultados que inspiran</h2>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center reveal-up">
                <div class="impact-stat">
                    <p class="impact-number">+280,000</p>
                    <p class="impact-label">Beneficiados</p>
                </div>
                <div class="impact-stat">
                    <p class="impact-number">+20</p>
                    <p class="impact-label">Colegios</p>
                </div>
                <div class="impact-stat">
                    <p class="impact-number">+13</p>
                    <p class="impact-label">Años de historia</p>
                </div>
                <div class="impact-stat">
                    <p class="impact-number">+8</p>
                    <p class="impact-label">Regiones</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. Historia destacada / testimonio --}}
    <section class="section-padding">
        <div class="container">
            <div class="story-home">
                <div class="story-home-copy reveal-up">
                    <p class="section-kicker">Historias de impacto</p>
                    <h2 class="section-title">El cambio empieza con una oportunidad</h2>
                    <blockquote class="story-quote">
                        «El programa cambió mi vida. Ahora mis hijos tienen esperanza y un futuro por delante.»
                    </blockquote>
                    <p class="story-credit">— María, madre beneficiaria</p>
                    <a href="{{ route('blog') }}" class="btn btn-secondary">Leer más historias</a>
                </div>
                <figure class="story-media reveal-up">
                    <img src="{{ asset('IMG/foto-general.jpg') }}"
                         alt="Familias beneficiadas por el programa"
                         width="1200" height="800"
                         loading="lazy">
                    <figcaption class="badge-pill story-badge">+280,000 beneficiarios</figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- 7. Últimas noticias (carrusel desde el blog) --}}
    <section class="news-section bg-muted">
        <div class="container">
            <div class="section-header reveal-up">
                <p class="section-kicker">Destacadas</p>
                <h2 class="section-title">Últimas noticias</h2>
            </div>

            @if ($latestPosts->isNotEmpty())
                <div class="home-news-carousel reveal-up" id="homeNews">
                    <div class="home-news-slides" tabindex="0" aria-label="Noticias recientes, usa las flechas para navegar">
                        @foreach ($latestPosts as $post)
                            <article class="home-news-slide news-card essential-card">
                                <figure class="news-media">
                                    <img src="{{ $post->coverImageUrl() }}"
                                         alt="{{ $post->title }}"
                                         width="1200" height="800"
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

    {{-- 8. Gran CTA de donación --}}
    <section class="cta-band">
        <div class="container">
                <div class="cta-band-inner reveal-up">
                <p class="cta-band-hand" aria-hidden="true">Regala</p>
                <h2 class="cta-band-title">Oportunidades que cambian vidas</h2>
                <p class="cta-band-text">
                    Tu aporte llega directo a programas de educación y nutrición. Únete y deja tu huella para
                    que ningún niño o niña se quede atrás.
                </p>
                <div class="cta-band-actions">
                    <a href="{{ route('donar') }}" class="btn btn-secondary btn-lg">Cómo donar</a>
                    <a href="{{ route('contacto') }}" class="btn btn-outline-dark btn-lg">Contáctanos</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 9. Newsletter --}}
    <section class="section-padding">
        <div class="container">
            <div class="newsletter-band reveal-up">
                <div class="newsletter-band-copy">
                    <p class="section-kicker">Mantente al día</p>
                    <h2 class="section-title">Recibe nuestras noticias</h2>
                    <p class="text-text-muted">Historias, avances y campañas directo a tu correo. Sin spam.</p>
                </div>
                <form class="newsletter-form newsletter-band-form" action="{{ route('newsletter.subscribe') }}" method="post" novalidate>
                    @csrf
                    <div class="grid gap-3">
                        <input type="email" name="email" placeholder="Tu correo electrónico" required
                               class="form-input">
                        <label class="checkbox-consent">
                            <input type="checkbox" name="consent" value="1" required>
                            <span>Acepto el tratamiento de mis datos conforme a la
                                <a href="{{ route('politica-privacidad') }}" target="_blank" rel="noopener">política de privacidad</a>.</span>
                        </label>
                        <button type="submit" class="btn btn-accent w-full">Suscribirme</button>
                    </div>
                </form>
                <p class="newsletter-feedback" role="status" aria-live="polite"></p>
            </div>
        </div>
    </section>
@endsection
