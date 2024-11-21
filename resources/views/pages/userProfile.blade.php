@extends('layouts.app')

@section('content')
<div class="user-profile-container">
    <h1 class="profile-title">{{ $title }}</h1>

    <div class="profile-details">
        <p><strong>Nome:</strong> {{ $user->first_name }} {{ $user->last_name }}</p>
        <p><strong>Username:</strong> {{ $user->user_name }}</p>
        <p><strong>Email:</strong> {{ $user->email_address }}</p>
        <p><strong>Descrição:</strong> {{ $user->description ?? 'Sem descrição disponível.' }}</p>
    </div>

    <div class="user-actions">
        <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
        <a href="#" class="btn btn-primary">Editar Perfil</a>
    </div>
</div>
@endsection
