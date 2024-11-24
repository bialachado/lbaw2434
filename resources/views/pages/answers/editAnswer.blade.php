@extends('layouts.app')

@section('content')

<style>
    .edit-answer-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        background: #f9f9f9;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        font-family: Arial, sans-serif;
    }

    .edit-answer-title {
        text-align: center;
        color: #2c3e50;
        font-size: 2.5em;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .form-group textarea {
        width: 100%;
        padding: 10px;
        font-size: 1em;
        border: 1px solid #ccc;
        border-radius: 5px;
        resize: none;
    }

    .form-group .error {
        color: red;
        font-size: 0.9em;
        margin-top: 5px;
    }

    .form-actions {
        text-align: center;
    }

    .form-actions button {
        background-color: #3498db;
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        font-size: 1em;
        font-weight: bold;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .form-actions button:hover {
        background-color: #2980b9;
    }
</style>

<div class="edit-answer-container">
    <h1 class="edit-answer-title">Edit Your Answer</h1>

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

    <form method="POST" action="{{ route('answers.update', $answer->answer_id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="content">Answer Content</label>
            <textarea id="content" name="content" rows="4" required>{{ old('content', $answer->content) }}</textarea>
            @error('content')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit">Save Changes</button>
        </div>
    </form>
</div>

@endsection
