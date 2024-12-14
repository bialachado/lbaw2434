@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Notificações</h2>

    @if($notifications->isEmpty())
        <p>Sem notificações.</p>
    @else
        <ul class="list-group">
            @foreach($notifications as $notification)
                <li class="list-group-item">
                    <a href="{{ route('notifications.read', ['id' => $notification->notification_id]) }}">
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

    <form method="POST" action="{{ route('notifications.readAll') }}" class="mt-3">
        @csrf
        <button type="submit" class="btn btn-primary">Marcar todas como lidas</button>
    </form>
</div>
@endsection
