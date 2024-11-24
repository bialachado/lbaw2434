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

    <div class="container">
        <h1>Edit Answer</h1>

        <!-- Exibe o formulário para editar a resposta -->
        <form action="{{ route('answer.update', $answer->answer_id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="content">Answer Content:</label>
                <textarea class="form-control" id="content" name="content" rows="5">{{ old('content', $answer->content) }}</textarea>
                @error('content')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Update Answer</button>
        </form>
    </div>
@endsection