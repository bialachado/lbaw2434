<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $search = $request->input('search');
        
        $questions = Question::search($search)->get();

        return view('search.results', compact('questions', 'search'));
    }
}
