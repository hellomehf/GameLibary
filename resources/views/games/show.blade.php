@extends('layouts.app')
@section('content')
<section class="myth-card overflow-hidden">
    @if($game->cover_image)<img class="h-72 w-full object-cover opacity-70" src="{{ asset('storage/'.$game->cover_image) }}" alt="{{ $game->title }}">@else<div class="placeholder-cover h-72">MYTH</div>@endif
    <div class="p-6"><div class="flex flex-wrap items-start justify-between gap-4"><div><h1 class="myth-title text-5xl">{{ $game->title }}</h1><p class="myth-muted mt-2">{{ $game->developer }} {{ $game->publisher ? ' / '.$game->publisher : '' }} {{ $game->release_date ? ' / '.$game->release_date->format('Y') : '' }}</p></div><x-badge :type="$game->status" /></div></div>
</section>
<section class="mt-6 grid gap-6 lg:grid-cols-[1fr_340px]">
    <div class="myth-card p-6"><h2 class="myth-section-title mb-4">Description</h2><p class="leading-7 text-orange-50/75">{{ $game->description ?: 'No description recorded.' }}</p><div class="mt-5 flex flex-wrap gap-2">@foreach($game->tags as $tag)<span class="badge-status border-orange-400/30 text-orange-200">{{ $tag->name }}</span>@endforeach</div></div>
    <aside class="myth-card p-6"><h2 class="myth-section-title mb-4">Rating</h2><div class="myth-title text-5xl">{{ $game->average_rating ? number_format($game->average_rating,1) : '--' }}</div><p class="myth-muted mt-2">{{ ucfirst($game->genre) }} / {{ $game->platform }}</p>@if(auth()->id()===$game->user_id)<div class="mt-5 flex gap-2"><a class="myth-btn-ghost" href="{{ route('games.edit',$game) }}">Edit</a></div>@endif</aside>
</section>
<section class="myth-card mt-6 p-6"><h2 class="myth-section-title mb-4">Reviews</h2><form method="post" action="{{ route('reviews.store',$game) }}" class="mb-6 grid gap-3 md:grid-cols-[120px_1fr_160px]">@csrf<input class="myth-input" type="number" name="rating" min="1" max="10" placeholder="1-10" required><input class="myth-input" name="review_text" placeholder="Review text"><button class="myth-btn">Add Review</button></form><div class="space-y-4">@forelse($game->reviews as $review)<article class="border-l border-orange-400/50 bg-orange-500/5 p-4"><div class="text-sm text-orange-100">{{ $review->user->name }} rated {{ $review->rating }}/10</div><p class="myth-muted mt-2">{{ $review->review_text }}</p></article>@empty<p class="myth-muted">No reviews yet.</p>@endforelse</div></section>
@endsection
