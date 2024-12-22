<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vote;
use App\Models\VoteOnQuestion;
use App\Models\Question;
use App\Models\Answer;
use App\Models\VoteOnAnswer;
use App\Models\Notification;


class VoteController extends Controller
{
    /**
     * Criar um voto numa questão.
     */
    public function createVoteQuestion(Request $request, $questionId)
    {
        $user = auth()->user();
        

        // Validação do tipo de voto
        $request->validate([
            'vote_type' => 'required|boolean', // true = upvote, false = downvote
        ]);

        // Encontrar a questão
        $question = Question::findOrFail($questionId);

        // Verificar se já votou nesta questão
        $existingVote = Vote::where('user_id', $user->user_id)
                            ->whereHas('questions', function ($query) use ($questionId) {
                                $query->where('vote_on_question.question_id', $questionId);
                            })->exists();

        if ($existingVote) {
            return response()->json(['message' => 'You have already voted on this question.'], 400);
        }

        // Criar o voto
        $vote = Vote::create([
            'vote_type' => $request->vote_type,
            'user_id' => $user->user_id,
        ]);

        // Associar o voto à questão
        VoteOnQuestion::create([
            'vote_id' => $vote->vote_id,
            'question_id' => $question->question_id,
        ]);

        if ($question->author_id != $user->user_id) { 
            Notification::create([
                'user_id' => $question->author_id,
                'question_id' => $question->question_id,
                'responder_id' => $user->user_id, 
                'created_at' => now(),
                'is_read' => false,
                'message' => "Some one has voted on your question",
            ]);
        }

        return response()->json(['message' => 'Vote successfully created and linked to the question.'], 201);
    }

    /**
     * Criar um voto numa resposta.
     */
    public function createVoteAnswer(Request $request, $answerId)
{
    //$user = auth()->user();
    $user = \App\Models\User::find(1);


    // Validação do tipo de voto
    $request->validate([
        'vote_type' => 'required|boolean', // true = upvote, false = downvote
    ]);

    // Encontrar a resposta
    $answer = Answer::findOrFail($answerId);

    // Verificar se já votou nesta resposta
    $existingVote = Vote::where('user_id', $user->user_id)
                        ->whereHas('answers', function ($query) use ($answerId) {
                            $query->where('vote_on_answer.answer_id', $answerId);
                        })->exists();

    if ($existingVote) {
        return response()->json(['message' => 'You have already voted on this answer.'], 400);
    }

    // Criar o voto
    $vote = Vote::create([
        'vote_type' => $request->vote_type,
        'user_id' => $user->user_id,
    ]);

    // Associar o voto à resposta
    VoteOnAnswer::create([
        'vote_id' => $vote->vote_id,
        'answer_id' => $answer->answer_id,
    ]);

    $author = $answer->author;


    // Se o autor da resposta não for o usuário atual, cria a notificação
    if ($answer->author_id != $user->user_id) {
        Notification::create([
            'user_id' => $author->user_id,  // Autor da resposta
            'answer_id' => $answer->answer_id, // ID da resposta
            'question_id' => $answer->getQuestionId(),  // ID da pergunta
            'responder_id' => $user->user_id,  // Usuário que fez o voto
            'created_at' => now(),
            'is_read' => false,
            'message' => "Someone has voted on your answer",  // Mensagem da notificação
        ]);
    }

    return response()->json(['message' => 'Vote successfully created and linked to the answer.'], 201);
}


    public function voteOnQuestion(Request $request, $questionId)
{
    // Recuperar o usuário autenticado
    $user = auth()->user();

    // Verificar se o usuário está autenticado
    if (!$user) {
        return response()->json(['success' => false, 'message' => 'Usuário não autenticado.'], 401);
    }

    // Validar o tipo de voto (upvote ou downvote)
    $request->validate([
        'vote_type' => ['required', 'boolean'], // 1 para upvote, 0 para downvote
    ]);

    // Encontrar a pergunta
    $question = Question::findOrFail($questionId);

    // Verificar se o usuário já votou nesta questão
    $existingVote = Vote::where('user_id', $user->user_id)
        ->whereHas('questions', function ($query) use ($questionId) {
            $query->where('vote_on_question.question_id', $questionId);
        })->first();
    // Se o usuário já votou, atualizamos o voto
    if ($existingVote) {
        // Atualizar o tipo de voto (upvote ou downvote)
        $existingVote->update(['vote_type' => $request->vote_type]);
    } else {
        // Criar um novo voto para o usuário
        $vote = Vote::create([
            'vote_type' => $request->vote_type,
            'user_id' => $user->user_id,
        ]);

        // Associar o voto à questão
        $vote->questions()->attach($questionId);
    }

    return back()->with('success', 'Seu voto foi registrado!');
}
    


    /**
     * Atualizar um voto existente numa resposta.
     */
    public function voteOnAnswer(Request $request, $answerId)
    {
        $request->validate(['vote_type' => 'required|boolean']);

        $user = auth()->user();
        $answer = Answer::findOrFail($answerId);
        $voteType = $request->input('vote_type');

        // Verificar se o utilizador já votou nesta resposta
        $existingVote = Vote::where('user_id', $user->user_id)
                            ->whereHas('answers', function ($query) use ($answerId) {
                                $query->where('askleic.vote_on_answer.answer_id', $answerId);
                            })->first();

        if ($existingVote) {
            // Atualiza o tipo de voto
            $existingVote->update(['vote_type' => $voteType]);
        } else {
            // Cria um novo voto
            $vote = Vote::create([
                'vote_type' => $voteType,
                'user_id' => $user->user_id,
            ]);

            // Associa o voto à resposta
            VoteOnAnswer::create([
                'vote_id' => $vote->vote_id,
                'answer_id' => $answerId,
            ]);
        }

        // Recalcular os votos
        $upvotes = $answer->upvotesCount();
        $downvotes = $answer->downvotesCount();

        return response()->json([
            'status' => 'success',
            'upvotes' => $upvotes,
            'downvotes' => $downvotes,
        ]);
    }


    /**
     * Atualizar as tags seguidas pelo usuário.
     */
    public function addTags(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Sincronizar as tags selecionadas
        $user->followedTags()->sync($request->input('tags', []));

        return redirect()->back()->with('success', 'Tags updated successfully!');
    }
}
