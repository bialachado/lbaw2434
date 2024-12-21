@extends('layouts.app')

<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
@section('content')


<style>
    #userAdministrationDiv {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin: 10px 10%;
    }
</style>

@if (auth()->user() && auth()->user()->isAdmin())
    <!-- New user Modal button -->
    <div id="userAdministrationDiv">
        <h1>{{$title}}</h1>
        <!-- Button trigger modal -->
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addUserModalCenter">
            New
        </button>
    </div>

    <!-- New user Modal -->
    <div class="modal fade" id="addUserModalCenter" tabindex="-1" role="dialog" aria-labelledby="addUserModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalCenterTitle">Create new user</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form action="{{ route('users.create') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <!-- Name Input -->
                        <div class="form-group">
                            <label for="name">Username</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter username"
                                required>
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
                            <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com"
                                required>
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
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="Enter password" required>
                        </div>

                        <!-- Password Confirmation Input -->
                        <div class="form-group">
                            <label for="password_confirmation">Confirm Password</label>
                            <input type="password" class="form-control" id="password_confirmation"
                                name="password_confirmation" placeholder="Confirm password" required>
                        </div>

                        <!-- Role Selection -->
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select class="form-control" id="role" name="role" required>
                                <option value="admin">Admin</option>
                                <option value="moderator">Moderator</option>
                                <option value="user">User</option>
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
        @if ($sortedUsers->isEmpty())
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
                    @foreach ($sortedUsers as $user)
                        <tr>
                            <td>
                                <a href="{{ route('userProfile', $user->user_id) }}">
                                    {{ $user->name }}
                                </a>
                                @if ($user->isVerified())
                                    <i class="fas fa-check-circle" style="color: 8C0000;"></i>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td> @if($user->role == "Deleted")
                                {{ "N/A"}}
                            @else
                                <!-- Role Link to Trigger Modal -->
                                <a href="#" class="role-link" data-toggle="modal" data-target="#editRoleModal{{ $user->user_id }}">
                                    {{ $user->role }}
                                </a>
                            @endif
                                <!-- Edit Role Modal -->
                                <div class="modal fade" id="editRoleModal{{ $user->user_id }}" tabindex="-1" role="dialog"
                                    aria-labelledby="editRoleModalCenterTitle" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="editRoleModalCenterTitle">Edit user role</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>

                                            <!-- Form for changing role -->
                                            <form action="{{ route('user.changeRole', ['id' => $user->user_id]) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">

                                                    <!-- Role Selection -->
                                                    <div class="form-group">
                                                        <label for="role">Role</label>
                                                        <select class="form-control" id="role" name="role" required>
                                                            <option value="admin" {{ $user->role == 'Admin' ? 'selected' : '' }}
                                                                @if($user->isBlocked()) disabled @endif>Admin
                                                            </option>
                                                            <option value="moderator" {{ $user->role == 'Moderator' ? 'selected' : '' }}>Moderator</option>
                                                            <option value="user" {{ $user->role == 'User' ? 'selected' : '' }}>User
                                                            </option>
                                                        </select>
                                                    </div>

                                                    <!-- Verification -->
                                                    <div class="form-group mt-4">
                                                        <label for="verification">Verification Status</label>
                                                        <select class="form-control" id="verification" name="verification" required>
                                                            <option value="verified" {{ $user->isVerified() ? 'selected' : '' }}>
                                                                Verified</option>
                                                            <option value="unverified" {{ !$user->isVerified() ? 'selected' : '' }}>
                                                                Unverified</option>
                                                        </select>
                                                    </div>

                                                    <!-- Submit Button -->
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary">Change role</button>
                                                    </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            </td>
                            <td>
                                @if($user->role == "Deleted")

                                    {{ "Nothing to be Done"}}
                                @else
                                        <!-- Edit Profile Button to Trigger Modal -->
                                        <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#editProfileModal{{ $user->user_id }}">
                                            Edit Profile
                                        </button>

                                        <!-- BLOCK /UNBLOCK Modal BUTTONS-->
                                        @if($user->role != "Admin")
                                            @if($user->role == "Blocked User" || $user->role == "Blocked Moderator")
                                                <button type="button" class="btn btn-danger" data-toggle="modal"
                                                    data-target="#unblockUserModal{{ $user->user_id }}">
                                                    Unblock
                                                </button>
                                            @else

                                                <!-- Block Button to Trigger Modal -->
                                                <button type="button" class="btn btn-danger" data-toggle="modal"
                                                    data-target="#blockUserModal{{ $user->user_id }}">
                                                    Block
                                                </button>
                                            @endif
                                        @endif

                                        <!-- DELETE ACCOUNT Button trigger modal -->
                                        <button type="button" class="btn btn-primary" data-toggle="modal"
                                            data-target="#deleteAccountModal{{ $user->user_id }}">
                                            <i class="fas fa-trash"></i>
                                        </button>

                                        <!-- DELETE ACCOUNT Modal -->
                                        <div class="modal fade" id="deleteAccountModal{{ $user->user_id }}" tabindex="-1" role="dialog"
                                            aria-labelledby="deleteAccountModalLabel{{ $user->user_id }}" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="deleteAccountModalLabel{{ $user->user_id }}">
                                                            Delete Account
                                                        </h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        Are you sure you want to delete <strong>{{ $user->name }}</strong>'s account?
                                                        Once deleted, it cannot be recovered!
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                        <form action="{{ route('users.destroy', $user->user_id) }}" method="POST"
                                                            style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">
                                                                <i class="fas fa-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- BLOCK MODAL Structure -->
                                        <div class="modal fade" id="blockUserModal{{ $user->user_id }}" tabindex="-1" role="dialog"
                                            aria-labelledby="blockUserModalTitle{{ $user->user_id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">

                                                    <!-- Modal Header -->
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="blockUserModalTitle{{ $user->user_id }}">Block User</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>

                                                    <!-- Modal Body -->
                                                    <div class="modal-body">
                                                        Are you sure you want to block <strong>{{ $user->name }}</strong>?
                                                        This action can be reversed later.
                                                    </div>

                                                    <!-- Modal Footer -->
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                                                        <!-- Form to Block User -->
                                                        <form method="POST" action="{{ route('user.block', ['id' => $user->user_id]) }}">
                                                            @csrf
                                                            @method('PUT')
                                                            <button type="submit" class="btn btn-danger">Block User</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- UNBLOCK MODAL Structure -->
                                        <div class="modal fade" id="unblockUserModal{{ $user->user_id }}" tabindex="-1" role="dialog"
                                            aria-labelledby="unblockUserModalTitle{{ $user->user_id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">

                                                    <!-- Modal Header -->
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="unblockUserModalTitle{{ $user->user_id }}">Unblock User
                                                        </h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>

                                                    <!-- Modal Body -->
                                                    <div class="modal-body">
                                                        Are you sure you want to unblock <strong>{{ $user->name }}</strong>?
                                                    </div>

                                                    <!-- Modal Footer -->
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                                                        <!-- Form to Unblock User -->
                                                        <form method="POST" action="{{ route('user.unblock', ['id' => $user->user_id]) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">Unblock User</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- EDIT Modal Structure (Unique for each user) -->
                                        <div class="modal fade" id="editProfileModal{{ $user->user_id }}" tabindex="-1" role="dialog"
                                            aria-labelledby="editProfileModalTitle{{ $user->user_id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered" role="document">
                                                <div class="modal-content">

                                                    <!-- Modal Header -->
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="edi tProfileModalTitle{{ $user->user_id }}">Edit Profile
                                                        </h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>

                                                    <!-- Modal Body (Form) -->
                                                    <form method="POST" action="{{ route('users.update', ['user' => $user->user_id]) }}">
                                                        @csrf
                                                        @method('PUT')

                                                        <!-- First Name -->
                                                        <div class="form-group">
                                                            <label for="first_name">First Name</label>
                                                            <input type="text"
                                                                class="form-control @error('first_name') is-invalid @enderror"
                                                                id="first_name" name="first_name"
                                                                value="{{ old('first_name', $user->first_name) }}" required>
                                                            @error('first_name')
                                                                <span class="invalid-feedback">{{ $message }}</span>
                                                                <script>
                                                                    Swal.fire({
                                                                        icon: 'error',
                                                                        title: 'Invalid first name',
                                                                        text: "{{ $message }}",
                                                                    });
                                                                </script>
                                                            @enderror
                                                        </div>

                                                        <!-- Last Name -->
                                                        <div class="form-group">
                                                            <label for="last_name">Last Name</label>
                                                            <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                                                id="last_name" name="last_name"
                                                                value="{{ old('last_name', $user->last_name) }}" required>
                                                            @error('last_name')
                                                                <span class="invalid-feedback">{{ $message }}</span>
                                                                <script>
                                                                    Swal.fire({
                                                                        icon: 'error',
                                                                        title: 'Invalid last name',
                                                                        text: "{{ $message }}",
                                                                    });
                                                                </script>
                                                            @enderror
                                                        </div>

                                                        <!-- Username -->
                                                        <div class="form-group">
                                                            <label for="name">Username</label>
                                                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                                                id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                                            @error('name')
                                                                <span class="invalid-feedback">{{ $message }}</span>
                                                                <script>
                                                                    Swal.fire({
                                                                        icon: 'error',
                                                                        title: 'Invalid username',
                                                                        text: "{{ $message }}",
                                                                    });
                                                                </script>
                                                            @enderror
                                                        </div>

                                                        <!-- Email -->
                                                        <div class="form-group">
                                                            <label for="email">Email</label>
                                                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                                id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                                            @error('email')
                                                                <span class="invalid-feedback">{{ $message }}</span>
                                                                <script>
                                                                    Swal.fire({
                                                                        icon: 'error',
                                                                        title: 'Invalid email',
                                                                        text: "{{ $message }}",
                                                                    });
                                                                </script>
                                                            @enderror
                                                        </div>

                                                        <!-- Password -->
                                                        <div class="form-group">
                                                            <label for="password">Password</label>
                                                            <input type="password"
                                                                class="form-control @error('password') is-invalid @enderror" id="password"
                                                                name="password" placeholder="Enter a new password (optional)"
                                                                value="{{ old('password') }}" autocomplete="new-password">
                                                            @error('password')
                                                                <span class="invalid-feedback">{{ $message }}</span>
                                                                <script>
                                                                    Swal.fire({
                                                                        icon: 'error',
                                                                        title: 'Invalid password',
                                                                        text: "{{ $message }}",
                                                                    });
                                                                </script>
                                                            @enderror
                                                        </div>

                                                        <!-- Confirm Password -->
                                                        <div class="form-group">
                                                            <label for="password_confirmation">Confirm Password</label>
                                                            <input type="password"
                                                                class="form-control @error('password_confirmation') is-invalid @enderror"
                                                                id="password_confirmation" name="password_confirmation"
                                                                placeholder="Confirm your password"
                                                                value="{{ old('password_confirmation') }}" autocomplete="new-password">
                                                            @error('password_confirmation')
                                                                <span class="invalid-feedback">{{ $message }}</span>
                                                                <script>
                                                                    Swal.fire({
                                                                        icon: 'error',
                                                                        title: 'Invalid password confirmation',
                                                                        text: "{{ $message }}",
                                                                    });
                                                                </script>
                                                            @enderror
                                                        </div>

                                                        <!-- Description -->
                                                        <div class="form-group">
                                                            <label for="description">Description</label>
                                                            <textarea class="form-control @error('description') is-invalid @enderror"
                                                                id="description" name="description"
                                                                rows="4">{{ old('description', $user->description) }}</textarea>
                                                            @error('description')
                                                                <span class="invalid-feedback">{{ $message }}</span>
                                                                <script>
                                                                    Swal.fire({
                                                                        icon: 'error',
                                                                        title: 'Invalid Description',
                                                                        text: "{{ $message }}",
                                                                    });
                                                                </script>
                                                            @enderror
                                                        </div>

                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Save changes</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                @endif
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