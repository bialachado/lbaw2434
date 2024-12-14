@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Notificações</h2>

    @if($notifications->isEmpty())
        <p>Sem notificações.</p>
    @else
        <ul class="list-group">
            @foreach($notifications as $notification)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <a href="#" 
                       class="notification-link" 
                       data-id="{{ $notification->notification_id }}" 
                       data-url="{{ route('question.show', ['id' => $notification->question_id]) }}"
                       style="text-decoration: none; color: inherit;">
                        <strong>
                            {{ $notification->responder->name ?? 'Unknown User' }}
                            respondeu à sua pergunta "{{ $notification->question->title ?? 'question' }}"
                        </strong>
                        <small>{{ $notification->created_at->diffForHumans() }}</small>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    <!-- Botão para marcar todas como lidas -->
    <button id="mark-all-read" class="btn btn-primary mt-3">Marcar todas como lidas</button>
</div>
@endsection
