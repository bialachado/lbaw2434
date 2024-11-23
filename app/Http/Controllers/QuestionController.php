<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\User;

class QuestionController extends Controller
{
    public function createQuestion(Request $request)
    {
        $request->validate([
            'title' => 'required|max:150',
            'content'=> 'required|max:1500',
        ]);

        $user = auth()->user();

        $question = Question::create([
            'title' => $request->title,
            'content' => $request->content,
            'author_id' => $user->user_id, 
        ]);

        return response()->json([
            'message' => 'Question created successfully',
            'question' => $question
        ]);
    }


    /**
     * mostra uma questão e as respostas
     */
    public function show($id)
    {
        // Recupera a questão com suas respostas e o autor
        $question = Question::with(['answers', 'author'])->findOrFail($id);

        // Retorna a view com a questão e as respostas
        return view('pages.question', compact('question'));
    }

    /**
     * Armazena uma nova resposta para uma questão
     */
    public function storeAnswer(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|max:1500',
        ]);

        $question = Question::findOrFail($id);

        $question->answers()->create([
            'content' => $request->content,
            'created_date' => now(),
            'author_id' => auth()->id(),
        ]);

        return redirect()->route('question.show', ['id' => $id])
                         ->with('success', 'Your answer has been posted!');
    }

    public function searchFT(Request $request)
    {
        $term = $request->input('search');
        $questions = Question::search($term)->get();

        return view('search_results', ['questions' => $questions]);
    }
}
