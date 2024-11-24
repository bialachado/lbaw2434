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
        Asked by  
        <a href="{{ route('userProfile', $question->author->user_id) }}">
        {{ $question->author->first_name }} {{ $question->author->last_name }} 
        </a>
        on {{ $question->created_date }}
    </small>

    <!-- Exibir Tags -->
    @if ($question->tags->isNotEmpty())
        <div class="tags">
            <h3>Tags:</h3>
            <ul>
                @foreach ($question->tags as $tag)
                    <li>
                        <span class="tag">
                            {{ $tag->acronym }} - {{ $tag->full_name }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <hr>

    <div class="answers">
        <h2>Answers ({{ $question->answers->count() }})</h2>
        
        @if ($question->answers->isEmpty())
            <p>No answers yet. Be the first to answer!</p>
        @else
            @foreach ($question->answers as $answer)
                <div>
                    {{ Str::limit($answer->content, 100) }}<br>
                    <small>
                        Posted by 
                        <a href="{{ route('userProfile', $answer->author->user_id) }}">
                        {{ $answer->author->first_name }} {{ $answer->author->last_name }} 
                        </a>
                        on 
                        {{ $answer->created_date ? \Carbon\Carbon::parse($answer->created_date)->format('M d, Y') : 'Date not available' }}
                    </small>
                    
                    <!-- Check if the authenticated user is the answer's author and if the answer is verified -->
                    @if(auth()->id() == $answer->author->user_id && !$answer->isVerified())
                        <!-- Display delete button if both conditions are met -->
                        <form action="{{ route('answers.delete', $answer->answer_id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete Answer</button>
                        </form>
                    @endif
                </div>
                <br>
            @endforeach
        @endif
    </div>

    <!-- Add Answer Form -->
    <div class="add-answer">
        @auth
        <form method="POST" action="{{ url('/questions/' . $question->question_id) }}">
            @csrf
            <input type="hidden" name="question_id" value="{{ $question->question_id }}">
            <textarea name="content" rows="4" placeholder="Write your answer..." required></textarea>
            <button type="submit">Submit Answer</button>
        </form>

        <p id="success-message" style="color: green; display: none;">Your answer has been posted!</p>
        @else
        <p>Please <a href="{{ route('login') }}">login</a> to add an answer.</p>
        @endauth
    </div>


    <!-- Edit and Delete Buttons -->
    @auth
    @if ($question->author_id === auth()->user()->user_id || auth()->user()->isModerator() || auth()->user()->isAdmin())
        <a href="{{ route('questions.edit', $question->question_id) }}" class="btn btn-warning">Edit Question</a>
        <form action="{{ route('questions.delete', $question->question_id) }}" method="POST" style="display:inline;" id="deleteForm">
            @csrf
            @method('DELETE')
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
