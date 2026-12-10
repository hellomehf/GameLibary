<?php

namespace App\Http\Controllers;

use App\Http\Requests\GameRequest;
use App\Models\Game;
use App\Models\Tag;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $owner = $request->user();
        $query = $owner->games()->with('tags')->search($request->query('q'))->byGenre($request->query('genre'))->byPlatform($request->query('platform'))->byStatus($request->query('status'));
        match ($request->query('sort')) {
            'rating' => $query->orderByDesc('rating'),
            'title' => $query->orderBy('title'),
            'release_date' => $query->orderByDesc('release_date'),
            default => $query->latest(),
        };

        return view('games.index', ['games' => $query->paginate(12)->withQueryString(), 'tags' => Tag::orderBy('name')->get()]);
    }

    public function discover(Request $request)
    {
        $games = Game::publicGames()->with(['user', 'tags'])->search($request->query('q'))->latest()->paginate(12)->withQueryString();

        return view('games.index', ['games' => $games, 'tags' => Tag::orderBy('name')->get(), 'discover' => true]);
    }

    public function create()
    {
        return view('games.create', ['game' => new Game(), 'tags' => Tag::orderBy('name')->get()]);
    }

    public function store(GameRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['is_public'] = $request->boolean('is_public');
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $mime = $file->getMimeType() ?: $file->getClientMimeType() ?: 'image/jpeg';
            $data['cover_image'] = "data:{$mime};base64," . base64_encode($file->get());
        } else {
            unset($data['cover_image']);
        }
        $game = Game::create($data);
        $game->tags()->sync($data['tags'] ?? []);

        return redirect()->route('games.show', $game)->with('success', 'Game bound to the vault.');
    }

    public function show(Game $game)
    {
        abort_unless($game->is_public || auth()->id() === $game->user_id, 403);

        return view('games.show', ['game' => $game->load(['tags', 'reviews.user', 'collections'])]);
    }

    public function edit(Game $game)
    {
        abort_unless(auth()->id() === $game->user_id, 403);

        return view('games.edit', ['game' => $game->load('tags'), 'tags' => Tag::orderBy('name')->get()]);
    }

    public function update(GameRequest $request, Game $game)
    {
        abort_unless(auth()->id() === $game->user_id, 403);
        $data = $request->validated();
        $data['is_public'] = $request->boolean('is_public');
        if ($request->hasFile('cover_image')) {
            $file = $request->file('cover_image');
            $mime = $file->getMimeType() ?: $file->getClientMimeType() ?: 'image/jpeg';
            $data['cover_image'] = "data:{$mime};base64," . base64_encode($file->get());
        } else {
            unset($data['cover_image']);
        }
        $game->update($data);
        $game->tags()->sync($data['tags'] ?? []);

        return redirect()->route('games.show', $game)->with('success', 'Game record reforged.');
    }

    public function destroy(Game $game)
    {
        abort_unless(auth()->id() === $game->user_id, 403);
        $game->delete();

        return redirect()->route('games.index')->with('success', 'Game moved to the archive.');
    }
}
