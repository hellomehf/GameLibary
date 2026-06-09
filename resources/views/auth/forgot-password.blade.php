@extends('layouts.auth')
@section('content')
<section class="auth-card myth-card w-full p-7">
    <h1 class="myth-title text-3xl">Forgot Key?</h1>
    <p class="mt-3 myth-muted">Password reset mail is not configured in this local vault. Return to login or use the seeded admin account.</p>
    <a class="myth-btn mt-6 w-full" href="{{ route('login') }}">Return</a>
</section>
@endsection
