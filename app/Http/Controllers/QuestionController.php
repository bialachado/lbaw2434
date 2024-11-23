<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\User;
use App\Models\Tag;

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

    /*
    public function show($id)
    {
        // Recupera a questão com suas respostas e o autor
        $question = Question::with(['answers', 'author'])->findOrFail($id);

        // Retorna a view com a questão e as respostas
        return view('pages.question', compact('question'));
    }
    */
    /**
     * Armazena uma nova resposta para uma questão
     */
    public function storeQuestion(Request $request)
{
    $request->validate([
        'title' => 'required|max:255',
        'content' => 'required|max:1500',
        'tag_id' => 'required|exists:tag,tag_id', // Ensure the selected tag exists
    ]);

    $question = Question::create([
        'title' => $request->title,
        'content' => $request->content,
        'created_date' => now(),
        'author_id' => auth()->id(),
        'tag_id' => $request->tag_id,
    ]);

    return redirect()->route('home', ['id' => $question->question_id])
                     ->with('success', 'Your question has been posted!');
}
}
