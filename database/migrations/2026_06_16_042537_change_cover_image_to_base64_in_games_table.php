<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->longText('cover_image')->nullable()->change();
        });

        DB::table('games')->whereNotNull('cover_image')
            ->where('cover_image', 'not like', 'data:%')
            ->orderBy('id')
            ->each(function ($game) {
                $path = storage_path('app/public/' . $game->cover_image);
                if (file_exists($path)) {
                    $mime = mime_content_type($path);
                    $data = base64_encode(file_get_contents($path));
                    DB::table('games')->where('id', $game->id)->update([
                        'cover_image' => "data:{$mime};base64,{$data}"
                    ]);
                }
            });
    }

    public function down(): void
    {
        DB::table('games')->whereNotNull('cover_image')
            ->where('cover_image', 'like', 'data:%')
            ->orderBy('id')
            ->each(function ($game) {
                DB::table('games')->where('id', $game->id)->update([
                    'cover_image' => null
                ]);
            });

        Schema::table('games', function (Blueprint $table) {
            $table->string('cover_image', 255)->nullable()->change();
        });
    }
};
