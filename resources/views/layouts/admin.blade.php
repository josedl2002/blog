<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Administración') — Fundación Pies Descalzos</title>
        @vite(['resources/css/app.css'])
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
                        <strong class="block text-sm text-white">Pies Descalzos</strong>
                        <small class="text-xs text-slate-400">Panel de administración</small>
                    </div>
                </div>

                <nav class="flex-1 space-y-1 px-3 py-4">
                    <p class="px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-slate-500">Contenido</p>
                    <a href="{{ route('admin.posts.index') }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.posts.*') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800' }}">
                        <span aria-hidden="true">📄</span> Posts
                    </a>
                    <a href="{{ route('admin.categories.index') }}"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs('admin.categories.*') ? 'bg-emerald-600 text-white' : 'hover:bg-slate-800' }}">
                        <span aria-hidden="true">🏷️</span> Categorías
                    </a>
                </nav>

                <div class="border-t border-slate-800 px-3 py-4">
                    <a href="{{ route('home') }}" target="_blank"
                       class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-slate-800">
                        <span aria-hidden="true">🌐</span> Ver sitio
                    </a>
                </div>
            </aside>

            {{-- Contenido --}}
            <div class="ml-64 flex-1">
                <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 px-8 py-4 backdrop-blur">
                    <h1 class="text-lg font-semibold text-slate-800">
                        @yield('header', 'Administración')
                    </h1>
                </header>

                <main class="p-8">
                    @if (session('success'))
                        <div class="mb-6 flex items-center justify-between gap-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 flex items-center justify-between gap-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
