@extends('layouts.app')

@section('title', 'Fundación Pies Descalzos — Que ningún niño o niña se quede atrás')

@section('content')
    {{-- Hero --}}
    <section class="hero">
        <div class="hero-blob hero-blob--1" aria-hidden="true"></div>
        <div class="hero-blob hero-blob--2" aria-hidden="true"></div>
        <span class="hero-dot hero-dot--1" aria-hidden="true"></span>
        <span class="hero-dot hero-dot--2" aria-hidden="true"></span>

        <div class="container hero-inner">
            <div class="hero-copy">
                <span class="eyebrow">Educación para transformar vidas</span>
                <h1>Que ningún niño o niña se quede atrás</h1>
                <p class="hero-lead">
                    Trabajamos para que cada niña y niño en Colombia acceda a una educación de calidad,
                    con amor, arte y comunidad.
                </p>
                <div class="hero-actions">
                    <a href="#donar" class="btn btn-accent btn-lg">Quiero donar</a>
                    <a href="{{ route('quienes-somos') }}" class="btn btn-ghost btn-lg">Conócenos</a>
                </div>
            </div>
            <div class="hero-art" aria-hidden="true">
                <svg viewBox="0 0 320 320" width="320" height="320">
                    <circle cx="160" cy="160" r="150" fill="#0d9488"/>
                    <path d="M160 40 C210 90 250 150 220 230 C190 300 120 300 95 220 C70 140 110 80 160 40 Z" fill="#f59e0b"/>
                    <circle cx="240" cy="90" r="22" fill="#fff"/>
                    <circle cx="95" cy="240" r="18" fill="#fff" opacity="0.85"/>
                </svg>
            </div>
        </div>
    </section>

    {{-- Sección de acción --}}
    <section class="container action-section" id="donar">
        <div class="action-grid">
            <article class="card card-image">
                <div class="card-image-media"></div>
                <div class="card-body">
                    <h2>Donación regular</h2>
                    <p>
                        Con tu aporte mensual sostenemos colegios, alimentación y materiales educativos
                        para miles de niños y niñas.
                    </p>
                    <a href="#" class="btn btn-primary">Haz tu donación</a>
                </div>
            </article>

            <article class="card card-wavy">
                <div class="card-body">
                    <span class="eyebrow eyebrow--dark">Sé parte del cambio</span>
                    <h2>Voluntariado</h2>
                    <p>
                        Suma tu tiempo y talento: acompaña procesos pedagógicos, artísticos y comunitarios
                        junto a nuestros equipos en territorio.
                    </p>
                    <a href="#" class="btn btn-accent">Únete como voluntario</a>
                </div>
            </article>
        </div>
    </section>
@endsection
