@extends('layouts.app')
@section('content')
    <h1 class="myth-title text-4xl">
        {{ $collection->name }}</h1>
    <p class="myth-muted mt-2">{{ $collection->description }}</p>
    <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse($collection->games as $game)
        <x-game-card :game="$game" />@empty<div class="myth-card p-6 myth-muted">This collection is empty.</div>
        @endforelse
    </div>
@endsection
