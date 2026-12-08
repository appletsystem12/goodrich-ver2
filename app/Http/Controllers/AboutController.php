<?php

namespace App\Http\Controllers;

// Handles the About / Our Story page.
class AboutController extends Controller
{
    public function index()
    {
        return view('about', ['innerPageHeader' => true]);
    }
}
