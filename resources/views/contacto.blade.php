@extends('layouts.app')

@section('title', 'Contacto — Fundación Pies Descalzos')

@section('content')
    {{-- Hero del Contacto --}}
    <section class="hero-section">
        <div class="container">
            <div class="max-w-2xl mx-auto text-center">
                <h1 class="text-4xl font-bold text-primary leading-tight mb-4">Contacto</h1>
                <p class="text-base text-text-muted mb-8">
                    ¿Tienes preguntas, quieres aliarte con nosotros o ser parte del equipo? Estamos aquí para ti.
                </p>
            </div>
        </div>
    </section>

    {{-- Formulario de Suscripción --}}
    <section class="section-padding" style="background: var(--color-bg); padding-top: var(--spacing-section); padding-bottom: calc(var(--spacing-section) / 2)">
        <div class="container">
            <div class="max-w-md mx-auto">
                <h2 class="text-2xl font-bold text-primary mb-4">Mantente al día</h2>
                <p class="text-text-muted mb-6">Recibe nuestras noticias e historias directamente en tu correo.</p>
                <form class="newsletter-form" action="#" method="post">
                    <div class="grid gap-3">
                        <input type="email" name="email" placeholder="Tu correo electrónico" required 
                               class="w-full p-3 border border-var(--color-border) rounded-md focus:outline-none focus:border-var(--color-primary) transition-colors">
                        <button type="submit" class="btn btn-primary w-full">
                            Suscribirme
                        </button>
                    </div>
                </form>
                <p class="text-text-muted text-sm mt-4">No compartimos tus datos con terceros.</p>
            </div>
        </div>
    </section>

    {{-- Sedes --}}
    <section class="section-padding" style="padding-top: var(--spacing-section); padding-bottom: calc(var(--spacing-section) / 2)">
        <div class="container">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h3 class="text-2xl font-bold text-primary mb-3">Nuestras Sedes</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <h4>Antioquia</h4>
                            <p>Encargado: María Pérez</p>
                        </div>
                        <div>
                            <h4>Quibdó</h4>
                            <p>Encargado: Juan Torres</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <h4>La Guajira</h4>
                            <p>Encargado: Ana Gómez</p>
                        </div>
                        <div>
                            <h4>Córdoba</h4>
                            <p>Encargado: Luis Díaz</p>
                        </div>
                    </div>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-primary mb-3">Convocatorias Abiertas</h3>
                    <div class="space-y-4">
                        <div class="pill pill-secondary text-sm">Coordinador pedagógico - ABIERTA</div>
                        <div class="pill pill-secondary text-sm">Docente de arte - ABIERTA</div>
                        <div class="pill pill-closed text-sm">Nutricionista - CERRADA</div>
                        <div class="pill pill-closed text-sm">Profesional de comunicaciones - CERRADA</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection