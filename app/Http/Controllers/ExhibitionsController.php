<?php

namespace App\Http\Controllers;

use App\Models\MediaType;
use App\Models\Video;

// Handles the Exhibitions page.
class ExhibitionsController extends Controller
{
    public function index()
    {
        $exhibitions = MediaType::where('types', 'gallery')
            ->whereHas('galleries')
            ->with('galleries')
            ->orderBy('id')
            ->get();

        $videos = Video::orderBy('video_sorting')->get();

        return view('exhibitions', [
            'innerPageHeader' => true,
            'exhibitions' => $exhibitions,
            'videos' => $videos,
        ]);
    }
}
