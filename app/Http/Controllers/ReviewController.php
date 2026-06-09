<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReviewRequest;
use App\Models\Game;
use App\Models\GameReview;

class ReviewController extends Controller
{
    public function store(ReviewRequest $request, Game $game)
    {
        $review = $game->reviews()->create($request->validated() + ['user_id' => $request->user()->id]);

        return $request->expectsJson()
            ? response()->json($review->load('user'), 201)
            : back()->with('success', 'Review etched into the record.');
    }

    public function update(ReviewRequest $request, GameReview $review)
    {
        abort_unless($review->user_id === $request->user()->id, 403);
        $review->update($request->validated());

        return back()->with('success', 'Review updated.');
    }

    public function destroy(GameReview $review)
    {
        abort_unless($review->user_id === auth()->id(), 403);
        $review->delete();

        return back()->with('success', 'Review removed.');
    }
}
