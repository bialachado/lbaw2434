@extends('layouts.app')
@section('content')


<!-- CSS  -->
<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
@section('content')

<style>
.btn.btn-warning {
    background-color: #8C0000; /* Cor vermelha (#8C0000) */
    color: white; /* Texto branco */
    border: 1px solid #8C0000; /* Borda vermelha */
    padding: 10px 20px; /* Espaçamento interno */
    border-radius: 5px; /* Bordas arredondadas */
    text-decoration: none; /* Remove underline */
    display: inline-block;
    font-weight: bold;
}

/* Botão Edit Answer: cor cinza escuro após hover */
.btn.btn-warning:hover {
    background-color: #555555; /* Cor de fundo cinza escuro */
    border-color: #555555; /* Borda cinza escuro */
}

/* Tags: cor de fundo cinza */
.tag {
    background-color: #f5f5f5; /* Cor de fundo cinza claro */
    color: #555555; /* Cor do texto cinza escuro */
    border-radius: 5px; /* Bordas arredondadas */
    padding: 5px 10px; /* Espaçamento interno */
    margin: 3px;
    font-size: 0.9em; /* Tamanho de fonte ajustado */
}

.tag:hover {
    background-color: #e0e0e0; /* Escurece um pouco no hover */
}

.answers div {
    background-color: #ffffff; /* Matches the question background */
    border: 1px solid #e0e0e0; /* Light border for structure */
    border-radius: 10px; /* Rounded corners like the question */
    padding: 20px; /* Adequate padding for readability */
    margin-bottom: 15px; /* Space between answers */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
}

/* Styling for small text, like the "Posted by" section */
.answers div small {
    color: #888; /* Light gray for secondary info */
    font-size: 0.9em; /* Slightly smaller text size */
}

/* Highlight answer on hover */
.answers div:hover {
    background-color: #f9f9f9; /* Slightly darker background on hover */
}

/* Add some spacing for the buttons */
.answers div .btn {
    margin-top: 10px; /* Space between the text and buttons */
    margin-right: 10px; /* Space between buttons */
}

/* Style for the answer textarea */
.add-answer textarea {
    width: 100%; /* Full width */
    border: 1px solid #ccc; /* Border similar to question box */
    border-radius: 5px; /* Rounded corners */
    padding: 10px; /* Internal padding for comfort */
    font-size: 1em; /* Standard font size */
    margin-bottom: 10px; /* Space before the submit button */
}

/* Submit button for answers */
.add-answer button {
    background-color: #8C0000; /* Matches the edit button style */
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

.add-answer button:hover {
    background-color: #555555; /* Consistent hover effect */
}

#edit-answer {
    background-color: #b0b0b0; /* Darker grey */
    border-color: #b0b0b0;      /* Light grey border */
    color: white;               /* Dark text for contrast */
}

#edit-answer:hover {
    background-color: #b0b0b0; /* Slightly darker grey for hover */
    border-color: #a0a0a0;     /* Slightly darker border on hover */
}

</style>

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
    
    <hr>

    <div class="answers">
        <h2>Answers ({{ $question->answers->count() }})</h2>
        
        @if ($question->answers->isEmpty())
            <p>No answers yet. Be the first to answer!</p>
        @else
            @foreach ($question->answers as $answer)
                <div>
                <p>{{$answer->content }}</p>

                <small>
                    Posted by 
                    <a href="{{ route('userProfile', $answer->author->user_id) }}">
                        {{ $answer->author->first_name }} {{ $answer->author->last_name }}
                    </a>
                    on 
                    {{ $answer->created_date ? \Carbon\Carbon::parse($answer->created_date)->format('M d, Y') : 'Date not available' }}
                </small>
                
                @auth
                    <!-- Botão de Editar Resposta -->
                    @if(auth()->id() == $answer->author->user_id)
                        <form action="{{ route('answers.edit', $answer->answer_id) }}" method="GET" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-warning" id="edit-answer">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                        </form>
                    @endif

                    
                    <!-- Botão de Deletar Resposta -->
                    @if((auth()->id() == $answer->author->user_id && !$answer->isVerified()) || (auth()->user()->isModerator() || auth()->user()->isAdmin()) )
                        <form action="{{ route('answers.delete', $answer->answer_id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> <!-- Font Awesome trash icon -->
                            </button>
                        </form>
                    @endif
                @endauth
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


    

@endsection
