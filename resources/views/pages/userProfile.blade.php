@extends('layouts.app')

@section('content')

<!-- CSS do perfil -->
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">

<div class="user-profile-container">
    <h1 class="profile-title">{{ $title }}</h1>

    <!-- My Info Section -->
    <div class="container-box">
        <h2>My Info</h2>
        @if($user)
            <p><strong>Nome:</strong> {{ $user->first_name ?? 'N/A' }} {{ $user->last_name ?? 'N/A' }}</p>
            <p><strong>Username:</strong> {{ $user->name ?? 'N/A' }}</p>
            <p><strong>Email:</strong> {{ $user->email ?? 'N/A' }}</p>
            <p><strong>Descrição:</strong> {{ $user->description ?? 'Olá! Ainda não tenho descrição.' }}</p>

            <!-- Show these buttons only if the logged-in user is viewing their own profile -->
            @if(auth()->id() == $user->user_id)
                <div class="btn-container">
                    <a href="{{ route('user.edit', ['id' => $user->user_id]) }}" class="btn btn-primary">Editar Perfil</a>
                    <a href="{{ route('password.change', ['id' => $user->user_id]) }}" class="btn btn-secondary">Alterar Senha</a>
                </div>
            @endif
        @else
            <p>User data not found.</p>
        @endif
    </div>

    <!-- My Questions Section -->
    <div class="container-box">
        <h2>
            @if(auth()->id() == $user->user_id)
                My Questions
            @else
                {{ $user->first_name }} {{ $user->last_name }}'s Questions
            @endif
        </h2>
    
        @forelse ($user->questions->reverse() as $question)
            <div class="question-item">
                <a href="{{ url('/questions/' . $question->question_id) }}" class="question-link">
                    <h3 class="question-title">{{ $question->title }}</h3>
                </a>
                <p class="question-snippet">
                    {{ $question->content ? Str::limit($question->content, 100) : 'No content available.' }}
                </p>
                <small class="question-meta">
                    Posted by 
                    {{ $question->author->name }}
                    on 
                    {{ $question->created_date ? \Carbon\Carbon::parse($question->created_date)->format('M d, Y') : 'Date not available' }}
                </small>
            </div>
            <hr>
        @empty
            <p>You haven't posted any questions yet.</p>
        @endforelse
    </div>

    <div class="container-box">
        <h2>
            @if(auth()->id() == $user->user_id)
                My Answers
            @else
                {{ $user->first_name }} {{ $user->last_name }}'s Answers
            @endif
        </h2>
        @forelse ($user->answers->reverse() as $answer) 
            <div class="answer-item">
                <p class="answer-content">
                    <a href="{{ url('/questions/' . $answer->getQuestionId()) }}" class="answer-link">
                        {{ Str::limit($answer->content, 100) }} 
                    </a>
                </p>
                <small class="answer-meta">
                    Posted by 
                    {{ $answer->author->name }}
                    on 
                    {{ $answer->created_date ? \Carbon\Carbon::parse($answer->created_date)->format('M d, Y') : 'Date not available' }}
                </small>
            </div>
            <hr>
        @empty
            <p>You haven't posted any answers yet.</p>
        @endforelse
    </div>

</div>

@endsection
