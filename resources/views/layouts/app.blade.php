<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'MYTH - Game Vault' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/myth.css') }}">
</head>
<body class="myth-bg">
<nav class="myth-nav">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-5">
        <a href="{{ route('dashboard') }}" class="py-3">
            <div class="myth-title text-2xl font-bold text-orange-400">MYTH</div>
            <div class="text-[9px] tracking-[.35em] text-orange-300/60">GAME VAULT</div>
        </a>
        <div class="hidden gap-5 md:flex">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
            <a class="nav-link {{ request()->routeIs('games.*') ? 'active' : '' }}" href="{{ route('games.index') }}">Library</a>
            <a class="nav-link {{ request()->routeIs('collections.*') ? 'active' : '' }}" href="{{ route('collections.index') }}">Collections</a>
            <a class="nav-link {{ request()->routeIs('wishlist.*') ? 'active' : '' }}" href="{{ route('wishlist.index') }}">Wishlist</a>
            <a class="nav-link {{ request()->routeIs('search') ? 'active' : '' }}" href="{{ route('search') }}">Search</a>
        </div>
        <div class="flex items-center gap-3" x-data="{open:false}">
            <button @click="open=!open" class="flex items-center gap-2 text-sm text-orange-100/80">
                @if(auth()->user()->avatar)<img class="h-9 w-9 rounded-full border border-orange-400/50 object-cover" src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="" onerror="this.onerror=null;this.style.display='none';this.parentNode.querySelector('.avatar-fallback')?.classList.remove('hidden')">@endif
                <span class="avatar-fallback grid h-9 w-9 place-items-center rounded-full border border-orange-400/50 bg-orange-500/10 {{ auth()->user()->avatar ? 'hidden' : '' }}">{{ substr(auth()->user()->name ?? 'M', 0, 1) }}</span>
                <span class="hidden sm:inline">{{ auth()->user()->name ?? 'Guest' }}</span>
            </button>
            <div x-show="open" @click.outside="open=false" x-transition class="myth-card absolute right-5 top-16 w-48 p-2">
                <a class="block rounded px-3 py-2 text-sm text-orange-100/75 hover:bg-orange-500/10" href="{{ route('profile.show') }}">Profile</a>
                <a class="block rounded px-3 py-2 text-sm text-orange-100/75 hover:bg-orange-500/10" href="{{ route('profile.edit') }}">Settings</a>
                <form method="post" action="{{ route('logout') }}">@csrf<button class="w-full rounded px-3 py-2 text-left text-sm text-orange-300 hover:bg-orange-500/10">Logout</button></form>
            </div>
        </div>
    </div>
</nav>
<main class="relative z-10 mx-auto max-w-7xl px-5 py-8">
    {{ $slot ?? '' }}
    @yield('content')
</main>
<footer class="relative z-10 mt-10 border-t border-orange-500/20 py-8 text-center font-['Cinzel'] text-xs tracking-[.25em] text-orange-200/45">MYTH © 2026</footer>
@if(session('success') || $errors->any())
    <div class="toast" x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false,3000)" x-transition>{{ session('success') ?? $errors->first() }}</div>
@endif
</body>
</html>
