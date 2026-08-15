<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminPostControllerTest extends TestCase
{
    use RefreshDatabase;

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
}
