@extends('layouts.app')
@section('content')
<h1 class="myth-title text-4xl">Add Game</h1>
<form class="mt-6" method="post" action="{{ route('games.store') }}" enctype="multipart/form-data">@include('games._form', ['button' => 'Bind Game'])</form>
@endsection
