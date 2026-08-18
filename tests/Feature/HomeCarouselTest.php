<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeCarouselTest extends TestCase
{
    use RefreshDatabase;

    private function makePost(string $categorySlug, string $title, bool $isFeatured, bool $isActive = true): Post
    {
        $category = Category::firstOrCreate(
            ['slug' => $categorySlug],
            ['name' => ucfirst($categorySlug)],
        );

        return Post::create([
            'category_id' => $category->id,
            'title' => $title,
            'slug' => Post::uniqueSlug($title),
            'excerpt' => 'Extracto',
            'content' => '<p>Contenido</p>',
            'cover_image' => 'uploads/posts/x.jpg',
            'is_active' => $isActive,
            'is_featured' => $isFeatured,
            'published_at' => now(),
        ]);
    }

    public function test_carousel_only_shows_featured_posts_from_noticias_category(): void
    {
        $this->makePost('noticias', 'Noticia destacada', true);
        $this->makePost('noticias', 'Noticia sin destacar', false);
        $this->makePost('proyectos', 'Proyecto destacado', true);

        $response = $this->get(route('home'));

        $response->assertOk()->assertSee('Noticia destacada');
        $response->assertDontSee('Noticia sin destacar');
        $response->assertDontSee('Proyecto destacado');
    }

    public function test_carousel_cannot_show_unpublished_featured_posts(): void
    {
        $this->makePost('noticias', 'Noticia oculta', true, false);

        $this->get(route('home'))->assertDontSee('Noticia oculta');
    }

    public function test_carousel_falls_back_to_latest_noticias_when_no_featured(): void
    {
        $this->makePost('noticias', 'Noticia reciente sin destacar', false);
        $this->makePost('noticias', 'Noticia antigua sin destacar', false, true);
        Post::where('title', 'Noticia reciente sin destacar')->update(['published_at' => now()->subDay()]);

        $response = $this->get(route('home'));

        $response->assertOk()->assertSee('Noticia reciente sin destacar');
    }

    public function test_carousel_is_empty_when_there_are_no_noticias_posts(): void
    {
        $this->makePost('proyectos', 'Solo proyecto', true);

        $response = $this->get(route('home'));

        $response->assertOk()->assertDontSee('Solo proyecto')
            ->assertSee('Pronto publicaremos nuestras historias');
    }
}
