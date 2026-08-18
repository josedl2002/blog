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
                <form class="newsletter-form" action="#" method="post">
                    <div class="grid gap-3">
                        <input type="text" name="nombre" placeholder="Tu nombre" required 
                               class="w-full px-4 py-3 bg-white text-[#2A2C5C] text-sm border border-slate-200 rounded-xl placeholder:text-slate-400 focus:outline-none focus:border-[#353994] focus:ring-2 focus:ring-[#353994]/20 transition-all duration-200">
                        <input type="text" name="apellido" placeholder="Tu apellido" required 
                               class="w-full px-4 py-3 bg-white text-[#2A2C5C] text-sm border border-slate-200 rounded-xl placeholder:text-slate-400 focus:outline-none focus:border-[#353994] focus:ring-2 focus:ring-[#353994]/20 transition-all duration-200">
                        <input type="tel" name="telefono" placeholder="Tu número de teléfono" required 
                               class="w-full px-4 py-3 bg-white text-[#2A2C5C] text-sm border border-slate-200 rounded-xl placeholder:text-slate-400 focus:outline-none focus:border-[#353994] focus:ring-2 focus:ring-[#353994]/20 transition-all duration-200">
                        <input type="email" name="email" placeholder="Tu correo electrónico" required 
                               class="form-input">

                        <div class="w-full">
                            <label for="toggle-empresa" class="flex items-center justify-between cursor-pointer select-none py-1.5">
                                <span class="text-sm font-medium text-slate-700">¿Pertenece a una empresa?</span>
                                <div class="relative inline-flex items-center">
                                    <input type="checkbox" id="toggle-empresa" name="pertenece_empresa" value="1" class="sr-only peer">
                                    <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-[#353994]/30 rounded-full peer peer-checked:bg-[#353994] transition-colors duration-200"></div>
                                    <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full shadow-md transition-transform duration-200 peer-checked:translate-x-5 pointer-events-none"></div>
                                </div>
                            </label>
                            <div id="empresa-field-container" class="hidden mt-2 transition-all duration-300">
                                <input type="text" id="nombre_empresa" name="nombre_empresa" placeholder="Nombre de la empresa" 
                                       class="w-full px-4 py-3 bg-white text-[#2A2C5C] text-sm border border-slate-200 rounded-xl placeholder:text-slate-400 focus:outline-none focus:border-[#353994] focus:ring-2 focus:ring-[#353994]/20 transition-all duration-200">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-accent w-full">
                            Suscribirme
                        </button>
                    </div>
                </form>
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