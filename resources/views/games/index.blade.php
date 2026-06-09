@extends('layouts.app')
@section('content')
<div x-data="{view:'grid'}">
    <div class="flex flex-wrap items-center justify-between gap-4"><div><h1 class="myth-title text-4xl">{{ $discover ?? false ? 'Discover' : 'Library' }}</h1><p class="myth-muted mt-2">Search, filter, and sort your game records.</p></div><a class="myth-btn" href="{{ route('games.create') }}">Add Game</a></div>
    <form class="myth-card mt-6 grid gap-3 p-4 md:grid-cols-5" method="get">
        <input class="myth-input md:col-span-2" name="q" value="{{ request('q') }}" placeholder="Search titles, descriptions, developers">
        <select class="myth-input" name="genre"><option value="">All Genres</option>@foreach(\App\Models\Game::GENRES as $g)<option value="{{ $g }}" @selected(request('genre')===$g)>{{ ucfirst($g) }}</option>@endforeach</select>
        <select class="myth-input" name="status"><option value="">All Statuses</option>@foreach(\App\Models\Game::STATUSES as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ str_replace('_',' ',ucfirst($s)) }}</option>@endforeach</select>
        <button class="myth-btn">Filter</button>
    </form>
    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">@forelse($games as $game)<x-game-card :game="$game" />@empty<div class="myth-card p-6 myth-muted">No games found.</div>@endforelse</div>
    <div class="mt-8">{{ $games->links() }}</div>
</div>
@endsection
