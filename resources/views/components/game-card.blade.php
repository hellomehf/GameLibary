@props(['game'])
<article class="myth-card group overflow-hidden transition hover:scale-[1.02] hover:border-orange-400/60">
    <a href="{{ route('games.show', $game) }}">
        @if($game->cover_image)<img class="game-cover" src="{{ str_starts_with($game->cover_image, 'data:') ? $game->cover_image : route('api.games.cover', $game) }}" alt="{{ $game->title }}" onerror="this.onerror=null;this.style.display='none';this.parentNode.querySelector('.placeholder-cover')?.classList.remove('hidden')"><div class="placeholder-cover hidden">MYTH</div>@else<div class="placeholder-cover">MYTH</div>@endif
    </a>
    <div class="p-4">
        <div class="flex items-start justify-between gap-3"><h3 class="myth-title text-base">{{ $game->title }}</h3><x-badge :type="$game->status" /></div>
        <div class="mt-3 flex flex-wrap gap-2 text-xs text-orange-100/55"><span>{{ ucfirst($game->genre) }}</span><span>{{ $game->platform }}</span></div>
        <div class="mt-3 text-sm"><x-rating-stars :rating="$game->average_rating" /></div>
        @if(auth()->id() === $game->user_id)
            <div class="mt-4 flex gap-2 opacity-80 group-hover:opacity-100">
                <a class="myth-btn-ghost text-xs" href="{{ route('games.edit', $game) }}">Edit</a>
                <form method="post" action="{{ route('games.destroy', $game) }}">@csrf @method('DELETE')<button class="myth-btn-ghost text-xs">Delete</button></form>
            </div>
        @endif
    </div>
</article>
