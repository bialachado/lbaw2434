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
        
        $allTags = Tag::all();

        $latestQuestions = Question::with('tags') 
                                    ->orderBy('created_date', 'desc')
                                    ->take(8)
                                    ->get();

        return view('pages.homePage', compact('title', 'latestQuestions', 'allTags'));
    }
}
