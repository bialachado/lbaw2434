<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Styles -->
        <link href="{{ url('css/milligram.min.css') }}" rel="stylesheet">
        <link href="{{ url('css/app.css') }}" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
        
        <!-- Add Bootstrap CSS -->
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet">

        <script type="text/javascript">
            // Fix for Firefox autofocus CSS bug
            // See: http://stackoverflow.com/questions/18943276/html-5-autofocus-messes-up-css-loading/18945951#18945951
        </script>
        <script type="text/javascript" src={{ url('js/app.js') }} defer></script>
    </head>
    <body>
        <main>
            <header>
                <h1>
                    <a href="{{ url('/') }}">
                        <img src="{{ asset('logo.png') }}" alt="ASK LEIC Logo" class="logo">
                    </a>
                </h1>
                
                <form method="GET" action="{{ route('search') }}" class="search-form">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}" 
                        class="search-input" 
                        placeholder="Search questions..." 
                        aria-label="Search questions">
                    <button type="submit" class="search-button" aria-label="Search">
                        <i class="fas fa-search"></i>
                    </button>
                </form>

                <div class="header-right">
                    @if (Auth::check())
                        <!-- Dropdown menu -->
                        <div class="user-dropdown">
                            <span class="user-icon" onclick="toggleDropdown()">
                                <i class="fas fa-user"></i>
                            </span>

                            <div id="dropdownContent" class="dropdown-content">
                                <p><strong>{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</strong></p>
                                <a href="{{ route('userProfile', ['id' => Auth::id()]) }}">O meu perfil</a>
                                <hr>
                                <a href="{{ url('/logout') }}" class="logout-link">Logout</a>
                            </div>
                        </div>            
                    @else
                        <a class="button" href="{{ url('/login') }}">Login</a>
                    @endif
                </div>
            </header>

            <section id="content">
                @yield('content')
            </section>     
        </main>

        <footer id="everywhere_footer">
            <ul class="nav-list">
                <li class="nav-item">
                    <a class="nav-link" href="/about">About Us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/mainFeatures">Main Features</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/suggestions">Suggestions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/contacts">Contact Us</a>
                </li>
            </ul>
        </footer>

        <!-- Add Bootstrap JS and dependencies -->
        <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    </body>
</html>
