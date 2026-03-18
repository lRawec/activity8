@extends('layout')
@section('content')
    <h2>Add New Superhero</h2>
    
    <form action="{{ route('superheroes.store') }}" method="POST">
        @csrf
        
        <label>Real Name:</label><br>
        <input type="text" name="real_name" required>
        <br><br>

        <label>Superhero Name:</label><br>
        <input type="text" name="superhero_name" required>
        <br><br>

        <label>Photo URL:</label><br>
        <input type="text" name="photo_url">
        <br><br>

        <label>Additional Info:</label><br>
        <textarea name="additional_info" rows="4" cols="30"></textarea>
        <br><br>

        <button type="submit">Submit</button>
    </form>
    
    <br>
    <a href="{{ route('superheroes.index') }}">Back</a>
@endsection