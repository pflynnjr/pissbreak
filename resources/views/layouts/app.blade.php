<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#111413">
    <title>@yield('title', 'Pissbreak')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=20261213b">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<div class="bg-grid" aria-hidden="true"></div>

<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="{{ url('/') }}"><span class="brand-mark" aria-hidden="true"></span>Pissbreak</a>
        <nav class="nav" aria-label="Main">
            @auth
                <a href="{{ route('chat') }}">Herman</a>
                <a href="{{ route('dashboard') }}">Dashboard</a>
                @if (auth()->user()->isAdmin())
                    @php
                        $pendingAccounts = \App\Models\User::where('is_active', false)->count();
                        $pendingRequests = \App\Models\JoinRequest::where('status', 'pending')->count();
                        $pendingTotal = $pendingAccounts + $pendingRequests;
                    @endphp
                    <a href="{{ route('admin.index') }}">Admin @if ($pendingTotal > 0)<span class="badge">{{ $pendingTotal }}</span>@endif</a>
                @endif
            @else
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @endauth
        </nav>
        <div class="user">
            @auth
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="link" type="submit">Logout</button>
                </form>
            @else
                <span class="mono">Members only</span>
            @endauth
        </div>
    </div>
</header>

<main class="container" id="main">
    @if (session('status'))
        <div class="alert ok">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert error">
            <strong>Please fix:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="footer">
    <span class="mono">Pissbreak / team site</span>
    <span>Members only after approval.</span>
</footer>
</body>
</html>