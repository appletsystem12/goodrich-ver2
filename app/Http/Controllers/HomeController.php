<?php

namespace App\Http\Controllers;

// Handles the website home page.
class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }
}
