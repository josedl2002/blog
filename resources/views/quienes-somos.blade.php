@extends('layouts.app')

@section('title', 'Quiénes Somos — Fundación Getsemaní')

@section('content')
    {{-- Sección principal: Nosotros --}}
    <section id="about" class="about-section band-blue">
        <div class="container">
            <div class="about-grid">
                <figure class="about-media">
                    <img src="{{ asset('IMG/foto-fundacion.jpeg') }}"
                         alt="Comunidad beneficiada por la fundación"
                         width="1200" height="800"
                         class="about-image"
                         loading="lazy">
                    <div class="about-badge">
                        <strong>+280,000</strong>
                        <span>beneficiarios impactados</span>
                    </div>
                </figure>

                <div class="about-content">
                    <span class="badge-pill">Sobre Nosotros</span>
                    <h1>Una fundación que transforma vidas</h1>
                    <p class="about-lead">
                        Somos una organización dedicada a la educación y el desarrollo comunitario en las comunidades más vulnerables de Colombia. Desde hace más de una década, trabajamos para garantizar acceso a una educación de calidad y proyectos de nutrición integral.
                    </p>

                    <div class="mission-grid">
                        <article class="essential-card">
                            <h3 class="mission-title">Nuestra Misión</h3>
                            <p class="text-text-muted leading-relaxed">
                                Garantizar educación pública de calidad para la niñez colombiana, fortaleciendo proyectos pedagógicos, nutricionales y comunitarios en alianza con las familias y los territorios.
                            </p>
                        </article>
                        <article class="essential-card">
                            <h3 class="mission-title">Nuestra Visión</h3>
                            <p class="text-text-muted leading-relaxed">
                                Un país donde ninguna niña o niño se quede atrás y donde la educación sea el motor del desarrollo social y la construcción de paz.
                            </p>
                        </article>
                    </div>

                    <div class="about-actions">
                        <a href="{{ route('donar') }}" class="btn btn-accent">Donar ahora</a>
                        <a href="{{ route('blog') }}" class="btn btn-outline">Conoce nuestros programas</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Dónde estamos ubicados --}}
    <section class="section-padding band-gray">
        <div class="container">
            <div class="section-header text-center reveal-up" style="margin-left:auto;margin-right:auto">
                <h2 class="section-title">¿Dónde estamos ubicados?</h2>
            </div>
            <p class="text-text-muted leading-relaxed mb-4">
                Puedes encontrarnos en Colombia, Valle del Cauca, Buenaventura, Calle 2.
            </p>
            <div id="map" class="h-[420px] w-full overflow-hidden rounded-2xl border border-[#353994]/15"></div>
        </div>
    </section>

    {{-- Impacto en Números --}}
    <section class="stats-section bg-muted band-blue">
        <div class="container">
            <div class="section-header text-center reveal-up" style="margin-left:auto;margin-right:auto">
                <p class="section-kicker">Nuestro impacto</p>
                <h2 class="section-title">Resultados que inspiran</h2>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center reveal-up">
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title stat-figure font-semibold">+280,000</h3>
                        <p class="news-excerpt">Beneficiados</p>
                    </div>
                </article>
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title stat-figure font-semibold">+20</h3>
                        <p class="news-excerpt">Colegios</p>
                    </div>
                </article>
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title stat-figure font-semibold">+13</h3>
                        <p class="news-excerpt">Años de historia</p>
                    </div>
                </article>
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title stat-figure font-semibold">+8</h3>
                        <p class="news-excerpt">Regiones</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- Contexto de la fundación --}}
    <section class="bg-muted section-padding band-gray">
        <div class="container">
            <div class="max-w-3xl mx-auto reveal-up">
                <div class="mission-card">
                    <h3 class="mission-title">Nuestro contexto</h3>
                    <p class="text-text-muted leading-relaxed">
                        Nuestra fundación nació de un centro de restauración con un enfoque social y espiritual, atendiendo a cerca de 1000 beneficiarios de todas las edades, desde nuestra sede principal y una subsede en un barrio vulnerable de la comunidad.
                    </p>
                    <p class="text-text-muted leading-relaxed">
                        Promovemos el desarrollo social y la beneficencia para toda la población en todas las edades, transformando vidas mediante programas especializados, talleres vivenciales y capacitación en autoconocimiento para dejar un legado espiritual en cada familia.
                    </p>
                    <p class="text-text-muted leading-relaxed">
                        A través del arte, la música, la nutrición y el acompañamiento integral, trabajamos por la construcción de paz y el desarrollo comunitario de las familias más necesitadas.
                    </p>
                    <p class="text-text-muted leading-relaxed mb-0">
                        Atendemos a familias altamente vulnerables con barreras para acceder a derechos fundamentales como la alimentación, la salud, la educación y la vivienda, mayoritariamente hogares disfuncionales o con ausencia parental.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Nuestra Vulnerabilidad --}}
    <section class="section-padding band-blue">
        <div class="container">
            <div class="section-header reveal-up" style="margin-left:auto;margin-right:auto">
                <p class="section-kicker">Por qué lo hacemos</p>
                <h2 class="section-title">Nuestra Vulnerabilidad</h2>
            </div>
            <div class="news-grid reveal-up">
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title font-semibold">Inseguridad Alimentaria</h3>
                        <p class="news-excerpt">Desnutrición que afecta la salud, el desarrollo y el rendimiento escolar; familias que no alcanzan las tres comidas diarias.</p>
                    </div>
                </article>
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title font-semibold">Abandono en la Vejez</h3>
                        <p class="news-excerpt">Adultos mayores afectados por la falta de alimentos, deterioro físico y abandono, quedando al cuidado de vecinos o amigos.</p>
                    </div>
                </article>
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title font-semibold">Falta de Oportunidades Juveniles</h3>
                        <p class="news-excerpt">Escasez de alternativas artísticas, deportivas y cognitivas que empuja a los jóvenes hacia bandas delincuenciales.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- Nuestros Programas --}}
    <section class="section-padding band-gray">
        <div class="container">
            <div class="section-header reveal-up" style="margin-left:auto;margin-right:auto">
                <p class="section-kicker">Qué hacemos</p>
                <h2 class="section-title">Nuestros Programas</h2>
            </div>
            <div class="news-grid reveal-up">
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title font-semibold">Alcance / "Vamos Tura"</h3>
                        <p class="news-excerpt">Trabajo de calle con habitantes de calle: rescate, acompañamiento y alimentación, respondiendo al consumo de drogas, la pobreza y el maltrato infantil e intrafamiliar.</p>
                    </div>
                </article>
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title font-semibold">Club JOPE</h3>
                        <p class="news-excerpt">Programa para adolescentes de 12 a 18 años, enfocado en la evangelización a través de la danza, el baile urbano y el teatro. Ha crecido de 50 a 150 jóvenes.</p>
                    </div>
                </article>
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title font-semibold">Baile Urbano</h3>
                        <p class="news-excerpt">Formación en arte, música y baile urbano cristiano para 50 jóvenes, como herramienta de construcción de paz y expresión comunitaria.</p>
                    </div>
                </article>
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title font-semibold">Escuela de Música "Adorando como en el Cielo"</h3>
                        <p class="news-excerpt">Enseñanza de instrumentos y canto, con práctica en los servicios de la iglesia.</p>
                    </div>
                </article>
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title font-semibold">Los Timoteos</h3>
                        <p class="news-excerpt">Trabajo con niños como puente entre las familias y la fundación: apoyo en alimentación, vestido, medicamentos, atención médica y académica.</p>
                    </div>
                </article>
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title font-semibold">Conversatorios a madres</h3>
                        <p class="news-excerpt">Espacios de orientación sobre crianza y manejo de desafíos familiares.</p>
                    </div>
                </article>
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title font-semibold">Comedor Comunitario "GOSEN"</h3>
                        <p class="news-excerpt">Nutrición para niños (0-17 años), adultos mayores y habitantes de calle en los estratos 0 y 1 de varias comunas de la ciudad.</p>
                    </div>
                </article>
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title font-semibold">Orquesta Sinfónica Juvenil e Infantil</h3>
                        <p class="news-excerpt">Proyecto en proyección para canalizar el talento musical de niños y jóvenes con instrumentos de viento, cuerda y percusión, con enfoque en construcción de paz.</p>
                    </div>
                </article>
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title font-semibold">Un Regalo de Navidad</h3>
                        <p class="news-excerpt">Campaña navideña de donación de ropa, juguetes y calzado a niños de sectores vulnerables.</p>
                    </div>
                </article>
                <article class="news-card">
                    <div class="news-body">
                        <h3 class="news-title font-semibold">Adoración Pública</h3>
                        <p class="news-excerpt">Evento anual con expresiones artísticas y de fe orientadas a la reconciliación y la paz del territorio.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    {{-- Otras líneas de trabajo --}}
    <section class="bg-muted section-padding band-blue">
        <div class="container">
            <div class="section-header reveal-up">
                <p class="section-kicker">Más allá de los programas</p>
                <h2 class="section-title">Otras líneas de trabajo</h2>
            </div>
            <div class="space-y-3 reveal-up" style="display:flex;flex-wrap:wrap;gap:0.5rem">
                <span class="pill">Apoyo a mujeres en situación de abandono</span>
                <span class="pill">Talleres de emprendimiento</span>
                <span class="pill">Convenios con entidades de recreación</span>
                <span class="pill">Alianzas con la Armada (Batallón Fluvial)</span>
                <span class="pill">Escuelas de patinaje</span>
                <span class="pill">Escuelas de natación</span>
            </div>
        </div>
    </section>

    {{-- Historia Destacada --}}
    <section class="section-padding band-gray">
        <div class="container">
            <div class="historias-grid reveal-up">
                <div>
                    <p class="section-kicker">Testimonios</p>
                    <h3 class="section-title mb-3">Historias de Impacto</h3>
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
                         src="{{ asset('IMG/foto-fundacion.jpeg') }}" 
                         alt="Comunidad beneficiada por el programa"
                         loading="lazy">
                    <figcaption class="stat-chip">+280,000 beneficiarios</figcaption>
                </figure>
            </div>
        </div>
    </section>
@endsection