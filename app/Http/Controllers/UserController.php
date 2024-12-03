<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Hash;
use App\Models\AdminUser;
use App\Models\ModeratorUser;
use App\Models\VerifiedUser;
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


    public function applyForVerification(Request $request)
    {
        $request->validate([
            'degree' => 'required|string|max:255',
            'school' => 'required|string|max:255',
            'id_picture' => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $user = auth()->user();

        if (VerifiedUser::where('user_id', $user->user_id)->exists()) {
            return redirect()->back()->withErrors([
                'general' => 'You have already applied for verification.',
            ]);
        }

        $path = $request->file('id_picture')->store('id_pictures', 'public');

        VerifiedUser::create([
            'user_id' => $user->user_id,
            'degree' => $request->degree,
            'school' => $request->school,
            'id_picture' => $path,
            'status' => false,
        ]);

        return redirect()->route('userProfile', ['id' => $user->user_id])
            ->with('success', 'Verification application submitted successfully!');
    }

    public function showVerificationRequests()
    {
        $title = "Verification Requests";

        // Optionally, fetch any data you want to pass to the view
        $verificationRequests = VerifiedUser::where('status', false)->get();

        return view('pages.verification_requests.verification_requests', compact('title', 'verificationRequests'));
    }

    public function verificationRequests()
    {
        $title = "Verification Requests";

        // Fetch verification requests along with associated user data
        $verifications = VerifiedUser::with('user')->where('status', false)->get();

        return view('pages.verification_requests.verification_requests', compact('verifications', 'title'));
    }

    public function approveVerification($userId)
    {
        // Check if the user is an admin or moderator

        // Find the verification record by user_id
        $verification = VerifiedUser::where('user_id', $userId)->first();

        if ($verification) {
            // Log the current status to check if it exists
            \Log::info("User ID {$userId} - Current status: {$verification->status}");

            // Update the status to true (approve the verification)
            $verification->status = true;
            $verification->save();

            // Log the updated status
            \Log::info("User ID {$userId} - Updated status: {$verification->status}");

            // Redirect back to the verification requests page with a success message
            return redirect()->route('admin.verificationRequests')->with('success', 'Verification approved.');
        }

        // If the verification record is not found, redirect with an error
        return redirect()->route('admin.verificationRequests')->withErrors(['general' => 'Verification record not found.']);
    }


}
