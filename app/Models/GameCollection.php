<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameCollection extends Model
{
    protected $table = 'collections';
    protected $fillable = ['user_id', 'name', 'description', 'is_public', 'cover_image'];
    protected $casts = ['is_public' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
    public function games() { return $this->belongsToMany(Game::class, 'collection_game', 'collection_id', 'game_id')->withPivot('added_at'); }
}
