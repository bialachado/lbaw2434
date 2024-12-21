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

        if (empty($search)) {
            return redirect()->back()->with('error', 'Search term cannot be empty.');
        }

        //  search for questions and answers
        $questions = collect();
        if ($filter === 'all' || $filter === 'questions') {
            $questions = Question::search($search)->get();
        }

        // search for users
        $users = collect();
        if ($filter === 'all' || $filter === 'users') {
            $users = User::search($search)->get();
        }

        // Filtro para perguntas com verified answers
        if ($filter === 'verified_answers') {

            // Separa as palavras procuradas
            $searchTerms = array_filter(explode(' ', $search));

            // Monta a query
            $questions = Question::query()
                // Filtra perguntas que tenham pelo menos UMA resposta verificada
                ->whereHas('answers', function ($q) {
                    $q->where('verified', true);
                })
                // Agora, para cada termo, buscamos (OR) em título, conteúdo da pergunta, 
                // ou conteúdo de qualquer resposta dessa pergunta
                ->where(function ($query) use ($searchTerms) {
                    foreach ($searchTerms as $term) {
                        $term = strtolower($term); // deixa o termo em minúsculas
                        $query->orWhereRaw('LOWER(title) LIKE ?', ["%{$term}%"])
                            ->orWhereRaw('LOWER(content) LIKE ?', ["%{$term}%"])
                            ->orWhereHas('answers', function ($subQuery) use ($term) {
                                $subQuery->whereRaw('LOWER(content) LIKE ?', ["%{$term}%"]);
                            });
                    }
                })
                ->distinct() // evita duplicados se a pergunta tiver vários matches
                ->get();
        }
        


        return view('search.results', compact('questions', 'users', 'search', 'filter'));
    }
}


