@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-4">
            <img src="{{ $movie['Poster'] !== 'N/A' ? $movie['Poster'] : 'https://via.placeholder.com/300x450' }}" class="img-fluid" alt="{{ $movie['Title'] }}">
        </div>
        <div class="col-md-8">
            <h1>{{ $movie['Title'] }} <small class="text-muted">({{ $movie['Year'] }})</small></h1>
            <p><strong>Genre:</strong> {{ $movie['Genre'] }}</p>
            <p><strong>Director:</strong> {{ $movie['Director'] }}</p>
            <p><strong>Actors:</strong> {{ $movie['Actors'] }}</p>
            <p><strong>Plot:</strong> {{ $movie['Plot'] }}</p>
            <p><strong>IMDb Rating:</strong> {{ $movie['imdbRating'] }}</p>
            
            <hr>

            @auth
                @if($isFavorite)
                    <form action="{{ route('favorites.destroy', $movie['imdbID']) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Remove from Favorites</button>
                    </form>
                @else
                    <form action="{{ route('favorites.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="imdb_id" value="{{ $movie['imdbID'] }}">
                        <input type="hidden" name="title" value="{{ $movie['Title'] }}">
                        <input type="hidden" name="poster" value="{{ $movie['Poster'] }}">
                        <input type="hidden" name="year" value="{{ $movie['Year'] }}">
                        <input type="hidden" name="type" value="{{ $movie['Type'] }}">
                        <button type="submit" class="btn btn-primary">Add to Favorites</button>
                    </form>
                @endif
            @else
                <p><a href="{{ route('login') }}">Login</a> to add this movie to your favorites.</p>
            @endauth
            
            <a href="{{ route('movies.index') }}" class="btn btn-secondary mt-3">Back to List</a>
        </div>
    </div>
</div>
@endsection
