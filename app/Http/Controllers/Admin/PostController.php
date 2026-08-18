<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\PostImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PostController extends Controller
{
    /**
     * Display a listing of the posts.
     */
    public function index(Request $request)
    {
        $data = $this->listingData($this->filteredPosts($request), $request);

        if ($request->ajax()) {
            return view('admin.posts.partials.listing', $data);
        }

        return view('admin.posts.index', $data);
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
    public function destroy(Request $request, Post $post)
    {
        $this->deleteFile($post->cover_image);
        $this->deleteFile($post->video_path);

        $post->images()->get()->each(function (PostImage $image) {
            $this->deleteFile($image->image);
        });

        $post->delete();

        if ($request->ajax()) {
            return $this->listingResponse($request, 'Post eliminado correctamente.');
        }

        return redirect()->route('admin.posts.index')
            ->with('success', 'Post eliminado correctamente.');
    }

    /**
     * Toggle the active status of the specified post.
     */
    public function toggleActive(Request $request, Post $post)
    {
        $post->update(['is_active' => ! $post->is_active]);

        $flash = $post->is_active
            ? 'Post activado correctamente.'
            : 'Post ocultado correctamente.';

        if ($request->ajax()) {
            return $this->listingResponse($request, $flash);
        }

        return back()->with('success', $flash);
    }

    /**
     * Toggle the featured (home carousel) status of the specified post.
     */
    public function toggleFeatured(Request $request, Post $post)
    {
        $post->update(['is_featured' => ! $post->is_featured]);

        $flash = $post->is_featured
            ? 'Post destacado en portada.'
            : 'Post quitado del destacado.';

        if ($request->ajax()) {
            return $this->listingResponse($request, $flash);
        }

        return back()->with('success', $flash);
    }

    /**
     * Build the paginated post query from the current request filters.
     */
    protected function filteredPosts(Request $request): LengthAwarePaginator
    {
        return Post::with('category')
            ->when($request->query('search'), function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->when($request->query('categoria'), function ($query, $slug) {
                $query->whereHas('category', function ($category) use ($slug) {
                    $category->where('slug', $slug);
                });
            })
            ->when($request->query('estado') === 'published', fn ($query) => $query->where('is_active', true))
            ->when($request->query('estado') === 'hidden', fn ($query) => $query->where('is_active', false))
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Build the shared data array for the posts listing.
     *
     * @return array<string, mixed>
     */
    protected function listingData(LengthAwarePaginator $posts, Request $request): array
    {
        return [
            'posts' => $posts,
            'stats' => [
                'total' => Post::count(),
                'published' => Post::where('is_active', true)->count(),
                'hidden' => Post::where('is_active', false)->count(),
                'categories' => Category::count(),
            ],
            'categories' => Category::orderBy('name')->get(),
            'estado' => $request->query('estado'),
        ];
    }

    /**
     * Return the listing fragment plus a flash message for AJAX mutations.
     */
    protected function listingResponse(Request $request, string $flash): JsonResponse
    {
        $posts = $this->filteredPosts($request);

        return response()->json([
            'flash' => $flash,
            'html' => view('admin.posts.partials.listing', $this->listingData($posts, $request))->render(),
            'current_page' => $posts->currentPage(),
            'last_page' => $posts->lastPage(),
        ]);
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
            'author' => ['nullable', 'string', 'max:255'],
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
            'is_featured' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ];

        $validated = $request->validate($rules);

        $data = [
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'author' => $validated['author'] ?? null,
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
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
