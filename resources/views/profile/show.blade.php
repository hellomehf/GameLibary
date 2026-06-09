@extends('layouts.app')
@section('content')
<section class="myth-card p-6"><div class="flex flex-wrap items-center justify-between gap-4"><div><h1 class="myth-title text-4xl">{{ $user->name }}</h1><p class="myth-muted mt-2">{{ $user->bio ?: 'No bio recorded.' }}</p></div><a class="myth-btn" href="{{ route('profile.edit') }}">Edit Profile</a></div><div class="mt-6 grid gap-4 sm:grid-cols-3"><x-stat-widget label="Games" :value="$user->games_count" /><x-stat-widget label="Reviews" :value="$user->reviews_count" /><x-stat-widget label="Collections" :value="$user->collections_count" /></div></section>
@endsection
