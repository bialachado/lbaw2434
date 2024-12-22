@extends('layouts.app')

@section('content')
    <h2>Minhas Notificações</h2>

    @if($notifications->isEmpty())
        <p>Sem notificações.</p>
    @else
        <ul class="list-group">
            @foreach($notifications as $notification)
                <li class="list-group-item">
                    <strong>{{ $notification->dynamicMessage }}</strong> <br>
                    <small>{{ $notification->created_at->diffForHumans() }}</small>
                </li>
            @endforeach
        </ul>
    @endif
@endsection
