@php
    $post = $post ?? null;
@endphp

<div class="rounded-xl border border-slate-200 bg-white shadow-sm">
    <form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="flex flex-col">
        @csrf
        @if (isset($method))
            @method($method)
        @endif

        <div class="flex-1 space-y-8 p-6">
            {{-- Información básica --}}
            <section aria-labelledby="heading-basica">
                <div class="mb-4 flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </span>
                    <div>
                        <h2 id="heading-basica" class="text-sm font-bold uppercase tracking-wider text-slate-700">Información básica</h2>
                        <p class="text-xs text-slate-400">Título, categoría, publicación y contenido.</p>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-700">Título <span class="text-red-500">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title', $post?->title) }}"
                               class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        @if ($post?->slug)
                            <p class="mt-1 text-xs text-slate-400">URL actual: <span class="font-medium text-slate-500">/{{ $post->slug }}</span></p>
                        @else
                            <p class="mt-1 text-xs text-slate-400">
                                URL: <span id="slug-preview" class="hidden font-medium text-emerald-600"></span>
                                <span id="slug-hint" class="text-slate-400">El slug se genera automáticamente desde el título.</span>
                            </p>
                        @endif
                        @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="author" class="mb-1.5 block text-sm font-semibold text-slate-700">Autor (opcional)</label>
                        <input type="text" id="author" name="author" value="{{ old('author', $post?->author) }}"
                               placeholder="Ej: Equipo de Comunicaciones"
                               class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <p class="mt-1 text-xs text-slate-400">Se muestra junto a la fecha de publicación.</p>
                        @error('author') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="category_id" class="mb-1.5 block text-sm font-semibold text-slate-700">Categoría <span class="text-red-500">*</span></label>
                        <select id="category_id" name="category_id"
                                class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                            <option value="">Selecciona una categoría</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $post?->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-col items-start gap-2 pb-2.5">
                        <label class="inline-flex cursor-pointer items-center gap-3">
                            <input type="checkbox" name="is_active" value="1"
                                   @checked(old('is_active', $post?->is_active ?? true))
                                   class="h-5 w-5 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                            <span class="text-sm font-semibold text-slate-700">Post activo (visible en el blog)</span>
                        </label>
                        <label class="inline-flex cursor-pointer items-center gap-3">
                            <input type="checkbox" name="is_featured" value="1"
                                   @checked(old('is_featured', $post?->is_featured ?? false))
                                   class="h-5 w-5 rounded border-slate-300 text-cyan-600 focus:ring-cyan-500">
                            <span class="text-sm font-semibold text-slate-700">Destacado en portada</span>
                        </label>
                        <p class="pl-8 text-xs text-slate-400">Aparece en el carrusel «Últimas noticias» de la portada. Solo se muestra si el post pertenece a la categoría Noticias.</p>
                    </div>

                    <div class="md:col-span-2">
                        <label for="published_at" class="mb-1.5 block text-sm font-semibold text-slate-700">
                            Fecha de publicación
                        </label>
                        <input type="datetime-local" id="published_at" name="published_at"
                               value="{{ old('published_at', $post?->published_at?->format('Y-m-d\TH:i')) }}"
                               class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <p class="mt-1 text-xs text-slate-400">Si se deja vacío se usa la fecha actual.</p>
                        @error('published_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="excerpt" class="mb-1.5 block text-sm font-semibold text-slate-700">Extracto <span class="text-red-500">*</span></label>
                        <input type="text" id="excerpt" name="excerpt" value="{{ old('excerpt', $post?->excerpt) }}" maxlength="255"
                               placeholder="Resumen corto que se muestra en la tarjeta del blog"
                               class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        <div class="mt-1 flex items-center justify-between gap-4">
                            <p class="text-xs text-slate-400">Resumen corto que se muestra en la tarjeta del blog.</p>
                            <span id="excerpt-count" class="text-xs font-semibold text-slate-400"></span>
                        </div>
                        @error('excerpt') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="content" class="mb-1.5 block text-sm font-semibold text-slate-700">Contenido <span class="text-red-500">*</span></label>
                        <textarea id="content" name="content" rows="10"
                                  class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">{{ old('content', $post?->content) }}</textarea>
                        <p class="mt-1 text-xs text-slate-400">Puedes usar HTML básico (párrafos, encabezados, listas e imágenes).</p>
                        @error('content') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            {{-- Imágenes --}}
            <section aria-labelledby="heading-imagenes">
                <div class="mb-4 flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </span>
                    <div>
                        <h2 id="heading-imagenes" class="text-sm font-bold uppercase tracking-wider text-slate-700">Imágenes</h2>
                        <p class="text-xs text-slate-400">Portada y galería del artículo.</p>
                    </div>
                </div>

                <div class="space-y-6">
                    <div>
                        <label for="cover_image" class="mb-1.5 block text-sm font-semibold text-slate-700">Imagen de portada</label>
                        @if ($post?->cover_image)
                            <img src="{{ $post->coverImageUrl() }}" alt="Portada actual"
                                 class="mb-2 h-40 w-full max-w-sm rounded-lg object-cover">
                            <p class="mb-2 text-xs text-slate-400">Sube una nueva imagen para reemplazarla.</p>
                        @endif
                        <div id="cover-preview" class="mb-3 hidden"></div>
                        <input type="file" id="cover_image" name="cover_image" accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-600 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:bg-emerald-700">
                        <p class="mt-1 text-xs text-slate-400">JPG, PNG o WEBP. Máximo 2 MB.</p>
                        @error('cover_image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="gallery" class="mb-1.5 block text-sm font-semibold text-slate-700">Galería de imágenes</label>
                        <input type="file" id="gallery" name="gallery[]" multiple accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-600 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:bg-emerald-700">
                        <p class="mt-1 text-xs text-slate-400">Puedes seleccionar varias imágenes. JPG, PNG o WEBP, máximo 2 MB cada una.</p>
                        @error('gallery.*') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

                        <div id="gallery-preview" class="mt-3 hidden grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4"></div>

                        @if ($post?->images?->isNotEmpty())
                            <div class="mt-4">
                                <p class="mb-2 text-xs font-semibold text-slate-500">Imágenes actuales (marca las que quieras eliminar):</p>
                                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">
                                    @foreach ($post->images as $image)
                                        <label class="group relative block cursor-pointer overflow-hidden rounded-lg border border-slate-200">
                                            <img src="{{ $post->imageUrl($image->image) }}" alt="Imagen de galería"
                                                 class="h-24 w-full object-cover">
                                            <span class="absolute inset-0 flex items-center justify-center bg-black/0 transition group-hover:bg-black/50">
                                                <span class="hidden rounded bg-white/90 px-2 py-1 text-xs font-semibold text-red-700 group-hover:block">
                                                    Marcar para eliminar
                                                </span>
                                            </span>
                                            <input type="checkbox" name="delete_images[]" value="{{ $image->id }}"
                                                   class="absolute bottom-2 right-2 h-4 w-4 rounded border-slate-300 text-red-600 focus:ring-red-500">
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </section>

            {{-- Video --}}
            <section aria-labelledby="heading-video">
                <div class="mb-4 flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    </span>
                    <div>
                        <h2 id="heading-video" class="text-sm font-bold uppercase tracking-wider text-slate-700">Video</h2>
                        <p class="text-xs text-slate-400">Opcional. Link de YouTube o archivo MP4/WEBM.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex gap-6">
                        <label class="inline-flex cursor-pointer items-center gap-2">
                            <input type="radio" name="video_type" value="youtube"
                                   @checked(old('video_type', $post?->video_type) === 'youtube')
                                   onchange="toggleVideo()" class="h-4 w-4 text-emerald-600 focus:ring-emerald-500">
                            <span class="text-sm font-medium text-slate-700">Link de YouTube</span>
                        </label>
                        <label class="inline-flex cursor-pointer items-center gap-2">
                            <input type="radio" name="video_type" value="file"
                                   @checked(old('video_type', $post?->video_type) === 'file')
                                   onchange="toggleVideo()" class="h-4 w-4 text-emerald-600 focus:ring-emerald-500">
                            <span class="text-sm font-medium text-slate-700">Subir archivo</span>
                        </label>
                    </div>

                    @if ($post?->video_type === 'youtube' && $post?->videoEmbedUrl())
                        <div>
                            <p class="mb-2 text-xs font-semibold text-slate-500">Video actual:</p>
                            <iframe src="{{ $post->videoEmbedUrl() }}" title="Vista previa del video"
                                    class="aspect-video w-full max-w-md rounded-lg border border-slate-200"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen></iframe>
                        </div>
                    @elseif ($post?->video_type === 'file' && $post?->videoUrl())
                        <div>
                            <p class="mb-2 text-xs font-semibold text-slate-500">Video actual:</p>
                            <video src="{{ $post->videoUrl() }}" controls
                                   class="w-full max-w-md rounded-lg border border-slate-200"></video>
                        </div>
                    @endif

                    <div id="video-youtube" class="hidden">
                        <input type="url" id="video_url" name="video_url" value="{{ old('video_url', $post?->video_url) }}"
                               placeholder="https://www.youtube.com/watch?v=..."
                               class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        @error('video_url') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div id="video-file" class="hidden">
                        <input type="file" id="video_file" name="video_file" accept="video/mp4,video/webm"
                               class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-600 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:bg-emerald-700">
                        <p class="mt-1 text-xs text-slate-400">MP4 o WEBM. Máximo 50 MB.@if ($post?->video_path) Deja vacío para mantener el video actual.@endif</p>
                        @error('video_file') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>
        </div>

        {{-- Barra de acciones pegajosa --}}
        <div class="sticky bottom-0 z-10 flex items-center justify-end gap-3 rounded-b-xl border-t border-slate-200 bg-white/95 px-6 py-4 backdrop-blur">
            <a href="{{ route('admin.posts.index') }}"
               class="rounded-lg bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
                Cancelar
            </a>
            <button type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                {{ $submitLabel }}
            </button>
        </div>
    </form>
</div>

<script>
    function toggleVideo() {
        const type = document.querySelector('input[name="video_type"]:checked')?.value;
        document.getElementById('video-youtube').classList.toggle('hidden', type !== 'youtube');
        document.getElementById('video-file').classList.toggle('hidden', type !== 'file');
    }
    toggleVideo();
</script>
