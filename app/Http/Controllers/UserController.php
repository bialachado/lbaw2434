<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Models\AdminUser;
use App\Models\ModeratorUser;
use Illuminate\Http\Request;
use App\Models\User; 

class UserController extends Controller
{
    public function show(User $user)
    {
        $this->authorize('view', $user);
        return view('pages.showUser', compact('user'));
    }

    public function index()
    {
        $title = "Users";
        
        // Fetch all users
        $users = User::all();
    
        // Determine roles
        foreach ($users as $user) {
            if (AdminUser::where('admin_id', $user->user_id)->exists()) {
                $user->role = 'Admin';
            } elseif (ModeratorUser::where('moderator_id', $user->user_id)->exists()) {
                $user->role = 'Moderator';
            } else {
                $user->role = 'User';
            }
        }
    
        return view('pages.admin.userAdministration', compact('users', 'title'));
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete(); 
        return redirect()->route('user_administration')->with('success', 'User deleted successfully!');
    }

    public function create(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:250',
                'regex:/^[\w\sáàãâäéèêëíìîïóòôöúùûüç\.\-_]+$/i',
                'unique:user,name',
            ],
            'email' => [
                'required',
                'email:rfc',
                'max:250',
                'unique:user,email',
            ],
            'password' => 'required|min:8|confirmed',
        ], [
            'name.required' => 'The username is required.',
            'name.max' => 'The username must not exceed 250 characters.',
            'email.required' => 'The email address is required.',
            'email.email' => 'Please provide a valid email address (RFC 5322 format).',
            'password.required' => 'The password is required.',
            'password.min' => 'The password must be at least 8 characters.',
            'password.confirmed' => 'The password confirmation does not match.',
        ]);

        // Create the new user
        $user = User::create([
            'first_name' => 'NEW',
            'last_name' => 'USER',
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        
        
        if ($request->role === 'admin') {
            AdminUser::create(['admin_id' => $user->user_id]);
        } elseif ($request->role === 'moderator') {
            ModeratorUser::create(['moderator_id' => $user->user_id]);
        }

        return redirect()->route('user_administration') 
            ->withSuccess('New user created successfully!');
    }

    public function update(Request $request, $id)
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

        return redirect()->route('user_administration')->with('success', 'User updated successfully!');
    }


    public function updateProfilePicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = auth()->user(); 

        if ($request->hasFile('profile_picture')) 
        {
            $file = $request->file('profile_picture');
            $imageData = file_get_contents($file);

            $user->profile_picture = $imageData;
            $user->save();
        }
        
        return redirect()->back()->with('success', 'Profile picture updated successfully.');
    }



}
