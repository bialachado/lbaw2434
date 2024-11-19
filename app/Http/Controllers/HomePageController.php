<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomePageController extends Controller
{

    public function showHomePage(){
        $data = array (
            'title' => "HomePage",
            'description' => "this is the main page, welcome"
        );
        return view('pages.homePage') -> with($data);
    }

}
