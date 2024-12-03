@extends('layouts.app')

@section('content')

<!-- CSS  -->
<style>
    /* General Page Style */
    body {
        margin: 0;
        padding: 0;
        background-color: #f8f8f8;
        color: #333;
        line-height: 1.6;
    }

    /* Layout da página com duas colunas centralizadas */
    .container {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        gap: 20px;
        margin: 20px auto;
        max-width: 1200px;
    }

    /* Tags Column */
    .tags-column {
        flex: 1;
        max-width: 25%;
        background-color: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    }

    .tags-column h3 {
        margin-bottom: 15px;
        font-size: 1.2em;
        font-weight: bold;
    }

    .tags-column ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .tags-column li {
        margin-bottom: 10px;
    }

    .tags-column a {
        text-decoration: none;
        color: #8C0000;
        font-weight: bold;
        padding: 10px 15px;
        display: block;
        background-color: #f0f0f0;
        border-radius: 20px;
        text-align: center;
        transition: all 0.3s ease;
    }

    .tags-column a:hover {
        background-color: #8C0000;
        color: #fff;
    }

    /* Navigation Tabs */
    .nav-tabs {
        display: flex;
        justify-content: center;
        margin-bottom: 20px;
        gap: 10px;
    }

    .nav-tabs a {
        text-decoration: none;
        color: #8C0000;
        padding: 10px 20px;
        border-radius: 20px;
        background-color: #f0f0f0;
        font-weight: bold;
        font-size: 1em;
        transition: background-color 0.3s ease, color 0.3s ease;
        border: 1px solid #8C0000;
    }

    .nav-tabs a.active {
        background-color: #8C0000;
        color: #fff;
    }

    .nav-tabs a:hover {
        background-color: #b30000;
        color: white;
    }

    /* Button Section */
    .buttons-section {
        display: flex;

        align-items: center;
        gap: 10px;
        margin-top: 20px;
    }

    /* Button Styles */
    .btn-bordeaux {
        background-color: #800020;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 20px;
        font-weight: bold;
        cursor: pointer;
        transition: background-color 0.3s ease;
        text-align: center;
        width: 200px;
    }

    .btn-bordeaux:hover {
        background-color: #990033;
    }

    .floating-button {
    position: fixed;
    bottom: 80px; /* Adjust this to be above your footer (footer height + spacing) */
    right: 20px;
    z-index: 1000;
    background-color: #800020; /* Bordeaux color */
    color: #fff;
    padding: 10px 15px;
    border-radius: 50px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    text-align: center;
    transition: background-color 0.3s ease;
    font-size: large;
}

    .floating-button:hover {
        background-color: #a00030; /* Slightly lighter bordeaux on hover */
        color: #fff;
        text-decoration: none;
}

    /* Question List Column */
    .questions-column {
        flex: 3;
        max-width: 70%;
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
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }

    .questions li:hover {
        transform: translateY(-5px);
        box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.15);
    }

    /* Tag Style */
    .tags {
        display: flex;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .tags span {
        background-color: #e9ecef;
        color: #495057;
        padding: 5px 15px;
        border-radius: 20px;
        margin-right: 10px;
        margin-bottom: 5px;
        font-size: 0.85em;
        font-weight: bold;
        text-align: center;
    }

    /* Question Details */
    .questions li a {
        text-decoration: none;
        color: #8C0000;
        font-weight: bold;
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
</style>

<!-- Fim CSS -->

<div class="container">
    <!-- Tags Column -->

    <div class="tags-column">
        <h3>Explore Tags</h3>
        <ul>
            @foreach ($allTags as $tag)
            <li><a href="{{ route('questions.filterByTags', ['tags' => [$tag->tag_id]]) }}">{{ $tag->acronym }}</a></li>
            @endforeach
        </ul>
    </div>

    <!-- Questions Column -->
    <div class="questions-column">
        <!-- Navigation Tabs -->
        <div class="nav-tabs">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home Page</a>
            @auth
            <a href="{{ route('myFeed') }}" class="{{ request()->routeIs('myFeed') ? 'active' : '' }}">My Feed</a>
            @endauth
        </div>

        <!-- Buttons Section -->
        <div class="buttons-section">
            <!-- Button to trigger the modal -->
            <a href="#" class="btn btn-bordeaux" data-toggle="modal" data-target="#exampleModalCenter">Filter By Tag</a>
            <!-- Button to create a new question -->
            @auth
                <a href="{{ route('questions.create') }}"  class="btn btn-bordeaux floating-button">New Question</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('user_administration') }}" class="btn btn-bordeaux">Administer Users</a>
            @endif
            @if (auth()->user()->isAdmin() || auth()->user()->isModerator())
                <a href="{{ route('admin.verificationRequests') }}" class="btn btn-bordeaux">View Verification Requests</a>
            @endif

            @endauth
        </div>

        <!-- Modal HTML -->
        <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalCenterTitle">Filter by Tags (Select Multiple)</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <form method="GET" action="{{ route('questions.filterByTags') }}" id="tags-filter-form">
                        <div class="modal-body">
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
                                        - {{ $tag->acronym }} - {{ $tag->full_name }}
                                    </label>
                                </div>
                                @endforeach
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-bordeaux">Filter</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Questions -->
        <div class="questions">
            @if ($latestQuestions->isEmpty())
            <p>No questions available at the moment.</p>
            @else
            <ul>
                @foreach ($latestQuestions as $question)
                <li>
                    <!-- Display Tags -->
                    <div class="tags">
                        @foreach ($question->tags as $tag)
                        <span>{{ $tag->acronym }} ({{ $tag->full_name }})</span>
                        @endforeach
                    </div>
                    <!-- Display Question -->
                    <a href="{{ url('/questions/' . $question->question_id) }}">
                        <h3>{{ $question->title }}</h3>
                    </a>
                    <p>{{ Str::limit($question->content, 100) }}</p>
                    <small>Posted by
                        {{ $question->author->name }}
                        on
                        {{ $question->created_date ? \Carbon\Carbon::parse($question->created_date)->format('M d, Y') : 'Date not available' }}
                    </small>
                </li>
                @endforeach
            </ul>
            @endif
        </div>
    </div>
</div>

@endsection