@extends('layouts.app')

@section('content')

<!-- CSS  para a página de alteração de senha -->
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">

<div class="change-password-container">
    <h1 class="profile-title">Alterar Senha</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('password.update', ['id' => $user->user_id]) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="current_password">Senha Atual:</label>
            <input type="password" name="current_password" id="current_password" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="new_password">Nova Senha:</label>
            <input type="password" name="new_password" id="new_password" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="new_password_confirmation">Confirme a Nova Senha:</label>
            <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Atualizar Senha</button>
    </form>
</div>

@endsection
