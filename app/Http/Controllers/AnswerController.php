<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\User;
use App\Models\UserPostsAnswer;
use Illuminate\Http\Request;
use App\Models\AnswerToQuestion;
use App\Controllers\QuestionController;

class AnswerController extends Controller
{
    public function createAnswer(Request $request)
{
    $user = auth()->user();

    // Validate content
    $request->validate([
        'content' => 'required|max:1500',
    ]);

    // Create the answer
    $answer = Answer::create([
        'content' => $request->content,
    ]);

    // Link the user to the answer
    UserPostsAnswer::create([
        'user_id' => $user->user_id,
        'answer_id' => $answer->answer_id,
    ]);

    // Link the answer to the question
    AnswerToQuestion::create([
        'answer_id' => $answer->answer_id,
        'question_id' => $request->question_id, // Using the question_id from the form
    ]);

    // Redirect back to the question page using the question_id
    return redirect()->route('question.show', ['id' => $request->question_id])
    ->with('success', 'Your answer has been submitted!');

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

    public function getQuestionIdForAnswer($answerId)
    {
        $answer = Answer::find($answerId);  // Find the answer by ID

        if ($answer && $answer->question) {
            return $answer->question->question_id;  // Return the associated question_id
        }

        return null;  // Return null if no question is associated
    }

    
}
