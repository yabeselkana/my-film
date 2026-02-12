<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Favorite;

class FavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $favorites = auth()->user()->favorites;
        return view('favorites.index', compact('favorites'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'imdb_id' => 'required|string',
            'title' => 'required|string',
            'poster' => 'nullable|string',
            'year' => 'nullable|string',
            'type' => 'nullable|string',
        ]);

        auth()->user()->favorites()->create($data);

        return back()->with('status', 'Movie added to favorites!');
    }

    public function destroy($imdbId)
    {
        auth()->user()->favorites()->where('imdb_id', $imdbId)->delete();
        return back()->with('status', 'Movie removed from favorites!');
    }
}
