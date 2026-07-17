<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    // GET /api/skills (public)
    public function index()
    {
        return response()->json(Skill::all());
    }

    // GET /api/admin/skills (admin)
    public function adminIndex()
    {
        return response()->json(Skill::all());
    }

    // POST /api/admin/skills
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:skills',
            'category' => 'nullable|string',
            'description' => 'required|string',
            'tags' => 'nullable|array',
            'sort_order' => 'nullable|integer',
        ]);

        $skill = Skill::create($validated);
        return response()->json($skill, 201);
    }

    // PUT /api/admin/skills/{id}
    public function update(Request $request, $id)
    {
        $skill = Skill::findOrFail($id);
        $validated = $request->validate([
            'name' => 'sometimes|string|unique:skills,name,'.$id,
            'category' => 'nullable|string',
            'description' => 'sometimes|string',
            'tags' => 'nullable|array',
            'sort_order' => 'nullable|integer',
        ]);

        $skill->update($validated);
        return response()->json($skill);
    }

    // DELETE /api/admin/skills/{id}
    public function destroy($id)
    {
        $skill = Skill::findOrFail($id);
        $skill->delete();
        return response()->json(['message' => 'Compétence supprimée']);
    }
}