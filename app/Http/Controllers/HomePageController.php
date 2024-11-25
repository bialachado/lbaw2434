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
                                    ->take(10)
                                    ->get();

        return view('pages.homePage', compact('title', 'latestQuestions', 'allTags'));
    }

    //depois adaptar, atualmente é so placeholder 
    public function showMyFeed()
    {
        $title = "My Feed";
        // Para agora, como é um placeholder, não precisa buscar dados
        return view('pages.myFeed', compact('title'));
    }

    public function showUserAdministrationPage()
    {
        $title = "User Administration";
        return view('pages.admin.userAdministration')-> with('title', $title);
    }

    public function showAbout(){
        $title = "About Us";
        return view('pages.static.about') -> with('title', $title);
    }

    public function showContacts(){
        $data = array(
            'title' => "Contact Us",
            'contacts' => ['eu', 'tu', 'ela', 'outra ela']   
        );
        return view('pages.static.contacts') -> with($data);
    }

    public function showSuggestions(){
        $title = "Sugestions";
        return view('pages.static.suggestions') -> with('title',$title);
    }

    public function showMainFeatures(){
        $title = "Main Features";
        return view('pages.static.mainFeatures') -> with('title',$title);
    }
}
