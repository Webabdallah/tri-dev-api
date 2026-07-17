<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use Illuminate\Http\Request;

class CertificationController extends Controller
{
    // GET /api/certifications (public)
    public function index()
    {
        return response()->json(Certification::where('is_published', true)->orderBy('sort_order')->get());
    }

    // GET /api/admin/certifications (admin)
    public function adminIndex()
    {
        return response()->json(Certification::all());
    }

    // POST /api/admin/certifications
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'issuing_organization' => 'required|string',
            'image_url' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_published' => 'boolean',
        ]);

        $certification = Certification::create($validated);
        return response()->json($certification, 201);
    }

    // PUT /api/admin/certifications/{id}
    public function update(Request $request, $id)
    {
        $certification = Certification::findOrFail($id);
        $validated = $request->validate([
            'title' => 'sometimes|string',
            'issuing_organization' => 'sometimes|string',
            'image_url' => 'nullable|string',
            'sort_order' => 'nullable|integer',
            'is_published' => 'boolean',
        ]);

        $certification->update($validated);
        return response()->json($certification);
    }

    // DELETE /api/admin/certifications/{id}
    public function destroy($id)
    {
        $certification = Certification::findOrFail($id);
        $certification->delete();
        return response()->json(['message' => 'Certification supprimée']);
    }
}