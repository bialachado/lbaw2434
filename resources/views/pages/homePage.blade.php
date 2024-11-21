@extends('layouts.app')

@section('content')

<h1>{{ $title }}</h1>
<h2>{{ $description }}</h2>

<div class="questions">
    @if ($latestQuestions->isEmpty())
        <p>No questions available at the moment.</p>
    @else
        <ul>
            @foreach ($latestQuestions as $question)
                <li>
                    <a href="{{ url('/questions/' . $question->question_id) }}">
                        <h3>{{ $question->title }}</h3>
                    </a>
                    <p>{{ Str::limit($question->content, 100) }}</p>
                    <small>Posted on: {{ $question->created_date }}</small>
                </li>
            @endforeach
        </ul>
    @endif
</div>

@endsection
