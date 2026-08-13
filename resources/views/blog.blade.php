@extends('layouts.app')

@section('title', 'Blog — Fundación Pies Descalzos')

@section('content')
    {{-- Cabecera de sección --}}
    <section class="page-hero">
        <div class="container">
            <span class="eyebrow">Noticias e historias</span>
            <h1>Blog</h1>
            <p>Historias de transformación, avances de nuestros proyectos y novedades de la fundación.</p>
        </div>
    </section>

    {{-- Grilla de noticias --}}
    <section class="container blog-section">
        <div class="blog-grid">
            <article class="post-card">
                <div class="post-media post-media--1"></div>
                <div class="post-body">
                    <span class="post-date">12 Ago 2026</span>
                    <h2>Abrimos un nuevo colegio en La Guajira</h2>
                    <p>Más de 400 niños y niñas inician su año escolar en una nueva infraestructura educativa.</p>
                    <a href="#" class="read-more">Leer más</a>
                </div>
            </article>

            <article class="post-card">
                <div class="post-media post-media--2"></div>
                <div class="post-body">
                    <span class="post-date">28 Jul 2026</span>
                    <h2>Voluntariado: 200 jóvenes transforman su comunidad</h2>
                    <p>Una jornada de arte y recreación que dejó huella en los barrios de Quibdó.</p>
                    <a href="#" class="read-more">Leer más</a>
                </div>
            </article>

            <article class="post-card">
                <div class="post-media post-media--3"></div>
                <div class="post-body">
                    <span class="post-date">15 Jul 2026</span>
                    <h2>Resultados del programa de alimentación escolar</h2>
                    <p>Compartimos los logros y aprendizajes de nuestro programa nutricional del último semestre.</p>
                    <a href="#" class="read-more">Leer más</a>
                </div>
            </article>
        </div>
    </section>
@endsection
