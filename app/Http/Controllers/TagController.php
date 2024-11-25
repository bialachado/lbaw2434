<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tag;

class TagController extends Controller
{
    public function showCreateForm()
    {
        return view('tags.create');
    }
    public function createTag(Request $request)
    {
        $validated = $request->validate([
            'acronym' => 'required|string|max:20|unique:askleic.tag,acronym',
            'full_name' => 'required|string|max:100|unique:askleic.tag,full_name',
            'description' => 'nullable|string|max:300',
        ]);

        Tag::create([
            'acronym' => $validated['acronym'],
            'full_name' => $validated['full_name'],
            'description' => $validated['description'] ?? '', 
        ]);
    }

    public function showTagCreateForm()
    {
        $isAdmin = auth()->user()->is_admin; 
        
        return view('questions.create', compact('isAdmin'));
    }

}
