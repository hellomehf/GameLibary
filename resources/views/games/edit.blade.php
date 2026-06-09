@extends('layouts.app')
@section('content')
<h1 class="myth-title text-4xl">Edit Game</h1>
<form class="mt-6" method="post" action="{{ route('games.update', $game) }}" enctype="multipart/form-data">@method('PATCH') @include('games._form', ['button' => 'Save Changes'])</form>
@endsection
