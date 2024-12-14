@extends('layouts.app')

@section('content')

<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
    <script src="{{ asset('js/confirm.js') }}"></script>
    <link href="{{ url('css/question.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}"> 
</head>

<div class="question-container">
    <h1>{{ $question->title }}</h1>
    <p>{{ $question->content }}</p>
    <small>
        Asked by
        <a href="{{ route('userProfile', $question->author->user_id) }}">
            {{ $question->author->first_name }} {{ $question->author->last_name }}
        </a>
        {{ $question->created_date ? \Carbon\Carbon::parse($question->created_date)->format('M d, Y') : 'Date not available' }}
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

    
    <!-- Follow/Unfollow Button -->
    @auth
        <div id="follow-question-container-{{ $question->question_id }}">
            @if (auth()->user()->followedQuestions->contains($question->question_id))
                <button class="btn btn-danger follow-btn" data-question-id="{{ $question->question_id }}">
                    Unfollow
                </button>
            @else
                <button class="btn btn-primary follow-btn" data-question-id="{{ $question->question_id }}">
                    Follow
                </button>
            @endif
        </div>
    @endauth

    <!-- Votação -->
    <div class="d-flex align-items-center">
        @auth
            <div class="vote-buttons mr-3">
                <!-- Upvote -->
                <form method="POST" action="{{ route('question.vote', $question->question_id) }}" style="display:inline;">
                    @csrf
                    <input type="hidden" name="vote_type" value="1">
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fas fa-thumbs-up"></i> {{ $question->upvotesCount() }}
                    </button>
                </form>

                <!-- Downvote -->
                <form method="POST" action="{{ route('question.vote', $question->question_id) }}" style="display:inline;">
                    @csrf
                    <input type="hidden" name="vote_type" value="0">
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-thumbs-down"></i> {{ $question->downvotesCount() }}
                    </button>
                </form>
            </div>
        @endauth
    </div>

    <hr>



    <div class="answers">
    <h2>Answers ({{ $question->answers->count() }})</h2>

    @if ($question->answers->isEmpty())
        <p>No answers yet. Be the first to answer!</p>
    @else
        @foreach ($question->answers as $answer)
            <div class="answer-container mb-4 p-3 border rounded">
                @if($answer->isVerified())
                    <span class="badge badge-success">Verified <i class="fa-solid fa-check"></i></span>
                @endif

                <p>{{ $answer->content }}</p>

                <!-- Votação -->
                <div class="d-flex align-items-center">
                    @auth
                        <div class="vote-buttons mr-3">
                            <!-- Upvote -->
                            <form method="POST" action="{{ route('answers.vote', $answer->answer_id) }}" style="display:inline;">
                                @csrf
                                <input type="hidden" name="vote_type" value="1">
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fas fa-thumbs-up"></i> {{ $answer->upvotesCount() }}
                                </button>
                            </form>

                            <!-- Downvote -->
                            <form method="POST" action="{{ route('answers.vote', $answer->answer_id) }}" style="display:inline;">
                                @csrf
                                <input type="hidden" name="vote_type" value="0">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-thumbs-down"></i> {{ $answer->downvotesCount() }}
                                </button>
                            </form>
                        </div>
                    @endauth

                    <!-- Informações do Autor -->
                    <small class="text-muted">
                        Posted by
                        <a href="{{ route('userProfile', $answer->author->user_id) }}">
                            {{ $answer->author->first_name }} {{ $answer->author->last_name }}
                        </a> on
                        {{ \Carbon\Carbon::parse($answer->created_date)->format('M d, Y') }}
                    </small>
                </div>
            </div>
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
            <a href="#" class="btn btn-danger" onclick="event.preventDefault(); openModal()">Delete Question</a>

            <!-- Hidden Form for Deletion -->
            <form action="{{ route('questions.delete', $question->question_id) }}" method="POST" style="display: none;" id="deleteForm">
                @csrf
                @method('DELETE')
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const followButtons = document.querySelectorAll('.follow-btn');

        followButtons.forEach(button => {
            button.addEventListener('click', function () {
                const questionId = this.dataset.questionId;
                const action = this.classList.contains('btn-primary') ? 'follow' : 'unfollow';
                const url = action === 'follow'
                    ? `/questions/${questionId}/follow`
                    : `/questions/${questionId}/unfollow`;

                fetch(url, {
                    method: action === 'follow' ? 'POST' : 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        const container = document.querySelector(`#follow-question-container-${questionId}`);
                        if (data.action === 'follow') {
                            container.innerHTML = `
                                <button class="btn btn-danger follow-btn" data-question-id="${questionId}">
                                    Unfollow
                                </button>
                            `;
                        } else {
                            container.innerHTML = `
                                <button class="btn btn-primary follow-btn" data-question-id="${questionId}">
                                    Follow
                                </button>
                            `;
                        }
                        attachFollowEvent(container.querySelector('.follow-btn'));
                    } else {
                        console.error(data.message || 'Action failed');
                    }
                })
                .catch(error => console.error('Error:', error));
            });
        });
    });
</script>

@endsection
