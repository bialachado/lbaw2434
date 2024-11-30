<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vote;
use App\Models\VoteOnQuestion;
use App\Models\Question;
use App\Models\Answer;
use App\Models\VoteOnAnswer;


class VoteController extends Controller
{
    public function createVoteQuestion(Request $request, $questionId)
    {
        $user = auth()->user();

        $request->validate([
            'vote_type' => 'required|boolean',
        ]);

        $question = Question::findOrFail($questionId);

        $vote = Vote::create([
            'vote_type' => $request->vote_type,
            'user_id' => $user->user_id,
        ]);

        VoteOnQuestion::create([
            'vote_id' => $vote->vote_id,
            'question_id' => $question->question_id,
        ]);

        return response()->json([
            'message' => 'Vote successfully created and linked to the question.',
            'vote' => $vote,
        ], 201);
    }

    /*
    public function createVoteQuestion(Request $request, $answerId)
    {
        $user = auth()->user();

        $request->validate([
            'vote_type' => 'required|boolean',
        ]);

        $answer = Answer::findOrFail($answerId);

        $vote = Vote::create([
            'vote_type' => $request->vote_type,
            'user_id' => $user->user_id,
        ]);

        VoteOnAnswer::create([
            'vote_id' => $vote->vote_id,
            'answer_id' => $answer->answer_id,
        ]);

        return response()->json([
            'message' => 'Vote successfully created and linked to the answer.',
            'vote' => $vote,
        ], 201);
    }
        */

        public function addTags(Request $request, $id)
{
    $user = User::findOrFail($id);

    // Atualizar as tags seguidas pelo utilizador
    $user->followedTags()->sync($request->input('tags', [])); // Sincroniza as tags selecionadas

    return redirect()->back()->with('success', 'Tags updated successfully!');
}

}
