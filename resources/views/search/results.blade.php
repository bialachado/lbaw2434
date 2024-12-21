@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Search Results for "{{ $search }}"</h1>

    <!-- Filter Buttons -->
    <div class="filter-buttons">
        <a href="{{ route('search') }}?search={{ $search }}&filter=all" class="btn {{ $filter == 'all' ? 'active' : '' }}">All</a>
        <a href="{{ route('search') }}?search={{ $search }}&filter=questions" class="btn {{ $filter == 'questions' ? 'active' : '' }}">Questions</a>
        <a href="{{ route('search') }}?search={{ $search }}&filter=users" class="btn {{ $filter == 'users' ? 'active' : '' }}">Users</a>
        <a href="{{ route('search') }}?search={{ $search }}&filter=verified_answers" class="btn {{ $filter == 'verified_answers' ? 'active' : '' }}">Questions with Verified Answers</a>
    </div>

   
    <!-- Display Questions -->
    @if($filter == 'all' || $filter == 'questions' || $filter == 'verified_answers')
        <h3>
            @if($filter == 'verified_answers')
                Questions with Verified Answers
            @else
                Questions
            @endif
        </h3>
        @if ($questions->isEmpty())
            <p>No questions found.</p>
        @else 
            <ul>
                @foreach ($questions as $question)
                    <li>
                        <a href="{{ route('question.show', $question) }}">{{ $question->title }}</a>
                    </li>
                @endforeach
            </ul>
        @endif
    @endif

    <!-- Display Users -->
    @if($filter == 'all' || $filter == 'users')
        <h3>Users</h3>
        @if ($users->isEmpty())
            <p>No users found.</p>
        @else
            <ul>
                @foreach ($users as $user)
                    <li>
                    <a href="{{ route('userProfile', $user->user_id) }}">{{ $user->name }}</a>
                    </li>
                @endforeach
            </ul>
        @endif
    @endif
</div>
@endsection
