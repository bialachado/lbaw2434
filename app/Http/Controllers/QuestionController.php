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
}
