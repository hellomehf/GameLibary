@extends('layouts.app')
@section('content')
<h1 class="myth-title text-4xl">Global Search</h1>
<form method="get" class="myth-card mt-6 flex gap-3 p-4"><input class="myth-input" name="q" value="{{ $q }}" placeholder="Search games, tags, users"><button class="myth-btn">Search</button></form>
<section class="mt-6"><h2 class="myth-section-title mb-4">Games</h2><div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">@forelse($games as $game)<x-game-card :game="$game" />@empty<div class="myth-card p-6 myth-muted">No matching games.</div>@endforelse</div></section>
<section class="mt-8 grid gap-6 md:grid-cols-2"><div class="myth-card p-5"><h2 class="myth-section-title mb-4">Tags</h2>@forelse($tags as $tag)<span class="badge-status border-orange-400/30 text-orange-200">{{ $tag->name }}</span>@empty<p class="myth-muted">No tags.</p>@endforelse</div><div class="myth-card p-5"><h2 class="myth-section-title mb-4">Users</h2>@forelse($users as $user)<p class="text-orange-100">{{ $user->name }}</p>@empty<p class="myth-muted">No users.</p>@endforelse</div></section>
@endsection
