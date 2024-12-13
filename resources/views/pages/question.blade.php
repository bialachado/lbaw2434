@extends('layouts.app')

@section('content')

<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    
    <!-- Load jQuery (if you need it for other parts) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Then load your custom script -->
    <script src="{{ asset('js/confirm.js') }}"></script>
    
    <link rel="stylesheet" href="{{ asset('css/confirm.css') }}">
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

    <hr>

    <div class="answers">
        <h2>Answers ({{ $question->answers->count() }})</h2>

        @if ($question->answers->isEmpty())
            <p>No answers yet. Be the first to answer!</p>
        @else
        @foreach ($question->answers as $answer)
    <div>
        @if($answer->isVerified())
        <h3>
            <span class="badge badge-success">Verified <i class="fa-solid fa-check"></i></span>
        </h3>
        @endif

        <p>{{ $answer->content }}</p>

        @if((auth()->check() && (auth()->user()->isVerified())) && !$answer->isVerified())
            <form action="{{ route('answers.verify', $answer->answer_id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-success">
                    <i class="fa-solid fa-check"></i> 
                </button>
            </form>
        @endif

        <small>
            Posted by
            <a href="{{ route('userProfile', parameters: $answer->author->user_id) }}">
                {{ $answer->author->first_name }} {{ $answer->author->last_name }}
            </a>
            on
            {{ $answer->created_date ? \Carbon\Carbon::parse($answer->created_date)->format('M d, Y') : 'Date not available' }}
        </small>

        @auth
        <!-- Botão de Editar Resposta -->
        @if(auth()->id() == $answer->author->user_id && !$answer->isVerified())
            <form action="{{ route('answers.edit', $answer->answer_id) }}" method="GET" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-warning" id="edit-answer">
                    <i class="fa-solid fa-pen-to-square"></i>
                </button>
            </form>
        @endif

        <!-- Botão de Deletar Resposta -->
        @if((auth()->id() == $answer->author->user_id && !$answer->isVerified()) || (auth()->user()->isModerator() || auth()->user()->isAdmin()))
            <form action="{{ route('answers.delete', $answer->answer_id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i>
                </button>
            </form>
        @endif
        @endauth

        <button class="btn btn-info toggle-replies" data-answer-id="{{ $answer->answer_id }}">
            <span class="toggle-icon"><i class="fa fa-chevron-down"></i></span> 
            <span class="reply-count">{{ $answer->getReplyCount() }} replies</span>
        </button>
        

        <!-- Tem se esar aqui  se nao o htl que tem n da load corretamente -->
        <script>
    $(document).ready(function () {
        $('.toggle-replies').on('click', function () {
            const answerId = $(this).data('answer-id'); 
            const answerElement = $(this).closest('div');
            const icon = $(this).find('.toggle-icon i'); 
            const replyCount = $(this).find('.reply-count'); 

            // Check if replies are already loaded
            if (!answerElement.hasClass('loaded')) {
                
                fetch(`/answers/${answerId}/replies`)
                    .then(response => response.json()) // Parse JSON response
                    .then(replies => {
                        if (replies.length > 0) {
                            replies.forEach(reply => {
                                console.log(reply); // Debugging to inspect the reply object

                                answerElement.append(`
                                <div class="reply" style="margin-bottom: 10px;">
                                    <p>${reply.content || 'No content available'}</p>
                                    <small>
                                        Posted by 
                                        ${reply.author ? `
                                            <a href="/userProfile/${reply.author.user_id}">
                                                ${reply.author.first_name || 'Unknown'} ${reply.author.last_name || ''}
                                            </a>` : 'Unknown Author'}
                                        on ${reply.created_date ? new Date(reply.created_date.replace(' ', 'T')).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : 'Date not available'}
                                    </small>
                                </div>
                                `);
                            });
                        } else {
                            answerElement.append('<p>No replies yet.</p>');
                        }

                        // Add reply form at the end of loaded replies
                        const replyFormHtml = ` 
                            @auth
                            <form class="reply-form" data-answer-id="{{ $answer->answer_id }}" method="POST" action="{{ route('answers.reply', $answer->answer_id) }}">
                                @csrf
                                <textarea name="content" rows="4" placeholder="Write your reply..." required></textarea>
                                <button type="submit">Submit Reply</button>
                            </form>
                            <p class="success-message" style="color: green; display: none;">Your reply has been posted!</p>
                        @else
                            <p>Please <a href="{{ route('login') }}">login</a> to add a reply.</p>
                        @endauth
                        `;
                        answerElement.append(replyFormHtml);

                        // Mark the answer as having loaded replies
                        answerElement.addClass('loaded');

                        // Update the toggle icon and text
                        icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
                        replyCount.text(`${replies.length} replies`);

                        // Make replies container visible
                        answerElement.find('.reply').show();
                    })
                    .catch(error => {
                        console.error('Error fetching replies:', error);
                        alert('Failed to load replies. Please try again.');
                    });
            } else {
                // Toggle visibility of replies and the form if they are already loaded
                answerElement.find('.reply').toggle();
                answerElement.find('.reply-form').toggle();

                // Toggle the icon direction
                if (icon.hasClass('fa-chevron-down')) {
                    icon.removeClass('fa-chevron-down').addClass('fa-chevron-up');
                } else {
                    icon.removeClass('fa-chevron-up').addClass('fa-chevron-down');
                }
            }
        });
    });
</script>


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
