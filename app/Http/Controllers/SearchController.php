<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');

        return view('search.index', [
            'q' => $q,
            'games' => Game::publicGames()->search($q)->with('tags')->take(12)->get(),
            'tags' => $q ? Tag::where('name', 'like', "%{$q}%")->take(12)->get() : collect(),
            'users' => $q ? User::where('name', 'like', "%{$q}%")->take(8)->get() : collect(),
        ]);
    }
}
