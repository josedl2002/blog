@extends('layouts.app')

@section('title', 'Cómo donar — Fundación Pies Descalzos')

@section('content')
    {{-- Hero de Donaciones --}}
    <section class="hero-section">
        <div class="container">
            <div class="max-w-2xl mx-auto text-center">
                <p class="section-kicker">Dona</p>
                <h1 class="text-primary mb-3">Cómo donar</h1>
                <p class="text-lg text-text-muted">
                    Tu apoyo permite implementar nuestros proyectos educativos y transformar la vida de niñas, niños y adolescentes en Colombia.
                </p>
            </div>
        </div>
    </section>

    {{-- Datos para donar --}}
    <section class="section-padding">
        <div class="container">
            <div class="donation-grid">
                {{-- Datos bancarios --}}
                <div class="donation-card">
                    <h3 class="donation-title">Si estás en Colombia</h3>
                    <p class="text-text-muted mb-4">Puedes hacer tu donación a:</p>
                    <ul class="bank-details">
                        <li><strong>Bancolombia</strong></li>
                        <li>Cuenta Ahorros</li>
                        <li class="bank-account">#209-658065-20</li>
                        <li>Fundación Pies Descalzos</li>
                        <li>NIT 802016680</li>
                    </ul>
                </div>

                {{-- QR --}}
                <div class="donation-card donation-card--center">
                    <p class="text-text-muted mb-3">O escanea el siguiente código QR con la app de tu banco:</p>
                    <div class="qr-box" aria-hidden="true">
                        <svg viewBox="0 0 64 64" width="120" height="120" fill="none">
                            <rect x="6" y="6" width="20" height="20" fill="#111827"/>
                            <rect x="38" y="6" width="20" height="20" fill="#111827"/>
                            <rect x="6" y="38" width="20" height="20" fill="#111827"/>
                            <rect x="14" y="14" width="4" height="4" fill="#fff"/>
                            <rect x="46" y="14" width="4" height="4" fill="#fff"/>
                            <rect x="14" y="46" width="4" height="4" fill="#fff"/>
                            <rect x="30" y="30" width="2" height="2" fill="#111827"/>
                            <rect x="34" y="30" width="6" height="2" fill="#111827"/>
                            <rect x="42" y="30" width="2" height="2" fill="#111827"/>
                            <rect x="30" y="34" width="2" height="6" fill="#111827"/>
                            <rect x="34" y="42" width="2" height="2" fill="#111827"/>
                            <rect x="38" y="44" width="6" height="2" fill="#111827"/>
                            <rect x="46" y="42" width="2" height="2" fill="#111827"/>
                            <rect x="34" y="34" width="2" height="2" fill="#111827"/>
                            <rect x="30" y="44" width="2" height="2" fill="#111827"/>
                            <rect x="42" y="34" width="2" height="2" fill="#111827"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Métodos de pago --}}
    <section class="methods-section bg-muted">
        <div class="container">
            <div class="section-header">
                <p class="section-kicker">Métodos de pago</p>
                <h2 class="section-title">¿Cómo puedes donar?</h2>
            </div>
            <div class="methods-grid">
                <div class="method-card">
                    <h4>Transferencia bancaria</h4>
                    <p>Realiza tu aporte directamente a nuestra cuenta de Bancolombia desde cualquier banco del país.</p>
                </div>
                <div class="method-card">
                    <h4>Tarjetas crédito y débito</h4>
                    <p>Aceptamos pagos con tarjeta de crédito y débito a través de nuestra plataforma en línea.</p>
                </div>
                <div class="method-card">
                    <h4>Pagos en línea</h4>
                    <p>Dona de forma segura desde Colombia o cualquier parte del mundo con nuestros métodos en línea.</p>
                </div>
            </div>
        </div>
    </section>
@endsection