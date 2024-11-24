<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\AnswerToQuestion;
use App\Models\UserPostsAnswer;
use App\Models\Question;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
    // Create an answer (JSON Response)
    public function createAnswer(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'content' => 'required|max:1500',
            'question_id' => 'required|exists:askleic.question,question_id', // Ensure the question exists
        ]);

        $answer = Answer::create([
            'content' => $request->content,
            'created_date' => now(),
        ]);

        UserPostsAnswer::create([
            'user_id' => $user->user_id,
            'answer_id' => $answer->answer_id,
        ]);

        AnswerToQuestion::create([
            'answer_id' => $answer->answer_id,
            'question_id' => $request->question_id,
        ]);

        return response()->json([
            'message' => 'Answer created and linked successfully!',
            'answer' => $answer,
        ]);
    }

    // Store an answer (Redirect Response)
    public function storeAnswer(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|max:1500',
        ]);

        $question = Question::findOrFail($id);

        $answer = $question->answers()->create([
            'content' => $request->content,
            'created_date' => now(),
            'author_id' => auth()->id(),
        ]);

        return redirect()->route('questions.show', ['id' => $id])
                         ->with('success', 'Your answer has been posted!');
    }

    // Delete an answer
    public function deleteAnswer(Request $request, $answer_id)
    {
        $user = auth()->user();

        $answer = Answer::find($answer_id);

        if (!$answer) {
            return response()->json(['message' => 'Answer not found'], 404);
        }

        if (!($answer->users()->where('user_id', $user->user_id)->exists() && $answer->isVerified()) 
            && !($user->isModerator() || $user->isAdmin())) {
            return response()->json(['message' => 'You are not authorized to delete this answer'], 403);
        }

        $answerToQuestion = AnswerToQuestion::where('answer_id', $answer_id)->first();

        if (!$answerToQuestion) {
            return response()->json(['message' => 'Associated question not found'], 404);
        }

        $answerToQuestion->delete();
        $answer->votes()->detach();
        $answer->delete();

        return redirect()->route('questions.show', ['id' => $answerToQuestion->question_id])
                         ->with('success', 'Answer deleted successfully');
    }

    public function edit($id)
    {
        $answer = Answer::findOrFail($id);

        // Verifica se o usuário tem permissão para editar
        if (auth()->id() !== $answer->author_id && !auth()->user()->isModerator() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        return view('answers.edit', compact('answer'));
    }

    // Atualiza a resposta no banco de dados
    public function update(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|max:1500',
        ]);

        $answer = Answer::findOrFail($id);

        // Verifica se o usuário tem permissão para editar
        if (auth()->id() !== $answer->author_id && !auth()->user()->isModerator() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $answer->update([
            'content' => $request->content,
            'edited_date' => now(),
        ]);

        return redirect()->route('answer.show', $answer->answer_id)
                         ->with('success', 'Your answer has been updated!');
    }

    public function show($answer_id)
    {
        $answer = Answer::with(['author'])->findOrFail($answer_id);
        return view('answers.show', compact('answer'));
    }
}
