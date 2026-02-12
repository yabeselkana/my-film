@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h2 class="mb-4 text-white">Movies</h2>

            <form action="{{ route('movies.index') }}" method="GET" class="mb-5">
                <div class="row">
                    <div class="col-md-8">
                        <input type="text" name="s" class="form-control form-control-lg" placeholder="Search for movies, series, or episodes..." value="{{ $search ?? '' }}">
                    </div>
                    <div class="col-md-2">
                        <select name="type" class="form-control form-control-lg">
                            <option value="">All Types</option>
                            <option value="movie" {{ (isset($type) && $type == 'movie') ? 'selected' : '' }}>Movie</option>
                            <option value="series" {{ (isset($type) && $type == 'series') ? 'selected' : '' }}>Series</option>
                            <option value="episode" {{ (isset($type) && $type == 'episode') ? 'selected' : '' }}>Episode</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary btn-lg btn-block" type="submit">Search</button>
                    </div>
                </div>
            </form>

                    <div id="movie-list" class="row">
                        @if(isset($movies) && count($movies) > 0)
                            @foreach($movies as $movie)
                                <div class="col-md-3 mb-4 movie-item">
                                    <div class="card h-100">
                                        <a href="{{ route('movies.show', $movie['imdbID']) }}">
                                            <img data-src="{{ $movie['Poster'] !== 'N/A' ? $movie['Poster'] : 'https://via.placeholder.com/300x450' }}" 
                                                 class="card-img-top lazy-load" 
                                                 alt="{{ $movie['Title'] }}"
                                                 src="https://via.placeholder.com/300x450?text=Loading...">
                                        </a>
                                        <div class="card-body">
                                            <h5 class="card-title text-truncate" title="{{ $movie['Title'] }}">{{ $movie['Title'] }}</h5>
                                            <p class="card-text">{{ $movie['Year'] }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="col-12 text-center py-5">
                                <div class="empty-state">
                                    <h3 class="text-white-50">No results found</h3>
                                    <p class="text-muted">Try a different search term or filter.</p>
                                </div>
                            </div>
                        @endif
                    </div>

            <div id="loading" class="text-center" style="display: none;">
                <p>Loading more...</p>
            </div>
        </div>
    </div>
    </div>
</div>

<script>
    let page = 1;
    let search = "{{ $search ?? '' }}";
    let type = "{{ $type ?? '' }}";
    let loading = false;
    let totalResults = {{ $totalResults ?? 0 }};

    window.addEventListener('scroll', () => {
        if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 100) {
            loadMore();
        }
    });

    function loadMore() {
        if (loading || !search) return;
        
        if (page * 10 >= totalResults) return;

        loading = true;
        document.getElementById('loading').style.display = 'block';
        page++;

        fetch(`{{ route('movies.index') }}?s=${search}&type=${type}&page=${page}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.movies && data.movies.length > 0) {
                const movieList = document.getElementById('movie-list');
                data.movies.forEach(movie => {
                    const movieHtml = `
                        <div class="col-md-3 mb-4 movie-item">
                            <div class="card h-100">
                                <a href="/movies/${movie.imdbID}">
                                    <img data-src="${movie.Poster !== 'N/A' ? movie.Poster : 'https://via.placeholder.com/300x450'}" 
                                         class="card-img-top lazy-load" 
                                         alt="${movie.Title}"
                                         src="https://via.placeholder.com/300x450?text=Loading...">
                                </a>
                                <div class="card-body">
                                    <h5 class="card-title text-truncate" title="${movie.Title}">${movie.Title}</h5>
                                    <p class="card-text">${movie.Year}</p>
                                </div>
                            </div>
                        </div>
                    `;
                    movieList.insertAdjacentHTML('beforeend', movieHtml);
                });
                lazyLoad(); 
            }
            loading = false;
            document.getElementById('loading').style.display = 'none';
        })
        .catch(err => {
            console.error(err);
            loading = false;
            document.getElementById('loading').style.display = 'none';
        });
    }

    // Lazy Load Implementation
    function lazyLoad() {
        const lazyImages = document.querySelectorAll('.lazy-load');
        
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const image = entry.target;
                        image.src = image.dataset.src;
                        image.classList.remove('lazy-load');
                        imageObserver.unobserve(image);
                    }
                });
            });

            lazyImages.forEach(image => {
                imageObserver.observe(image);
            });
        } else {

            lazyImages.forEach(image => {
                image.src = image.dataset.src;
            });
        }
    }

    document.addEventListener("DOMContentLoaded", function() {
        lazyLoad();
        

        const searchInput = document.querySelector('input[name="s"]');
        const typeSelect = document.querySelector('select[name="type"]');
        let searchTimeout;
        
        function performLiveSearch() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                const searchTerm = searchInput.value.trim();
                const selectedType = typeSelect.value;
                

                page = 1;
                search = searchTerm || 'movie';
                type = selectedType;
                

                fetch(`{{ route('movies.index') }}?s=${search}&type=${type}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    const movieList = document.getElementById('movie-list');
                    movieList.innerHTML = '';
                    
                    if (data.movies && data.movies.length > 0) {
                        totalResults = data.totalResults;
                        data.movies.forEach(movie => {
                            const movieHtml = `
                                <div class="col-md-3 mb-4 movie-item">
                                    <div class="card h-100">
                                        <a href="/movies/${movie.imdbID}">
                                            <img data-src="${movie.Poster !== 'N/A' ? movie.Poster : 'https://via.placeholder.com/300x450'}" 
                                                 class="card-img-top lazy-load" 
                                                 alt="${movie.Title}"
                                                 src="https://via.placeholder.com/300x450?text=Loading...">
                                        </a>
                                        <div class="card-body">
                                            <h5 class="card-title text-truncate" title="${movie.Title}">${movie.Title}</h5>
                                            <p class="card-text">${movie.Year}</p>
                                        </div>
                                    </div>
                                </div>
                            `;
                            movieList.insertAdjacentHTML('beforeend', movieHtml);
                        });
                        lazyLoad();
                    } else {
                        movieList.innerHTML = `
                            <div class="col-12 text-center py-5">
                                <div class="empty-state">
                                    <h3 class="text-white-50">No results found</h3>
                                    <p class="text-muted">Try a different search term or filter.</p>
                                </div>
                            </div>
                        `;
                    }
                })
                .catch(err => console.error(err));
            }, 500);
        }
        

        searchInput.addEventListener('input', performLiveSearch);
        typeSelect.addEventListener('change', performLiveSearch);
    });
</script>
@endsection
