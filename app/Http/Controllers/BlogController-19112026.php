<?php

namespace App\Http\Controllers;

class BlogController extends Controller
{
    public function index()
    {
        return view('blog');
    }

    public function show(string $slug)
    {
        return view('blog-details', compact('slug'));
    }
}
