@extends('layouts.app')

@section('content')

<div class="container">
    <h1 class="mb-4">Criar Nova Pergunta</h1>

    <form action="{{ route('questions.store') }}" method="POST">
        @csrf

        <!-- Tag -->
        <div class="form-group mb-3">
            <label for="tag">Tag</label>
            <select 
                class="form-control @error('tag_id') is-invalid @enderror" 
                id="tag" 
                name="tag_id" 
                required>
                <option value="" disabled selected>Seleciona uma tag...</option>
                @foreach ($tags as $tag)
                    <option value="{{ $tag->tag_id }}" {{ old('tag_id') == $tag->tag_id ? 'selected' : '' }}>
                        {{ $tag->acronym }} - {{ $tag->full_name }}
                    </option>
                @endforeach
            </select>
            @error('tag_id')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>

        <!-- Título -->
        <div class="form-group mb-3">
            <label for="title">Título da Pergunta</label>
            <input 
                type="text" 
                class="form-control @error('title') is-invalid @enderror" 
                id="title" 
                name="title" 
                value="{{ old('title') }}" 
                required 
                placeholder="Digite o título da pergunta">
            @error('title')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>


        <!-- Conteúdo -->
        <div class="form-group mb-3">
            <label for="content">Conteúdo da Pergunta</label>
            <textarea 
                class="form-control rich-text-editor @error('content') is-invalid @enderror" 
                id="content" 
                name="content" 
                rows="10" 
                required>{{ old('content') }}</textarea>
            @error('content')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>

        <!-- Botão de enviar -->
        <button type="submit" class="btn btn-primary">Criar Pergunta</button>
    </form>
</div>
@endsection

@section('scripts')
    <!-- Adicione aqui o script para o editor de texto -->
    <script src="https://cdn.ckeditor.com/4.20.0/standard/ckeditor.js"></script>
    <script>
        // Inicializar o CKEditor no campo de texto
        CKEDITOR.replace('content');
    </script>

@endsection
