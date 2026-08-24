    @extends('layouts.app')

@section('title', 'Blog — Fundación Getsemaní')

@section('content')
    {{-- Hero del Blog --}}
    <section class="hero-section band-blue">
        <div class="container">
            <div class="max-w-2xl mx-auto text-center">
                <p class="section-kicker">Nuestro blog</p>
                <h1 class="text-primary mb-4">Noticias e Historias</h1>
                <p class="text-lg text-text-muted">
                    Historias de transformación, avances de nuestros proyectos y novedades de la fundación.
                </p>
            </div>
        </div>
    </section>

    {{-- Grilla de Artículos (reactiva: paginación y filtro vía AJAX) --}}
    <section class="news-section band-gray" style="padding-top: var(--spacing-section); padding-bottom: calc(var(--spacing-section) / 2)">
        <div class="container">
                <div id="blog-posts" class="reveal-up" aria-live="polite">
                @include('blog.partials.posts-grid', [
                    'posts' => $posts,
                    'categories' => $categories,
                    'activeCategory' => $activeCategory,
                ])
            </div>
        </div>
    </section>
@endsection
