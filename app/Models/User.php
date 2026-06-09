<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'avatar', 'bio'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    public function games() { return $this->hasMany(Game::class); }
    public function reviews() { return $this->hasMany(GameReview::class); }
    public function collections() { return $this->hasMany(GameCollection::class); }
    public function wishlists() { return $this->hasMany(Wishlist::class); }

    public function getGameStatsAttribute(): array
    {
        $counts = $this->games()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return [
            'total' => $this->games()->count(),
            'playing' => (int) ($counts['playing'] ?? 0),
            'completed' => (int) ($counts['completed'] ?? 0),
            'want_to_play' => (int) ($counts['want_to_play'] ?? 0),
            'dropped' => (int) ($counts['dropped'] ?? 0),
            'on_hold' => (int) ($counts['on_hold'] ?? 0),
        ];
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
