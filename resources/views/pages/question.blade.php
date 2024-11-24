@extends('layouts.app')

@section('content')

<head>
    <link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
    <script src="{{ asset('js/confirm.js') }}"></script>
</head>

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
        <form method="POST" action="{{ url('/questions/' . $question->question_id . '/answers') }}" id="answer-form">
            @csrf
            <textarea name="content" rows="4" placeholder="Write your answer..." required></textarea>
            <button type="submit">Submit Answer</button>
        </form>
        <p id="success-message" style="color: green; display: none;">Your answer has been posted!</p>
        @else
        <p>Please <a href="{{ route('login') }}">login</a> to add an answer.</p>
        @endauth
    </div>

    <!-- Show delete button only if the user is the author, admin, or moderator -->
    @auth
        @if ($question->author_id === auth()->user()->user_id || auth()->user()->isModerator() || auth()->user()->isAdmin())
            <form action="{{ route('questions.delete', $question->question_id) }}" method="POST" style="display:inline;" id="deleteForm">
                @csrf
                @method('DELETE')
                <!-- Trigger the custom confirmation modal -->
                <button type="button" class="btn btn-danger" onclick="openModal()">Delete Question</button>
            </form>
        @endif
    @endauth
</div>

<!-- Custom Modal -->
<div id="deleteModal" class="modal">
    <div class="modal-content">
        <h2>Are you sure?</h2>
        <p>Are you sure you want to delete this question? This action cannot be undone.</p>
        <div class="modal-actions">
            <button onclick="closeModal()" class="btn btn-secondary">Cancel</button>
            <button onclick="confirmDelete()" class="btn btn-danger">Delete</button>
        </div>
    </div>
</div>


@endsection
