@extends('layouts.app')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-4"><div><h1 class="myth-title text-4xl">Dashboard</h1><p class="myth-muted mt-2">Your vault at a glance.</p></div><a class="myth-btn" href="{{ route('games.create') }}">Add Game</a></div>
<section class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <x-stat-widget label="Total Games" :value="$stats['total']" />
    <x-stat-widget label="Completed" :value="$stats['completed']" />
    <x-stat-widget label="Playing" :value="$stats['playing']" />
    <x-stat-widget label="Wishlist" :value="$wishlistCount" />
</section>
<section class="mt-8 grid gap-6 lg:grid-cols-[1fr_320px]">
    <div><h2 class="myth-section-title mb-4">Recent Games</h2><div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">@forelse($recentGames as $game)<x-game-card :game="$game" />@empty<div class="myth-card p-6 myth-muted">No games yet.</div>@endforelse</div></div>
    <aside class="myth-card p-5"><h2 class="myth-section-title mb-4">Activity Feed</h2><div class="space-y-4">@foreach($activity as $item)<div class="border-l border-orange-400/40 pl-3 text-sm"><div class="text-orange-100">{{ $item->title }}</div><div class="text-xs text-orange-100/45">{{ $item->created_at->diffForHumans() }}</div></div>@endforeach</div></aside>
</section>
@endsection
