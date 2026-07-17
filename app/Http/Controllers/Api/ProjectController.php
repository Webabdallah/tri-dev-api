<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    // GET /api/projects (public)
    public function index(Request $request)
    {
        $query = Project::query()->where('is_published', true);
        
        if ($request->has('category') && $request->category != 'all') {
            $query->where('category', $request->category);
        }
        
        $projects = $query->with('skills')->paginate(6);
        return response()->json($projects);
    }

    // GET /api/projects/{slug} (public)
    public function show($slug)
    {
        $project = Project::where('slug', $slug)->with('skills')->firstOrFail();
        return response()->json($project);
    }

    // GET /api/admin/projects (admin)
    public function adminIndex()
    {
        $projects = Project::with('skills')->get();
        return response()->json($projects);
    }

    // POST /api/admin/projects
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:automation,ml,hybrid',
            'description' => 'required|string',
            'tags' => 'nullable|array',
            'image_url' => 'nullable|string',
            'video_url' => 'nullable|string',
            'schema_url' => 'nullable|string',
            'github_url' => 'nullable|url',
            'youtube_url' => 'nullable|url',
            'is_published' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        $project = Project::create($validated);
        return response()->json($project, 201);
    }

    // PUT /api/admin/projects/{id}
    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'category' => 'sometimes|in:automation,ml,hybrid',
            'description' => 'sometimes|string',
            'tags' => 'nullable|array',
            'image_url' => 'nullable|string',
            'video_url' => 'nullable|string',
            'schema_url' => 'nullable|string',
            'github_url' => 'nullable|url',
            'youtube_url' => 'nullable|url',
            'is_published' => 'boolean',
        ]);

        $project->update($validated);
        return response()->json($project);
    }

    // DELETE /api/admin/projects/{id}
    public function destroy($id)
    {
        $project = Project::findOrFail($id);
        $project->delete();
        return response()->json(['message' => 'Projet supprimé']);
    }
}