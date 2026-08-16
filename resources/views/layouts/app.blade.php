<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="@yield('description', 'Fundación Pies Descalzos — educación de calidad para la niñez de Colombia.')">

        <title>@yield('title', 'Fundación Pies Descalzos')</title>

        @vite(['resources/css/app.css', 'resources/css/styles.css', 'resources/js/script.js'])
    </head>
    <body>
        <header class="site-header">
            <nav class="navbar container" aria-label="Navegación principal">
<a href="{{ route('home') }}" class="brand" aria-label="Fundación Pies Descalzos — inicio">
                    <img src="{{ asset('logo/logo-principal.png') }}"
                         alt="Fundación Pies Descalzos"
                         class="brand-logo">
                </a>

                <div class="site-menu" id="siteMenu">
                    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Inicio</a>
                    <a href="{{ route('quienes-somos') }}" class="nav-link {{ request()->routeIs('quienes-somos') ? 'active' : '' }}">Quiénes Somos</a>
                    <a href="{{ route('blog') }}" class="nav-link {{ request()->routeIs('blog') ? 'active' : '' }}">Blog</a>
                    <a href="{{ route('contacto') }}" class="nav-link {{ request()->routeIs('contacto') ? 'active' : '' }}">Contacto</a>
                    @guest
                        <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">Iniciar sesión</a>
                    @else
                        <form method="POST" action="{{ route('logout') }}" style="display:inline">
                            @csrf
                            <button type="submit" class="nav-link bg-transparent p-0 font-inherit text-inherit shadow-none">Cerrar sesión</button>
                        </form>
                    @endguest
                </div>
            </nav>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="site-footer">
            <div class="container">
                <div class="footer-top">
                    <div class="footer-newsletter">
                        <h2 class="footer-title">Mantente al día</h2>
                        <p>Recibe nuestras noticias e historias directamente en tu correo.</p>
                        <form class="newsletter-form" action="#" method="post">
                            @csrf
                            <div class="newsletter-row">
                                <input type="email" name="email" placeholder="Tu correo electrónico" required aria-label="Correo electrónico">
                                <button type="submit" class="btn btn-accent">Suscribirme</button>
                            </div>
                            <label class="checkbox-consent">
                                <input type="checkbox" required>
                                <span>Acepto el tratamiento de mis datos personales conforme a la política de privacidad.</span>
                            </label>
                        </form>
                    </div>
                </div>
 <div class="footer-columns">
                    <div class="footer-col footer-col--brand">
                        <img src="{{ asset('logo/logo-invertido.jpg') }}"
                             alt="Fundación Pies Descalzos"
                             class="footer-logo">
                    </div>
                    {{-- Qué hacemos, Formas de ayudar y Quiénes somos (ocultas temporalmente)
                    <div class="footer-col">
                        <h3>Qué hacemos</h3>
                        <ul>
                            <li><a href="{{ route('quienes-somos') }}">Educación</a></li>
                            <li><a href="{{ route('quienes-somos') }}">Nutrición</a></li>
                            <li><a href="{{ route('quienes-somos') }}">Proyectos comunitarios</a></li>
                            <li><a href="{{ route('quienes-somos') }}">Impacto</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h3>Formas de ayudar</h3>
                        <ul>
                            <li><a href="{{ route('donar') }}">Donación regular</a></li>
                            <li><a href="{{ route('contacto') }}">Voluntariado</a></li>
                            <li><a href="{{ route('contacto') }}">Alianzas</a></li>
                            <li><a href="{{ route('donar') }}">Padrino empresarial</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h3>Quiénes somos</h3>
                        <ul>
                            <li><a href="{{ route('quienes-somos') }}">Misión</a></li>
                            <li><a href="{{ route('quienes-somos') }}">Nuestra historia</a></li>
                            <li><a href="{{ route('quienes-somos') }}">Equipo</a></li>
                            <li><a href="{{ route('blog') }}">Blog</a></li>
                            <li><a href="{{ route('contacto') }}">Contacto</a></li>
                        </ul>
                    </div>
                    --}}
                </div>

                <div class="footer-bottom">
                    <p>&copy; {{ date('Y') }} Fundación Pies Descalzos. Todos los derechos reservados.</p>
                    <a href="#">Política de privacidad</a>
                </div>
            </div>
        </footer>
    </body>
</html>
