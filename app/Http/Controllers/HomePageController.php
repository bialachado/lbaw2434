<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;


class HomePageController extends Controller
{

    public function showHomePage(){
        $title = "Home Page";

        // 8 questões mais recentes
        $latestQuestions = Question::orderBy('created_date', 'desc')
                                   ->take(8)
                                   ->get();

        return view('pages.homePage', compact('title', 'latestQuestions'));
    }

}
