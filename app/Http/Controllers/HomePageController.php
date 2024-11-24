<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Tag;

class HomePageController extends Controller
{
    public function showHomePage()
    {
        $title = "Home Page";

        // Fetch all tags for the filter dropdown
        $allTags = Tag::all();

        // Fetch the 8 most recent questions, loading related tags
        $latestQuestions = Question::with('tags') // Load related tags
                                    ->orderBy('created_date', 'desc')
                                    ->take(8)
                                    ->get();

        // Pass data to the view
        return view('pages.homePage', compact('title', 'latestQuestions', 'allTags'));
    }
}
