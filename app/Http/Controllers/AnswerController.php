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

        $answer = Answer::create([
            'content' => $request->content,
        ]);

        UserPostsAnswer::create([
            'user_id' => $user->user_id,
            'answer_id' => $answer->answer_id,
        ]);

        return response()->json([
            'message' => 'Answer created and user linked successfully',
            'answer' => $answer
        ]);
    }
}
