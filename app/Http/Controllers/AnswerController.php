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
}
