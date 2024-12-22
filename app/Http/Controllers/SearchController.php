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

        // Ensure that the search term is not empty
        if (empty($search)) {
            return redirect()->back()->with('error', 'Search term cannot be empty.');
        }

        // Initialize empty collections for questions and users
        $questions = collect();
        $users = collect();

        // Search for questions if 'all' or 'questions' filter is applied
        if ($filter === 'all' || $filter === 'questions') {
            $questions = Question::search($search)->get();
        }

        // Search for users if 'all' or 'users' filter is applied
        if ($filter === 'all' || $filter === 'users') {
            $users = User::search($search)->get();
        }

        // Handle filter for questions with verified answers
        if ($filter === 'verified_answers') {
            // Split search terms into individual terms
            $searchTerms = array_filter(explode(' ', $search));

            // Query questions that have at least one verified answer
            $questions = Question::query()
                ->whereHas('answers', function ($query) {
                    // Filter answers that are verified
                    $query->where('verified', true);
                })
                ->where(function ($query) use ($searchTerms) {
                    foreach ($searchTerms as $term) {
                        $term = strtolower($term); // Normalize to lowercase
                        $query->orWhereRaw('LOWER(title) LIKE ?', ["%{$term}%"])
                              ->orWhereRaw('LOWER(content) LIKE ?', ["%{$term}%"])
                              ->orWhereHas('answers', function ($subQuery) use ($term) {
                                  $subQuery->whereRaw('LOWER(content) LIKE ?', ["%{$term}%"]);
                              });
                    }
                })
                ->distinct() // Avoid duplicates if a question matches multiple terms
                ->get();
        }

        // Return the view with the filtered data
        return view('search.results', compact('questions', 'users', 'search', 'filter'));
    }
}


