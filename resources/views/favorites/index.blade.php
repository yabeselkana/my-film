@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h2 class="mb-4 text-white">{{ __('My Favorites') }}</h2>

            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <div class="row">
                        @if($favorites->count() > 0)
                            @foreach($favorites as $movie)
                                <div class="col-md-3 mb-4 movie-item">
                                    <div class="card h-100">
                                        <a href="{{ route('movies.show', $movie->imdb_id) }}">
                                            <img src="{{ $movie->poster !== 'N/A' ? $movie->poster : 'https://via.placeholder.com/300x450' }}" 
                                                 class="card-img-top" 
                                                 alt="{{ $movie->title }}">
                                        </a>
                                        <div class="card-body">
                                            <h5 class="card-title text-truncate" title="{{ $movie->title }}">{{ $movie->title }}</h5>
                                            <p class="card-text">{{ $movie->year }}</p>
                                            
                                            <form action="{{ route('favorites.destroy', $movie->imdb_id) }}" method="POST" class="mt-2">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger btn-block">{{ __('Remove') }}</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="col-12 text-center py-5">
                                <div class="empty-state">
                                    <h3 class="text-white-50">{{ __('You have no favorite movies yet.') }}</h3>
                                    <p class="text-muted">{{ __('Start adding movies to your list!') }}</p>
                                    <a href="{{ route('movies.index') }}" class="btn btn-primary mt-3">{{ __('Browse Movies') }}</a>
                                </div>
                            </div>
                        @endif
                    </div>
        </div>
    </div>
    </div>
</div>
@endsection
