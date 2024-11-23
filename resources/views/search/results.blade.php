@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Search Results for "{{ $search }}"</h1>
    @if ($questions->isEmpty())
        <p>No questions found.</p>
    @else
        <ul>
            @foreach ($questions as $question)
                <li>
                    <a href="{{ route('question.show', $question) }}">{{ $question->title }}</a>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection