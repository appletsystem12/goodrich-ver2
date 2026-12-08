<?php

namespace App\Http\Controllers;

// Handles the Frozen Vegetables product page.
class FrozenVegetablesController extends Controller
{
    public function index()
    {
        return view('frozen-vegetables');
    }
}
