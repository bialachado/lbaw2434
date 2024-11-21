<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;


class UserProfileController extends Controller
{
    public function showUserProfile($id){

        // Verifica se o utilizador autenticado está a aceder à sua própria página
        if (auth()->id() != $id) {
            abort(403, 'Access denied');
        }

        $user = User::findOrFail($id);
        $title = "My Profile";

        return view('pages.userProfile')->with([
            'title' => $title,
            'user' => $user,
        ]);
    }
}