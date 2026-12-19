<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Formulir') - KAI</title>
    <link rel="icon" href="{{ asset('images/logo-kai.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue: #1d5cf5;
            --ink: #111827;
            --mut: #6b7280;
            --line: #e6e8ef;
            --bg: #f7f8fb;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            font-size: 17px;
        }

        /* ===== kerangka ===== */
        .app {
            display: grid;
            grid-template-columns: 254px 1fr;
            grid-template-rows: 62px 1fr;
            grid-template-areas: "top top" "side main";
            min-height: 100vh;
        }

        .app.collapsed {
            grid-template-columns: 0 1fr;
        }

        .top {
            grid-area: top;
            background: #fff;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .brand {
            width: 254px;
            flex-shrink: 0;
            height: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 0 0 26px;
            border-right: 1px solid var(--line);
        }

        .brand button {
            background: none;
            border: 0;
            cursor: pointer;
            color: #374151;
            padding: 5px;
            display: grid;
            place-items: center;
        }

        .brand img {
            height: 16px;
            width: auto;
        }

        .brand b {
            font-size: 18px;
            font-weight: 700;
        }

        .judul {
            margin: 0 0 0 32px;
            font-size: 21px;
            font-weight: 800;
            flex: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #2bb3c0;
            color: #fff;
            font-size: 13px;
            font-weight: 700;
            display: grid;
            place-items: center;
            margin-right: 29px;
            flex-shrink: 0;
        }

        .side {
            grid-area: side;
            background: #fff;
            border-right: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: sticky;
            top: 62px;
            height: calc(100vh - 62px);
            overflow: hidden;
        }

        .app.collapsed .side {
            display: none;
        }

        .side nav {
            padding: 19px 14px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .side nav a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 14px;
            border-radius: 11px;
            color: #374151;
            text-decoration: none;
            font-weight: 500;
        }

        .side nav a:hover {
            background: #f3f4f6;
        }

        .user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 17px 19px;
            border-top: 1px solid var(--line);
        }

        .user .avatar {
            margin: 0;
            width: 41px;
            height: 41px;
            font-size: 14px;
        }

        .user b {
            display: block;
            font-size: 15px;
        }

        .user small {
            color: var(--mut);
            font-size: 13px;
        }

        .main {
            grid-area: main;
            padding: 58px 58px 72px;
            min-width: 0;
        }

        .inner {
            max-width: none;
            margin: 0;
        }

        /* ===== komponen umum ===== */
        .back {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 14px;
            font-weight: 500;
            color: #4b5563;
            text-decoration: none;
            margin-bottom: 22px;
        }

        .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 19px;
            padding: 26px;
            margin-bottom: 31px;
            box-shadow: 0 2px 17px rgba(16, 24, 40, .05);
        }

        .head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 19px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .ttl {
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .ico {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #eef3ff;
            color: var(--blue);
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .ttl h2 {
            margin: 0;
            font-size: 21px;
            font-weight: 800;
        }

        .ttl p {
            margin: 2px 0 0;
            font-size: 14px;
            color: var(--mut);
        }

        .tools {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .search {
            position: relative;
        }

        .search svg {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
        }

        .search input {
            width: 256px;
            height: 40px;
            padding: 0 14px 0 41px;
            border: 1px solid var(--line);
            background: #f7f8fb;
            border-radius: 10px;
            font: inherit;
            font-size: 15px;
            outline: 0;
        }

        input:focus {
            border-color: var(--blue) !important;
            box-shadow: 0 0 0 4px rgba(29, 92, 245, .12);
        }

        .btn-blue {
            background: var(--blue);
            color: #fff;
            border: 0;
            border-radius: 10px;
            padding: 0 19px;
            height: 40px;
            font: inherit;
            font-size: 15px;
            font-weight: 700;
            line-height: 1;
            cursor: pointer;
            text-decoration: none;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-blue:hover {
            background: #154be0;
        }

        .gray {
            background: #6b7280;
        }

        .ab {
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 10px;
            display: grid;
            place-items: center;
            cursor: pointer;
            text-decoration: none;
        }

        .ab svg {
            width: 17px;
            height: 17px;
        }

        .ab.blue {
            background: #e8f0ff;
            color: #2563eb;
        }

        .ab.yellow {
            background: #fff4d6;
            color: #d99a00;
        }

        .ab.green {
            background: #dcf5e6;
            color: #16a34a;
        }

        .ab.red {
            background: #fde8e8;
            color: #dc2626;
        }

        .ab.plain {
            background: transparent;
            width: 29px;
        }

        .ab:hover {
            filter: brightness(.93);
        }

        .acts {
            display: flex;
            gap: 7px;
            justify-content: flex-end;
            align-items: center;
        }

        .acts form {
            margin: 0;
            display: flex;
        }

        .kosong {
            text-align: center;
            color: var(--mut);
            font-size: 16px;
            padding: 26px 0;
        }

        .flash {
            padding: 12px 17px;
            border-radius: 11px;
            font-size: 16px;
            margin-bottom: 19px;
            background: #e7f6ec;
            border: 1px solid #9bd5af;
            color: #14532d;
        }

        .flash.bad {
            background: #fdecea;
            border-color: #f1a9a0;
            color: #7a1c14;
        }

        .flash ul {
            margin: 5px 0 0 22px;
            padding: 0;
        }

        /* ===== mobile ===== */
        @media (max-width:900px) {

            .app,
            .app.collapsed {
                grid-template-columns: 1fr;
                grid-template-areas: "top" "main";
            }

            .brand {
                width: auto;
                border-right: 0;
                padding: 0 17px;
            }

            .judul {
                margin-left: 7px;
                font-size: 17px;
            }

            .main {
                padding: 29px 17px 60px;
            }

            .side {
                display: none;
                position: fixed;
                left: 0;
                top: 62px;
                width: 276px;
                z-index: 30;
                box-shadow: 0 12px 36px rgba(0, 0, 0, .18);
            }

            .app.open .side {
                display: flex;
            }

            .search input {
                width: 180px;
            }
        }
    </style>
    @stack('head')
</head>

<body>
    <div class="app" id="app">
        <header class="top">
            <div class="brand">
                <button type="button" id="burger" aria-label="Menu"><x-ikon name="menu"
                        :size="24" /></button>
                <img src="{{ asset('images/logo-kai.png') }}" alt="KAI">
                <b>Formulir</b>
            </div>
            <h1 class="judul">@yield('judul', 'Formulir')</h1>
            <div class="avatar">AK</div>
        </header>

        <aside class="side">
            <nav>
                <a href="{{ route('dashboard') }}"><x-ikon name="grid" :size="22" /> Dashboard</a>
                <a href="{{ route('formulir.katalog') }}"><x-ikon name="file" :size="22" /> Formulir</a>
            </nav>
            <div class="user">
                <span class="avatar">AK</span>
                <div><b>Admin KAI</b><small>admin@kai.id</small></div>
            </div>
        </aside>

        <main class="main">
            <div class="inner">
                @if (session('sukses'))
                    <div class="flash">{{ session('sukses') }}</div>
                @endif
                @if ($errors->any())
                    <div class="flash bad"><b>Periksa kembali isian Anda:</b>
                        <ul>
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        document.getElementById('burger').addEventListener('click', function() {
            var app = document.getElementById('app');
            app.classList.toggle(window.innerWidth <= 900 ? 'open' : 'collapsed');
        });
    </script>
    @stack('scripts')
</body>

</html>
