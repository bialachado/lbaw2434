@extends('layouts.app')

@section('content')

    <h1>{{$title}}</h1>
    @if(count($contacts) > 0)
        <ul>
            @foreach($contacts as $contact)
                <li>{{$contact}}</li>
            @endforeach
        </ul>
    @endif

@endsection