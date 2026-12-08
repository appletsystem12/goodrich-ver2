<?php

namespace App\Http\Controllers;

// Handles the Manufacturing Excellence page.
class ManufacturingController extends Controller
{
    public function index()
    {
        return view('manufacturing', ['innerPageHeader' => true]);
    }
}
