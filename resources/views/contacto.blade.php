@extends('layouts.app')

@section('title', 'Contacto — Fundación Pies Descalzos')

@section('content')
    {{-- Cabecera de sección --}}
    <section class="page-hero">
        <div class="container">
            <span class="eyebrow">Escríbenos</span>
            <h1>Contacto</h1>
            <p>¿Tienes preguntas, quieres aliarte con nosotros o ser parte del equipo? Estamos aquí para ti.</p>
        </div>
    </section>

    {{-- Correos --}}
    <section class="container contact-section">
        <h2 class="section-heading">Correos de atención</h2>
        <div class="pill-row">
            <a href="mailto:tesoreria@piesdescalzos.org" class="pill">Tesoreria</a>
            <a href="mailto:soporte@piesdescalzos.org" class="pill">Soporte</a>
            <a href="mailto:alianzas@piesdescalzos.org" class="pill">Alianzas</a>
        </div>
    </section>

    {{-- Sedes --}}
    <section class="container contact-section">
        <h2 class="section-heading">Nuestras sedes</h2>
        <div class="sedes-grid">
            <div class="sede">
                <h3>Antioquia</h3>
                <span class="sede-encargado">Encargado: María Pérez</span>
            </div>
            <div class="sede">
                <h3>Quibdó</h3>
                <span class="sede-encargado">Encargado: Juan Torres</span>
            </div>
            <div class="sede">
                <h3>La Guajira</h3>
                <span class="sede-encargado">Encargado: Ana Gómez</span>
            </div>
            <div class="sede">
                <h3>Córdoba</h3>
                <span class="sede-encargado">Encargado: Luis Díaz</span>
            </div>
            <div class="sede">
                <h3>Cartagena</h3>
                <span class="sede-encargado">Encargado: Camila Ruiz</span>
            </div>
            <div class="sede">
                <h3>Bogotá</h3>
                <span class="sede-encargado">Encargado: David Mora</span>
            </div>
        </div>
    </section>

    {{-- Convocatorias --}}
    <section class="container contact-section">
        <h2 class="section-heading">Convocatorias abiertas</h2>
        <div class="conv-table">
            <div class="conv-row conv-head">
                <span>Vacante</span>
                <span>Inicio</span>
                <span>Cierre</span>
                <span>Estado</span>
            </div>
            <div class="conv-row">
                <span>Coordinador pedagógico</span>
                <span>01 Mar 2026</span>
                <span>15 Mar 2026</span>
                <span class="badge badge-open">ABIERTA</span>
            </div>
            <div class="conv-row">
                <span>Docente de arte</span>
                <span>01 Abr 2026</span>
                <span>20 Abr 2026</span>
                <span class="badge badge-open">ABIERTA</span>
            </div>
            <div class="conv-row">
                <span>Nutricionista</span>
                <span>10 Ene 2026</span>
                <span>30 Ene 2026</span>
                <span class="badge badge-closed">CERRADA</span>
            </div>
            <div class="conv-row">
                <span>Profesional de comunicaciones</span>
                <span>05 Feb 2026</span>
                <span>28 Feb 2026</span>
                <span class="badge badge-closed">CERRADA</span>
            </div>
        </div>
    </section>
@endsection
