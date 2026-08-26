<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/svg+xml" href="{{ url('favicon.svg') }}">
        <meta name="theme-color" content="#353994">
        <title>@yield('title', 'Administración') — Fundación Getsemaní</title>
        @vite(['resources/css/app.css', 'resources/js/admin.js', 'resources/js/script.js'])
    </head>
    <body class="bg-slate-100 text-slate-900 antialiased">
        <div class="flex min-h-screen">
            {{-- Sidebar --}}
            <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-slate-900 text-slate-200 overflow-y-auto -translate-x-full transition-transform duration-200 ease-in-out md:translate-x-0">
                <div class="flex items-center justify-between gap-3 border-b border-slate-800 px-5 py-5">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('logo/logo-principal.png') }}"
                             alt="Logotipo Fundación Getsemaní"
                             class="h-10 w-auto rounded-md bg-white p-1">
                        <div class="leading-tight">
                            <strong class="block text-sm text-white">Getsemaní</strong>
                            <small class="text-xs text-slate-400">Panel de administración</small>
                        </div>
                    </div>
                    <button type="button" id="adminSidebarClose"
                            class="md:hidden flex-shrink-0 rounded-lg p-2 text-slate-300 transition hover:bg-slate-800 hover:text-white"
                            aria-label="Cerrar menú">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <nav class="flex-1 space-y-1 px-3 py-4" aria-label="Navegación del panel">
                    <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">Contenido</p>
                    <a href="{{ route('admin.posts.index') }}"
                       aria-current="{{ request()->routeIs('admin.posts.*') ? 'page' : 'false' }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.posts.*') ? 'bg-[#009637] text-white' : 'hover:bg-slate-800' }}">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Posts
                    </a>
                    <a href="{{ route('admin.categories.index') }}"
                       aria-current="{{ request()->routeIs('admin.categories.*') ? 'page' : 'false' }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.categories.*') ? 'bg-[#009637] text-white' : 'hover:bg-slate-800' }}">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        Categorías
                    </a>
                    <a href="{{ route('admin.contactos.index') }}"
                       aria-current="{{ request()->routeIs('admin.contactos.*') ? 'page' : 'false' }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.contactos.*') ? 'bg-[#009637] text-white' : 'hover:bg-slate-800' }}">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                        Contactos
                    </a>
                    <p class="px-3 pb-2 pt-4 text-xs font-semibold uppercase tracking-wider text-slate-500">Cuenta</p>
                    <a href="{{ route('admin.password.edit') }}"
                       aria-current="{{ request()->routeIs('admin.password.*') ? 'page' : 'false' }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.password.*') ? 'bg-[#009637] text-white' : 'text-slate-400 hover:bg-slate-800' }}">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-1.5 0h12a1.5 1.5 0 011.5 1.5v6a1.5 1.5 0 01-1.5 1.5h-12a1.5 1.5 0 01-1.5-1.5v-6a1.5 1.5 0 011.5-1.5z"/>
                        </svg>
                        Cambiar contraseña
                    </a>

                </nav>

                <div class="px-3 py-2">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-slate-800">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                        </svg>
                        Ver sitio
                    </a>
                </div>

                <div class="border-t border-slate-800 px-3 py-4">
                    <form method="POST" action="{{ route('logout') }}" class="mt-1">
                        @csrf
                        <button type="submit"
                                class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-red-400 transition hover:bg-red-500/10 hover:text-red-300"
                                aria-label="Cerrar sesión">
                            <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                            </svg>
                            Cerrar sesión
                        </button>
                    </form>
                </div>
            </aside>

            <div id="adminSidebarBackdrop" class="fixed inset-0 z-30 bg-slate-900/50 opacity-0 pointer-events-none transition-opacity duration-200 md:hidden"></div>

            {{-- Contenido --}}
            <div class="ml-0 flex-1 md:ml-64">
                <header class="sticky top-0 z-30 flex items-center justify-between gap-4 border-b border-slate-200 bg-white/90 px-8 py-4 backdrop-blur">
                    <button type="button" id="adminSidebarToggle"
                            class="md:hidden mr-1 inline-flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
                            aria-label="Abrir menú" aria-expanded="false" aria-controls="adminSidebar">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-lg font-semibold text-slate-800">
                            @yield('header', 'Administración')
                        </h1>
                        <p class="text-sm text-slate-500">
                            @yield('header_sub')
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        @yield('header_actions')
                    </div>
                </header>

                <main class="p-8">
                    @if (session('success'))
                        <div class="admin-alert mb-6 flex items-center justify-between gap-4 rounded-lg border border-[#009637]/20 bg-[#009637]/10 px-4 py-3 text-sm text-[#007D2E]" role="status">
                            <span>{{ session('success') }}</span>
                            <button type="button" class="admin-alert-close flex-shrink-0 text-[#009637] transition hover:text-[#007D2E]" aria-label="Cerrar notificación">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="admin-alert mb-6 flex items-center justify-between gap-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">
                            <span>{{ session('error') }}</span>
                            <button type="button" class="admin-alert-close flex-shrink-0 text-red-500 transition hover:text-red-800" aria-label="Cerrar notificación">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>

        <div id="admin-toasts" class="admin-toasts" aria-live="polite" aria-atomic="true"></div>
    </body>
</html>
