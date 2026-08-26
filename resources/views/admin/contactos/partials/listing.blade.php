@section('content')
    <section id="contactos-listing" aria-live="polite" aria-busy="false">
        <h2 id="contactos-listing-heading" tabindex="-1" class="sr-only">Listado de contactos</h2>

        {{-- Estadísticas (filtros rápidos) --}}
        <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <a href="{{ route('admin.contactos.index', request()->except(['estado', 'empresa', 'page'])) }}"
               aria-current="{{ $estado === null && $empresa === null ? 'true' : 'false' }}"
               class="rounded-xl border p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow {{ ($estado === null && $empresa === null) ? 'border-[#353994]/30 bg-[#353994]/5 ring-2 ring-[#353994]/20' : 'border-slate-200 bg-white' }}">
                <p class="text-xs font-semibold uppercase tracking-wider {{ ($estado === null && $empresa === null) ? 'text-[#353994]' : 'text-slate-500' }}">Total contactos</p>
                <p class="mt-1 text-2xl font-bold {{ ($estado === null && $empresa === null) ? 'text-[#2A2C5C]' : 'text-slate-800' }}">{{ $stats['total'] }}</p>
            </a>

            <a href="{{ route('admin.contactos.index', array_merge(request()->except(['estado', 'empresa', 'page']), ['estado' => 'no_leido'])) }}"
               aria-current="{{ $estado === 'no_leido' ? 'true' : 'false' }}"
               class="rounded-xl border p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow {{ $estado === 'no_leido' ? 'border-amber-300 bg-amber-50 ring-2 ring-amber-500/20' : 'border-amber-100 bg-amber-50' }}">
                <p class="text-xs font-semibold uppercase tracking-wider {{ $estado === 'no_leido' ? 'text-amber-700' : 'text-amber-600' }}">No leídos</p>
                <p class="mt-1 text-2xl font-bold {{ $estado === 'no_leido' ? 'text-amber-800' : 'text-amber-700' }}">{{ $stats['no_leidos'] }}</p>
            </a>

            <a href="{{ route('admin.contactos.index', array_merge(request()->except(['estado', 'empresa', 'page']), ['estado' => 'leido'])) }}"
               aria-current="{{ $estado === 'leido' ? 'true' : 'false' }}"
               class="rounded-xl border p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow {{ $estado === 'leido' ? 'border-emerald-300 bg-emerald-50 ring-2 ring-emerald-500/20' : 'border-emerald-100 bg-emerald-50' }}">
                <p class="text-xs font-semibold uppercase tracking-wider {{ $estado === 'leido' ? 'text-emerald-700' : 'text-emerald-600' }}">Leídos</p>
                <p class="mt-1 text-2xl font-bold {{ $estado === 'leido' ? 'text-emerald-800' : 'text-emerald-700' }}">{{ $stats['leidos'] }}</p>
            </a>

            <a href="{{ route('admin.contactos.index', array_merge(request()->except(['estado', 'empresa', 'page']), ['empresa' => 'si'])) }}"
               aria-current="{{ $empresa === 'si' ? 'true' : 'false' }}"
               class="rounded-xl border p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow {{ $empresa === 'si' ? 'border-cyan-300 bg-cyan-50 ring-2 ring-cyan-500/20' : 'border-cyan-100 bg-cyan-50' }}">
                <p class="text-xs font-semibold uppercase tracking-wider {{ $empresa === 'si' ? 'text-cyan-700' : 'text-cyan-600' }}">Con empresa</p>
                <p class="mt-1 text-2xl font-bold {{ $empresa === 'si' ? 'text-cyan-800' : 'text-cyan-700' }}">{{ $stats['con_empresa'] }}</p>
            </a>
        </div>

        {{-- Barra de búsqueda y filtros --}}
        <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <form action="{{ route('admin.contactos.index') }}" method="GET" class="js-admin-filter flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Buscar por nombre, apellido, correo..."
                       aria-label="Buscar contactos"
                       class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm focus:border-[#353994] focus:outline-none focus:ring-2 focus:ring-[#353994]/20 sm:w-64">

                <select name="estado" aria-label="Filtrar por estado de lectura"
                        class="js-admin-auto-apply w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-[#353994] focus:outline-none focus:ring-2 focus:ring-[#353994]/20 sm:w-auto">
                    <option value="">Todos los estados</option>
                    <option value="no_leido" @selected($estado === 'no_leido')>No leídos</option>
                    <option value="leido" @selected($estado === 'leido')>Leídos</option>
                </select>

                <select name="empresa" aria-label="Filtrar por empresa"
                        class="js-admin-auto-apply w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-[#353994] focus:outline-none focus:ring-2 focus:ring-[#353994]/20 sm:w-auto">
                    <option value="">Todas</option>
                    <option value="si" @selected($empresa === 'si')>Representa empresa</option>
                    <option value="no" @selected($empresa === 'no')>No representa empresa</option>
                </select>

                <button type="submit" class="js-admin-submit rounded-lg bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-300">
                    Buscar
                </button>

                @if (request()->anyFilled(['search', 'estado', 'empresa']))
                    <a href="{{ route('admin.contactos.index') }}"
                       class="js-admin-clear inline-flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-semibold text-slate-500 transition hover:text-slate-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        Limpiar
                    </a>
                @endif
            </form>
        </div>

        {{-- Resultados --}}
        <p class="mb-4 text-sm text-slate-500">
            Mostrando <strong class="text-slate-700">{{ $interesados->firstItem() ?? 0 }}–{{ $interesados->lastItem() ?? 0 }}</strong> de <strong class="text-slate-700">{{ $interesados->total() }}</strong> contacto(s)
            @if (request('search'))
                para "<strong class="text-slate-700">{{ request('search') }}</strong>"
            @endif
        </p>

        {{-- Tabla --}}
        <div class="contactos-listing-body overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Contacto</th>
                            <th class="px-4 py-3 font-semibold">Correo</th>
                            <th class="px-4 py-3 font-semibold">Teléfono</th>
                            <th class="px-4 py-3 font-semibold">Empresa</th>
                            <th class="px-4 py-3 font-semibold">Estado</th>
                            <th class="px-4 py-3 font-semibold">Fecha</th>
                            <th class="px-4 py-3 text-right font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($interesados as $interesado)
                            <tr class="transition hover:bg-slate-50 {{ !$interesado->leido ? 'bg-amber-50/30' : '' }}" data-id="{{ $interesado->id }}">
                                <td class="px-4 py-3">
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $interesado->nombre_completo }}</p>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    <a href="mailto:{{ $interesado->correo }}" class="underline hover:text-[#353994] transition">{{ $interesado->correo }}</a>
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    <a href="tel:{{ $interesado->telefono }}" class="underline hover:text-[#353994] transition">{{ $interesado->telefono }}</a>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($interesado->representa_empresa)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-cyan-50 px-3 py-1 text-xs font-semibold text-cyan-700">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                            {{ $interesado->nombres_empresa }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 text-sm">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('admin.contactos.toggle-leido', $interesado) }}" method="POST" class="js-admin-toggle-leido">
                                        @csrf
                                        <button type="submit"
                                                title="{{ $interesado->leido ? 'Marcar como no leído' : 'Marcar como leído' }}"
                                                class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold transition {{ $interesado->leido ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-amber-50 text-amber-700 hover:bg-amber-100' }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $interesado->leido ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                            {{ $interesado->leido ? 'Leído' : 'No leído' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-slate-600">
                                    {{ $interesado->created_at->translatedFormat('d M Y H:i') }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="#" class="js-view-contacto rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-200" data-id="{{ $interesado->id }}" data-nombre="{{ $interesado->nombre_completo }}" data-correo="{{ $interesado->correo }}" data-telefono="{{ $interesado->telefono }}" data-empresa="{{ $interesado->representa_empresa ? $interesado->nombres_empresa : '' }}" data-leido="{{ $interesado->leido }}" data-fecha="{{ $interesado->created_at->translatedFormat('d M Y H:i') }}">
                                            Ver
                                        </a>
                                        <form action="{{ route('admin.contactos.destroy', $interesado) }}" method="POST" class="js-admin-delete">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    data-confirm="¿Eliminar este contacto? Esta acción no se puede deshacer."
                                                    class="rounded-lg bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-200">
                                                Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-14">
                                    <div class="flex flex-col items-center gap-3 text-center">
                                        <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                        </span>
                                        <div>
                                            <p class="font-semibold text-slate-600">
                                                @if (request()->anyFilled(['search', 'estado', 'empresa']))
                                                    No se encontraron resultados
                                                @else
                                                    No hay contactos todavía
                                                @endif
                                            </p>
                                            <p class="text-sm text-slate-400">
                                                @if (request()->anyFilled(['search', 'estado', 'empresa']))
                                                    Prueba a quitar algún filtro o ajustar la búsqueda.
                                                @else
                                                    Los contactos aparecerán aquí cuando alguien complete el formulario.
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($interesados->hasPages())
                <div class="contactos-listing-pagination flex flex-col items-center gap-3 border-t border-slate-200 px-4 py-3 sm:flex-row sm:justify-between">
                    <p class="text-sm text-slate-500">
                        Página {{ $interesados->currentPage() }} de {{ $interesados->lastPage() }}
                    </p>
                    <div class="pagination-wrapper">
                        {{ $interesados->links() }}
                    </div>
                </div>
            @endif
        </div>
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