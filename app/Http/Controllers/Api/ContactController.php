<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // POST /api/contact (public)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $contact = Contact::create($validated);
        return response()->json(['message' => 'Message envoyé avec succès'], 201);
    }

    // GET /api/admin/contacts (admin)
    public function adminIndex()
    {
        return response()->json(Contact::orderBy('created_at', 'desc')->get());
    }

    // PUT /api/admin/contacts/{id}/read (marquer comme lu)
    public function markAsRead($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->update(['read_at' => now()]);
        return response()->json($contact);
    }

    // DELETE /api/admin/contacts/{id}
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();
        return response()->json(['message' => 'Message supprimé']);
    }
}