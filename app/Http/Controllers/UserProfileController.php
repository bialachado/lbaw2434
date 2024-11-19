<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function showUserProfile(){

        $title = "my profile";
        //return view('pages.userProfile', compact('title')); --outra forma de fazer o ret
        return view('pages.userProfile') -> with('title', $title);
    }
}