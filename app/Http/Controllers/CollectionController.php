<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameCollection;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    public function index(Request $request)
    {
        return view('collections.index', ['collections' => $request->user()->collections()->withCount('games')->latest()->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:255'], 'description' => ['nullable', 'string', 'max:1000'], 'is_public' => ['sometimes', 'boolean']]);
        $request->user()->collections()->create($data + ['is_public' => $request->boolean('is_public')]);

        return back()->with('success', 'Collection created.');
    }

    public function show(GameCollection $collection)
    {
        abort_unless($collection->is_public || $collection->user_id === auth()->id(), 403);

        return view('collections.show', ['collection' => $collection->load('games.tags')]);
    }

    public function update(Request $request, GameCollection $collection)
    {
        abort_unless($collection->user_id === $request->user()->id, 403);
        $data = $request->validate(['name' => ['required', 'string', 'max:255'], 'description' => ['nullable', 'string', 'max:1000'], 'is_public' => ['sometimes', 'boolean']]);
        $collection->update($data + ['is_public' => $request->boolean('is_public')]);

        return back()->with('success', 'Collection updated.');
    }

    public function destroy(GameCollection $collection)
    {
        abort_unless($collection->user_id === auth()->id(), 403);
        $collection->delete();

        return redirect()->route('collections.index')->with('success', 'Collection dissolved.');
    }

    public function addGame(GameCollection $collection, Game $game)
    {
        abort_unless($collection->user_id === auth()->id(), 403);
        $collection->games()->syncWithoutDetaching([$game->id => ['added_at' => now()]]);

        return back()->with('success', 'Game added to collection.');
    }

    public function removeGame(GameCollection $collection, Game $game)
    {
        abort_unless($collection->user_id === auth()->id(), 403);
        $collection->games()->detach($game);

        return back()->with('success', 'Game removed from collection.');
    }
}
