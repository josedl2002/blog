@extends('layouts.app')

@section('title', 'Contacto — Fundación Getsemaní')

@section('content')
    {{-- Hero del Contacto --}}
    <section class="hero-section">
        <div class="container">
            <div class="max-w-2xl mx-auto text-center">
                <p class="section-kicker">Contáctanos</p>
                <h1 class="text-primary mb-3">Contacto</h1>
                <p class="text-lg text-text-muted">
                    ¿Tienes preguntas, quieres aliarte con nosotros o ser parte del equipo? Estamos aquí para ti.
                </p>
            </div>
        </div>
    </section>

    {{-- Formulario de Suscripción --}}
    <section class="bg-muted section-padding">
        <div class="container">
            <div class="max-w-md mx-auto">
                <h2 class="section-title mb-2">Mantente al día</h2>
                <p class="text-text-muted mb-6">Recibe nuestras noticias e historias directamente en tu correo.</p>
                <form class="newsletter-form" action="{{ route('newsletter.subscribe') }}" method="post" novalidate>
                    @csrf
                    <div class="grid gap-3">
                        <input type="email" name="email" placeholder="Tu correo electrónico" required
                               class="form-input">
                        <label class="checkbox-consent">
                            <input type="checkbox" name="consent" value="1" required>
                            <span>Acepto el tratamiento de mis datos personales conforme a la
                                <a href="{{ route('politica-privacidad') }}" target="_blank" rel="noopener">política de privacidad</a>.</span>
                        </label>
                        <button type="submit" class="btn btn-accent w-full">
                            Suscribirme
                        </button>
                    </div>
                </form>
                <p class="newsletter-feedback" role="status" aria-live="polite"></p>
                <p class="text-text-muted text-sm mt-4">No compartimos tus datos con terceros.</p>
            </div>
        </div>
    </section>

    {{-- Sedes --}}
    <section class="section-padding">
        <div class="container">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div>
                    <h3 class="section-title mb-4">Nuestras Sedes</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sede-card">
                            <h4>Antioquia</h4>
                            <p>Encargado: María Pérez</p>
                        </div>
                        <div class="sede-card">
                            <h4>Quibdó</h4>
                            <p>Encargado: Juan Torres</p>
                        </div>
                        <div class="sede-card">
                            <h4>La Guajira</h4>
                            <p>Encargado: Ana Gómez</p>
                        </div>
                        <div class="sede-card">
                            <h4>Córdoba</h4>
                            <p>Encargado: Luis Díaz</p>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="section-title mb-4">Convocatorias Abiertas</h3>
                    <div class="space-y-3">
                        <div class="pill pill-secondary">Coordinador pedagógico - ABIERTA</div>
                        <div class="pill pill-secondary">Docente de arte - ABIERTA</div>
                        <div class="pill pill-closed">Nutricionista - CERRADA</div>
                        <div class="pill pill-closed">Profesional de comunicaciones - CERRADA</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection