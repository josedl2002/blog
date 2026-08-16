@php
    $activeCategoryName = $categories->firstWhere('slug', $activeCategory)?->name;
@endphp

<div class="blog-toolbar">
    {{-- Filtro por categoría --}}
    <div class="category-filter">
        <a href="{{ route('blog') }}"
           class="category-pill {{ ! $activeCategory ? 'active' : '' }}">Todas</a>
        @foreach ($categories as $category)
            <a href="{{ route('blog', ['categoria' => $category->slug]) }}"
               class="category-pill {{ $activeCategory === $category->slug ? 'active' : '' }}">
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    @if ($posts->count())
        <p class="blog-results-count" role="status">
            Mostrando {{ $posts->firstItem() }}–{{ $posts->lastItem() }}
            de {{ $posts->total() }} {{ $posts->total() === 1 ? 'artículo' : 'artículos' }}
            @if ($activeCategoryName)
                en <strong>{{ $activeCategoryName }}</strong>
            @endif
        </p>
    @endif
</div>

@if ($posts->count())
    <div class="news-grid">
        @foreach ($posts as $post)
            <article class="news-card essential-card">
                <figure class="news-media">
                    <img src="{{ $post->coverImageUrl() }}"
                         alt="{{ $post->title }}"
                         loading="lazy"
                         class="news-image">
                    @if ($post->category)
                        <span class="news-category-chip badge-pill">{{ $post->category->name }}</span>
                    @endif
                </figure>
                <div class="news-body">
                    <div class="news-meta">
                        <span>{{ $post->published_at->translatedFormat('j M Y') }}</span>
                    </div>
                    <h3 class="news-title">
                        <a href="{{ route('blog.show', $post->slug) }}" class="stretched-link">
                            {{ $post->title }}
                        </a>
                    </h3>
                    <p class="news-excerpt">{{ $post->excerpt }}</p>
                    <a href="{{ route('blog.show', $post->slug) }}" class="read-more">Leer más</a>
                </div>
            </article>
        @endforeach
    </div>

    <div class="pagination-wrapper">
        {{ $posts->links() }}
    </div>
@else
    <div class="empty-state">
        <span class="empty-state-icon" aria-hidden="true">
            <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
            </svg>
        </span>
        <p class="text-lg">No hay artículos publicados en esta categoría todavía.</p>
        <a href="{{ route('blog') }}" class="btn btn-secondary">Ver todos los artículos</a>
    </div>
@endif
