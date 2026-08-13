@extends('layouts.app')

@section('title', 'Quiénes Somos — Fundación Pies Descalzos')

@section('content')
    {{-- Cabecera de sección --}}
    <section class="page-hero">
        <div class="container">
            <span class="eyebrow">Nuestra historia</span>
            <h1>Quiénes Somos</h1>
            <p>
                Somos una fundación que cree en el poder de la educación para romper el ciclo de la pobreza
                en las comunidades más vulnerables de Colombia.
            </p>
        </div>
    </section>

    {{-- Misión / Visión --}}
    <section class="container mission-section">
        <div class="mission-grid">
            <div class="mission-copy">
                <h2>Nuestra misión</h2>
                <p>
                    Garantizar educación pública de calidad para la niñez colombiana, fortaleciendo
                    proyectos pedagógicos, nutricionales y comunitarios en alianza con las familias
                    y los territorios.
                </p>
                <h2>Nuestra visión</h2>
                <p>
                    Un país donde ninguna niña o niño se quede atrás y donde la educación sea el
                    motor del desarrollo social y la construcción de paz.
                </p>
            </div>
            <div class="mission-media">
                <div class="mission-frame">
                    <span class="photo-hills"></span>
                    <span class="photo-sun"></span>
                </div>
            </div>
        </div>
    </section>

    {{-- Métricas de impacto --}}
    <section class="container metrics-section">
        <div class="metrics-grid">
            <div class="metric">
                <span class="metric-number">+280.000</span>
                <span class="metric-label">Beneficiados</span>
            </div>
            <div class="metric">
                <span class="metric-number">+20</span>
                <span class="metric-label">Colegios</span>
            </div>
            <div class="metric">
                <span class="metric-number">+13</span>
                <span class="metric-label">Años de historia</span>
            </div>
            <div class="metric">
                <span class="metric-number">+8</span>
                <span class="metric-label">Regiones</span>
            </div>
        </div>
    </section>
@endsection
