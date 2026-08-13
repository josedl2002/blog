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
                    <span class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 40 40" width="40" height="40">
                            <circle cx="20" cy="20" r="18" fill="#0d9488"/>
                            <path d="M20 6 C28 12 34 20 28 28 C22 34 12 30 12 22 C12 12 14 8 20 6 Z" fill="#f59e0b"/>
                        </svg>
                    </span>
                    <span class="brand-text">
                        <strong>Pies Descalzos</strong>
                        <small>Fundación</small>
                    </span>
                </a>

                <div class="navbar-actions">
                    <a href="#donar" class="btn btn-accent">Donar</a>
                    <button class="menu-toggle" id="menuToggle" aria-expanded="false" aria-controls="siteMenu">
                        <span>Menú</span>
                        <span class="menu-burger" aria-hidden="true">
                            <i></i><i></i><i></i>
                        </span>
                    </button>
                </div>

                <div class="site-menu" id="siteMenu">
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}">Inicio</a>
                    <a href="{{ route('quienes-somos') }}" class="{{ request()->routeIs('quienes-somos') ? 'is-active' : '' }}">Quiénes Somos</a>
                    <a href="{{ route('blog') }}" class="{{ request()->routeIs('blog') ? 'is-active' : '' }}">Blog</a>
                    <a href="{{ route('contacto') }}" class="{{ request()->routeIs('contacto') ? 'is-active' : '' }}">Contacto</a>
                    <a href="#donar" class="btn btn-accent">Donar</a>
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
                                <button type="submit" class="btn btn-primary">Suscribirme</button>
                            </div>
                            <label class="checkbox-consent">
                                <input type="checkbox" required>
                                <span>Acepto el tratamiento de mis datos personales conforme a la política de privacidad.</span>
                            </label>
                        </form>
                    </div>

                    <figure class="footer-photo" aria-hidden="true">
                        <div class="photo-frame">
                            <span class="photo-sun"></span>
                            <span class="photo-hills"></span>
                        </div>
                    </figure>
                </div>

                <div class="footer-columns">
                    <div class="footer-col">
                        <h3>Qué hacemos</h3>
                        <ul>
                            <li><a href="#">Educación</a></li>
                            <li><a href="#">Nutrición</a></li>
                            <li><a href="#">Proyectos comunitarios</a></li>
                            <li><a href="#">Impacto</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h3>Formas de ayudar</h3>
                        <ul>
                            <li><a href="#">Donación regular</a></li>
                            <li><a href="#">Voluntariado</a></li>
                            <li><a href="#">Alianzas</a></li>
                            <li><a href="#">Padrino empresarial</a></li>
                        </ul>
                    </div>
                    <div class="footer-col">
                        <h3>Quiénes somos</h3>
                        <ul>
                            <li><a href="#">Misión</a></li>
                            <li><a href="#">Nuestra historia</a></li>
                            <li><a href="#">Equipo</a></li>
                            <li><a href="#">Blog</a></li>
                            <li><a href="#">Contacto</a></li>
                        </ul>
                    </div>
                </div>

                <div class="footer-bottom">
                    <p>&copy; {{ date('Y') }} Fundación Pies Descalzos. Todos los derechos reservados.</p>
                    <a href="#">Política de privacidad</a>
                </div>
            </div>
        </footer>
    </body>
</html>
