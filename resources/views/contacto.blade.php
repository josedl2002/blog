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
                @php
                    $isFormOpen = $errors->any() || old('nombre');
                @endphp

                <!-- Botón Desplegable Contáctanos Aquí (100% Tailwind) -->
                <button type="button" id="contact-toggle-btn" aria-expanded="{{ $isFormOpen ? 'true' : 'false' }}" aria-controls="contact-form-wrapper"
                        class="{{ $isFormOpen ? 'hidden ' : '' }}w-full inline-flex items-center justify-center gap-2 font-semibold text-sm px-6 py-3 min-h-[44px] rounded-lg bg-[#FF2187] hover:bg-[#E01B74] text-white shadow-sm hover:shadow-md hover:-translate-y-0.5 active:translate-y-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#353994] transition-all duration-200 cursor-pointer">
                    <span>Contáctanos aquí</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- Formulario desplegable con animación fluida de Tailwind -->
                <div id="contact-form-wrapper" class="grid {{ $isFormOpen ? 'grid-rows-[1fr] opacity-100 translate-y-0' : 'grid-rows-[0fr] opacity-0 -translate-y-2' }} transition-all duration-300 ease-out">
                    <div class="overflow-hidden">
                        <form id="contacto-form" class="newsletter-form" action="{{ route('contacto.store') }}" method="POST" novalidate>
                            @csrf
                            <div class="grid gap-3">
                                <div>
                                    <input type="text" name="nombre" placeholder="Tu nombre" value="{{ old('nombre') }}" 
                                           class="w-full px-4 py-3 bg-white text-[#2A2C5C] text-sm border @error('nombre') border-rose-400 @else border-slate-200 @enderror rounded-xl placeholder:text-slate-400 focus:outline-none focus:border-[#353994] focus:ring-2 focus:ring-[#353994]/20 transition-all duration-200">
                                    @error('nombre')
                                        <p class="text-xs text-rose-500 font-medium mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <input type="text" name="apellido" placeholder="Tu apellido" value="{{ old('apellido') }}" 
                                           class="w-full px-4 py-3 bg-white text-[#2A2C5C] text-sm border @error('apellido') border-rose-400 @else border-slate-200 @enderror rounded-xl placeholder:text-slate-400 focus:outline-none focus:border-[#353994] focus:ring-2 focus:ring-[#353994]/20 transition-all duration-200">
                                    @error('apellido')
                                        <p class="text-xs text-rose-500 font-medium mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <input type="tel" name="telefono" placeholder="Tu número de teléfono" value="{{ old('telefono') }}" 
                                           class="w-full px-4 py-3 bg-white text-[#2A2C5C] text-sm border @error('telefono') border-rose-400 @else border-slate-200 @enderror rounded-xl placeholder:text-slate-400 focus:outline-none focus:border-[#353994] focus:ring-2 focus:ring-[#353994]/20 transition-all duration-200">
                                    @error('telefono')
                                        <p class="text-xs text-rose-500 font-medium mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <input type="email" name="correo" placeholder="Tu correo electrónico" value="{{ old('correo') }}" 
                                           class="w-full px-4 py-3 bg-white text-[#2A2C5C] text-sm border @error('correo') border-rose-400 @else border-slate-200 @enderror rounded-xl placeholder:text-slate-400 focus:outline-none focus:border-[#353994] focus:ring-2 focus:ring-[#353994]/20 transition-all duration-200">
                                    @error('correo')
                                        <p class="text-xs text-rose-500 font-medium mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="w-full">
                                    <label for="toggle-empresa" class="flex items-center justify-between cursor-pointer select-none py-1.5">
                                        <span class="text-sm font-medium text-slate-700">¿Pertenece a una empresa?</span>
                                        <div class="relative inline-flex items-center">
                                            <input type="checkbox" id="toggle-empresa" name="representa_empresa" value="1" {{ old('representa_empresa') ? 'checked' : '' }} class="sr-only peer">
                                            <div class="w-11 h-6 bg-slate-300 border-0 outline-none rounded-full peer peer-checked:bg-[#353994] transition-colors duration-200"></div>
                                            <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white border-0 rounded-full shadow-md transition-transform duration-200 peer-checked:translate-x-5 pointer-events-none"></div>
                                        </div>
                                    </label>
                                    <div id="empresa-field-container" class="grid {{ old('representa_empresa') ? 'grid-rows-[1fr] opacity-100 translate-y-0' : 'grid-rows-[0fr] opacity-0 -translate-y-1' }} transition-all duration-300 ease-out">
                                        <div class="overflow-hidden pt-1">
                                            <input type="text" id="nombre_empresa" name="nombres_empresa" placeholder="Nombre de la empresa" value="{{ old('nombres_empresa') }}" 
                                                   class="w-full px-4 py-3 bg-white text-[#2A2C5C] text-sm border @error('nombres_empresa') border-rose-400 @else border-slate-200 @enderror rounded-xl placeholder:text-slate-400 focus:outline-none focus:border-[#353994] focus:ring-2 focus:ring-[#353994]/20 transition-all duration-200">
                                            @error('nombres_empresa')
                                                <p class="text-xs text-rose-500 font-medium mt-1">{{ $message }}</p>
                                            @enderror
                                        </div>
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

    {{-- Placeholder de carga: círculo girando sobre un fondo atenuado que bloquea la pantalla --}}
    <div id="contacto-overlay" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm" role="status" aria-live="polite" aria-label="Enviando">
            <svg class="h-12 w-12 animate-spin text-[#353994]" fill="none" viewBox="0 0 24 24" aria-hidden="true">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
        </svg>
    </div>

    @if(session('contacto_success'))
        <div id="contacto-success-flag" hidden></div>
    @endif
@endsection