@extends('layouts.app')

@section('content')

<!-- CSS para melhorar o design -->
<style>
/* General Page Style */
body {
    margin: 0;
    padding: 0;
    background-color: #f8f8f8;
    color: #333;
    line-height: 1.6;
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

/* Center Content */
.home-page {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 50px 20px;
}

h1 {
    color: #8C0000;
    font-size: 2.5em;
    font-weight: bold;
    margin-bottom: 20px;
}

p {
    color: #666;
    font-size: 1.2em;
}
</style>

<div class="home-page">
    <div class="nav-tabs">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home Page</a>
        <a href="{{ route('myFeed') }}" class="{{ request()->routeIs('myFeed') ? 'active' : '' }}">My Feed</a>
    </div>

    <h1>My Feed</h1>
    <p>This is your personalized feed.</p>
</div>

@endsection
