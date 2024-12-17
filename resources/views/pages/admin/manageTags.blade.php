@extends('layouts.app')

@section('content')

<head>
<link rel="stylesheet" href="{{ asset('css/manage-tags.css') }}">
</head>

@if(auth()->user() && (auth()->user()->isAdmin() || auth()->user()->isModerator()))
    <div class="container">
        <h2>Manage Tags</h2>

        <a href="{{ route('admin.tags.create') }}" class="btn btn-bordeaux mb-3">Create New Tag</a>

        @if ($tags->isEmpty())
            <p>No tags available.</p>
        @else
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Acronym</th>
                        <th>Full Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tags as $tag)
                        <tr id="tag">
                            <td>{{ $tag->tag_id }}</td>
                            <td>{{ $tag->acronym }}</td>
                            <td>{{ $tag->full_name }}</td>
                            <td>
                                <a href="{{ route('admin.tags.edit', $tag->tag_id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.tags.destroy', $tag->tag_id) }}"
                                    style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@else
    <script>
        window.location.href = "{{ route('home') }}"; // redirect to a route
    </script>
@endif
@endsection