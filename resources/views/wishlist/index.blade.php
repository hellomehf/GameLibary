@extends('layouts.app')
@section('content')
<h1 class="myth-title text-4xl">Wishlist</h1>
<div class="mt-6 space-y-4">@forelse($wishlists as $wish)<div class="myth-card flex flex-wrap items-center justify-between gap-4 p-4"><div><a class="myth-title text-xl" href="{{ route('games.show',$wish->game) }}">{{ $wish->game->title }}</a><p class="myth-muted mt-1">Priority {{ $wish->priority }} {{ $wish->notes ? '/ '.$wish->notes : '' }}</p></div><form method="post" action="{{ route('wishlist.destroy',$wish->game) }}">@csrf @method('DELETE')<button class="myth-btn-ghost">Remove</button></form></div>@empty<div class="myth-card p-6 myth-muted">Wishlist is empty.</div>@endforelse</div>
@endsection
