@extends('layouts.auth')
@section('content')
<section class="auth-card myth-card w-full p-7" x-data="{captcha: Math.random().toString(36).slice(2,7).toUpperCase(), show:false}">
    <div class="text-center">
        <h1 class="myth-title text-4xl font-black">MYTH</h1>
        <p class="mt-1 text-xs uppercase tracking-[.35em] text-orange-200/50">Game Vault</p>
    </div>
    <div class="myth-divider my-6"></div>
    <div class="mb-6 grid grid-cols-2 text-center text-[11px] font-semibold uppercase tracking-[.14em]">
        <a class="border-b border-orange-400 pb-3 text-orange-400" href="{{ route('login') }}">Login</a>
        <a class="border-b border-orange-500/10 pb-3 text-orange-100/40 hover:text-orange-200" href="{{ route('register') }}">Create Account</a>
    </div>
    <form method="post" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <input class="myth-input" name="email" type="email" value="{{ old('email') }}" placeholder="your@email.divine" required autofocus>
        <div class="relative"><input class="myth-input pr-12" :type="show ? 'text' : 'password'" name="password" placeholder="............" required><button type="button" @click="show=!show" class="absolute right-3 top-3 text-orange-300/70">◈</button></div>
        <div class="flex items-center justify-between text-xs text-orange-100/55">
            <label class="flex items-center gap-2"><input class="accent-orange-500" type="checkbox" name="remember"> Remember Me</label>
            <a href="{{ route('password.request') }}" class="text-orange-300">Forgot Key?</a>
        </div>
        <div>
            <label class="mb-2 block text-[10px] uppercase tracking-[.22em] text-orange-300/70">Seal Verification</label>
            <div class="flex gap-2"><div class="myth-card flex-1 py-3 text-center font-['Cinzel'] tracking-[.25em] text-orange-300" x-text="captcha"></div><button type="button" class="myth-btn-ghost w-12" @click="captcha=Math.random().toString(36).slice(2,7).toUpperCase()">↻</button></div>
        </div>
        <button class="myth-btn w-full">Enter the Vault</button>
    </form>
    <div class="myth-divider my-6"></div>
    <div class="grid grid-cols-2 gap-3"><button class="myth-btn-ghost">Google</button><button class="myth-btn-ghost">Discord</button></div>
</section>
@endsection
