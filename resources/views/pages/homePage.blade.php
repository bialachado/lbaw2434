@extends('layouts.app')

@section('content')

<!-- CSS for easy view -->
<style>
/* General Page Style */
body {
    margin: 0;
    padding: 0;
    background-color: #f8f8f8;
    color: #333;
    line-height: 1.6;
}

/* Main Content Styles */
.home-page {
    padding: 30px;
    color: #333;
}

.home-page h1 {
    text-align: center;
    color: #8C0000;
    font-size: 2.5em;
    margin-bottom: 10px;
    font-weight: 700;
}

.questions {
    max-width: 700px;
    margin: 0 auto;
}

.questions ul {
    list-style-type: none;
    padding: 0;
}

.questions li {
    background: #ffffff;
    margin: 20px 0;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.05);
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.questions li:hover {
    transform: translateY(-5px);
    box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.1);
}

.questions li a {
    text-decoration: none;
    color: #8C0000;
    font-weight: 500;
}

.questions li a h3 {
    margin: 0;
    font-size: 1.4em;
}

.questions p {
    margin: 10px 0;
    color: #777;
    font-size: 1em;
}

.questions small {
    color: #aaa;
    font-size: 0.85em;
}

/* Tags Style */
.tags {
    margin-bottom: 10px;
    font-size: 0.9em;
    color: #555;
}

.tags span {
    background-color: #f0f0f0;
    color: #333;
    padding: 5px 10px;
    border-radius: 15px;
    margin-right: 5px;
    display: inline-block;
}

/* Filter Dropdown Style */
.filter {
    margin-bottom: 20px;
    text-align: center;
}

.filter select {
    padding: 8px;
    font-size: 1em;
    border-radius: 5px;
    border: 1px solid #ccc;
    width: 200px;
}
</style>

<!-- End of CSS -->

<div class="home-page">
    <h1>{{ $title }}</h1>

    <!-- Filter by Tags Checkbox -->
    <div class="filter">
        <form method="GET" action="{{ route('questions.filterByTags') }}" id="tags-filter-form">
            <label for="tags">Filter by Tags (Select Multiple)</label>
            <div id="tags-container">
                @foreach ($allTags as $tag)
                    <div class="form-check">
                        <input 
                            type="checkbox" 
                            class="form-check-input tag-checkbox" 
                            id="tag_{{ $tag->tag_id }}" 
                            name="tags[]" 
                            value="{{ $tag->tag_id }}"
                            {{ in_array($tag->tag_id, request('tags', [])) ? 'checked' : '' }}>
                        <label class="form-check-label" for="tag_{{ $tag->tag_id }}">
                            {{ $tag->acronym }} - {{ $tag->full_name }}
                        </label>
                    </div>
                @endforeach
            </div>
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>
    </div>

    <!-- Button to trigger the modal -->
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter">
        Launch demo modal
    </button>

    <!-- Modal HTML -->
    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalCenterTitle">Modal title</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Modal body content -->
                    ...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary">Save changes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Button to go to create question -->
    @auth
        <div class="create-question-link-container">
            <a href="{{ route('questions.create') }}" class="create-question-link">Create a New Question</a>
        </div>
    @endauth

    <div class="questions">
        @if ($latestQuestions->isEmpty())
            <p>No questions available at the moment.</p>
        @else
            <ul>
                @foreach ($latestQuestions as $question)
                    <li>
                        <!-- Display tags -->
                        <div class="tags">
                            Tags:
                            @foreach ($question->tags as $tag)
                                <span>{{ $tag->acronym }} ({{ $tag->full_name }})</span>
                            @endforeach
                        </div>
                        <!-- Display question -->
                        <a href="{{ url('/questions/' . $question->question_id) }}">
                            <h3>{{ $question->title }}</h3>
                        </a>
                        <p>{{ Str::limit($question->content, 100) }}</p>
                        <small>Posted on: {{ $question->created_date }}</small>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>

@endsection
