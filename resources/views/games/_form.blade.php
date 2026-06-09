@csrf
<div class="grid gap-6 lg:grid-cols-2">
    <section class="myth-card p-5"><h2 class="myth-section-title mb-4">Basic Info</h2><div class="space-y-4">
        <input class="myth-input" name="title" value="{{ old('title', $game->title) }}" placeholder="Game Title" required>
        <textarea class="myth-input" name="description" placeholder="Description">{{ old('description', $game->description) }}</textarea>
        <div class="grid gap-3 sm:grid-cols-2"><input class="myth-input" name="developer" value="{{ old('developer', $game->developer) }}" placeholder="Developer"><input class="myth-input" name="publisher" value="{{ old('publisher', $game->publisher) }}" placeholder="Publisher"></div>
    </div></section>
    <section class="myth-card p-5"><h2 class="myth-section-title mb-4">Ratings & Status</h2><div class="space-y-4">
        <div class="grid gap-3 sm:grid-cols-2"><select class="myth-input" name="genre">@foreach(\App\Models\Game::GENRES as $g)<option value="{{ $g }}" @selected(old('genre',$game->genre)===$g)>{{ ucfirst($g) }}</option>@endforeach</select><select class="myth-input" name="platform">@foreach(\App\Models\Game::PLATFORMS as $p)<option value="{{ $p }}" @selected(old('platform',$game->platform)===$p)>{{ $p }}</option>@endforeach</select></div>
        <div class="grid gap-3 sm:grid-cols-3"><input class="myth-input" type="date" name="release_date" value="{{ old('release_date', optional($game->release_date)->format('Y-m-d')) }}"><input class="myth-input" type="number" step=".1" min="0" max="10" name="rating" value="{{ old('rating', $game->rating) }}" placeholder="Rating"><select class="myth-input" name="status">@foreach(\App\Models\Game::STATUSES as $s)<option value="{{ $s }}" @selected(old('status',$game->status ?: 'want_to_play')===$s)>{{ str_replace('_',' ',ucfirst($s)) }}</option>@endforeach</select></div>
        <label class="myth-upload" x-data="{fileName: ''}">
            <input class="sr-only" type="file" name="cover_image" accept="image/*" @change="fileName = $event.target.files[0]?.name || ''">
            <span class="myth-upload-icon">✦</span>
            <span class="min-w-0">
                <span class="myth-upload-title" x-text="fileName || 'Choose cover image'"></span>
                <span class="myth-upload-hint">JPG, PNG, or WEBP up to 4 MB</span>
            </span>
            <span class="myth-upload-action">Browse</span>
        </label>
        <label class="flex items-center gap-2 text-sm text-orange-100/60"><input class="accent-orange-500" type="checkbox" name="is_public" value="1" @checked(old('is_public', $game->is_public ?? true))> Public record</label>
    </div></section>
</div>
<section class="myth-card mt-6 p-5"><h2 class="myth-section-title mb-4">Tags</h2><div class="flex flex-wrap gap-3">@foreach($tags as $tag)<label class="badge-status border-orange-400/30 text-orange-200/70"><input class="mr-1 accent-orange-500" type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, old('tags', $game->exists ? $game->tags->pluck('id')->all() : [])))> {{ $tag->name }}</label>@endforeach</div></section>
<div class="myth-form-actions mt-6">
    <a class="myth-btn-ghost" href="{{ $game->exists ? route('games.show', $game) : route('games.index') }}">Cancel</a>
    <button class="myth-btn">{{ $button }}</button>
</div>
