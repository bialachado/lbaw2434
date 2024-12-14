@extends('layouts.app')

@section('content')

<!-- CSS  -->
<link href="{{ url('css/homePage.css') }}" rel="stylesheet">

<!-- HTML -->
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
            <a href="{{ route('admin.tags.manage') }}" class="btn btn-bordeaux">Manage Tags</a>
            @endif
            @if (auth()->user()->isAdmin() || auth()->user()->isModerator())
                <a href="{{ route('admin.badges.manage') }}" class="btn btn-bordeaux">Manage Badges</a>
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