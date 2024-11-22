@extends('layouts.app')

@section('content')

<!-- css so para facilitar visão -->
<style>
    .home-page {
        padding: 20px;
        font-family: Arial, sans-serif;
    }

    .home-page h1 {
        text-align: center;
        color: #2c3e50;
        font-size: 2.5em;
        margin-bottom: 10px;
    }

    .home-page h2 {
        text-align: center;
        color: #34495e;
        font-size: 1.5em;
        margin-bottom: 30px;
    }

    .questions {
        max-width: 800px;
        margin: 0 auto;
    }

    .questions ul {
        list-style-type: none;
        padding: 0;
    }

    .questions li {
        background: #ecf0f1;
        margin: 15px 0;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .questions li:hover {
        transform: scale(1.02);
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    }

    .questions li a {
        text-decoration: none;
        color: #2980b9;
    }

    .questions li a h3 {
        margin: 0 0 10px;
        font-size: 1.3em;
    }

    .questions p {
        margin: 0 0 10px;
        color: #7f8c8d;
    }

    .questions small {
        color: #95a5a6;
        font-size: 0.9em;
    }

    .profile-link-container {
        text-align: center;
        margin: 20px 0;
    }

    .profile-link {
        text-decoration: none;
        color: #fff;
        background-color: #3498db;
        padding: 10px 20px;
        border-radius: 5px;
        font-size: 1em;
        transition: background-color 0.2s ease;
    }

    .profile-link:hover {
        background-color: #2980b9;
    }
</style>

<!-- fim css -->

<div class="home-page">
    <h1>{{ $title }}</h1>
    <h2>{{ $description }}</h2>

    <!-- Botão para ir para o perfil -->
    @auth
        <div class="profile-link-container">
            <a href="{{ route('userProfile', ['id' => auth()->id()]) }}" class="profile-link">Go to My Profile</a>
        </div>
    @endauth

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
</div>

@endsection
