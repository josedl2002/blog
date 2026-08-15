<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the published posts.
     */
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $query = Post::query()->published()->with('category');

        if ($request->filled('categoria')) {
            $category = $categories->firstWhere('slug', $request->query('categoria'));

            if (! $category) {
                return redirect()->route('blog');
            }

            $query->where('category_id', $category->id);
        }

        $posts = $query->latest('published_at')->paginate(6)->withQueryString();

        $data = [
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => $request->query('categoria'),
        ];

        if ($request->ajax()) {
            return view('blog.partials.posts-grid', $data);
        }

        return view('blog', $data);
    }

    /**
     * Display the specified post.
     */
    public function show(string $slug)
    {
        $post = Post::query()
            ->published()
            ->with(['category', 'images'])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('posts.show', [
            'post' => $post,
            'relatedPosts' => $post->related(),
        ]);
    }
}
