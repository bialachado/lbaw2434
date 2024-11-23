<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\User;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $search = $request->input('search');
        
        $filter = $request->input('filter', 'all');

        // Handle the search for questions and answers
        $questions = collect();
        if ($filter === 'all' || $filter === 'questions') {
            $questions = Question::search($search)->get();
        }

        // Handle the search for users
        $users = collect();
        if ($filter === 'all' || $filter === 'users') {
            $users = User::search($search)->get();
        }

        return view('search.results', compact('questions', 'users', 'search', 'filter'));
    }
}
