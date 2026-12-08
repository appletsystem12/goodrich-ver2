<?php

namespace App\Http\Controllers;

use App\Models\Blog;

// Handles the blog listing and individual blog post pages.
class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::live()->with('description')->paginate(config('blog.per_page', 12));

        // On the first page the two newest posts get the large featured layouts.
        $featured = $blogs->onFirstPage() ? $blogs->getCollection()->shift() : null;
        $highlight = $blogs->onFirstPage() ? $blogs->getCollection()->shift() : null;

        return view('blog', compact('blogs', 'featured', 'highlight'));
    }

    public function show(string $slug)
    {
        $blog = Blog::live()
            ->with(['description', 'seo', 'schemas'])
            ->where('blog_type', 'internal')
            ->where('page_url', $slug)
            ->firstOrFail();

        $related = Blog::live()->with('description')->whereKeyNot($blog->id)->limit(3)->get();

        return view('blog-details', compact('blog', 'related'));
    }
}
