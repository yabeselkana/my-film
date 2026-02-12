<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OmdbService;

class MovieController extends Controller
{
    protected $omdb;

    public function __construct(OmdbService $omdb)
    {
        $this->middleware('auth');
        $this->omdb = $omdb;
    }

    public function index(Request $request)
    {
        $search = $request->input('s');
        $type = $request->input('type');
        $page = $request->input('page', 1);
        $movies = [];
        $totalResults = 0;
        
        if (empty($search)) {
            $search = 'movie';
        }

        $data = $this->omdb->search($search, $page, $type);
        if (isset($data['Search'])) {
            $movies = $data['Search'];
            $totalResults = $data['totalResults'];
        }

        if ($request->ajax()) {
            return response()->json([
                'movies' => $movies,
                'totalResults' => $totalResults
            ]);
        }

        return view('movies.index', compact('movies', 'search', 'totalResults', 'type'));
    }

    public function show($imdbId)
    {
        $movie = $this->omdb->getDetails($imdbId);
        $isFavorite = false;
        if (auth()->check()) {
            $isFavorite = auth()->user()->favorites()->where('imdb_id', $imdbId)->exists();
        }
        return view('movies.show', compact('movie', 'isFavorite'));
    }
}
