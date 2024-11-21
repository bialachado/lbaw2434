@extends('layouts.app')

@section('content')

<div class="question-container">
    <h1>{{ $question->title }}</h1>
    <p>{{ $question->content }}</p>
    <small>
        Asked by {{ $question->author->first_name }} {{ $question->author->last_name }} 
        on {{ $question->created_date }}
    </small>

    <hr>

    <div class="answers">
        <h2>Answers ({{ $question->answers->count() }})</h2>
        
        @if ($question->answers->isEmpty())
            <p>No answers yet. Be the first to answer!</p>
        @else
            @foreach ($question->answers as $answer)
                <div class="answer">
                    <p>{{ $answer->content }}</p>
                    <small>Posted on {{ $answer->created_date }}</small>
                </div>
                <hr>
            @endforeach
        @endif
    </div>

    <div class="add-answer">
        @auth
        <form method="POST" action="{{ url('/questions/' . $question->question_id . '/answers') }}">
            @csrf
            <textarea name="content" rows="4" placeholder="Write your answer..." required></textarea>
            <button type="submit">Submit Answer</button>
        </form>
        @else
        <p>Please <a href="{{ route('login') }}">login</a> to add an answer.</p>
        @endauth
    </div>
</div>

@endsection
