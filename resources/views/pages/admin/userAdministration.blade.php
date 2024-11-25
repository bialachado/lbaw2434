@extends('layouts.app')

@section('content')
             

<style>
   
   #userAdministrationDiv {
    display: flex;
    justify-content: space-between; /* This will space the items to the left and right */
    align-items: center;  /* Vertically align the title and button */
    margin: 10px 10%;
    }

</style>

@if (auth()->user() && auth()->user()->isAdmin())
    

<div id = "userAdministrationDiv">
    <h1>{{$title}}</h1>
    <!-- Button trigger modal -->
    <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter">
        New
    </button>
</div>

<!-- Modal -->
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
                ...
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save changes</button>
            </div>
        </div>
    </div>
</div>

<div class="container">
    @if ($users->isEmpty())
    <p>No users available.</p>
    @else
    <table class="table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                    <th>Role</th> 
                    <th>Operations</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td><a href="{{ route('userProfile', $user->user_id) }}">
                        {{ $user->name }} 
                        </a></td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role }}</td>
                        <td>
                        <form action="{{ route('users.destroy', $user->user_id) }}" method="POST" style="display:inline;">
                            @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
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
        window.location.href = "{{ route('home') }}";  // redirect to a route
    </script>
    @endif
    
    @endsection