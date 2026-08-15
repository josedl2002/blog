@extends('layouts.app')

@section('title', 'Iniciar sesión — Pies Descalzos')

@section('content')
<section class="flex min-h-[calc(100vh-220px)] items-center justify-center bg-white px-6 py-12"
         style="background-image: radial-gradient(circle at 12% 15%, rgba(244,194,13,0.10), transparent 42%), radial-gradient(circle at 88% 85%, rgba(214,0,110,0.10), transparent 42%), #FFFFFF;">

    <div class="relative w-full max-w-[420px] overflow-hidden rounded-2xl border border-[#10B981]/15 bg-white p-10 shadow-[0_8px_24px_-2px_rgba(0,0,0,0.12)]">
        <div class="absolute inset-x-0 top-0 h-1.5"
             style="background: linear-gradient(90deg, #10B981 0 70%, #F4C20D 70% 90%, #D6006E 90% 100%);"></div>

        <div class="mb-7 text-center">
            <span class="mb-3 inline-flex" aria-hidden="true">
                <svg viewBox="0 0 40 40" width="44" height="44">
                    <circle cx="20" cy="20" r="18" fill="#10B981"/>
                    <path d="M20 6 C28 12 34 20 28 28 C22 34 12 30 12 22 C12 12 14 8 20 6 Z" fill="#D6006E"/>
                </svg>
            </span>
            <h1 class="mb-1 font-serif text-[28px] leading-tight text-[#0F172A]">Bienvenido de nuevo</h1>
            <p class="text-sm text-[#64748B]">Inicia sesión en tu cuenta de la Fundación Pies Descalzos.</p>
        </div>

        @if ($errors->any())
            <div role="alert" class="mb-5 rounded-md border border-[#F4C20D] border-l-4 border-l-[#D6006E] bg-[#F4C20D]/15 px-4 py-3 text-sm text-[#7a5b00]">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-1.5 block text-sm font-semibold text-[#0F172A]">Correo electrónico</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}"
                       required autofocus autocomplete="username" placeholder="tucorreo@ejemplo.com"
                       class="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm text-[#0F172A] outline-none transition focus:border-[#D6006E] focus:ring-2 focus:ring-[#D6006E]/20">
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-sm font-semibold text-[#0F172A]">Contraseña</label>
                <div class="relative">
                    <input id="password" type="password" name="password"
                           required autocomplete="current-password" placeholder="••••••••"
                           class="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 pr-11 text-sm text-[#0F172A] outline-none transition focus:border-[#D6006E] focus:ring-2 focus:ring-[#D6006E]/20">
                    <button type="button" data-password-toggle="#password" aria-label="Mostrar contraseña" aria-pressed="false"
                            class="absolute right-2 top-1/2 -translate-y-1/2 flex h-9 w-9 items-center justify-center rounded-lg text-[#64748B] transition hover:text-[#10B981] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#D6006E]/30">
                        <svg class="eye-open h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg class="eye-off hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                            <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                            <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                            <line x1="2" y1="2" x2="22" y2="22"/>
                        </svg>
                    </button>
                </div>
            </div>

            <label class="flex cursor-pointer items-center gap-2 text-sm text-[#64748B]">
                <input type="checkbox" name="remember" id="remember" class="h-4 w-4 rounded accent-[#10B981]">
                <span>Recuérdame</span>
            </label>

            <button type="submit" class="w-full rounded-xl bg-[#10B981] px-4 py-3.5 text-base font-bold text-white transition hover:bg-[#059669] active:translate-y-px">
                Iniciar sesión
            </button>
        </form>
    </div>
</section>
@endsection
