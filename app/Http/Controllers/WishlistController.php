<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        return view('wishlist.index', ['wishlists' => $request->user()->wishlists()->with('game.tags')->orderBy('priority')->latest()->get()]);
    }

    public function store(Request $request, Game $game)
    {
        $request->user()->wishlists()->updateOrCreate(['game_id' => $game->id], ['priority' => $request->integer('priority', 3), 'notes' => $request->input('notes')]);

        return back()->with('success', 'Game added to wishlist.');
    }

    public function destroy(Request $request, Game $game)
    {
        $request->user()->wishlists()->where('game_id', $game->id)->delete();

        return back()->with('success', 'Game removed from wishlist.');
    }
}
