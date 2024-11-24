@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Answer Details</h1>
        <div class="answer-card">
            <h2>Answer:</h2>
            <p>{{ $answer->content }}</p>

            <p><strong>Author:</strong> 
                @if($answer->author)
                    {{ $answer->author->name }}
                @else
                    Unknown Author
                @endif
            </p>

            <!-- Garantir que a data seja tratada como Carbon antes de usar o format() -->
            <p><strong>Created at:</strong> 
                {{ \Carbon\Carbon::parse($answer->created_date)->format('d M Y, H:i') }}
            </p>

            @if($answer->edited_date)
                <p><strong>Edited at:</strong> 
                    {{ \Carbon\Carbon::parse($answer->edited_date)->format('d M Y, H:i') }}
                </p>
            @endif

            <p><strong>Verified:</strong> {{ $answer->verified ? 'Yes' : 'No' }}</p>

            <!-- Se o usuário for o autor ou um moderador/admin, permite editar -->
            @if(auth()->id() === $answer->author_id || auth()->user()->isModerator() || auth()->user()->isAdmin())
                <a href="{{ route('answer.edit', $answer->answer_id) }}" class="btn btn-primary">Edit Answer</a>
            @endif
        </div>
    </div>
@endsection
