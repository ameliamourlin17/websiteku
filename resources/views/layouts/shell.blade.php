<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Manajemen Formulir') - KAI</title>
    <link rel="icon" href="{{ asset('images/logo-kai.png') }}">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Inter, 'Segoe UI', system-ui, -apple-system, Arial, sans-serif;
            background: #f7f8fc;
            color: #111827;
        }

        svg.i {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .side {
            position: fixed;
            inset: 0 auto 0 0;
            width: 230px;
            background: #fff;
            border-right: 1px solid #e6e9f2;
            display: flex;
            flex-direction: column;
            z-index: 20;
            transition: transform .2s;
        }

        .side .brand {
            height: 56px;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 0 22px;
            border-bottom: 1px solid #eceff5;
        }

        .side .brand img {
            height: 20px;
        }

        .side .brand b {
            font-size: 16px;
        }

        .side nav {
            padding: 18px 14px;
            flex: 1;
        }

        .side nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            color: #475569;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 6px;
        }

        .side nav a:hover {
            background: #f3f5fb;
        }

        .side nav a.on {
            background: #eaf1ff;
            color: #1b5cff;
            font-weight: 600;
        }

        .side .me {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-top: 1px solid #eceff5;
            font-size: 12px;
        }

        .side .me b {
            display: block;
            font-size: 13px;
        }

        .side .me span {
            color: #64748b;
        }

        .ava {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #0e8fb8;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            flex-shrink: 0;
        }

        .wrap {
            margin-left: 230px;
            transition: margin .2s;
        }

        .top {
            height: 56px;
            background: #fff;
            border-bottom: 1px solid #e6e9f2;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 26px;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .top h1 {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
        }

        .content {
            padding: 28px 26px 50px;
        }

        .alert {
            background: #e7f6ec;
            border: 1px solid #9bd5af;
            color: #14532d;
            padding: 10px 14px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 14px;
        }

        body.tutup .side {
            transform: translateX(-100%);
        }

        body.tutup .wrap {
            margin-left: 0;
        }

        .hamb {
            position: fixed;
            top: 0;
            left: 0;
            height: 56px;
            width: 56px;
            z-index: 30;
            background: none;
            border: 0;
            cursor: pointer;
            color: #111827;
            display: none;
            align-items: center;
            justify-content: center;
        }

        body.tutup .hamb {
            display: flex;
        }

        .side .brand button {
            background: none;
            border: 0;
            cursor: pointer;
            padding: 0;
            color: #111827;
        }

        @media (max-width: 860px) {
            .side {
                transform: translateX(-100%);
            }

            .wrap {
                margin-left: 0;
            }

            .hamb {
                display: flex;
            }

            body.buka .side {
                transform: none;
            }
        }
    </style>
    @stack('head')
</head>

<body>
    @php
        $ik = [
            'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
            'grid' =>
                '<rect x="4" y="4" width="6" height="6" rx="2"/><rect x="14" y="4" width="6" height="6" rx="2"/><rect x="4" y="14" width="6" height="6" rx="2"/><rect x="14" y="14" width="6" height="6" rx="2"/>',
            'doc' =>
                '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
        ];
        $i = fn($n) => '<svg class="i" viewBox="0 0 24 24">' . $ik[$n] . '</svg>';
    @endphp

    <button class="hamb" type="button"
        onclick="document.body.classList.remove('tutup');document.body.classList.add('buka')">{!! $i('menu') !!}</button>

    <aside class="side">
        <div class="brand">
            <button type="button"
                onclick="document.body.classList.toggle('tutup');document.body.classList.remove('buka')">{!! $i('menu') !!}</button>
            <img src="{{ asset('images/logo-kai.png') }}" alt="KAI"><b>Formulir</b>
        </div>
        <nav>
            <a href="{{ route('dashboard') }}"
                class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">{!! $i('grid') !!} Dashboard</a>
            <a href="{{ route('formulir.index') }}"
                class="{{ request()->routeIs('formulir.*', 'pemantauan.*', 'pegawai.*') ? 'on' : '' }}">{!! $i('doc') !!}
                Formulir</a>
        </nav>
        <div class="me">
            <div class="ava">AK</div>
            <div><b>Admin KAI</b><span>admin@kai.id</span></div>
        </div>
    </aside>

    <div class="wrap">
        <div class="top">
            <h1>@yield('judul', 'Dashboard')</h1>
            <div class="ava">AK</div>
        </div>
        <div class="content">
            @if (session('sukses'))
                <div class="alert">{{ session('sukses') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</body>

</html>
