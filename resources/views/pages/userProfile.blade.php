@extends('layouts.app')

@section('content')

<!-- CSS do perfil -->
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">

<div class="user-profile-container">
    <h1 class="profile-title">{{ $title }}</h1>

    


    <!-- My Info Section -->
    <div class="container-box">
        <h2>
            @if(auth()->id() == $user->user_id)
            My Info
            @else
            {{ $user->first_name }} {{ $user->last_name }}'s Info
            @endif
        </h2>
        @if($user)
        <div class="profile-container">
            <div class="profile-pic">
                <img class="actual-image" src="{{ asset('storage/' . $user->profile_picture) }}" alt="Profile Picture">
            </div>
            <div id="info-user">
                <p><strong>Nome:</strong> {{ $user->first_name ?? 'N/A' }} {{ $user->last_name ?? 'N/A' }}</p>
                <p><strong>Username:</strong> {{ $user->name ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ $user->email ?? 'N/A' }}</p>
                <p><strong>Descrição:</strong> {{ $user->description ?? 'Olá! Ainda não tenho descrição.' }}</p>
            </div>  
        </div>
        <!-- Show these buttons only if the logged-in user is viewing their own profile -->
        @if(auth()->id() == $user->user_id)

        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#changeImageModal">
            Change Image
        </button>

        <div class="modal fade" id="changeImageModal" tabindex="-1" role="dialog" aria-labelledby="changeImageModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="changeImageModalLabel">Change Profile Picture</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('user.updateProfilePicture') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <label for="profile_picture">Select a new profile picture:</label>
                            <input type="file" name="profile_picture" id="profile_picture" required>
                            <button type="submit" class="btn btn-success mt-3">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Button to Launch Edit Profile Modal -->
        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#editProfileModal">
            Edit Profile
        </button>

        <!-- Modal Structure -->
        <!-- Modal -->
        <div class="modal fade" id="editProfileModal" tabindex="-1" role="dialog" aria-labelledby="editProfileModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">

                    <!-- Modal Header -->
                    <div class="modal-header">
                        <h5 class="modal-title" id="editProfileModalTitle">Edit Profile</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <!-- Modal Body (Form) -->
                    <form method="POST" action="{{ route('user.update', ['id' => $user->user_id]) }}">
                        <div class="modal-body">
                            @csrf
                            @method('PUT')

                            <!-- First Name -->
                            <div class="form-group">
                                <label for="first_name">First Name</label>
                                <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                    id="first_name" name="first_name"
                                    value="{{ old('first_name', $user->first_name) }}" required>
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

                            <!-- Last Name -->
                            <div class="form-group">
                                <label for="last_name">Last Name</label>
                                <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                    id="last_name" name="last_name"
                                    value="{{ old('last_name', $user->last_name) }}" required>
                                    @error('last_name')
                                        <span class="error">{{ $message }}</span>
                                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                        <script>
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Invalid Last Name',
                                                text: "{{ $message }}",
                                            });
                                        </script>
                                    @enderror
                            </div>

                            <!-- Username -->
                            <div class="form-group">
                                <label for="name">Username</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                    id="name" name="name"
                                    value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <span class="error">{{ $message }}</span>
                                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                        <script>
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Invalid Name',
                                                text: "{{ $message }}",
                                            });
                                        </script>
                                    @enderror
                            </div>

                            <!-- Email -->
                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                    id="email" name="email"
                                    value="{{ old('email', $user->email) }}" required>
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

                            <!-- Description -->
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror"
                                    id="description" name="description" rows="4">{{ old('description', $user->description) }}</textarea>
                                    @error('description')
                                        <span class="error">{{ $message }}</span>
                                        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                        <script>
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Invalid Description',
                                                text: "{{ $message }}",
                                            });
                                        </script>
                                    @enderror
                            </div>

                        </div>

                        <!-- Modal Footer -->
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>



    <!-- Button trigger for change password modal -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModalCenter">
    Change password
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalCenterTitle">Alterar Senha</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <form method="POST" action="{{ route('password.update', ['id' => $user->user_id]) }}">
                <div class="modal-body">
                    <!-- Success and Error Messages -->
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                                <script>
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error',
                                        text: "{{ $error }}",
                                    });
                                </script>
                            @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Change Password Form -->
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="current_password">Senha Atual:</label>
                        <input type="password" name="current_password" id="current_password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="new_password">Nova Senha:</label>
                        <input type="password" name="new_password" id="new_password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="new_password_confirmation">Confirme a Nova Senha:</label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-control" required>
                    </div>

                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>

        </div>
    </div>
</div>

    <!-- My Questions Section 
<div class="btn-container">
 
    <a href="{{ route('user.edit', ['id' => $user->user_id]) }}" class="btn btn-primary">Editar Perfil</a>
    <a href="{{ route('password.change', ['id' => $user->user_id]) }}" class="btn btn-secondary">Alterar Senha</a>
</div>
-->

    @endif
    @else
    <p>User data not found.</p>
    @endif
</div>

<!-- My Questions Section -->
<div class="container-box">
    <h2>
        @if(auth()->id() == $user->user_id)
        My Questions
        @else
        {{ $user->first_name }} {{ $user->last_name }}'s Questions
        @endif
    </h2>

    @forelse ($user->questions as $question)
    <div class="question-item">
        <a href="{{ url('/questions/' . $question->question_id) }}" class="question-link">
            <h3 class="question-title">{{ $question->title }}</h3>
        </a>
        <p class="question-snippet">
            {{ $question->content ? Str::limit($question->content, 100) : 'No content available.' }}
        </p>
        <small class="question-meta">
            Posted on {{ $question->created_date }}
        </small>
    </div>
    <hr>
    @empty
    <p>You haven't posted any questions yet.</p>
    @endforelse
</div>

<div class="container-box">
    <h2>
        @if(auth()->id() == $user->user_id)
        My Answers
        @else
        {{ $user->first_name }} {{ $user->last_name }}'s Answers
        @endif
    </h2>
    @forelse ($user->answers->reverse() as $answer)
    <div class="answer-item">
        <p class="answer-content">
            <a href="{{ url('/questions/' . $answer->getQuestionId()) }}" class="answer-link">
                {{ Str::limit($answer->content, 100) }}
            </a>
        </p>
        <small class="answer-meta">
            Posted by
            {{ $answer->author->name }}
            on
            {{ $answer->created_date ? \Carbon\Carbon::parse($answer->created_date)->format('M d, Y') : 'Date not available' }}
        </small>
    </div>
    <hr>
    @empty
    <p>You haven't posted any answers yet.</p>
    @endforelse
</div>

</div>

@endsection