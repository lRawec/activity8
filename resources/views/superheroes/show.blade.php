@extends('layout')
@section('content')
    <h2>Superhero Details</h2>
    
    @if($superhero->photo_url)
        <img src="{{ $superhero->photo_url }}" width="150">
        <br><br>
    @endif
    
    <strong>Superhero Name:</strong> {{ $superhero->superhero_name }}
    <br><br>
    
    <strong>Real Name:</strong> {{ $superhero->real_name }}
    <br><br>
    
    <strong>Additional Info:</strong><br>
    {{ $superhero->additional_info }}
    <br><br><br>

    <a href="{{ route('superheroes.index') }}">Back</a>
@endsection