@extends('layouts.app')
<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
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

        <form action="{{ route('admin.users.create') }}" method="POST">
            @csrf
            <div class="modal-body">
                <!-- Name Input -->
                <div class="form-group">
                    <label for="name">Username</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter username" required>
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
                </div>

                <!-- Email Input -->
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
                    @error('email')
                        <span class="error">{{ $message }}</span>
                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                        <script>
                            Swal.fire({
                                icon: 'error',
                                title: 'Invalid Email',
                                text: "{{ $message }}",
                            });
                        </script>
                    @enderror
                </div>

                <!-- Password Input -->
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Enter password" required>
                </div>

                <!-- Password Confirmation Input -->
                <div class="form-group">
                    <label for="password_confirmation">Confirm Password</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm password" required>
                </div>

                <!-- Role Selection -->
                <div class="form-group">
                    <label for="role">Role</label>
                    <select class="form-control" id="role" name="role" required>
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                        <option value="moderator">Moderator</option>
                    </select>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Create User</button>
            </div>
        </form>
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
                        <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> <!-- Font Awesome trash icon -->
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
        window.location.href = "{{ route('home') }}";  // redirect to a route
    </script>
    @endif
    
    @endsection