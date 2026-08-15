@php
    $post = $post ?? null;
@endphp

<div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if (isset($method))
            @method($method)
        @endif

        <div class="grid gap-6 md:grid-cols-2">
            {{-- Título --}}
            <div class="md:col-span-2">
                <label for="title" class="mb-1.5 block text-sm font-semibold text-slate-700">Título</label>
                <input type="text" id="title" name="title" value="{{ old('title', $post?->title) }}"
                       class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Categoría --}}
            <div>
                <label for="category_id" class="mb-1.5 block text-sm font-semibold text-slate-700">Categoría</label>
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

            {{-- Publicar / activo --}}
            <div class="flex items-end pb-2.5">
                <label class="inline-flex cursor-pointer items-center gap-3">
                    <input type="checkbox" name="is_active" value="1"
                           @checked(old('is_active', $post?->is_active ?? true))
                           class="h-5 w-5 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                    <span class="text-sm font-semibold text-slate-700">Post activo (visible en el blog)</span>
                </label>
            </div>

            {{-- Fecha de publicación --}}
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

            {{-- Extracto --}}
            <div class="md:col-span-2">
                <label for="excerpt" class="mb-1.5 block text-sm font-semibold text-slate-700">Extracto</label>
                <input type="text" id="excerpt" name="excerpt" value="{{ old('excerpt', $post?->excerpt) }}"
                       placeholder="Resumen corto que se muestra en la tarjeta del blog"
                       class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                @error('excerpt') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Contenido --}}
            <div class="md:col-span-2">
                <label for="content" class="mb-1.5 block text-sm font-semibold text-slate-700">Contenido</label>
                <textarea id="content" name="content" rows="8"
                          class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">{{ old('content', $post?->content) }}</textarea>
                <p class="mt-1 text-xs text-slate-400">Puedes usar HTML básico (párrafos, encabezados, listas e imágenes).</p>
                @error('content') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <hr class="border-slate-200">

        {{-- Imagen de portada --}}
        <div class="md:col-span-2">
            <label for="cover_image" class="mb-1.5 block text-sm font-semibold text-slate-700">Imagen de portada</label>
            @if ($post?->cover_image)
                <img src="{{ $post->coverImageUrl() }}" alt="Portada actual"
                     class="mb-3 h-40 w-full max-w-sm rounded-lg object-cover">
                <p class="mb-2 text-xs text-slate-400">Deja vacío para mantener la imagen actual.</p>
            @endif
            <input type="file" id="cover_image" name="cover_image" accept="image/jpeg,image/png,image/webp"
                   class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-600 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:bg-emerald-700">
            <p class="mt-1 text-xs text-slate-400">JPG, PNG o WEBP. Máximo 2 MB.</p>
            @error('cover_image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        {{-- Galería --}}
        <div class="md:col-span-2">
            <label for="gallery" class="mb-1.5 block text-sm font-semibold text-slate-700">Galería de imágenes</label>
            <input type="file" id="gallery" name="gallery[]" multiple accept="image/jpeg,image/png,image/webp"
                   class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-600 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-white hover:file:bg-emerald-700">
            <p class="mt-1 text-xs text-slate-400">Puedes seleccionar varias imágenes. JPG, PNG o WEBP, máximo 2 MB cada una.</p>
            @error('gallery.*') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

            @if ($post?->images?->isNotEmpty())
                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">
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
            @endif
        </div>

        <hr class="border-slate-200">

        {{-- Video --}}
        <div class="md:col-span-2">
            <label class="mb-1.5 block text-sm font-semibold text-slate-700">Video del post (opcional)</label>
            <div class="mb-3 flex gap-6">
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

        <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-5">
            <a href="{{ route('admin.posts.index') }}"
               class="rounded-lg bg-slate-100 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
                Cancelar
            </a>
            <button type="submit"
                    class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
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
