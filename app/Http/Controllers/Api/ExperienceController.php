<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Experience;
use Illuminate\Http\Request;

class ExperienceController extends Controller
{
    // GET /api/experiences (public)
    public function index()
    {
        return response()->json(Experience::orderBy('sort_order')->get());
    }

    // GET /api/admin/experiences (admin)
    public function adminIndex()
    {
        return response()->json(Experience::all());
    }

    // POST /api/admin/experiences
    public function store(Request $request)
    {
        $validated = $request->validate([
            'company' => 'required|string',
            'position' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date',
            'is_current' => 'boolean',
            'description' => 'nullable|string',
            'location' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $experience = Experience::create($validated);
        return response()->json($experience, 201);
    }

    // PUT /api/admin/experiences/{id}
    public function update(Request $request, $id)
    {
        $experience = Experience::findOrFail($id);
        $validated = $request->validate([
            'company' => 'sometimes|string',
            'position' => 'sometimes|string',
            'start_date' => 'sometimes|date',
            'end_date' => 'nullable|date',
            'is_current' => 'boolean',
            'description' => 'nullable|string',
            'location' => 'nullable|string',
            'sort_order' => 'nullable|integer',
        ]);

        $experience->update($validated);
        return response()->json($experience);
    }

    // DELETE /api/admin/experiences/{id}
    public function destroy($id)
    {
        $experience = Experience::findOrFail($id);
        $experience->delete();
        return response()->json(['message' => 'Expérience supprimée']);
    }
}