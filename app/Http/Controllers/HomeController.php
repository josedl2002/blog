<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the home page with the featured news from the "Noticias" category.
     */
    public function index(): View
    {
        $news = Post::published()
            ->with('category')
            ->whereHas('category', fn ($query) => $query->where('slug', 'noticias'))
            ->where('is_featured', true)
            ->latest('published_at')
            ->limit(6)
            ->get();

        if ($news->isEmpty()) {
            $news = Post::published()
                ->with('category')
                ->whereHas('category', fn ($query) => $query->where('slug', 'noticias'))
                ->latest('published_at')
                ->limit(6)
                ->get();
        }

        return view('home', [
            'latestPosts' => $news,
        ]);
    }
}
