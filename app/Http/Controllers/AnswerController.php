<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\AnswerToQuestion;
use App\Models\UserPostsAnswer;
use App\Models\Question;
use Illuminate\Http\Request;
use App\Models\AnswerToQuestion;
use App\Controllers\QuestionController;

class AnswerController extends Controller
{
    // Create an answer (JSON Response)
    public function createAnswer(Request $request)
    {
        $user = auth()->user();

        // Validate content
        $request->validate([
            'content' => 'required|max:1500',
            'question_id' => 'required|exists:askleic.question,question_id', // Ensure the question exists
        ]);

        // Create the answer
        $answer = Answer::create([
            'content' => $request->content,
            'created_date' => now(),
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
        public function deleteAnswer(Request $request, $answer_id)
    {
        $user = auth()->user();

        // Find the answer using the given answer_id
        $answer = Answer::find($answer_id);

        // If the answer is not found, return a 404 error
        if (!$answer) {
            return response()->json(['message' => 'Answer not found'], 404);
        }

        // Check if the current user is either the author of the answer
        // or a moderator/admin
        if (($answer->author->user_id !== $user->user_id) && !($user->isModerator() || $user->isAdmin())) {
            return response()->json(['message' => 'You are not authorized to delete this answer'], 403);
        }

        // Query for the associated AnswerToQuestion pivot record
        $answerToQuestion = AnswerToQuestion::where('answer_id', $answer->answer_id)->first();

        // If the associated AnswerToQuestion is not found, return a 404 error
        if (!$answerToQuestion) {
            return response()->json(['message' => 'Associated question not found'], 404);
        }

        // Now you can safely access the question_id from the pivot
        $question_id = $answerToQuestion->question_id;

        // Delete the associated AnswerToQuestion record
        $answerToQuestion->delete();

        // Detach any votes related to the answer
        $answer->votes()->detach();

        $answer->users()->detach();

        // Delete the answer itself
        

        // Redirect back to the associated question's page
        return redirect()->route('question.show', ['id' => $question_id])  // Use 'id' instead of 'question_id'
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
