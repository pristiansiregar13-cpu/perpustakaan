<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan</title>
    <style>
        :root { --primary:#185FA5; --primary-dark:#0C447C; --bg:#f4f6f9; --text:#1f2933; --muted:#6b7785; --line:#e3e8ee; --danger:#c0392b; }
        * { box-sizing: border-box; }
        body { font-family: "Segoe UI", Arial, sans-serif; background: var(--bg); color: var(--text); margin: 0; line-height: 1.5; }
        a { color: var(--primary); }
        .topbar { background: #fff; border-bottom: 1px solid var(--line); }
        nav { max-width: 960px; margin: 0 auto; padding: 0 1rem; display: flex; align-items: center; flex-wrap: wrap; }
        nav .brand { font-weight: 600; color: var(--primary); margin-right: 1.25rem; padding: 1rem 0; }
        nav a { padding: 1rem .75rem; color: var(--muted); text-decoration: none; border-bottom: 3px solid transparent; }
        nav a:hover { color: var(--text); }
        nav a.active { color: var(--primary); border-bottom-color: var(--primary); font-weight: 600; }
        nav form { margin-left: auto; }
        .container { max-width: 960px; margin: 0 auto; padding: 1.5rem 1rem 3rem; }
        .guest .container { max-width: 420px; margin-top: 3rem; }
        h1 { font-size: 1.5rem; margin: 0 0 1rem; }
        h1 + a { display: inline-block; background: var(--primary); color: #fff; padding: .5rem 1rem; border-radius: 6px; text-decoration: none; }
        h1 + a:hover { background: var(--primary-dark); }
        .success { background: #e6f4ea; color: #1e6b34; border: 1px solid #c3e6cb; border-radius: 6px; padding: .6rem 1rem; margin-bottom: 1rem; }
        .error { color: var(--danger); font-size: .875rem; margin-top: .25rem; }
        table { width: 100%; border-collapse: collapse; background: #fff; border: 1px solid var(--line); margin-top: 1rem; }
        th, td { padding: .65rem .85rem; text-align: left; border-bottom: 1px solid var(--line); }
        th { background: #f0f4f8; color: var(--muted); font-size: .85rem; font-weight: 600; }
        tr:last-child td { border-bottom: 0; }
        td a { margin-right: .5rem; }
        .container > form[method="POST"] { background: #fff; border: 1px solid var(--line); border-radius: 10px; padding: 1.25rem; max-width: 560px; }
        label { display: block; margin-top: .9rem; font-weight: 600; font-size: .9rem; }
        input, select { width: 100%; padding: .55rem .7rem; border: 1px solid #cbd2d9; border-radius: 6px; font-size: .95rem; background: #fff; }
        input:focus, select:focus { outline: 2px solid #b5d4f4; border-color: var(--primary); }
        button { background: var(--primary); color: #fff; border: 0; padding: .55rem 1.1rem; border-radius: 6px; cursor: pointer; font-size: .95rem; margin-top: 1rem; }
        button:hover { background: var(--primary-dark); }
        form[method="GET"] button { margin-top: 0; }
        form > a { margin-left: .75rem; color: var(--muted); }
        td button { margin-top: 0; padding: .35rem .8rem; font-size: .85rem; }
        td form[onsubmit] button { background: #fff; color: var(--danger); border: 1px solid #efc3be; }
        td form[onsubmit] button:hover { background: #fdf0ee; }
        nav button { margin: 0; background: transparent; color: var(--muted); border: 1px solid var(--line); }
        nav button:hover { background: var(--bg); }
        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 1rem; margin-top: 1rem; }
        .card { background: #fff; border: 1px solid var(--line); border-radius: 10px; padding: 1rem 1.25rem; }
        .card span { display: block; color: var(--muted); font-size: .85rem; }
        .card strong { font-size: 2rem; color: var(--primary); }
        .card.warn strong { color: var(--danger); }
        @media (max-width: 700px) { .container > table { display: block; overflow-x: auto; } }
    </style>
</head>
<body class="{{ auth()->check() ? '' : 'guest' }}">
    @auth
    <header class="topbar">
        <nav>
            <span class="brand">Perpustakaan</span>
            <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'active' : '' }}">Buku</a>
            <a href="{{ route('members.index') }}" class="{{ request()->routeIs('members.*') ? 'active' : '' }}">Anggota</a>
            <a href="{{ route('loans.index') }}" class="{{ request()->routeIs('loans.*') ? 'active' : '' }}">Peminjaman</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </nav>
    </header>
    @endauth

    <main class="container">
        @if (session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>
</body>
</html>