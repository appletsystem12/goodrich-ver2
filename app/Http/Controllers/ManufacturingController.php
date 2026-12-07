<?php

namespace App\Http\Controllers;

class ManufacturingController extends Controller
{
    public function index()
    {
        return view('manufacturing', ['innerPageHeader' => true]);
    }
}
