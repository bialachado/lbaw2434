@extends('layouts.app')

@section('content')

<style>
    .user-profile-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        background: #f9f9f9;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        font-family: Arial, sans-serif;
    }

    .profile-title {
        text-align: center;
        color: #2c3e50;
        font-size: 2.5em;
        margin-bottom: 20px;
    }

    .profile-details {
        margin-bottom: 20px;
    }

    .profile-details p {
        font-size: 1.1em;
        color: #34495e;
        margin: 10px 0;
    }

    .profile-details strong {
        color: #2c3e50;
    }

    .user-actions {
        text-align: center;
    }

    .user-actions a {
        display: inline-block;
        margin: 5px;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 5px;
        font-size: 1em;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }

    .btn-primary {
        background-color: #3498db;
        color: #fff;
    }

    .btn-primary:hover {
        background-color: #2980b9;
    }

    .user-questions {
        margin-top: 30px;
    }

    .user-questions h2 {
        color: #2c3e50;
        font-size: 1.8em;
        margin-bottom: 20px;
    }

    .user-questions ul {
        list-style-type: none;
        padding: 0;
    }

    .user-questions li {
        background: #ecf0f1;
        margin: 15px 0;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .user-questions li:hover {
        transform: scale(1.02);
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    }

    .user-questions li a {
        text-decoration: none;
        color: #2980b9;
    }

    .user-questions li a h3 {
        margin: 0 0 10px;
        font-size: 1.3em;
    }

    .user-questions p {
        margin: 0;
        color: #7f8c8d;
    }

    .user-questions small {
        color: #95a5a6;
        font-size: 0.9em;
    }
</style>

<div class="user-profile-container">
    <h1 class="profile-title">{{ $title }}</h1>

    @if($user)
        <div class="profile-details">
            <p><strong>Nome:</strong> {{ $user->first_name ?? 'N/A' }} {{ $user->last_name ?? 'N/A' }}</p>
            <p><strong>Username:</strong> {{ $user->name ?? 'N/A' }}</p>
            <p><strong>Email:</strong> {{ $user->email ?? 'N/A' }}</p>
            <p><strong>Descrição:</strong> {{ $user->description ?? 'Sem descrição disponível.' }}</p>
        </div>

        <!-- My Questions Section -->
        <div class="user-questions">
            <h2>My Questions</h2>
            @if($user->questions->isEmpty())
                <p>You haven't posted any questions yet.</p>
            @else
                <ul>
                    @foreach($user->questions as $question)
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
    @else
        <p>User data not found.</p>
    @endif

    <div class="user-actions">
        <a href="{{ route('user.edit', ['id' => $user->user_id]) }}" class="btn btn-primary">Editar Perfil</a>
    </div>
</div>

@endsection
