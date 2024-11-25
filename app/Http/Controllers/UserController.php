<?php

namespace App\Http\Controllers;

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
}
