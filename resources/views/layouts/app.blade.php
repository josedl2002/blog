<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="@yield('description', 'Fundación Getsemaní — educación de calidad para la niñez de Colombia.')">

        <title>@yield('title', 'Fundación Getsemaní')</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
        <meta name="theme-color" content="#353994">
        <link rel="canonical" href="{{ url()->current() }}">

        <meta property="og:site_name" content="Fundación Getsemaní">
        <meta property="og:type" content="@yield('og_type', 'website')">
        <meta property="og:title" content="@yield('og_title', 'Fundación Getsemaní — Educación y desarrollo comunitario')">
        <meta property="og:description" content="@yield('og_description', 'Descubre las historias, programas e impacto de la Fundación Getsemaní en las comunidades más vulnerables de Colombia.')">
        <meta property="og:image" content="@yield('og_image', url('logo/logo-principal.png'))">
        <meta property="og:url" content="{{ url()->current() }}">

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="@yield('og_title', 'Fundación Getsemaní')">
        <meta name="twitter:description" content="@yield('og_description', 'Fundación Getsemaní — educación y desarrollo comunitario.')">
        <meta name="twitter:image" content="@yield('og_image', url('logo/logo-principal.png'))">

        @if (config('services.analytics.gtag_id'))
            <script async src="https://www.googletagmanager.com/gtag/js?id={{ config('services.analytics.gtag_id') }}"></script>
            <script>
                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag('js', new Date());
                gtag('config', '{{ config('services.analytics.gtag_id') }}');
            </script>
        @endif

        @vite(['resources/css/app.css', 'resources/css/styles.css', 'resources/js/script.js'])
    </head>
    <body>
        <header class="site-header">
            <nav class="navbar container" aria-label="Navegación principal">
                <a href="{{ route('home') }}" class="brand" aria-label="Fundación Getsemaní — inicio">
                    <img src="{{ asset('logo/logo-principal.png') }}"
                         alt="Logotipo Fundación Getsemaní"
                         class="brand-logo">
                    <span class="brand-name">Fundación Getsemaní</span>
                </a>

                <div class="main-nav" id="mainNav">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Inicio</a>
                    <a href="{{ route('quienes-somos') }}" class="nav-link {{ request()->routeIs('quienes-somos') ? 'active' : '' }}">Quiénes Somos</a>
                    <a href="{{ route('blog') }}" class="nav-link {{ request()->routeIs('blog') ? 'active' : '' }}">Blog</a>
                    <a href="{{ route('contacto') }}" class="nav-link {{ request()->routeIs('contacto') ? 'active' : '' }}">Contacto</a>
                    <a href="{{ route('donar') }}" class="btn btn-accent btn-nav-cta">Donar</a>
                    @guest
                        <a href="{{ route('login') }}" class="nav-link nav-auth {{ request()->routeIs('login') ? 'active' : '' }}">Iniciar sesión</a>
                    @else
                        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary btn-nav-cta" aria-label="Volver al panel de administración">
                            Volver al panel
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="nav-logout">
                            @csrf
                            <button type="submit" class="btn btn-outline btn-nav-cta">Cerrar sesión</button>
                        </form>
                    @endguest
                </div>

                <button type="button" class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="mainNav" aria-label="Abrir menú">
                    <span class="nav-toggle-line" aria-hidden="true"></span>
                    <span class="nav-toggle-line" aria-hidden="true"></span>
                    <span class="nav-toggle-line" aria-hidden="true"></span>
                </button>
            </nav>
        </header>

        <main>
            @yield('content')
        </main>

<footer class="site-footer">
            <div class="container">
                <div class="footer-columns">
                    <div class="footer-col footer-col--brand">
                        <div class="footer-brand-row">
                            <img src="{{ asset('logo/logo-principal.png') }}"
                                 alt="Logotipo Fundación Getsemaní"
                                 class="footer-logo">
                            <span class="footer-brand-name">Fundación Getsemaní</span>
                        </div>
                        <p class="footer-brand-text">
                            Somos una organización dedicada a la educación de calidad y al desarrollo comunitario de las familias más vulnerables de Colombia.
                        </p>
                    </div>

                    <div class="footer-col footer-contact">
                        <h3>Dirección</h3>
                        <p><strong>Dirección:</strong> <span>Calle 2a # 6-52 Calle la Virgen</span></p>
                        <p><strong>Ciudad:</strong> <span>Buenaventura, Valle del Cauca</span></p>
                        <h3>Teléfonos</h3>
                        <p><strong>Principal:</strong> <span>315 460 8781</span></p>
                        <p><strong>Secundario:</strong> <span>304 102 2251</span></p>
                        <h3>Correo y Web</h3>
                        <p><strong>Email:</strong> <span>Fundaciongetsemanifg@gmail.com</span></p>
                        <p><strong>Web:</strong> <span>www.Fundacióngetsemani.com</span></p>
                    </div>

                    <div class="footer-col">
                        <h3>Social</h3>
                        <ul class="footer-socials">
                            <li>
                                <a href="https://www.instagram.com/fundaciongetsemani" rel="noopener" aria-label="Instagram de la fundación" target="_blank">
                                    <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.facebook.com/fundaciongetsemani" rel="noopener" aria-label="Facebook de la fundación" target="_blank">
                                    <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12a10 10 0 10-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46H15.2c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0022 12z"/></svg>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.fundaciongetsemani.com" rel="noopener" aria-label="Sitio web de la fundación" target="_blank">
                                    <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 100 20 10 10 0 000-20zm7.93 8.5h-3.2a15.9 15.9 0 00-1.34-3.94 8.03 8.03 0 014.54 3.94zM12 4.1c.98 1.28 1.82 2.83 2.44 4.4H9.56c.62-1.57 1.46-3.12 2.44-4.4zM4.07 10.5h3.2c-.3 1.24-.47 2.58-.47 4s.17 2.76.47 4h-3.2a8.04 8.04 0 010-8zm1.6 9.5h3.06c.75 2.17 1.8 3.78 3.27 4.55A8 8 0 015.67 20zm4.9 0h2.86c-.87 1.56-1.6 2.57-2.43 3.56-.83-.99-1.56-2-2.43-3.56zm4.86 4.55c1.47-.77 2.52-2.38 3.27-4.55h3.06a8 8 0 01-6.33 4.55zM17.93 16h-3.2c.3-1.24.47-2.58.47-4s-.17-2.76-.47-4h3.2a8.04 8.04 0 010 8z"/></svg>
                                </a>
                            </li>
                        </ul>
                        <p class="footer-socials-note">@fundaciongetsemani</p>
                    </div>
                </div>

                <div class="footer-bottom">
                    <p>&copy; {{ date('Y') }}  Colmadotech SAS. Todos los derechos reservados.</p>
                    <a href="{{ route('politica-privacidad') }}">Política de privacidad</a>
                </div>
            </div>
        </footer>

        <button type="button" class="back-to-top" aria-label="Volver arriba">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="18 15 12 9 6 15"/></svg>
        </button>
    </body>
</html>
