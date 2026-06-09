<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameReview extends Model
{
    protected $fillable = ['game_id', 'user_id', 'rating', 'review_text', 'is_recommended', 'play_time_hours'];
    protected $casts = ['is_recommended' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
    public function game() { return $this->belongsTo(Game::class); }
    public function scopeRecommended($query) { return $query->where('is_recommended', true); }
    public function scopeTopRated($query) { return $query->where('rating', '>=', 8); }
}
