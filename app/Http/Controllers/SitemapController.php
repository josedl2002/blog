<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate the XML sitemap.
     */
    public function index(): Response
    {
        $posts = Post::published()->latest('published_at')->get();

        return response()
            ->view('sitemap', ['posts' => $posts])
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }
}
