<section id="posts-listing" aria-live="polite" aria-busy="false">
    <h2 id="posts-listing-heading" tabindex="-1" class="sr-only">Listado de posts</h2>

    {{-- Estadísticas (filtros rápidos) --}}
    <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <a href="{{ route('admin.posts.index', request()->except(['estado', 'page'])) }}"
           aria-current="{{ $estado === null ? 'true' : 'false' }}"
           class="rounded-xl border p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow {{ $estado === null ? 'border-emerald-300 bg-emerald-50 ring-2 ring-emerald-500/20' : 'border-slate-200 bg-white' }}">
            <p class="text-xs font-semibold uppercase tracking-wider {{ $estado === null ? 'text-emerald-700' : 'text-slate-500' }}">Total posts</p>
            <p class="mt-1 text-2xl font-bold {{ $estado === null ? 'text-emerald-800' : 'text-slate-800' }}">{{ $stats['total'] }}</p>
        </a>

        <a href="{{ route('admin.posts.index', array_merge(request()->except(['estado', 'page']), ['estado' => 'published'])) }}"
           aria-current="{{ $estado === 'published' ? 'true' : 'false' }}"
           class="rounded-xl border p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow {{ $estado === 'published' ? 'border-emerald-300 bg-emerald-100 ring-2 ring-emerald-500/20' : 'border-emerald-100 bg-emerald-50' }}">
            <p class="text-xs font-semibold uppercase tracking-wider {{ $estado === 'published' ? 'text-emerald-700' : 'text-emerald-600' }}">Publicados</p>
            <p class="mt-1 text-2xl font-bold {{ $estado === 'published' ? 'text-emerald-800' : 'text-emerald-700' }}">{{ $stats['published'] }}</p>
        </a>

        <a href="{{ route('admin.posts.index', array_merge(request()->except(['estado', 'page']), ['estado' => 'hidden'])) }}"
           aria-current="{{ $estado === 'hidden' ? 'true' : 'false' }}"
           class="rounded-xl border p-4 shadow-sm transition hover:-translate-y-0.5 hover:shadow {{ $estado === 'hidden' ? 'border-slate-400 bg-slate-100 ring-2 ring-slate-400/20' : 'border-slate-200 bg-white' }}">
            <p class="text-xs font-semibold uppercase tracking-wider {{ $estado === 'hidden' ? 'text-slate-700' : 'text-slate-500' }}">Ocultos</p>
            <p class="mt-1 text-2xl font-bold {{ $estado === 'hidden' ? 'text-slate-800' : 'text-slate-700' }}">{{ $stats['hidden'] }}</p>
        </a>

        <div class="rounded-xl border border-cyan-100 bg-cyan-50 p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-cyan-600">Categorías</p>
            <p class="mt-1 text-2xl font-bold text-cyan-700">{{ $stats['categories'] }}</p>
        </div>
    </div>

    {{-- Barra de búsqueda y filtros --}}
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <form action="{{ route('admin.posts.index') }}" method="GET" class="js-admin-filter flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Buscar por título..."
                   aria-label="Buscar posts por título"
                   class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 sm:w-56">

            <select name="categoria" aria-label="Filtrar por categoría"
                    class="js-admin-auto-apply w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 sm:w-auto">
                <option value="">Todas las categorías</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('categoria') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>

            <select name="estado" aria-label="Filtrar por estado"
                    class="js-admin-auto-apply w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 sm:w-auto">
                <option value="">Todos los estados</option>
                <option value="published" @selected($estado === 'published')>Publicados</option>
                <option value="hidden" @selected($estado === 'hidden')>Ocultos</option>
            </select>

            <button type="submit" class="js-admin-submit rounded-lg bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-300">
                Buscar
            </button>

            @if (request()->anyFilled(['search', 'categoria', 'estado']))
                <a href="{{ route('admin.posts.index') }}"
                   class="js-admin-clear inline-flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-semibold text-slate-500 transition hover:text-slate-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    Limpiar
                </a>
            @endif
        </form>

        <a href="{{ route('admin.posts.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Nuevo post
        </a>
    </div>

    {{-- Resultados --}}
    <p class="mb-4 text-sm text-slate-500">
        Mostrando <strong class="text-slate-700">{{ $posts->firstItem() ?? 0 }}–{{ $posts->lastItem() ?? 0 }}</strong> de <strong class="text-slate-700">{{ $posts->total() }}</strong> post(s)
        @if (request('search'))
            para "<strong class="text-slate-700">{{ request('search') }}</strong>"
        @endif
    </p>

    {{-- Tabla --}}
    <div class="posts-listing-body overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Post</th>
                        <th class="px-4 py-3 font-semibold">Categoría</th>
                        <th class="px-4 py-3 font-semibold">Fecha</th>
                        <th class="px-4 py-3 font-semibold">Estado</th>
                        <th class="px-4 py-3 text-right font-semibold">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($posts as $post)
                        <tr class="transition hover:bg-slate-50">
                            <td data-label="Post" class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="relative flex-shrink-0">
                                        <img src="{{ $post->coverImageUrl() }}"
                                             alt="{{ $post->title }}"
                                             class="h-12 w-16 rounded-md object-cover">
                                        @if ($post->video_type)
                                            <span class="absolute -bottom-1 -right-1 inline-flex items-center gap-0.5 rounded-full bg-black/70 px-1.5 py-0.5 text-[10px] font-bold text-white" title="Tiene video">
                                                <svg class="h-2.5 w-2.5" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path d="M6 4.5v11l9-5.5-9-5.5z"/></svg>
                                                Video
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $post->title }}</p>
                                        <p class="text-xs text-slate-400">/{{ $post->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Categoría" class="px-4 py-3">
                                <span class="inline-flex rounded-full bg-cyan-50 px-3 py-1 text-xs font-semibold text-cyan-700">
                                    {{ $post->category?->name ?? 'Sin categoría' }}
                                </span>
                            </td>
                            <td data-label="Fecha" class="px-4 py-3 text-slate-600">
                                {{ $post->published_at?->translatedFormat('d M Y') ?? 'Sin publicar' }}
                            </td>
                            <td data-label="Estado" class="px-4 py-3">
                                <div class="flex items-center gap-1.5">
                                    @if ($post->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Publicado
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
                                            <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                            Oculto
                                        </span>
                                    @endif
                                    @if ($post->is_featured)
                                        <span class="inline-flex items-center gap-1 rounded-full bg-cyan-50 px-3 py-1 text-xs font-semibold text-cyan-700" title="Aparece en el carrusel de la portada">
                                            ★ Destacado
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td data-label="Acciones" class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <form action="{{ route('admin.posts.toggle', $post) }}" method="POST" class="js-admin-toggle">
                                        @csrf
                                        <button type="submit"
                                                title="{{ $post->is_active ? 'Ocultar del blog' : 'Activar en el blog' }}"
                                                class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $post->is_active ? 'bg-amber-100 text-amber-700 hover:bg-amber-200' : 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' }}">
                                            {{ $post->is_active ? 'Ocultar' : 'Activar' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.posts.featured', $post) }}" method="POST" class="js-admin-toggle">
                                        @csrf
                                        <button type="submit"
                                                title="{{ $post->is_featured ? 'Quitar del carrusel de portada' : 'Destacar en el carrusel de portada' }}"
                                                class="rounded-lg px-3 py-1.5 text-xs font-semibold transition {{ $post->is_featured ? 'bg-cyan-100 text-cyan-700 hover:bg-cyan-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                            {{ $post->is_featured ? 'Quitar destacado' : 'Destacar' }}
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.posts.edit', $post) }}"
                                       class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-200">
                                        Editar
                                    </a>
                                    <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="js-admin-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                data-confirm="¿Eliminar este post? Esta acción no se puede deshacer."
                                                class="rounded-lg bg-red-100 px-3 py-1.5 text-xs font-semibold text-red-700 transition hover:bg-red-200">
                                            Eliminar
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-14">
                                <div class="flex flex-col items-center gap-3 text-center">
                                    <span class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                    </span>
                                    <div>
                                        <p class="font-semibold text-slate-600">
                                            @if (request()->anyFilled(['search', 'categoria', 'estado']))
                                                No se encontraron resultados
                                            @else
                                                No hay posts todavía
                                            @endif
                                        </p>
                                        <p class="text-sm text-slate-400">
                                            @if (request()->anyFilled(['search', 'categoria', 'estado']))
                                                Prueba a quitar algún filtro o ajustar la búsqueda.
                                            @else
                                                Crea el primer post para comenzar.
                                            @endif
                                        </p>
                                    </div>
                                    @unless (request()->anyFilled(['search', 'categoria', 'estado']))
                                        <a href="{{ route('admin.posts.create') }}"
                                           class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700">
                                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                                            Crear post
                                        </a>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($posts->hasPages())
            <div class="posts-listing-pagination flex flex-col items-center gap-3 border-t border-slate-200 px-4 py-3 sm:flex-row sm:justify-between">
                <p class="text-sm text-slate-500">
                    Página {{ $posts->currentPage() }} de {{ $posts->lastPage() }}
                </p>
                <div class="pagination-wrapper">
                    {{ $posts->links() }}
                </div>
            </div>
        @endif
    </div>
</section>