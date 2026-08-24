<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the home page with the featured posts in the news carousel.
     */
    public function index(): View
    {
        $news = Post::published()
            ->with('category')
            ->where('is_featured', true)
            ->latest('published_at')
            ->limit(6)
            ->get();

        if ($news->isEmpty()) {
            $news = Post::published()
                ->with('category')
                ->latest('published_at')
                ->limit(6)
                ->get();
        }

        return view('home', [
            'latestPosts' => $news,
        ]);
    }
}
