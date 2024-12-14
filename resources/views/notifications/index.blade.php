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
                    <!-- Formulário para enviar POST ao marcar como lida -->
                    <form id="notification-form-{{ $notification->notification_id }}"
                          action="{{ route('notifications.read', ['id' => $notification->notification_id]) }}"
                          method="POST">
                        @csrf
                        <!-- Botão com JavaScript para redirecionar -->
                        <button type="button"
                                onclick="markAsReadAndRedirect('notification-form-{{ $notification->notification_id }}', '{{ route('question.show', ['id' => $notification->question_id]) }}')"
                                style="background: none; border: none; color: inherit; text-align: left; cursor: pointer; padding: 0;">
                            <strong>
                                {{ $notification->responder->name ?? 'Unknown User' }}
                                respondeu à sua pergunta "{{ $notification->question->title ?? 'question' }}"
                            </strong>
                            <small>{{ $notification->created_at->diffForHumans() }}</small>
                        </button>
                    </form>
                </li>
            @endforeach
        </ul>
    @endif

    <!-- Botão para marcar todas como lidas -->
    <form method="POST" action="{{ route('notifications.readAll') }}" class="mt-3">
        @csrf
        <button type="submit" class="btn btn-primary">Marcar todas como lidas</button>
    </form>
</div>

<!-- Script JavaScript -->
<script>
    function markAsReadAndRedirect(formId, redirectUrl) {
        const form = document.getElementById(formId);

        // Cria um form data e envia via Fetch API
        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': formData.get('_token')
            }
        }).then(response => {
            if (response.ok) {
                // Redireciona para a pergunta após marcar como lida
                window.location.href = redirectUrl;
            }
        }).catch(error => console.error('Error:', error));
    }
</script>
@endsection
