<?php

namespace App\Http\Controllers;

use App\Models\User; 
use Illuminate\Http\Request;

class UserAdministrationController extends Controller
{
    public function index()
    {
        $users = User::all(); 
        return view('pages.admin.userAdministration', compact('users')); 
    }

    public function create()
    {
        return view('pages.admin.userAdministration'); 
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
        ]);

        User::create($validated); 
        return redirect()->route('pages.admin.userAdministration')->with('success', 'User created successfully!');
    }

    public function show($id)
    {
        $user = User::findOrFail($id); 
        return view('pages.admin.userAdministration.show', compact('user')); 
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        $user = User::findOrFail($id);
        $user->update($validated); 
        return redirect()->route('pages.admin.userAdministration')->with('success', 'User updated successfully!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Anonymize user data instead of deleting
        $user->name = '[DELETED ' . $user->id . ']';
        $user->email = '[DELETED' . $user->id . ']@example.com';
        
        // Nullify sensitive or irrelevant fields
        $user->first_name = "[DELETED";
        $user->last_name = "USER]";
        $user->description = null;
        $user->password = hash("md5", $user->password);
        //---TODO PROF PICTURE


        // Save changes
        $user->save();

        return redirect()->route('pages.admin.userAdministration')->with('success', 'User deleted successfully!');
    }

    public function edit(Request $request, $id)
    {
        if (auth()->id() != $id) {
            abort(403, 'Access denied');
        }

        // Mensagens para validação
        $messages = [
            'name.required' => 'The username is required.',
            'name.max' => 'The username must not exceed 50 characters.',
            'email.required' => 'The email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'The email address is already in use.',
            'description.max' => 'The description must not exceed 150 characters.',
        ];

        $request->validate([
            'first_name' => 'nullable|string|max:50',
            'last_name' => 'nullable|string|max:50',
            'name' => [
                    'required',
                    'string',
                    'max:250',
                    'regex:/^[\w\sáàãâäéèêëíìîïóòôöúùûüç\.\-_]+$/i',
                    'unique:user,name,' . $id . ',user_id', 
                ] ,
            'email' => 'required|email|max:250|unique:user,email,' . $id . ',user_id',
            'description' => 'nullable|string|max:150',
        ], $messages);

        $user = User::findOrFail($id);

        $user->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'name' => $request->name,
            'email' => $request->email,
            'description' => $request->description,
        ]);

        return redirect()->route('pages.admin.userAdministration')->with('success', 'User updated successfully!');
    }
}
