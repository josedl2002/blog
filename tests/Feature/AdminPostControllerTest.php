<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminPostControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_admin_can_create_a_post_with_cover_image_and_youtube_video(): void
    {
        $category = Category::create(['name' => 'Noticias', 'slug' => 'noticias']);

        $cover = UploadedFile::fake()->image('portada.jpg', 600, 400);

        $response = $this->post(route('admin.posts.store'), [
            'title' => 'Mi primer post',
            'category_id' => $category->id,
            'excerpt' => 'Un extracto',
            'content' => '<p>Contenido</p>',
            'cover_image' => $cover,
            'is_active' => 1,
            'video_type' => 'youtube',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ]);

        $response->assertRedirect(route('admin.posts.index'));

        $post = Post::where('title', 'Mi primer post')->first();
        $this->assertNotNull($post);
        $this->assertSame('mi-primer-post', $post->slug);
        $this->assertTrue($post->is_active);
        $this->assertStringStartsWith('uploads/posts/', $post->cover_image);
        $this->assertTrue(file_exists(public_path($post->cover_image)));
        $this->assertSame('youtube', $post->video_type);
        $this->assertSame('https://www.youtube.com/embed/dQw4w9WgXcQ', $post->videoEmbedUrl());
        $this->assertNotNull($post->published_at);

        $this->get(route('blog'))->assertSee('Mi primer post');
        $this->get(route('blog.show', $post->slug))->assertSee('Mi primer post')->assertOk();
    }

    public function test_admin_can_toggle_post_active_status(): void
    {
        $category = Category::create(['name' => 'Noticias', 'slug' => 'noticias']);
        $post = Post::create([
            'category_id' => $category->id,
            'title' => 'Post',
            'slug' => 'post',
            'excerpt' => 'x',
            'content' => 'x',
            'cover_image' => 'uploads/posts/x.jpg',
        ]);

        $this->post(route('admin.posts.toggle', $post));

        $this->assertFalse($post->fresh()->is_active);
    }

    public function test_admin_can_delete_post_and_removes_uploaded_files(): void
    {
        $category = Category::create(['name' => 'Noticias', 'slug' => 'noticias']);

        $coverPath = 'uploads/posts/cover-test.jpg';
        $videoPath = 'uploads/videos/video-test.mp4';
        @mkdir(public_path('uploads/posts'), 0777, true);
        @mkdir(public_path('uploads/videos'), 0777, true);
        file_put_contents(public_path($coverPath), 'cover');
        file_put_contents(public_path($videoPath), 'video');

        $post = Post::create([
            'category_id' => $category->id,
            'title' => 'Post a borrar',
            'slug' => 'post-a-borrar',
            'excerpt' => 'x',
            'content' => 'x',
            'cover_image' => $coverPath,
            'video_type' => 'file',
            'video_path' => $videoPath,
        ]);

        $galleryPath = 'uploads/posts/gallery/gallery-test.jpg';
        @mkdir(public_path('uploads/posts/gallery'), 0777, true);
        file_put_contents(public_path($galleryPath), 'gallery');
        $post->images()->create(['image' => $galleryPath, 'position' => 0]);

        $this->delete(route('admin.posts.destroy', $post));

        $this->assertNull($post->fresh());
        $this->assertFileDoesNotExist(public_path($coverPath));
        $this->assertFileDoesNotExist(public_path($videoPath));
        $this->assertFileDoesNotExist(public_path($galleryPath));
    }

    public function test_public_blog_only_shows_active_posts(): void
    {
        $category = Category::create(['name' => 'Noticias', 'slug' => 'noticias']);

        Post::create([
            'category_id' => $category->id,
            'title' => 'Activo',
            'slug' => 'activo',
            'excerpt' => 'x',
            'content' => 'x',
            'cover_image' => 'uploads/posts/a.jpg',
            'is_active' => true,
            'published_at' => now(),
        ]);

        Post::create([
            'category_id' => $category->id,
            'title' => 'Oculto',
            'slug' => 'oculto',
            'excerpt' => 'x',
            'content' => 'x',
            'cover_image' => 'uploads/posts/b.jpg',
            'is_active' => false,
            'published_at' => now(),
        ]);

        $this->get(route('blog'))->assertSee('Activo')->assertDontSee('Oculto');
    }

    public function test_ajax_index_returns_only_the_listing_partial(): void
    {
        $category = Category::create(['name' => 'Noticias', 'slug' => 'noticias']);
        $this->makePost($category, 'Post ajax');

        $response = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('admin.posts.index'));

        $response->assertOk();
        $content = $response->getContent();

        $this->assertStringNotContainsString('<html', $content);
        $this->assertStringContainsString('id="posts-listing"', $content);
        $this->assertStringContainsString('js-admin-toggle', $content);
        $this->assertStringContainsString('Post ajax', $content);
    }

    public function test_admin_can_filter_posts_by_category_and_status(): void
    {
        $noticias = Category::create(['name' => 'Noticias', 'slug' => 'noticias']);
        $proyectos = Category::create(['name' => 'Proyectos', 'slug' => 'proyectos']);

        $this->makePost($noticias, 'Noticia activa', true);
        $this->makePost($noticias, 'Noticia oculta', false);
        $this->makePost($proyectos, 'Proyecto activo', true);
        $this->makePost($proyectos, 'Proyecto oculto', false);

        $response = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('admin.posts.index', ['categoria' => $proyectos->slug, 'estado' => 'published']));

        $response->assertOk();
        $response->assertSee('Proyecto activo');
        $response->assertDontSee('Proyecto oculto');
        $response->assertDontSee('Noticia activa');
        $response->assertDontSee('Noticia oculta');
    }

    public function test_ajax_toggle_returns_json_and_flips_status(): void
    {
        $category = Category::create(['name' => 'Noticias', 'slug' => 'noticias']);
        $post = $this->makePost($category, 'Post a alternar', true);

        $response = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->post(route('admin.posts.toggle', $post));

        $response->assertOk();
        $response->assertJsonStructure(['flash', 'html', 'current_page', 'last_page']);
        $this->assertFalse($post->fresh()->is_active);
        $this->assertStringContainsString('Activar', $response->json('html'));
    }

    public function test_ajax_featured_toggle_returns_json_and_flips_featured_status(): void
    {
        $category = Category::create(['name' => 'Noticias', 'slug' => 'noticias']);
        $post = $this->makePost($category, 'Post a destacar', true);

        $response = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->post(route('admin.posts.featured', $post));

        $response->assertOk();
        $response->assertJsonStructure(['flash', 'html', 'current_page', 'last_page']);
        $this->assertTrue($post->fresh()->is_featured);
        $this->assertStringContainsString('Destacado', $response->json('html'));
    }

    public function test_ajax_delete_returns_json_and_removes_the_post(): void
    {
        $category = Category::create(['name' => 'Noticias', 'slug' => 'noticias']);
        $post = $this->makePost($category, 'Post a borrar por ajax', true);

        $response = $this->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->delete(route('admin.posts.destroy', $post));

        $response->assertOk();
        $response->assertJsonStructure(['flash', 'html', 'current_page', 'last_page']);
        $this->assertNull($post->fresh());
        $this->assertStringNotContainsString('Post a borrar por ajax', $response->json('html'));
    }

    private function makePost(Category $category, string $title, bool $active = true): Post
    {
        return Post::create([
            'category_id' => $category->id,
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => 'Un extracto',
            'content' => '<p>Contenido</p>',
            'cover_image' => 'uploads/posts/test.jpg',
            'is_active' => $active,
            'published_at' => now(),
        ]);
    }
}
