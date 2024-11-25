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

    //depois adaptar, quando tivermos tudo das tags
    public function showMyFeed()
    {
        $title = 'My Feed';
        $allTags = Tag::all(); // Recupera todas as tags
        $user = auth()->user(); // Obtém o usuário autenticado

        // Perguntas criadas pelo usuário
        $personalQuestions = $user->questions()->with('tags')->get();

        // Perguntas que o usuário respondeu
        $answeredQuestions = Question::whereHas('answers', function ($query) use ($user) {
            $query->whereHas('users', function ($q) use ($user) {
                $q->where('askleic.user_posts_answer.user_id', $user->user_id); // Prefixe a coluna com o nome da tabela
            });
        })->with('tags')->get();

        // ordenar todas as perguntas por `created_date` desc
        $feedQuestions = $personalQuestions->merge($answeredQuestions)->sortByDesc('created_date');

        return view('pages.myFeed', compact('title', 'allTags', 'feedQuestions'));
    }




}
