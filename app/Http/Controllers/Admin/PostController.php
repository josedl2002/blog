<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\PostImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the posts.
     */
    public function index(Request $request)
    {
        $posts = Post::with('category')
            ->when($request->query('search'), function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'stats' => [
                'total' => Post::count(),
                'published' => Post::where('is_active', true)->count(),
                'hidden' => Post::where('is_active', false)->count(),
                'categories' => Category::count(),
            ],
        ]);
    }

    /**
     * Show the form for creating a new post.
     */
    public function create()
    {
        return view('admin.posts.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created post in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validateData($request, true);

        $cover = $this->storeFile($request->file('cover_image'), 'uploads/posts');

        $post = Post::create([
            ...$data,
            'cover_image' => $cover,
            'slug' => Post::uniqueSlug($data['title']),
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->storeGallery($request, $post);

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post creado correctamente.');
    }

    /**
     * Show the form for editing the specified post.
     */
    public function edit(Post $post)
    {
        return view('admin.posts.edit', [
            'post' => $post->load('images'),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified post in storage.
     */
    public function update(Request $request, Post $post)
    {
        $data = $this->validateData($request, false, $post);

        if (! $request->filled('published_at')) {
            $data['published_at'] = $post->published_at;
        }

        if ($request->hasFile('cover_image')) {
            $this->deleteFile($post->cover_image);
            $data['cover_image'] = $this->storeFile($request->file('cover_image'), 'uploads/posts');
        }

        if ($post->video_path && $post->video_path !== $data['video_path']) {
            $this->deleteFile($post->video_path);
        }

        $post->update([
            ...$data,
            'is_active' => $request->boolean('is_active'),
        ]);

        $this->storeGallery($request, $post);

        if ($request->filled('delete_images')) {
            $post->images()
                ->whereIn('id', $request->input('delete_images'))
                ->get()
                ->each(function (PostImage $image) {
                    $this->deleteFile($image->image);
                    $image->delete();
                });
        }

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post actualizado correctamente.');
    }

    /**
     * Remove the specified post from storage.
     */
    public function destroy(Post $post)
    {
        $this->deleteFile($post->cover_image);
        $this->deleteFile($post->video_path);

        $post->images()->get()->each(function (PostImage $image) {
            $this->deleteFile($image->image);
        });

        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post eliminado correctamente.');
    }

    /**
     * Toggle the active status of the specified post.
     */
    public function toggleActive(Post $post)
    {
        $post->update(['is_active' => ! $post->is_active]);

        return back()->with('success', $post->is_active
            ? 'Post activado correctamente.'
            : 'Post ocultado correctamente.');
    }

    /**
     * Validate and normalize the post request data.
     *
     * @return array<string, mixed>
     */
    protected function validateData(Request $request, bool $isCreate, ?Post $currentPost = null): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'excerpt' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'cover_image' => array_merge(
                $isCreate ? ['required'] : ['nullable'],
                ['image', 'mimes:jpeg,png,webp', 'max:2048'],
            ),
            'gallery' => ['nullable', 'array'],
            'gallery.*' => ['image', 'mimes:jpeg,png,webp', 'max:2048'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer'],
            'video_type' => ['nullable', 'in:youtube,file'],
            'video_url' => ['nullable', 'required_if:video_type,youtube', 'url'],
            // @todo subir upload_max_filesize/post_max_size en php.ini (ver PENDIENTES.md)
            'video_file' => ['nullable', 'file', 'mimetypes:video/mp4,video/webm', 'max:51200'],
            'is_active' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];

        $validated = $request->validate($rules);

        $data = [
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'published_at' => $validated['published_at'] ?? now(),
        ];

        if ($request->input('video_type') === 'youtube' && $request->filled('video_url')) {
            $data['video_type'] = 'youtube';
            $data['video_url'] = $validated['video_url'];
            $data['video_path'] = null;
        } elseif ($request->input('video_type') === 'file') {
            $data['video_type'] = 'file';
            $data['video_url'] = null;

            if ($request->hasFile('video_file')) {
                $data['video_path'] = $this->storeFile($request->file('video_file'), 'uploads/videos');
            } else {
                $data['video_path'] = $currentPost?->video_path;
            }
        } else {
            $data['video_type'] = null;
            $data['video_url'] = null;
            $data['video_path'] = null;
        }

        return $data;
    }

    /**
     * Store the gallery images for a post.
     */
    protected function storeGallery(Request $request, Post $post): void
    {
        if (! $request->hasFile('gallery')) {
            return;
        }

        foreach ($request->file('gallery') as $image) {
            $post->images()->create([
                'image' => $this->storeFile($image, 'uploads/posts/gallery'),
                'position' => $post->images()->max('position') + 1,
            ]);
        }
    }

    /**
     * Store an uploaded file into the public uploads directory.
     */
    protected function storeFile($file, string $directory): string
    {
        $name = Str::random(20).'.'.$file->getClientOriginalExtension();
        $file->move(public_path($directory), $name);

        return $directory.'/'.$name;
    }

    /**
     * Delete a file from the public uploads directory.
     */
    protected function deleteFile(?string $path): void
    {
        if (! $path || filter_var($path, FILTER_VALIDATE_URL)) {
            return;
        }

        $fullPath = public_path($path);

        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }
}
