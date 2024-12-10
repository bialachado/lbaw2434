<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\AnswerToQuestion;
use App\Models\UserPostsAnswer;
use App\Models\Question;
use Illuminate\Http\Request;
use App\Controllers\QuestionController;

class AnswerController extends Controller
{

    public function createAnswer(Request $request)
    {
        $this->authorize('create', Answer::class); 
        $user = auth()->user();

        // Validate content
        $request->validate([
            'content' => 'required|max:1500',
            'question_id' => 'required|exists:question,question_id', // Ensure the question exists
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

        return redirect()->route('question.show', ['id' => $id])
                         ->with('success', 'Your answer has been posted!');
    }


    public function createAnswerToAnswer(Request $request)
    {
        $this->authorize('create', Answer::class); 
        $user = auth()->user();

        $request->validate([
            'content' => 'required|max:1500',
            'answer_id' => 'required|exists:askleic.answer,answer_id', // Ensure the answer being replied to exists
        ]);

        $newAnswer = Answer::create([
            'content' => $request->content,
            'created_date' => now(),
        ]);

        UserPostsAnswer::create([
            'user_id' => $user->user_id,
            'answer_id' => $newAnswer->answer_id,
        ]);

        AnswerToAnswer::create([
            'answer_reply' => $newAnswer->answer_id, // New answer's ID
            'answer' => $request->answer_id,        // Existing answer being replied to
        ]);

        return redirect()->route('question.show', ['id' => $request->question_id])
        ->with('success', 'Your reply has been submitted!');
    }

    public function storeAnswerToAnswer(Request $request, $id)
    {
        // Validate the content
        $request->validate([
            'content' => 'required|max:1500',
        ]);

        $parentAnswer = Answer::findOrFail($id);

        $reply = Answer::create([
            'content' => $request->content,
            'created_date' => now(),
            'author_id' => auth()->id(), // Assuming 'author_id' links to the user
        ]);

        AnswerToAnswer::create([
            'answer_reply' => $reply->answer_id, // New answer ID (reply)
            'answer' => $parentAnswer->answer_id, // Parent answer ID
        ]);

        return redirect()->route('question.show', ['id' => $id])
                         ->with('success', 'Your answer has been posted!');
    }











    public function edit($id)
    {
        $answer = Answer::findOrFail($id);

        if ($answer->author && ($answer->author->user_id == auth()->id() || auth()->user()->isModerator() || auth()->user()->isAdmin())) {
            return view('answers.edit', compact('answer'));
        } else {
            abort(403, 'Unauthorized action.');
        }

        return view('answers.edit', compact('answer'));
    }

    public function update(Request $request, $id)
    {
        $answer = Answer::findOrFail($id);

        if ($answer->author && ($answer->author->user_id == auth()->id() || auth()->user()->isModerator() || auth()->user()->isAdmin())) {
        
            $request->validate([
                'content' => 'required|max:1500',
            ]);

            $answer->content = $request->input('content');
            $answer->edited_date = now(); 
            $answer->save();

            $question = $answer->question->question;

            return redirect()->route('question.show', $question->question_id)
                        ->with('success', 'Your answer has been updated!');
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    public function deleteAnswer(Request $request, $answer_id)
    {
        $user = auth()->user();

        // Retrieve the answer model
        $answer = Answer::find($answer_id);

        $question_idd = $answer->answerToQuestion->question_id;

        if (!$answer) {
            return response()->json(['message' => 'Answer not found'], 404);
        }

        // Check if the user has the right to delete the answer
        if (($answer->author->user_id !== $user->user_id) && !($user->isModerator() || $user->isAdmin())) {
            return response()->json(['message' => 'You are not authorized to delete this answer'], 403);
        }

        // Manually delete related records

        // Delete the associated AnswerToQuestion record
        $answerToQuestion = AnswerToQuestion::where('answer_id', $answer->id)->first();
        if ($answerToQuestion) {
            $answerToQuestion->delete();
        }

        // Manually detach votes and users if applicable
        $answer->votes()->detach();  // Remove all associated votes
        $answer->users()->detach();  // Remove all associated users

        // Now delete the answer
        $answer->delete();

        // Redirect to the question page
        return redirect()->route('question.show', ['id' => $question_idd])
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

    public function verify($id)
    {
        $answer = Answer::findOrFail($id);

        // Ensure the user is verified and answer isn't already verified
        if (auth()->user()->isVerified() && !$answer->isVerified()) {
            $answer->verify();
            return redirect()->back()->with('success', 'Answer has been verified.');
        }

        return redirect()->back()->with('error', 'Unable to verify the answer.');
    }

}
