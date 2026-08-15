@extends('layouts.admin')

@section('title', 'Categorías — Administración')
@section('header', 'Categorías')

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Formulario crear --}}
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center gap-3">
                <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                </span>
                <div>
                    <h2 class="text-base font-semibold text-slate-800">Nueva categoría</h2>
                    <p class="text-xs text-slate-400">Agrupa tus posts por tema.</p>
                </div>
            </div>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="mb-1.5 block text-sm font-semibold text-slate-700">Nombre</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                           placeholder="Ej. Voluntariado"
                           class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit"
                        class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Crear categoría
                </button>
            </form>
        </div>

        {{-- Listado --}}
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Nombre</th>
                            <th class="px-4 py-3 font-semibold">Slug</th>
                            <th class="px-4 py-3 font-semibold">Posts</th>
                            <th class="px-4 py-3 text-right font-semibold">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($categories as $category)
                            @if ($editing && $editing->id === $category->id)
                                <tr class="bg-amber-50/50">
                                    <td colspan="4" class="px-4 py-3">
                                        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="text" name="name" value="{{ $editing->name }}"
                                                   class="flex-1 rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                                            <button type="submit"
                                                    class="rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700">
                                                Guardar
                                            </button>
                                            <a href="{{ route('admin.categories.index') }}"
                                               class="rounded-lg bg-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-300">
                                                Cancelar
                                            </a>
                                            @error('name') <p class="w-full text-xs text-red-600">{{ $message }}</p> @enderror
                                        </form>
                                    </td>
                                </tr>
                            @else
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 font-semibold text-slate-800">{{ $category->name }}</td>
                                    <td class="px-4 py-3 text-slate-500">/{{ $category->slug }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">
                                            {{ $category->posts_count }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.categories.index', ['edit' => $category->id]) }}"
                                               class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-200">
                                                Editar
                                            </a>
                                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                                  onsubmit="return confirm('¿Eliminar esta categoría?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" {{ $category->posts_count > 0 ? 'disabled' : '' }}
                                                        class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $category->posts_count > 0 ? 'cursor-not-allowed bg-slate-100 text-slate-400' : 'bg-red-100 text-red-700 hover:bg-red-200' }}">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-14">
                                    <div class="flex flex-col items-center gap-2 text-center">
                                        <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                        </span>
                                        <p class="font-semibold text-slate-600">No hay categorías</p>
                                        <p class="text-sm text-slate-400">Crea la primera categoría con el formulario de la izquierda.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
