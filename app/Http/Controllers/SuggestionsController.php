<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SuggestionsController extends Controller
{
    public function showSuggestions(){
        $title = "Sugestions";
        return view('pages.static.suggestions') -> with('title',$title);
    }
}
