@extends('layouts.admin')

@section('title', 'Cambiar contraseña — Administración')
@section('header', 'Cambiar contraseña')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
            <form action="{{ route('admin.password.update') }}" method="POST" class="flex flex-col">
                @csrf
                @method('PUT')

                <div class="flex-1 space-y-8 p-6">
                    <section aria-labelledby="heading-password">
                        <div class="mb-4 flex items-center gap-3">
                            <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-[#009637]/10 text-[#009637]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-1.5 0h12a1.5 1.5 0 011.5 1.5v6a1.5 1.5 0 01-1.5 1.5h-12a1.5 1.5 0 01-1.5-1.5v-6a1.5 1.5 0 011.5-1.5z"/></svg>
                            </span>
                            <div>
                                <h2 id="heading-password" class="text-sm font-bold uppercase tracking-wider text-slate-700">Cambiar contraseña</h2>
                                <p class="text-xs text-slate-400">Actualiza la clave de acceso de tu cuenta.</p>
                            </div>
                        </div>

                        @if ($user)
                            <p class="mb-6 rounded-lg bg-slate-50 px-4 py-3 text-sm text-slate-500">
                                Sesión iniciada como <span class="font-semibold text-slate-700">{{ $user->name }}</span>
                                <span class="text-slate-400">({{ $user->email }})</span>.
                            </p>
                        @endif

                        <div class="space-y-6">
                            <div>
                                <label for="current_password" class="mb-1.5 block text-sm font-semibold text-slate-700">Contraseña actual <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="password" id="current_password" name="current_password" autocomplete="current-password"
                                           class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 pr-11 text-sm focus:border-[#009637] focus:outline-none focus:ring-2 focus:ring-[#009637]/20">
                                    <button type="button" data-password-toggle="#current_password" aria-label="Mostrar contraseña" aria-pressed="false"
                                            class="absolute right-2 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg text-slate-400 transition hover:text-[#009637] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#009637]/30">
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
                                @error('current_password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="password" class="mb-1.5 block text-sm font-semibold text-slate-700">Nueva contraseña <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="password" id="password" name="password" autocomplete="new-password"
                                           class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 pr-11 text-sm focus:border-[#009637] focus:outline-none focus:ring-2 focus:ring-[#009637]/20">
                                    <button type="button" data-password-toggle="#password" aria-label="Mostrar contraseña" aria-pressed="false"
                                            class="absolute right-2 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg text-slate-400 transition hover:text-[#009637] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#009637]/30">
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
                                <p class="mt-1 text-xs text-slate-400">Mínimo 8 caracteres.</p>
                                @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">Confirmar nueva contraseña <span class="text-red-500">*</span></label>
                                <div class="relative">
                                    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                                           class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 pr-11 text-sm focus:border-[#009637] focus:outline-none focus:ring-2 focus:ring-[#009637]/20">
                                    <button type="button" data-password-toggle="#password_confirmation" aria-label="Mostrar contraseña" aria-pressed="false"
                                            class="absolute right-2 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-lg text-slate-400 transition hover:text-[#009637] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#009637]/30">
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
                                @error('password_confirmation') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </section>
                </div>

                <div class="sticky bottom-0 z-10 flex items-center justify-end gap-3 rounded-b-xl border-t border-slate-200 bg-white/95 px-6 py-4 backdrop-blur">
                    <button type="submit"
                            class="inline-flex items-center gap-2 rounded-lg bg-[#009637] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#007D2E]">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        Actualizar contraseña
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
