<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\GameCollection;
use App\Models\GameReview;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Vault Keeper',
            'email' => 'admin@myth.com',
            'password' => Hash::make('password'),
            'bio' => 'Curator of ember-lit legends and unfinished quests.',
        ]);

        $tags = collect(['Open World', 'Multiplayer', 'Story-Rich', 'Roguelike', 'Indie', 'Soulslike', 'Co-op', 'Tactical', 'Retro', 'Atmospheric', 'Crafting', 'Survival', 'Turn-Based', 'Sandbox', 'Metroidvania', 'JRPG', 'Competitive', 'Relaxing', 'Difficult', 'Cinematic'])
            ->map(fn ($name) => Tag::create(['name' => $name, 'slug' => Str::slug($name), 'color' => '#FF9800']));

        $games = [
            ['Elden Ring', 'rpg', 'Multi-Platform', 'playing', 9.7],
            ['God of War Ragnarok', 'action', 'PS5', 'completed', 9.4],
            ['Hades', 'action', 'PC', 'completed', 9.1],
            ['Civilization VII', 'strategy', 'PC', 'want_to_play', 8.4],
            ['Stardew Valley', 'simulation', 'Switch', 'playing', 9.0],
            ['The Legend of Zelda: Tears of the Kingdom', 'adventure', 'Switch', 'completed', 9.8],
            ['Forza Horizon 5', 'sports', 'Xbox', 'on_hold', 8.8],
            ['Resident Evil 4', 'horror', 'Multi-Platform', 'completed', 9.2],
            ['Portal 2', 'puzzle', 'PC', 'completed', 9.6],
            ['Hollow Knight', 'adventure', 'PC', 'playing', 9.3],
            ['Baldur\'s Gate 3', 'rpg', 'PC', 'playing', 9.9],
            ['Celeste', 'platformer', 'Switch', 'completed', 8.9],
            ['Slay the Spire', 'strategy', 'Mobile', 'playing', 8.7],
            ['Alan Wake 2', 'horror', 'PS5', 'want_to_play', 8.6],
            ['Minecraft', 'simulation', 'Multi-Platform', 'on_hold', 9.0],
            ['Disco Elysium', 'rpg', 'PC', 'completed', 9.5],
            ['Sea of Stars', 'rpg', 'Switch', 'dropped', 7.8],
            ['Apex Legends', 'action', 'Multi-Platform', 'on_hold', 8.2],
            ['Cities: Skylines II', 'simulation', 'PC', 'want_to_play', 7.5],
            ['Prince of Persia: The Lost Crown', 'adventure', 'PS5', 'completed', 8.5],
        ];

        $created = collect($games)->map(function ($row, $index) use ($admin, $tags) {
            [$title, $genre, $platform, $status, $rating] = $row;
            $game = Game::create([
                'user_id' => $admin->id,
                'title' => $title,
                'description' => 'A vault record for '.$title.', cataloged with status, rating, tags, and review history.',
                'genre' => in_array($genre, Game::GENRES, true) ? $genre : 'other',
                'platform' => $platform,
                'developer' => 'Mythic Studio '.($index + 1),
                'publisher' => 'Ember Works',
                'release_date' => now()->subDays(180 + ($index * 32))->toDateString(),
                'rating' => $rating,
                'esrb_rating' => collect(['E', 'E10+', 'T', 'M'])->random(),
                'status' => $status,
                'is_public' => true,
            ]);
            $game->tags()->sync($tags->random(3)->pluck('id'));

            return $game;
        });

        foreach (['Completed Epics', 'Currently Burning', 'Future Quests'] as $name) {
            $collection = GameCollection::create(['user_id' => $admin->id, 'name' => $name, 'description' => 'A curated shelf in the MYTH vault.', 'is_public' => true]);
            $collection->games()->sync($created->random(5)->mapWithKeys(fn ($game) => [$game->id => ['added_at' => now()]])->all());
        }

        $created->take(10)->each(fn ($game, $i) => $admin->wishlists()->create(['game_id' => $game->id, 'priority' => ($i % 5) + 1, 'notes' => 'Watch for the next sale.']));

        for ($i = 0; $i < 30; $i++) {
            GameReview::create([
                'game_id' => $created->random()->id,
                'user_id' => $admin->id,
                'rating' => rand(6, 10),
                'review_text' => 'Strong atmosphere, memorable systems, and a worthy place in the vault.',
                'is_recommended' => true,
                'play_time_hours' => rand(8, 180),
            ]);
        }
    }
}
