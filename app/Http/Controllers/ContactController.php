<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Handles the Contact Us page and contact form submissions.
class ContactController extends Controller
{
    public function index()
    {
        return view('contact', ['innerPageHeader' => true]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'company' => 'nullable|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'message' => 'required|string|max:5000',
        ]);

        \Log::info('Contact enquiry', $request->only(['name', 'email', 'company', 'phone', 'message']));

        return redirect()->back()->with('success', 'Thank you! Your request has been received. Our team will be in touch shortly.');
    }
}
