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

        if (empty($search)) {
            return redirect()->back()->with('error', 'Search term cannot be empty.');
        }

        //  search for questions and answers
        $questions = collect();
        if ($filter === 'all' || $filter === 'questions') {
            $questions = Question::search($search)->get();
        }

        // search for users
        $users = collect();
        if ($filter === 'all' || $filter === 'users') {
            $users = User::search($search)->get();
        }

        // Filtro para perguntas com verified answers
        if ($filter === 'verified_answers') {
            $questions = Question::whereHas('answers', function ($query) use ($search) {
                $query->where('verified', true) // Respostas verificadas
                      ->whereRaw('LOWER(content) LIKE ?', ['%' . strtolower($search) . '%']); 
            })
            ->orWhere(function ($query) use ($search) {
                $query->whereRaw('LOWER(title) LIKE ?', ['%' . strtolower($search) . '%']) 
                      ->orWhereRaw('LOWER(content) LIKE ?', ['%' . strtolower($search) . '%']); 
            })
            ->get();
        }
        


        return view('search.results', compact('questions', 'users', 'search', 'filter'));
    }
}


