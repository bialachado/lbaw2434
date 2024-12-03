<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Models\AdminUser;
use App\Models\ModeratorUser;
use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Storage;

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
        
        // Anonymize user data instead of deleting, (truncated hash of id for easier randomness)
        $user->name = 'DELETED['.  substr(hash("md5", $id), 0, 10) .']';
        $user->email = 'DELETED[' .  substr(hash("md5", $id), 0, 10) . ']@example.com';
        
        $user->first_name = "[DELETED";
        $user->last_name = "USER]";
        $user->description = "[THIS USER HAS BEEN DELETED]";
        $user->password = hash("md5", $user->password);
        //---TODO PROF PICTURE


        // Save changes
        $user->save();

        //quit session of user deleted, also works in deleting own account
        if (auth()->id() === (int)$id) {
            auth()->logout();
        } 
        
        return redirect()->route('user_administration')->with('success', 'User anonymized and logged out successfully!');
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
            'profile_picture'=> 'profile_pictures/default-profile.jpg',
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
        // Custom error messages
        $messages = [
            'name.required' => 'The username is required.',
            'name.max' => 'The username must not exceed 20 characters.',
            'name.min' => 'The username must be at least 3 characters.',
            'email.required' => 'The email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'email.unique' => 'The email address is already in use.',
            'first_name.max' => 'The first name must not exceed 20 characters.',
            'last_name.max' => 'The last name must not exceed 20 characters.',
            'description.max' => 'The description must not exceed 150 characters.',
            'password.min' => 'The password must be at least 6 characters.',
            'password.confirmed' => 'The password confirmation does not match.',
            'password_confirmation.required' => 'Password confirmation is required.',
        ];
    
        // Validation rules
        $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:20',
                'regex:/^[\w\sáàãâäéèêëíìîïóòôöúùûüç\.\-_]+$/i',
                'unique:user,name,' . $id . ',user_id',
            ],
            'email' => 'required|email|max:250|unique:user,email,' . $id . ',user_id',
            'first_name' => 'nullable|string|max:20',
            'last_name' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:150',
            'password' => 'nullable|string|min:6|confirmed', // Password validation (optional)
        ], $messages);
    
        // Find the user by ID
        $user = User::findOrFail($id);
    
        // Prepare data to update
        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'description' => $request->description,
        ];
    
        // If password is provided, hash and update it
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }
    
        // Update user details
        $user->update($updateData);
    
        return redirect()->route('user_administration')->with('success', 'User updated successfully!');
    }
    
    


    public function updateProfilePicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpg,png,jpeg,gif|max:2048',
        ]);

        $user = auth()->user();

        if ($request->hasFile('profile_picture')) {
            // Delete old profile picture if it exists
            if (!empty($user->profile_picture) && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            

            // Store the new file and get the path
            $path = $request->file('profile_picture')->store('profile_pictures', 'public');

            // Save the new path to the user's profile
            $user->profile_picture = $path;
            $user->save();

            return redirect()->route('userProfile', ['id' => auth()->user()->user_id])->with('success', 'Profile picture updated!');
        }

        return redirect()->route('userProfile')->with('error', 'No file uploaded.');
    }
}
