<?php

namespace App\Http\Controllers;

class ExhibitionsController extends Controller
{
    public function index()
    {
        return view('exhibitions', ['innerPageHeader' => true]);
    }
}
