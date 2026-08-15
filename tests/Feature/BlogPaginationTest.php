<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class BlogPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_ajax_request_returns_only_the_posts_grid_partial(): void
    {
        $category = Category::create(['name' => 'Noticias', 'slug' => 'noticias']);

        $this->makePost($category, 'Post ajax');

        $response = $this->get(route('blog'), ['X-Requested-With' => 'XMLHttpRequest']);

        $response->assertOk();
        $content = $response->getContent();

        $this->assertStringNotContainsString('<html', $content);
        $this->assertStringContainsString('category-pill', $content);
        $this->assertStringContainsString('news-card', $content);
    }

    public function test_blog_paginates_with_ajax(): void
    {
        $category = Category::create(['name' => 'Noticias', 'slug' => 'noticias']);

        for ($i = 1; $i <= 7; $i++) {
            $this->makePost($category, "Post {$i}");
        }

        $pageOne = $this->get(route('blog'), ['X-Requested-With' => 'XMLHttpRequest']);
        $pageOne->assertOk();
        $this->assertSame(6, substr_count($pageOne->getContent(), 'news-card'));

        $pageTwo = $this->get(route('blog', ['page' => 2]), ['X-Requested-With' => 'XMLHttpRequest']);
        $pageTwo->assertOk();
        $this->assertSame(1, substr_count($pageTwo->getContent(), 'news-card'));
    }

    public function test_ajax_category_filter_returns_only_that_category(): void
    {
        $noticias = Category::create(['name' => 'Noticias', 'slug' => 'noticias']);
        $proyectos = Category::create(['name' => 'Proyectos', 'slug' => 'proyectos']);

        $this->makePost($noticias, 'Noticia uno');
        $this->makePost($noticias, 'Noticia dos');
        $this->makePost($proyectos, 'Proyecto uno');
        $this->makePost($proyectos, 'Proyecto dos');

        $response = $this->get(
            route('blog', ['categoria' => Str::slug($proyectos->name)]),
            ['X-Requested-With' => 'XMLHttpRequest']
        );

        $response->assertOk();
        $response->assertSee('Proyecto uno')->assertSee('Proyecto dos');
        $response->assertDontSee('Noticia uno')->assertDontSee('Noticia dos');
        $this->assertSame(2, substr_count($response->getContent(), 'news-card'));
    }

    private function makePost(Category $category, string $title): Post
    {
        return Post::create([
            'category_id' => $category->id,
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => 'Un extracto',
            'content' => '<p>Contenido</p>',
            'cover_image' => 'uploads/posts/test.jpg',
            'is_active' => true,
            'published_at' => now(),
        ]);
    }
}
