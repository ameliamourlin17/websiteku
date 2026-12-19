@php
    $namaUser = auth()->user()->name ?? 'Admin KAI';
    $emailUser = auth()->user()->email ?? 'admin@kai.id';
    $inisial = strtoupper(
        collect(preg_split('/\s+/', trim($namaUser)))->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode(''),
    );
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Formulir KAI</title>
    <link rel="icon" href="{{ asset('images/logo-kai.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue: #1b5cf3;
            --blue-soft: #e9f0ff;
            --ink: #111426;
            --muted: #6b7185;
            --line: #eceef4;
            --bg: #f6f7fb;
            --green: #16a34a;
            --green-soft: #e4f7ec;
            --red: #dc2626;
            --red-soft: #fdecec;
            --orange: #ea6a1f;
            --orange-soft: #fff0e5;
            --teal: #1fb5b0;
            --sidebar: 240px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: var(--bg);
            color: var(--ink);
            font-size: 14px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: var(--sidebar);
            background: #fff;
            border-right: 1px solid var(--line);
            display: flex;
            flex-direction: column;
            z-index: 30;
            transition: transform .25s ease;
        }

        .brand {
            height: 66px;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 0 22px;
            border-bottom: 1px solid var(--line);
        }

        .brand .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 800;
            font-size: 16px;
        }

        .brand .logo img {
            height: 20px;
        }

        .icon-btn {
            border: 0;
            background: none;
            cursor: pointer;
            color: #4a5068;
            display: grid;
            place-items: center;
            padding: 4px;
            border-radius: 6px;
        }

        .icon-btn:hover {
            background: #f1f3f9;
        }

        .icon-btn svg {
            width: 22px;
            height: 22px;
        }

        .menu {
            padding: 18px 14px;
            flex: 1;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 12px;
            border-radius: 10px;
            color: #2f3550;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .menu a svg {
            width: 18px;
            height: 18px;
            flex: none;
        }

        .menu a:hover {
            background: #f3f5fa;
        }

        .menu a.active {
            background: var(--blue-soft);
            color: var(--blue);
            font-weight: 600;
        }

        .me {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 16px 20px;
            border-top: 1px solid var(--line);
        }

        .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--teal);
            color: #fff;
            font-weight: 700;
            font-size: 12px;
            display: grid;
            place-items: center;
            flex: none;
        }

        .me b {
            display: block;
            font-size: 13px;
        }

        .me small {
            color: var(--muted);
            font-size: 11px;
        }

        /* ===== AREA KONTEN ===== */
        .wrap {
            margin-left: var(--sidebar);
            transition: margin .25s ease;
            min-height: 100vh;
        }

        body.collapsed .sidebar {
            transform: translateX(-100%);
        }

        body.collapsed .wrap {
            margin-left: 0;
        }

        .topbar {
            height: 66px;
            background: #fff;
            border-bottom: 1px solid var(--line);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .topbar .l {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar .only-collapsed {
            display: none;
        }

        body.collapsed .topbar .only-collapsed {
            display: grid;
        }

        .topbar h1 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -.01em;
        }

        main {
            max-width: 1240px;
            margin: 0 auto;
            padding: 36px 32px 48px;
        }

        /* ===== KARTU ===== */
        .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 1px 3px rgba(17, 20, 38, .04);
            margin-bottom: 20px;
        }

        .card-hd {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }

        .ttl {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .ibox {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--blue-soft);
            color: var(--blue);
            display: grid;
            place-items: center;
            flex: none;
        }

        .ibox svg {
            width: 20px;
            height: 20px;
        }

        .ttl h2 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
        }

        .ttl p {
            margin: 2px 0 0;
            font-size: 12px;
            color: var(--muted);
        }

        .tools {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .search {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f3f4f9;
            border: 1px solid var(--line);
            border-radius: 10px;
            padding: 0 12px;
            height: 38px;
            width: 210px;
            color: var(--muted);
        }

        .search svg {
            width: 15px;
            height: 15px;
            flex: none;
        }

        .search input {
            border: 0;
            outline: 0;
            background: none;
            font: inherit;
            font-size: 13px;
            width: 100%;
            color: var(--ink);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--blue);
            color: #fff;
            font-weight: 700;
            font-size: 13px;
            padding: 0 18px;
            height: 38px;
            border-radius: 10px;
            border: 0;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn:hover {
            filter: brightness(.94);
        }

        .btn.sm {
            height: 30px;
            padding: 0 12px;
            font-size: 12px;
            border-radius: 8px;
        }

        .btn.ghost {
            background: #f1f3f9;
            color: var(--ink);
        }

        /* ===== STATISTIK ===== */
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 20px;
        }

        .stat {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 1px 3px rgba(17, 20, 38, .04);
        }

        .stat .ibox {
            width: 46px;
            height: 46px;
        }

        .stat .n {
            font-size: 26px;
            font-weight: 800;
            line-height: 1.1;
        }

        .stat .t {
            font-size: 12px;
            color: var(--muted);
            margin-top: 3px;
        }

        .ibox.green {
            background: var(--green-soft);
            color: var(--green);
        }

        .ibox.red {
            background: var(--red-soft);
            color: var(--red);
        }

        .ibox.orange {
            background: var(--orange-soft);
            color: var(--orange);
        }

        /* ===== TABEL ===== */
        .scroll {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #4a5068;
            padding: 10px 12px;
            border-bottom: 1px solid var(--line);
            white-space: nowrap;
        }

        th:last-child,
        td:last-child {
            text-align: right;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid var(--line);
            font-size: 13px;
        }

        tbody tr:last-child td {
            border-bottom: 0;
        }

        tbody tr:hover {
            background: #fafbfe;
        }

        .empty {
            text-align: center !important;
            color: var(--muted);
            padding: 34px 12px;
        }

        .tag {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 99px;
            font-size: 11px;
            font-weight: 700;
        }

        .tag.ok {
            background: var(--green-soft);
            color: var(--green);
        }

        .tag.bad {
            background: var(--red-soft);
            color: var(--red);
        }

        .tag.none {
            background: #eceef5;
            color: var(--muted);
        }

        .actions {
            display: inline-flex;
            gap: 8px;
            align-items: center;
        }

        /* ===== GRAFIK ===== */
        .cols {
            display: grid;
            grid-template-columns: 3fr 2fr;
            gap: 20px;
            align-items: start;
        }

        .cols .card {
            margin-bottom: 20px;
        }

        .row-s {
            margin-bottom: 16px;
        }

        .row-s .top {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .row-s .top span {
            color: var(--muted);
            font-weight: 500;
            font-size: 12px;
            white-space: nowrap;
        }

        .bar {
            height: 10px;
            background: #eceef5;
            border-radius: 99px;
            overflow: hidden;
            display: flex;
        }

        .bar i {
            display: block;
            height: 100%;
        }

        .bar .v {
            background: var(--green);
        }

        .bar .x {
            background: var(--red);
        }

        .legend {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            font-size: 12px;
            color: var(--muted);
            margin-top: 4px;
        }

        .legend b {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 3px;
            margin-right: 6px;
        }

        .donut-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 18px;
        }

        .donut {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            display: grid;
            place-items: center;
        }

        .donut>div {
            width: 108px;
            height: 108px;
            background: #fff;
            border-radius: 50%;
            display: grid;
            place-items: center;
            text-align: center;
        }

        .donut b {
            font-size: 26px;
            font-weight: 800;
            display: block;
            line-height: 1;
        }

        .donut small {
            color: var(--muted);
            font-size: 11px;
        }

        .trend {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            height: 160px;
        }

        .trend .col {
            flex: 1;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            gap: 6px;
        }

        .trend .b {
            width: 100%;
            max-width: 40px;
            background: var(--blue);
            border-radius: 7px 7px 0 0;
        }

        .trend .b.zero {
            background: #dfe3ee;
        }

        .trend span {
            font-size: 11px;
            color: var(--muted);
            white-space: nowrap;
        }

        .trend em {
            font-style: normal;
            font-size: 12px;
            font-weight: 700;
        }

        /* ===== RESPONSIF ===== */
        @media (max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .cols {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 800px) {
            .wrap {
                margin-left: 0;
            }

            .sidebar {
                transform: translateX(-100%);
            }

            body.open-mobile .sidebar {
                transform: none;
                box-shadow: 0 0 40px rgba(0, 0, 0, .25);
            }

            .topbar .only-collapsed {
                display: grid;
            }

            .topbar {
                padding: 0 16px;
            }

            main {
                padding: 20px 16px 40px;
            }

            .search {
                width: 150px;
            }
        }

        @media (max-width: 520px) {
            .stats {
                grid-template-columns: 1fr;
            }

            .tools {
                width: 100%;
            }

            .search {
                flex: 1;
            }
        }
    </style>
</head>

<body>

    {{-- ===== SIDEBAR ===== --}}
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <button class="icon-btn" type="button" id="toggleIn" aria-label="Tutup menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            <div class="logo">
                <img src="{{ asset('images/logo-kai.png') }}" alt="KAI">
                <span>Formulir</span>
            </div>
        </div>

        <nav class="menu">
            <a href="{{ url('/dashboard') }}" class="active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1" />
                    <rect x="14" y="3" width="7" height="7" rx="1" />
                    <rect x="3" y="14" width="7" height="7" rx="1" />
                    <rect x="14" y="14" width="7" height="7" rx="1" />
                </svg>
                Dashboard
            </a>
            <a href="{{ url('/pemantauan') }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z" />
                    <path d="M14 3v5h5M9 13h6M9 17h6" />
                </svg>
                Formulir
            </a>
        </nav>

        <div class="me">
            <div class="avatar">{{ $inisial }}</div>
            <div>
                <b>{{ $namaUser }}</b>
                <small>{{ $emailUser }}</small>
            </div>
        </div>
    </aside>

    <div class="wrap">
        {{-- ===== TOPBAR ===== --}}
        <header class="topbar">
            <div class="l">
                <button class="icon-btn only-collapsed" type="button" id="toggleOut" aria-label="Buka menu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round">
                        <path d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <h1>Dashboard Formulir Checklist</h1>
            </div>
            <div class="avatar">{{ $inisial }}</div>
        </header>

        <main>
            {{-- ===== STATISTIK ===== --}}
            <section class="stats">
                <div class="stat">
                    <div class="ibox">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z" />
                            <path d="M14 3v5h5" />
                        </svg>
                    </div>
                    <div>
                        <div class="n">{{ $totalForm }}</div>
                        <div class="t">Total Formulir</div>
                    </div>
                </div>

                <div class="stat">
                    <div class="ibox orange">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                    </div>
                    <div>
                        <div class="n">{{ $formBulanIni }}</div>
                        <div class="t">Formulir Bulan Ini</div>
                    </div>
                </div>

                <div class="stat">
                    <div class="ibox green">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 6L9 17l-5-5" />
                        </svg>
                    </div>
                    <div>
                        <div class="n">{{ $totalV }}</div>
                        <div class="t">Kondisi Baik (V)</div>
                    </div>
                </div>

                <div class="stat">
                    <div class="ibox red">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 6L6 18M6 6l12 12" />
                        </svg>
                    </div>
                    <div>
                        <div class="n">{{ $totalX }}</div>
                        <div class="t">Kondisi Kurang Baik (X)</div>
                    </div>
                </div>
            </section>

            {{-- ===== FORMULIR TERBARU ===== --}}
            <section class="card">
                <div class="card-hd">
                    <div class="ttl">
                        <div class="ibox">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z" />
                                <path d="M9 12l2 2 4-4" />
                            </svg>
                        </div>
                        <div>
                            <h2>Formulir Pemantauan Ruang Jaringan</h2>
                            <p>5 formulir checklist terakhir yang dibuat</p>
                        </div>
                    </div>

                    <div class="tools">
                        <label class="search">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round">
                                <circle cx="11" cy="11" r="7" />
                                <path d="M21 21l-4.3-4.3" />
                            </svg>
                            <input type="text" id="cari" placeholder="Cari data...">
                        </label>
                        <a href="{{ url('/pemantauan/create') }}" class="btn">Tambah Formulir</a>
                    </div>
                </div>

                <div class="scroll">
                    <table id="tabel">
                        <thead>
                            <tr>
                                <th>No. Ref</th>
                                <th>Periode</th>
                                <th>Nama Petugas</th>
                                <th>Tanggal Pelaksanaan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($terbaru as $f)
                                @php
                                    $flat = collect($f->checklist ?? [])
                                        ->flatten()
                                        ->filter();
                                    $adaX = $flat->contains('X');

                                    $tglPertama = collect($f->minggu ?? [])
                                        ->pluck('tanggal')
                                        ->filter()
                                        ->first();
                                    try {
                                        $tglTampil = $tglPertama
                                            ? \Illuminate\Support\Carbon::parse($tglPertama)->translatedFormat('d F Y')
                                            : '-';
                                    } catch (\Throwable $e) {
                                        $tglTampil = $tglPertama ?: '-';
                                    }
                                @endphp
                                <tr>
                                    <td><b>{{ $f->no_ref ?: '-' }}</b></td>
                                    <td>{{ $f->nama_bulan ?: '-' }} {{ $f->tahun }}</td>
                                    <td>{{ $f->petugas_nama ?: '-' }}</td>
                                    <td>{{ $tglTampil }}</td>
                                    <td>
                                        @if ($flat->isEmpty())
                                            <span class="tag none">Belum diisi</span>
                                        @elseif ($adaX)
                                            <span class="tag bad">Ada temuan</span>
                                        @else
                                            <span class="tag ok">Normal</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="actions">
                                            <a href="{{ route('pemantauan.show', $f) }}"
                                                class="btn ghost sm">Lihat</a>
                                            <a href="{{ route('pemantauan.edit', $f) }}" class="btn sm">Edit</a>
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="empty">
                                        Belum ada formulir. Klik “Tambah Formulir”.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- ===== GRAFIK ===== --}}
            <section class="cols">
                <div class="card">
                    <div class="card-hd">
                        <div class="ttl">
                            <div class="ibox">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 20V10M10 20V4M16 20v-7M22 20H2" />
                                </svg>
                            </div>
                            <div>
                                <h2>Kondisi per Subject</h2>
                                <p>Akumulasi seluruh formulir</p>
                            </div>
                        </div>
                    </div>

                    @foreach ($perSubject as $s)
                        @php
                            $jml = $s['v'] + $s['x'];
                            $pv = $jml > 0 ? round(($s['v'] / $jml) * 100) : 0;
                            $px = $jml > 0 ? 100 - $pv : 0;
                        @endphp
                        <div class="row-s">
                            <div class="top">
                                {{ $s['nama'] }}
                                <span>
                                    @if ($jml > 0)
                                        {{ $s['v'] }} baik &middot; {{ $s['x'] }} kurang baik
                                    @else
                                        Belum ada data
                                    @endif
                                </span>
                            </div>
                            <div class="bar">
                                <i class="v" style="width:{{ $pv }}%"></i>
                                <i class="x" style="width:{{ $px }}%"></i>
                            </div>
                        </div>
                    @endforeach

                    <div class="legend">
                        <div><b style="background:var(--green)"></b>Kondisi Baik (V)</div>
                        <div><b style="background:var(--red)"></b>Kurang Baik (X)</div>
                    </div>
                </div>

                <div>
                    <div class="card">
                        <div class="card-hd">
                            <div class="ttl">
                                <div class="ibox green">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 12a9 9 0
