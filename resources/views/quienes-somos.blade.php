@extends('layouts.app')

@section('title', 'Quiénes Somos — Fundación Pies Descalzos')

@section('content')
    {{-- Hero Secundario --}}
    <section class="hero-section section-padding" style="padding-top: var(--spacing-section); padding-bottom: calc(var(--spacing-section) / 2)">
        <div class="container">
            <div class="max-w-2xl mx-auto text-center">
                <h2 class="text-3xl font-bold text-primary mb-2">Quiénes Somos</h2>
                <p class="text-base text-text-muted leading-relaxed mb-6">
                    Somos una organización dedicada a la educación y el desarrollo comunitario en las comunidades más vulnerables de Colombia. Desde hace más de una década, trabajamos para garantizar acceso a una educación de calidad y proyectos de nutrición integral.
                </p>
            </div>
        </div>
    </section>

    {{-- Misión y Visión --}}
    <section class="section-padding" style="padding-top: var(--spacing-section); padding-bottom: calc(var(--spacing-section) / 2)">
        <div class="container">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                <div>
                    <h3 class="text-2xl font-bold text-primary mb-3">Nuestra Misión</h3>
                    <p class="text-text-muted leading-relaxed">
                        Garantizar educación pública de calidad para la niñez colombiana, fortaleciendo proyectos pedagógicos, nutricionales y comunitarios en alianza con las familias y los territorios.
                    </p>
                </div>
                <div>
                    <h3 class="text-2xl font-bold text-primary mb-3">Nuestra Visión</h3>
                    <p class="text-text-muted leading-relaxed">
                        Un país donde ninguna niña o niño se quede atrás y donde la educación sea el motor del desarrollo social y la construcción de paz.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Impacto en Números --}}
    <section class="section-padding bg-gray-50" style="padding-top: var(--spacing-section); padding-bottom: calc(var(--spacing-section) / 2)">
        <div class="container">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                <div>
                    <p class="text-4xl font-bold text-primary">+280,000</p>
                    <p class="text-sm text-text-muted">Beneficiados</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-primary">+20</p>
                    <p class="text-sm text-text-muted">Colegios</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-primary">+13</p>
                    <p class="text-sm text-text-muted">Años de historia</p>
                </div>
                <div>
                    <p class="text-4xl font-bold text-primary">+8</p>
                    <p class="text-sm text-text-muted">Regiones</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Historia Destacada --}}
    <section class="section-padding" style="padding-top: var(--spacing-section); padding-bottom: calc(var(--spacing-section) / 2)">
        <div class="container">
            <div class="historias-grid">
                <div>
                    <h3 class="text-2xl font-bold text-primary mb-3">Historias de Impacto</h3>
                    <p class="text-text-muted leading-relaxed">
                        Compartimos testimonios reales de niños, niñas y familias que han sido parte de nuestros proyectos educativos y nutricionales. Cada historia es un paso hacia un futuro mejor.
                    </p>
                    <div class="testimonio-card">
                        <blockquote>
                            <p>El programa cambió mi vida. Ahora mis hijos tienen esperanza.</p>
                        </blockquote>
                        <figcaption class="text-sm text-muted-foreground">María, Cartagena</figcaption>
                    </div>
                </div>
                <figure class="historias-media">
                    <img width="800" height="600" 
                         src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?q=80&w=800&auto=format&fit=crop" 
                         alt="Comunidad educativa beneficiada por el programa"
                         loading="lazy">
                    <figcaption class="stat-chip">+280,000 beneficiarios</figcaption>
                </figure>
            </div>
        </div>
    </section>
@endsection