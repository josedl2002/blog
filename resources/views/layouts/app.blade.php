<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="@yield('description', 'Fundación Getsemaní — educación de calidad para la niñez de Colombia.')">

        <title>@yield('title', 'Fundación Getsemaní')</title>

        @vite(['resources/css/app.css', 'resources/css/styles.css', 'resources/js/script.js'])
    </head>
    <body>
        <header class="site-header">
            <nav class="navbar container" aria-label="Navegación principal">
<a href="{{ route('home') }}" class="brand" aria-label="Fundación Getsemaní — inicio">
                    <img src="{{ asset('logo/logo-principal.png') }}"
                         alt="Fundación Getsemaní"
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
                <div class="footer-columns">
                    <div class="footer-col footer-col--brand">
                        <div class="footer-brand-row">
                            <img src="{{ asset('logo/logo-principal.png') }}"
                                 alt="Fundación Getsemaní"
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
                                <a href="#" aria-label="Facebook">
                                    <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12a10 10 0 10-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.78-3.89 1.09 0 2.24.2 2.24.2v2.46H15.2c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0022 12z"/></svg>
                                </a>
                            </li>
                            <li>
                                <a href="#" aria-label="Twitter">
                                    <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.24 2.25h3.31l-7.23 8.26L22.84 21.75h-6.66l-5.22-6.82-5.97 6.82H1.68l7.73-8.84L1.25 2.25h6.83l4.72 6.24 5.44-6.24z"/></svg>
                                </a>
                            </li>
                            <li>
                                <a href="#" aria-label="Instagram">
                                    <svg fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="footer-bottom">
                    <p>&copy; {{ date('Y') }} Fundación Getsemaní. Todos los derechos reservados.</p>
                    <a href="#">Política de privacidad</a>
                </div>
            </div>
        </footer>
    </body>
</html>
