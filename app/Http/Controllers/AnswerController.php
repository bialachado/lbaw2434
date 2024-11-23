<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\User;
use App\Models\UserPostsAnswer;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
    public function createAnswer(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'content' => 'required|max:1500', // You can customize this validation as needed
        ]);

        $answer = Answer::create([
            'content' => $request->content,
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
            'message' => 'Answer created and user linked successfully',
            'answer' => $answer
        ]);
    }

    public function deleteAnswer(Request $request, $answer_id)
    {
        $user = auth()->user();

        $answer = Answer::find($answer_id);

        if (!$answer) 
        {
            return response()->json(['message' => 'Answer not found'], 404);
        }

        if (!($answer->users()->where('user_id', $user->user_id)->exists() && $answer->isVerified()) && !($user->isModerator() || $user->isAdmin())) 
        {
            return response()->json(['message' => 'You are not authorized to delete this answer'], 403);
        }

        
        $answerToQuestion = AnswerToQuestion::where('answer_id', $answer_id)->first();

        if (!$answerToQuestion) 
        {
            return response()->json(['message' => 'Associated question not found'], 404);
        }

        
        $answerToQuestion->delete();

        $answer->votes()->detach();

        $answer->delete();

        return redirect()->route('question.show', ['question_id' => $answerToQuestion->question_id])
            ->with('success', 'Answer deleted successfully');
    }

}
