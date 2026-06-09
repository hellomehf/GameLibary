@extends('layouts.app')
@section('content')
<h1 class="myth-title text-4xl">Collections</h1>
<form method="post" action="{{ route('collections.store') }}" class="myth-card mt-6 grid gap-3 p-4 md:grid-cols-[1fr_2fr_160px]">@csrf<input class="myth-input" name="name" placeholder="Collection name" required><input class="myth-input" name="description" placeholder="Description"><button class="myth-btn">Create</button></form>
<div class="mt-6 grid gap-5 md:grid-cols-3">@forelse($collections as $collection)<a href="{{ route('collections.show',$collection) }}" class="myth-card p-5"><h2 class="myth-title text-xl">{{ $collection->name }}</h2><p class="myth-muted mt-2">{{ $collection->description }}</p><p class="mt-4 text-sm text-orange-300">{{ $collection->games_count }} games</p></a>@empty<div class="myth-card p-6 myth-muted">No collections yet.</div>@endforelse</div>
@endsection
