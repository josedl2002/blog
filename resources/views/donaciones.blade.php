@extends('layouts.app')

@section('title', 'Cómo donar — Fundación Getsemaní')

@section('content')
    {{-- Flyer de donaciones --}}
    <section class="regala-flyer">
        <div class="container">
            <div class="regala-flyer-card">
                <div class="regala-flyer-media">
                    <img src="{{ asset('IMG/donaciones.jpeg') . '?v=2' }}"
                         alt="Donación de útiles escolares"
                         width="1200" height="800"
                         class="regala-flyer-image"
                         loading="lazy">
                </div>

                <div class="regala-flyer-content reveal-up">
                    <h1 class="regala-flyer-title">
                        <span class="regala-hand">Regala</span>
                        <span class="regala-accent">Oportunidades</span>
                    </h1>

                    <p class="regala-flyer-desc">
                        Dona útiles escolares y apoya a niños que lo necesitan. Cada aporte cuenta.
                    </p>

                    <div class="regala-flyer-fields">
                        <div class="regala-field">
                            <span class="regala-field-label">Punto de entrega</span>
                            <span class="regala-field-value">Buenaventura, Valle del Cauca</span>
                        </div>
                        <div class="regala-field">
                            <span class="regala-field-label">Cuenta de ahorros</span>
                            <span class="regala-field-value">842-968186-73 Bancolombia</span>
                        </div>
                        <div class="regala-field regala-field--full">
                            <span class="regala-field-label">NIT</span>
                            <span class="regala-field-value">901196695</span>
                        </div>
                    </div>

                    <p class="regala-flyer-cta">¡Súmate y regala oportunidades!</p>
                </div>
            </div>
        </div>

        <div class="regala-flyer-strip">
            <div class="container">
                <div class="regala-flyer-strip-inner reveal-up">
                    <span>315 460 8781 · 304 102 2251</span>
                    <span>@fundaciongetsemani</span>
                </div>
            </div>
        </div>
    </section>
@endsection