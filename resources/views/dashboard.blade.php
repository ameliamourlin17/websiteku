@extends('layouts.app')

@section('title', 'Dashboard Pemantauan')

@push('head')
    <style>
        body {
            background: #f7f8fc !important;
        }

        .dash {
            max-width: 1240px;
            margin: 0 auto;
            padding: 28px 14px 50px;
            font-family: Inter, 'Segoe UI', system-ui, -apple-system, Arial, sans-serif;
            color: #111827;
        }

        .dash svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
            flex-shrink: 0;
        }

        .dash .back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 22px;
        }

        .dash .back svg {
            width: 15px;
            height: 15px;
        }

        .dash .card {
            background: #fff;
            border: 1px solid #e6e9f2;
            border-radius: 22px;
            padding: 34px 34px 30px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, .05);
            margin-bottom: 56px;
        }

        /* ---- header kartu ---- */
        .dash .head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }

        .dash .judul {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .dash .judul .ikon {
            width: 66px;
            height: 66px;
            border-radius: 18px;
            background: #fff;
            border: 1px solid #e6e9f2;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .06);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #e8890c;
        }

        .dash .judul .ikon svg {
            width: 28px;
            height: 28px;
        }

        .dash .judul h1 {
            margin: 0;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -.01em;
        }

        .dash .judul p {
            margin: 4px 0 0;
            font-size: 14px;
            color: #64748b;
        }

        .dash .tools {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .dash .search {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 262px;
            height: 42px;
            box-sizing: border-box;
            background: #f6f7fb;
            border: 1px solid #e6e9f2;
            border-radius: 12px;
            padding: 0 14px;
            color: #94a3b8;
            margin: 0;
        }

        .dash .search input {
            flex: 1;
            min-width: 0;
            border: 0;
            outline: 0;
            background: transparent;
            font-size: 14px;
            color: #111827;
            font-family: inherit;
        }

        .dash .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 42px;
            padding: 0 20px;
            border: 0;
            border-radius: 12px;
            background: #1b5cff;
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            font-family: inherit;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .dash .btn:hover {
            background: #0f4be0;
        }

        /* ---- baris formulir ---- */
        .dash .row {
            display: grid;
            grid-template-columns: 1.15fr 1.15fr 1.7fr 1.5fr .6fr auto;
            align-items: center;
            gap: 14px;
            background: #fff;
            border: 1px solid #eceff5;
            border-radius: 16px;
            padding: 16px 18px;
            box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
            margin-bottom: 14px;
        }

        .dash .row small {
            display: block;
            font-size: 12px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .dash .row b {
            display: block;
            font-size: 16px;
            font-weight: 700;
            color: #111827;
        }

        .dash .acts {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .dash .ibtn {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
        }

        .dash .ibtn svg {
            width: 17px;
            height: 17px;
        }

        .dash .ibtn.blue {
            background: #eaf1ff;
            color: #1b5cff;
        }

        .dash .ibtn.amber {
            background: #fff6dc;
            color: #f0a000;
        }

        .dash .ibtn.green {
            background: #e6f8ee;
            color: #12a150;
        }

        .dash .ibtn.red {
            background: #ffecec;
            color: #e5383b;
        }

        .dash .kosong {
            text-align: center;
            color: #94a3b8;
            padding: 22px 0;
            font-size: 14px;
        }

        /* ---- data penandatangan ---- */
        .dash .card.ttd {
            padding: 30px 26px 26px;
        }

        .dash .ttd .head2 {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 22px;
        }

        .dash .ttd .head2 .ikon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #eaf1ff;
            color: #1b5cff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dash .ttd .head2 h2 {
            margin: 0;
            font-size: 19px;
            font-weight: 800;
        }

        .dash .ttd-form {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 14px;
            align-items: end;
            margin-bottom: 20px;
        }

        .dash .ttd-form label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .06em;
            color: #64748b;
            margin-bottom: 8px;
            text-transform: uppercase;
        }

        .dash .ttd-form label i {
            color: #e5383b;
            font-style: normal;
        }

        .dash .fld {
            position: relative;
        }

        .dash .fld svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 15px;
            height: 15px;
            color: #94a3b8;
        }

        .dash .fld input {
            width: 100%;
            box-sizing: border-box;
            height: 42px;
            background: #f6f7fb;
            border: 1px solid #e0e4ee;
            border-radius: 10px;
            padding: 0 14px 0 40px;
            font-size: 14px;
            font-family: inherit;
            color: #111827;
            outline: 0;
        }

        .dash .fld input:focus {
            border-color: #1b5cff;
            background: #fff;
        }

        .dash .ttd-form .btn {
            height: 42px;
            padding: 0 28px;
            border-radius: 10px;
        }

        .dash .pg {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #f8f9fc;
            border: 1px solid #eceff5;
            border-radius: 12px;
            padding: 14px 14px 14px 14px;
            margin-bottom: 10px;
        }

        .dash .pg .info {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .dash .pg .info b {
            font-size: 15px;
            font-weight: 700;
            margin-right: 2px;
        }

        .dash .chip {
            display: inline-block;
            background: #e5e7eb;
            color: #4b5563;
            border-radius: 999px;
            padding: 4px 11px;
            font-size: 12px;
            font-weight: 600;
        }

        .dash .pg .ibtn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
        }

        .dash .pg .ibtn.amber {
            background: #fff3cf;
        }

        .dash .pg .ibtn.red {
            background: #ffe6e6;
        }

        .dash .err {
            background: #ffecec;
            color: #b42318;
            border-radius: 12px;
            padding: 10px 14px;
            margin-bottom: 16px;
            font-size: 13px;
        }

        @media (max-width: 980px) {
            .dash .row {
                grid-template-columns: 1fr 1fr;
            }

            .dash .ttd-form {
                grid-template-columns: 1fr;
            }

            .dash .tools {
                width: 100%;
            }

            .dash .search {
                flex: 1;
                width: auto;
            }
        }
    </style>
@endpush

@section('content')
    @use('App\Models\PemantauanForm', 'F')
    @php
        $ikon = [
            'panah' => '<path d="M19 12H5M11 18l-6-6 6-6"/>',
            'server' =>
                '<rect x="3" y="4" width="18" height="6" rx="2"/><rect x="3" y="14" width="18" height="6" rx="2"/><path d="M7 7h.01M7 17h.01"/>',
            'cari' => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
            'mata' => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
            'pensil' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
            'printer' =>
                '<path d="M6 9V2h12v7"/><rect x="6" y="14" width="12" height="8"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>',
            'sampah' => '<path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v6M14 11v6"/>',
            'orang' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
            'kartu' =>
                '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="8.5" cy="11" r="1.8"/><path d="M13 10h5M13 14h5M6 16c.6-1.2 1.6-1.8 2.5-1.8S10.4 14.8 11 16"/>',
            'tas' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V4h6v3"/>',
        ];
        $svg = fn($n) => '<svg viewBox="0 0 24 24">' . $ikon[$n] . '</svg>';
    @endphp

    <div class="dash">

        <a class="back" href="{{ route('dashboard') }}">{!! $svg('panah') !!} Kembali ke Katalog</a>

        @if ($errors->any())
            <div class="err">
                @foreach ($errors->all() as $e)
                    {{ $e }}
                    <br>
                @endforeach
            </div>
        @endif

        {{-- ===== DAFTAR FORMULIR ===== --}}
        <div class="card">
            <div class="head">
                <div class="judul">
                    <div class="ikon">{!! $svg('server') !!}</div>
                    <div>
                        <h1>Monitoring Ruang Jaringan</h1>
                        <p>Daftar semua formulir monitoring ruang jaringan</p>
                    </div>
                </div>

                <div class="tools">
                    <form class="search" method="GET" action="{{ route('dashboard') }}">
                        {!! $svg('cari') !!}
                        <input type="text" name="q" value="{{ $q }}" placeholder="Cari data...">
                    </form>
                    <a class="btn" href="{{ route('pemantauan.create') }}">Tambah Formulir</a>
                </div>
            </div>

            @forelse ($forms as $f)
                @php
                    $filled = collect($f->checklist ?? [])
                        ->flatten()
                        ->filter()
                        ->count();
                    $tgl = $f->tanggal
                        ? $f->tanggal->format('d') . ' ' . F::BULAN[$f->tanggal->month] . ' ' . $f->tanggal->format('Y')
                        : '-';
                @endphp
                <div class="row">
                    <div><small>No. Ref</small><b>{{ $f->no_ref ?: '-' }}</b></div>
                    <div><small>Bulan</small><b>{{ trim((F::BULAN[$f->bulan] ?? '-') . ' ' . $f->tahun) }}</b></div>
                    <div><small>Nama Petugas</small><b>{{ $f->petugas_nama ?: '-' }}</b></div>
                    <div><small>Tgl Pelaksanaan</small><b>{{ $tgl }}</b></div>
                    <div><small>Items</small><b>{{ $filled }}</b></div>
                    <div class="acts">
                        <a class="ibtn blue" title="Lihat"
                            href="{{ route('pemantauan.show', $f) }}">{!! $svg('mata') !!}</a>
                        <a class="ibtn amber" title="Edit"
                            href="{{ route('pemantauan.edit', $f) }}">{!! $svg('pensil') !!}</a>
                        <a class="ibtn green" title="Print" target="_blank"
                            href="{{ route('pemantauan.show', ['pemantauan' => $f, 'cetak' => 1]) }}">{!! $svg('printer') !!}</a>
                        <form method="POST" action="{{ route('pemantauan.destroy', $f) }}"
                            onsubmit="return confirm('Hapus formulir ini?')" style="margin:0">
                            @csrf @method('DELETE')
                            <button class="ibtn red" title="Hapus" type="submit">{!! $svg('sampah') !!}</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="kosong">Belum ada formulir. Klik "Tambah Formulir" untuk membuat.</div>
            @endforelse

            <div>{{ $forms->links() }}</div>
        </div>

        {{-- ===== DATA PENANDATANGAN ===== --}}
        <div class="card ttd" id="penandatangan">
            <div class="head2">
                <div class="ikon">{!! $svg('pensil') !!}</div>
                <h2>Data Penandatangan Formulir</h2>
            </div>

            <form class="ttd-form" method="POST" action="{{ route('pegawai.store') }}">
                @csrf
                <div>
                    <label>Nama <i>*</i></label>
                    <div class="fld">{!! $svg('orang') !!}<input name="nama" value="{{ old('nama') }}"
                            placeholder="Nama" required></div>
                </div>
                <div>
                    <label>NIPP <i>*</i></label>
                    <div class="fld">{!! $svg('kartu') !!}<input name="nipp" value="{{ old('nipp') }}"
                            placeholder="NIPP" required></div>
                </div>
                <div>
                    <label>Jabatan</label>
                    <div class="fld">{!! $svg('tas') !!}<input name="jabatan" value="{{ old('jabatan') }}"
                            placeholder="Jabatan"></div>
                </div>
                <button class="btn" type="submit">Tambah</button>
            </form>

            @forelse ($pegawai as $p)
                <div class="pg">
                    <div class="info">
                        <b>{{ $p->nama }}</b>
                        <span class="chip">NIPP: {{ $p->nipp }}</span>
                        @if ($p->jabatan)
                            <span class="chip">{{ $p->jabatan }}</span>
                        @endif
                    </div>
                    <div class="acts" style="gap:8px">
                        <a class="ibtn amber" title="Edit"
                            href="{{ route('pegawai.edit', $p->id) }}">{!! $svg('pensil') !!}</a>
                        <form method="POST" action="{{ route('pegawai.destroy', $p->id) }}"
                            onsubmit="return confirm('Hapus data ini?')" style="margin:0">
                            @csrf @method('DELETE')
                            <button class="ibtn red" title="Hapus" type="submit">{!! $svg('sampah') !!}</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="kosong">Belum ada data penandatangan.</div>
            @endforelse
        </div>
    </div>
@endsection
