<?php

namespace App\Http\Controllers;

use App\Models\Game;

class GameCoverController extends Controller
{
    public function __invoke(Game $game)
    {
        abort_unless($game->is_public || auth()->id() === $game->user_id, 403);
        abort_unless($game->cover_image, 404);

        if (!preg_match('/^data:(image\/[\w.+-]+);base64,(.+)$/s', $game->cover_image, $matches)) {
            abort(404);
        }

        return response(base64_decode($matches[2]), 200, [
            'Content-Type' => $matches[1],
            'Cache-Control' => 'public, max-age=31536000',
        ]);
    }
}
