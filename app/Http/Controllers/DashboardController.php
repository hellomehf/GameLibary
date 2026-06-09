<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('dashboard.index', [
            'stats' => $user->game_stats,
            'wishlistCount' => Wishlist::where('user_id', $user->id)->count(),
            'recentGames' => $user->games()->with('tags')->latest()->take(6)->get(),
            'activity' => Game::with('user')->latest()->take(8)->get(),
        ]);
    }
}
