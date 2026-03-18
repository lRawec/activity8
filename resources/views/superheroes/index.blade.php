@extends('layout')
@section('content')
    <h1>Superheroes</h1>
    <a href="{{ route('superheroes.create') }}">Add New Superhero</a>
    <br><br>

    @if ($message = Session::get('success'))
        <strong>{{ $message }}</strong>
        <br><br>
    @endif

    <table border="1">
        <tr>
            <th>Photo</th>
            <th>Hero Name</th>
            <th>Real Name</th>
            <th>Action</th>
        </tr>
        @foreach ($superheroes as $hero)
        <tr>
            <td>
                @if($hero->photo_url)
                    <img src="{{ $hero->photo_url }}" width="50" height="50">
                @else
                    No Image
                @endif
            </td>
            <td>{{ $hero->superhero_name }}</td>
            <td>{{ $hero->real_name }}</td>
            <td>
                <form action="{{ route('superheroes.destroy', $hero->id) }}" method="POST">
                    <a href="{{ route('superheroes.show', $hero->id) }}">Show</a> |
                    <a href="{{ route('superheroes.edit', $hero->id) }}">Edit</a> |
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@endsection