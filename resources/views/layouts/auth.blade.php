<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'MYTH - Game Vault' }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Raleway:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/myth.css') }}">
</head>
<body class="myth-auth-image-bg" style="--auth-bg-image: url('{{ asset('assets/ChatGPT Image May 9, 2026, 10_09_28 AM.png') }}');">
<div class="pointer-events-none fixed inset-0">
    @for($i=0; $i<14; $i++)<span class="ember" style="left:{{ rand(5,95) }}%; animation-delay:{{ $i * .45 }}s"></span>@endfor
    <div class="absolute inset-0 bg-black/45"></div>
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_72%,rgba(255,120,0,.24),transparent_32%),radial-gradient(circle_at_center,transparent_35%,rgba(0,0,0,.74))]"></div>
    <div class="absolute bottom-0 h-40 w-full bg-gradient-to-t from-black to-transparent"></div>
</div>
<main class="relative z-10 grid min-h-screen place-items-center px-5 py-10">
    {{ $slot ?? '' }}
    @yield('content')
</main>
@if(session('success') || $errors->any())
    <div class="toast" x-data="{show:true}" x-show="show" x-init="setTimeout(()=>show=false,3000)" x-transition>{{ session('success') ?? $errors->first() }}</div>
@endif
</body>
</html>
