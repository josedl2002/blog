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

    public function test_carousel_shows_featured_posts_of_any_category(): void
    {
        $this->makePost('noticias', 'Noticia destacada', true);
        $this->makePost('proyectos', 'Proyecto destacado', true);
        $this->makePost('noticias', 'Noticia sin destacar', false);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Noticia destacada')
            ->assertSee('Proyecto destacado')
            ->assertDontSee('Noticia sin destacar');
    }

    public function test_carousel_cannot_show_unpublished_featured_posts(): void
    {
        $this->makePost('noticias', 'Noticia oculta', true, false);

        $this->get(route('home'))->assertDontSee('Noticia oculta');
    }

    public function test_carousel_falls_back_to_latest_posts_when_no_featured(): void
    {
        $this->makePost('noticias', 'Noticia reciente', false);
        $this->makePost('proyectos', 'Proyecto reciente', false);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Noticia reciente')
            ->assertSee('Proyecto reciente');
    }

    public function test_carousel_is_empty_when_there_are_no_published_posts(): void
    {
        $this->makePost('proyectos', 'Solo proyecto oculto', true, false);

        $response = $this->get(route('home'));

        $response->assertOk()->assertDontSee('Solo proyecto oculto')
            ->assertSee('Pronto publicaremos nuestras historias');
    }
}
