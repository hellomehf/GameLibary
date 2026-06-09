<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Game extends Model
{
    use SoftDeletes;

    public const GENRES = ['action', 'rpg', 'strategy', 'puzzle', 'adventure', 'sports', 'simulation', 'horror', 'other'];
    public const PLATFORMS = ['PC', 'PS5', 'Xbox', 'Switch', 'Mobile', 'Multi-Platform'];
    public const STATUSES = ['playing', 'completed', 'want_to_play', 'dropped', 'on_hold'];

    protected $fillable = ['title', 'slug', 'description', 'cover_image', 'genre', 'platform', 'developer', 'publisher', 'release_date', 'rating', 'esrb_rating', 'status', 'is_public', 'user_id'];
    protected $casts = ['release_date' => 'date', 'is_public' => 'boolean', 'rating' => 'decimal:1'];
    protected $appends = ['average_rating'];

    public function user() { return $this->belongsTo(User::class); }
    public function reviews() { return $this->hasMany(GameReview::class); }
    public function tags() { return $this->belongsToMany(Tag::class); }
    public function collections() { return $this->belongsToMany(GameCollection::class, 'collection_game', 'game_id', 'collection_id')->withPivot('added_at'); }

    public function scopeByGenre($query, $genre) { return $genre ? $query->where('genre', $genre) : $query; }
    public function scopeByPlatform($query, $platform) { return $platform ? $query->where('platform', $platform) : $query; }
    public function scopeByStatus($query, $status) { return $status ? $query->where('status', $status) : $query; }
    public function scopePublicGames($query) { return $query->where('is_public', true); }
    public function scopeSearch($query, $term)
    {
        return $term ? $query->where(function ($q) use ($term) {
            $q->where('title', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%")
                ->orWhere('developer', 'like', "%{$term}%")
                ->orWhere('publisher', 'like', "%{$term}%");
        }) : $query;
    }

    public function getAverageRatingAttribute(): ?float
    {
        $reviewAverage = $this->reviews()->avg('rating');
        if ($reviewAverage && $this->rating) {
            return round(((float) $reviewAverage + (float) $this->rating) / 2, 1);
        }

        return $reviewAverage ? round((float) $reviewAverage, 1) : ($this->rating ? (float) $this->rating : null);
    }

    public function setTitleAttribute($value): void
    {
        $this->attributes['title'] = $value;
        if (empty($this->attributes['slug'])) {
            $this->attributes['slug'] = Str::slug($value).'-'.Str::lower(Str::random(5));
        }
    }
}
