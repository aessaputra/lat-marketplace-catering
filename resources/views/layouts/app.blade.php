<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Marketplace Katering')</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; margin: 0; background: #f8fafc; color: #1f2937; }
        a { color: #2563eb; }
        h1 { font-size: 1.6rem; margin: 0 0 1rem; }
        h2 { margin: 0 0 .5rem; }
        .top { background: #fff; border-bottom: 1px solid #e5e7eb; }
        .top .inner { max-width: 1000px; margin: 0 auto; padding: .75rem 1rem; display: flex; justify-content: space-between; align-items: center; gap: 1rem; flex-wrap: wrap; }
        .top nav { display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; }
        .brand { font-weight: 700; color: #111827; text-decoration: none; }
        .wrap { max-width: 1000px; margin: 2rem auto; padding: 0 1rem; }
        .grid { display: grid; gap: 1rem; grid-template-columns: 1fr; }
        @media (min-width: 700px) { .grid { grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); } }
        .card { display: block; background: #fff; border: 1px solid #e5e7eb; border-radius: .5rem; padding: 1rem; color: inherit; text-decoration: none; }
        .table-wrap { overflow-x: auto; background: #fff; border: 1px solid #e5e7eb; border-radius: .5rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: .6rem; border-bottom: 1px solid #e5e7eb; vertical-align: top; }
        label { display: block; margin-top: .75rem; font-weight: 600; }
        input, select, textarea { width: 100%; padding: .5rem; margin-top: .25rem; border: 1px solid #d1d5db; border-radius: .375rem; font: inherit; }
        textarea { min-height: 5rem; }
        input[type="checkbox"] { width: auto; margin-right: .4rem; }
        button, .button { display: inline-block; margin-top: .75rem; padding: .55rem .9rem; border: 0; border-radius: .375rem; background: #2563eb; color: #fff; font-weight: 600; font: inherit; cursor: pointer; text-decoration: none; }
        .button.secondary, button.secondary { background: #e5e7eb; color: #111827; }
        button.danger { background: #dc2626; }
        .actions { display: flex; gap: .5rem; flex-wrap: wrap; margin-top: .5rem; }
        .actions form, .actions button, .actions .button { margin-top: 0; }
        .inline { display: inline; }
        .link-button { background: none; color: #2563eb; padding: 0; margin: 0; }
        .errors { margin-bottom: 1rem; padding: .75rem; border: 1px solid #fca5a5; border-radius: .375rem; background: #fef2f2; color: #991b1b; }
        .errors ul { margin: 0; padding-left: 1.25rem; }
        .status { margin-bottom: 1rem; padding: .75rem; border: 1px solid #86efac; border-radius: .375rem; background: #f0fdf4; color: #166534; }
        .error-text { margin: .25rem 0 0; color: #b91c1c; font-size: .85rem; }
        .thumb { width: 100%; height: 150px; object-fit: cover; border-radius: .375rem; background: #e5e7eb; }
        .muted { color: #6b7280; }
        .badge { display: inline-block; padding: .15rem .5rem; border-radius: 999px; font-size: .8rem; font-weight: 600; }
        .badge.ok { background: #dcfce7; color: #166534; }
        .badge.off { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
<header class="top">
    <div class="inner">
        <a class="brand" href="{{ auth()->check() ? route(auth()->user()->role.'.dashboard') : route('catalog.index') }}">Marketplace Katering</a>
        <nav>
            @auth
                <a href="{{ route('catalog.index') }}">Katering</a>
                @if (auth()->user()->role === 'merchant')
                    <a href="{{ route('merchant.menus.index') }}">Menu</a>
                    <a href="{{ route('merchant.profile.edit') }}">Profil</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="link-button">Keluar</button>
                </form>
            @endauth
            @guest
                <a href="{{ route('login') }}">Masuk</a>
                <a href="{{ route('register') }}">Daftar</a>
            @endguest
        </nav>
    </div>
</header>
<main class="wrap">
    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @yield('content')
</main>
</body>
</html>
