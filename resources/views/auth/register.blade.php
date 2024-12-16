@extends('layouts.app')

@section('content')
<link href="{{ url('css/register.css') }}" rel="stylesheet">
<form id="aa" method="POST" action="{{ route('register') }}">

    {{ csrf_field() }}

    <label for="name">Username</label>
    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
    @error('name')
        <span class="error">{{ $message }}</span>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Invalid Username',
                text: "{{ $message }}",
            });
        </script>
    @enderror

    <label for="email">E-Mail Address</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
    @if ($errors->has('email'))
        <span class="error">
            {{ $errors->first('email') }}
        </span>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Invalid Email',
                text: "{{ $errors->first('email') }}",
            });
        </script>
    @endif

    <label for="password">Password</label>
    <input id="password" type="password" name="password" required>
    @if ($errors->has('password'))
        <span class="error">
            {{ $errors->first('password') }}
        </span>
    @endif

    <label for="password-confirm">Confirm Password</label>
    <input id="password-confirm" type="password" name="password_confirmation" required>

    <button type="submit" id="aaa" class="submit-button">
        Register
    </button>

    <button type="submit" id="aaa" class="submit-button" onclick="window.location.href='{{ route('login') }}'">
        Login
    </button>

</form>


@endsection