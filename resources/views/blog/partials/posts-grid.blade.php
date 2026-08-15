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
    <div class="news-grid">
        @foreach ($posts as $post)
            <article class="news-card">
                <img src="{{ $post->coverImageUrl() }}"
                     alt="{{ $post->title }}"
                     class="news-image">
                <div class="news-body">
                    <div class="news-meta">
                        <span>{{ $post->published_at->translatedFormat('j M Y') }}</span>
                        <span>/ {{ $post->category?->name }}</span>
                    </div>
                    <h3 class="news-title font-semibold">{{ $post->title }}</h3>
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
    <p class="text-text-muted">Aún no hay artículos publicados en esta categoría.</p>
@endif
