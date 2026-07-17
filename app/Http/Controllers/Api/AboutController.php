<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    // GET /api/about (public)
    public function show()
    {
        $about = About::first();
        return response()->json($about);
    }

    // PUT /api/admin/about (admin)
    public function update(Request $request)
    {
        $about = About::first();

        $validated = $request->validate([
            'content' => 'required|string',
            'profile_image_url' => 'nullable|string',
            'cv_file_url' => 'nullable|string',
            'linkedin_url' => 'nullable|url',
            'github_url' => 'nullable|url',
            'twitter_url' => 'nullable|url',
        ]);

        if (!$about) {
            $about = About::create($validated);
        } else {
            $about->update($validated);
        }

        return response()->json($about);
    }
}