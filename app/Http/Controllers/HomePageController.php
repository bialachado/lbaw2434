<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Tag;
use App\Models\User;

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

// In your QuestionController.php
public function loadMoreQuestions(Request $request)
{
    $offset = $request->input('offset', 0); // Get the offset value from the request
    $limit = 10; // Number of questions to load

    $moreQuestions = Question::with('tags', 'author') // Make sure to load 'author' along with 'tags'
    ->orderBy('created_date', 'desc')
    ->skip($offset)
    ->take($limit)
    ->get();

    return response()->json($moreQuestions);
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

    public function showUserAdministrationPage()
    {
        $title = "Users";
        return view('pages.admin.userAdministration')->with('title', $title);
    }

    public function showAbout()
    {
        $title = "About Us";
        return view('pages.static.about')->with('title', $title);
    }

    public function showContacts()
    {
        $data = array(
            'title' => "Contact Us",
            'contacts' => ['eu', 'tu', 'ela', 'outra ela']
        );
        return view('pages.static.contacts')->with($data);
    }

    public function showSuggestions()
    {
        $title = "Sugestions";
        return view('pages.static.suggestions')->with('title', $title);
    }

    public function showMainFeatures()
    {
        $title = "Main Features";
        return view('pages.static.mainFeatures')->with('title', $title);
    }

    public function showUserHasBeenBlockedPage()
    {
        $title = "This account has been blocked. If you believe this decision to have been improperly made, please contact our support team for assistance.";
        return view('pages.blockedUserPage')->with('title', $title);
    }

}
