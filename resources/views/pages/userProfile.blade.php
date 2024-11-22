@extends('layouts.app')

@section('content')

<!-- CSS do perfil -->
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">

<div class="user-profile-container">
    <h1 class="profile-title">{{ $title }}</h1>

    <!-- My Info Section -->
    <div class="container-box">
        <h2>My Info</h2>
        @if($user)
            <p><strong>Nome:</strong> {{ $user->first_name ?? 'N/A' }} {{ $user->last_name ?? 'N/A' }}</p>
            <p><strong>Username:</strong> {{ $user->name ?? 'N/A' }}</p>
            <p><strong>Email:</strong> {{ $user->email ?? 'N/A' }}</p>
            <p><strong>Descrição:</strong> {{ $user->description ?? 'Sem descrição disponível.' }}</p>

            <div class="btn-container">
                <a href="{{ route('user.edit', ['id' => $user->user_id]) }}" class="btn btn-primary">Editar Perfil</a>
                <a href="{{ route('password.change', ['id' => $user->user_id]) }}" class="btn btn-secondary">Alterar Senha</a>
            </div>
        @else
            <p>User data not found.</p>
        @endif
    </div>

    <!-- My Questions Section -->
   
</div>

@endsection
