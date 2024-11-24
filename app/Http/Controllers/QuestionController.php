<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\User;
use App\Models\Tag;

class QuestionController extends Controller

{
    public function create()
    {
        $tags = Tag::all();

        // Retorna a view para criar perguntas
        return view('questions.create', compact('tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:150',
            'content'=> 'required|max:1500',
            'tags' => 'required|array|min:1|max:5', // Deve ter entre 1 e 5 tags
            'tags.*' => 'exists:tag,tag_id', // Certifica-se de que todas as tags existem
        ]);

        $user = auth()->user();

        $question = Question::create([
            'title' => $request->title,
            'content' => $request->content,
            'author_id' => $user->user_id,
        ]);

        $question->tags()->sync($request->tags);

        return redirect()->route('home')
                        ->with('success', 'Question created successfully');
    }


    public function deleteQuestion(Request $request, $question_id)
    {
        $user = auth()->user();

        $question = Question::find($question_id);

        if (!$question) 
        {
            return response()->json(['message' => 'Question not found'], 404);
        }

        if($question->author_id !== $user->user_id && (!($user->isModerator() || $user->isAdmin())))
        {
            return response()->json([
                'message' => 'You are not authorized to delete this question'
            ], 403);
        }

        $question->tags()->detach();
        $question->votes()->detach();
        $question->answers()->detach();

        $question->delete();

        return redirect()->route('home')->with('success', 'Question deleted successfully');
    }


    public function show($id)
{
    // Recupera a questão com suas respostas, autor e tags
    $question = Question::with(['answers', 'author', 'tags'])->findOrFail($id);

    // Retorna a view com a questão, respostas e tags
    return view('pages.question', compact('question'));
}

    public function storeAnswer(Request $request, $id)
    {
        $request->validate([
            'content' => 'required|max:1500',
        ]);

        $question = Question::findOrFail($id);

        $question->answers()->create([
            'content' => $request->content,
            'created_date' => now(),
            'author_id' => auth()->id(),
        ]);

        return redirect()->route('question.show', ['id' => $id])
                        ->with('success', 'Your answer has been posted!');
    }
    
   
    public function searchFT(Request $request)
    {
        $term = $request->input('search');
        $questions = Question::search($term)->get();

        return view('search_results', ['questions' => $questions]);
    }


    public function edit($id)
{
    $question = Question::with('tags')->findOrFail($id);
    $tags = Tag::all();

    if (auth()->id() !== $question->author_id && !auth()->user()->isModerator() && !auth()->user()->isAdmin()) {
        abort(403, 'Unauthorized action.');
    }

    return view('questions.edit', compact('question', 'tags'));
}

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|max:150',
            'content' => 'required|max:1500',
            'tags' => 'required|array|min:1|max:5',
            'tags.*' => 'exists:tag,tag_id',
        ]);

        $question = Question::findOrFail($id);

        if (auth()->id() !== $question->author_id && !auth()->user()->isModerator() && !auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $question->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        $question->tags()->sync($request->tags);

        return redirect()->route('questions.show', $question->question_id)->with('success', 'Question updated successfully!');
    }


    //to filter tags in homepage (exact match search)
    public function filterByTags(Request $request)
{
    $tags = $request->get('tags', []);  // Get the selected tags from the request
    $title = "Filter Results";  // Default title when filters are applied

    // If no filters are applied, set a different title
    if (empty($tags)) {
        $title = "Home Page";  // Or any other title you prefer when no filter is applied
    }

    // Get all tags to pass to the view
    $allTags = Tag::all();

    if (!empty($tags)) {
        // Filter questions by selected tags
        $latestQuestions = Question::with('tags')
            ->whereHas('tags', function ($query) use ($tags) {
                // Specify the table to avoid ambiguity
                $query->whereIn('askleic.tag.tag_id', $tags);  // Use fully qualified column
            })
            ->orderBy('created_date', 'desc')
            ->get();
    } else {
        // If no tags are selected, just show the latest questions
        $latestQuestions = Question::with('tags')
            ->orderBy('created_date', 'desc')
            ->get();
    }

    // Return the filtered view with all necessary variables
    return view('pages.homePage', compact('title', 'latestQuestions', 'allTags'));
}


}
