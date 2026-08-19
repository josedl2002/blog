@extends('layouts.app')

@section('title', 'Política de Privacidad — Fundación Getsemaní')

@section('content')
    <section class="section-padding band-blue">
        <div class="container" style="max-width: 820px">
            <div class="section-header" style="margin-left:0">
                <p class="section-kicker">Legal</p>
                <h1 class="section-title">Política de Privacidad</h1>
            </div>
            <p class="text-text-muted mb-6">Última actualización: agosto de 2026.</p>

            <div class="privacy-content space-y-4" style="display:grid;gap:1.25rem">
                <article class="essential-card">
                    <h2 class="mission-title">1. Responsable del tratamiento</h2>
                    <p class="text-text-muted leading-relaxed mb-0">
                        Fundación Getsemaní, en adelante «la Fundación», es la responsable del tratamiento de los
                        datos personales que se recojan a través de este sitio web. Cualquier consulta puede
                        dirigirse a nuestra sede en Buenaventura, Valle del Cauca, Colombia.
                    </p>
                </article>

                <article class="essential-card">
                    <h2 class="mission-title">2. Datos que recopilamos</h2>
                    <ul class="list-disc" style="padding-left:1.25rem;display:grid;gap:.4rem">
                        <li class="text-text-muted">Correo electrónico, cuando te suscribes a nuestro boletín.</li>
                        <li class="text-text-muted">Nombre y datos de contacto, cuando nos escribes desde el formulario de contacto.</li>
                        <li class="text-text-muted">Información de uso anónima del sitio, para medir su funcionamiento.</li>
                    </ul>
                </article>

                <article class="essential-card">
                    <h2 class="mission-title">3. Finalidad del tratamiento</h2>
                    <p class="text-text-muted leading-relaxed mb-0">
                        Tus datos se utilizan exclusivamente para: enviar comunicaciones sobre nuestras noticias,
                        programas y campañas de donación; responder a tus solicitudes; y mejorar la experiencia del
                        sitio web. No vendemos ni compartimos tus datos con terceros para fines comerciales.
                    </p>
                </article>

                <article class="essential-card">
                    <h2 class="mission-title">4. Derechos de los titulares</h2>
                    <p class="text-text-muted leading-relaxed mb-0">
                        De conformidad con la Ley 1581 de 2012, puedes ejercer en cualquier momento tus derechos de
                        conocer, actualizar, rectificar y suprimir tus datos personales, así como revocar la
                        autorización de su tratamiento, escribiéndonos a nuestra sede o a través del formulario de
                        contacto del sitio.
                    </p>
                </article>

                <article class="essential-card">
                    <h2 class="mission-title">5. Conservación de los datos</h2>
                    <p class="text-text-muted leading-relaxed mb-0">
                        Los datos personales se conservarán únicamente durante el tiempo necesario para cumplir las
                        finalidades descritas y mientras no solicites su supresión.
                    </p>
                </article>

                <article class="essential-card">
                    <h2 class="mission-title">6. Cambios a esta política</h2>
                    <p class="text-text-muted leading-relaxed mb-0">
                        La Fundación podrá actualizar esta política de privacidad cuando lo considere necesario.
                        Te invitamos a revisar periódicamente esta página para estar informado sobre cómo protegemos
                        tu información.
                    </p>
                </article>
            </div>
        </div>
    </section>
@endsection
