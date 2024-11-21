<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;


class HomePageController extends Controller
{

    public function showHomePage(){
        $title = "Home Page";
        $description = "Welcome to our platform! Here are the latest questions.";

        // 8 questões mais recentes
        $latestQuestions = Question::orderBy('created_date', 'desc')
                                   ->take(8)
                                   ->get();

        return view('pages.homePage', compact('title', 'description', 'latestQuestions'));
    }

}
