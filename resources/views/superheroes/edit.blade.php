@extends('layout')
@section('content')
    <h2>Edit Superhero</h2>
    
    <form action="{{ route('superheroes.update', $superhero->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <label>Real Name:</label><br>
        <input type="text" name="real_name" value="{{ $superhero->real_name }}" required>
        <br><br>

        <label>Superhero Name:</label><br>
        <input type="text" name="superhero_name" value="{{ $superhero->superhero_name }}" required>
        <br><br>

        <label>Photo URL:</label><br>
        <input type="text" name="photo_url" value="{{ $superhero->photo_url }}">
        <br><br>

        <label>Additional Info:</label><br>
        <textarea name="additional_info" rows="4" cols="30">{{ $superhero->additional_info }}</textarea>
        <br><br>

        <button type="submit">Update</button>
    </form>
    
    <br>
    <a href="{{ route('superheroes.index') }}">Back</a>
@endsection