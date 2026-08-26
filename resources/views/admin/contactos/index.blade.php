@extends('layouts.admin')

@section('title', 'Contactos — Administración')
@section('header', 'Contactos')
@section('header_sub', 'Gestiona los mensajes del formulario de contacto.')

@section('content')
    <section id="contactos-listing" aria-live="polite" aria-busy="false">
        @include('admin.contactos.partials.listing')
    </section>

    {{-- Modal para ver detalle del contacto --}}
    <div id="contacto-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="contacto-modal-title">
        <div class="w-full max-w-md mx-4 bg-white rounded-xl shadow-xl overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 px-6 py-4">
                <h3 id="contacto-modal-title" class="text-lg font-semibold text-slate-800">Detalle del contacto</h3>
                <button type="button" id="contacto-modal-close" class="text-slate-400 hover:text-slate-600 transition" aria-label="Cerrar modal">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nombre</p>
                    <p id="modal-nombre" class="mt-1 font-medium text-slate-800"></p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Correo</p>
                    <p id="modal-correo" class="mt-1 text-slate-600"></p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Teléfono</p>
                    <p id="modal-telefono" class="mt-1 text-slate-600"></p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Empresa</p>
                    <p id="modal-empresa" class="mt-1 text-slate-600"></p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Estado</p>
                    <p id="modal-estado" class="mt-1"></p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Fecha de envío</p>
                    <p id="modal-fecha" class="mt-1 text-slate-600"></p>
                </div>
            </div>
            <div class="border-t border-slate-200 px-6 py-4 flex justify-end gap-2">
                <button type="button" id="contacto-modal-close-btn" class="rounded-lg bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">Cerrar</button>
            </div>
        </div>
    </div>
@endsection