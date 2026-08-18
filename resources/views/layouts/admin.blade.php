<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/svg+xml" href="{{ url('favicon.svg') }}">
        <title>@yield('title', 'Administración') — Fundación Getsemaní</title>
        @vite(['resources/css/app.css', 'resources/js/admin.js'])
    </head>
    <body class="bg-slate-100 text-slate-900 antialiased">
        <div class="flex min-h-screen">
            {{-- Sidebar --}}
            <aside class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-slate-900 text-slate-200">
                <div class="flex items-center gap-3 border-b border-slate-800 px-5 py-5">
                    <svg viewBox="0 0 40 40" width="36" height="36" aria-hidden="true">
                        <circle cx="20" cy="20" r="18" fill="#2E7D32"/>
                        <path d="M20 6 C28 12 34 20 28 28 C22 34 12 30 12 22 C12 12 14 8 20 6 Z" fill="#1565C0"/>
                    </svg>
                    <div class="leading-tight">
                        <strong class="block text-sm text-white">Getsemaní</strong>
                        <small class="text-xs text-slate-400">Panel de administración</small>
                    </div>
                </div>

                <nav class="flex-1 space-y-1 px-3 py-4" aria-label="Navegación del panel">
                    <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">Contenido</p>
                    <a href="{{ route('admin.posts.index') }}"
                       aria-current="{{ request()->routeIs('admin.posts.*') ? 'page' : 'false' }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.posts.*') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800' }}">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Posts
                    </a>
                    <a href="{{ route('admin.categories.index') }}"
                       aria-current="{{ request()->routeIs('admin.categories.*') ? 'page' : 'false' }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.categories.*') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800' }}">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        Categorías
                    </a>
                </nav>

                <div class="border-t border-slate-800 px-3 py-4">
                    <a href="{{ route('home') }}" target="_blank"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-slate-800">
                        <svg class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                        </svg>
                        Ver sitio
                    </a>
                </div>
            </aside>

            {{-- Contenido --}}
            <div class="ml-64 flex-1">
                <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 px-8 py-4 backdrop-blur">
                    <h1 class="text-lg font-semibold text-slate-800">
                        @yield('header', 'Administración')
                    </h1>
                    <p class="text-sm text-slate-500">
                        @yield('header_sub')
                    </p>
                </header>

                <main class="p-8">
                    @if (session('success'))
                        <div class="admin-alert mb-6 flex items-center justify-between gap-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                            <span>{{ session('success') }}</span>
                            <button type="button" class="admin-alert-close flex-shrink-0 text-emerald-500 transition hover:text-emerald-800" aria-label="Cerrar notificación">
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
