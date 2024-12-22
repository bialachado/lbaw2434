@extends('layouts.app')

@section('content')
    <h2>Notificações</h2>

    @if($notifications->isEmpty())
        <p>Não tens notificações no momento.</p>
    @else
        <ul class="list-group">
            @foreach($notifications as $notification)
                <li class="list-group-item d-flex justify-content-between align-items-center @if(!$notification->is_read) font-weight-bold @endif">
                    <div>
                        <strong>{{ $notification->message }}</strong><br>
                        @if($notification->question_id)
                            <a href="{{ route('question.show', $notification->question_id) }}">Ver questão</a>
                        @endif

                        <br>
                        <small>{{ $notification->created_at->diffForHumans() }}</small>
                    </div>

                    <!-- Botão para marcar como lida -->
                    <button 
                        class="notification-mark-read btn btn-sm btn-primary" 
                        data-id="{{ $notification->id }}">
                        Marcar como lida
                    </button>
                </li>
            @endforeach
        </ul>
    @endif

    <!-- Botão para marcar todas como lidas -->
    <button id="mark-all-read" class="btn btn-secondary mt-3">Marcar todas como lidas</button>

    <script>
        // Lógica para marcar uma notificação como lida
        document.querySelectorAll('.notification-mark-read').forEach(button => {
            button.addEventListener('click', () => {
                const notificationId = button.getAttribute('data-id');
                fetch(`/notifications/read/${notificationId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                }).then(response => {
                    if (response.ok) {
                        button.closest('li').classList.remove('font-weight-bold');
                    }
                });
            });
        });

        // Lógica para marcar todas como lidas
        document.getElementById('mark-all-read').addEventListener('click', () => {
            fetch('/notifications/read-all', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            }).then(response => {
                if (response.ok) {
                    document.querySelectorAll('.font-weight-bold').forEach(item => {
                        item.classList.remove('font-weight-bold');
                    });
                }
            });
        });
    </script>
@endsection
