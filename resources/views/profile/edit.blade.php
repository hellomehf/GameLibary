@extends('layouts.app')
@section('content')
<h1 class="myth-title text-4xl">Profile Settings</h1>
<form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="myth-card mt-6 max-w-2xl space-y-4 p-6">@csrf @method('PATCH')<input class="myth-input" name="name" value="{{ old('name',$user->name) }}" required><textarea class="myth-input" name="bio" placeholder="Bio">{{ old('bio',$user->bio) }}</textarea><input class="myth-input" type="file" name="avatar"><button class="myth-btn">Save</button></form>
@endsection
