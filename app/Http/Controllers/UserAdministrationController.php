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

    public function edit($id)
    {
        $user = User::findOrFail($id); 
        return view('pages.userAdministration', compact('user')); 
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
        $user->delete(); 
        return redirect()->route('pages.admin.userAdministration')->with('success', 'User deleted successfully!');
    }
}
