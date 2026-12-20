@extends('layouts.app')

@section('title', 'Dashboard Pemantauan')

@push('head')
    <style>
        .dash {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 12px 40px;
            font-family: Arial, Helvetica, sans-serif;
            color: #1e293b;
        }

        .dash .card {
            background: #fff;
            border-radius: 20px;
            padding: 22px 24px;
            margin-bottom: 22px;
            box-shadow: 0 2px 14px rgba(15, 23, 42, .08);
        }

        .dash .head {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
        }

        .dash .head .logo {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: #1d5cff;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dash .head h1 {
            margin: 0;
            font-size: 20px;
        }

        .dash .head p {
            margin: 2px 0 0;
            font-size: 12px;
            color: #64748b;
        }

        .dash svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .dash .bar {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
        }

        .dash .search {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 0 12px;
            color: #94a3b8;
        }

        .dash .search input {
            flex: 1;
            border: 0;
            outline: 0;
            padding: 11px 0;
            font-size: 14px;
            background: transparent;
        }

        .dash .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #1d5cff;
            color: #fff;
            border: 0;
            border-radius: 12px;
            padding: 0 18px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            height: 42px;
        }

        .dash .row {
            display: grid;
            grid-template-columns: 1.1fr 1.1fr 1.2fr 1.4fr .7fr auto;
            gap: 12px;
            align-items: center;
            border: 1px solid #e8edf5;
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 10px;
            font-size: 13px;
        }

        .dash .row small {
            display: block;
            color: #94a3b8;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: .04em;
            margin-bottom: 2px;
        }

        .dash .row b {
            font-size: 14px;
        }

        .dash .acts {
            display: flex;
            gap: 6px;
        }

        .dash .ibtn {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            text-decoration: none;
        }

        .dash .ibtn.blue {
            background: #e8efff;
            color: #1d5cff;
        }

        .dash .ibtn.amber {
            background: #fff4dc;
            color: #d98a00;
        }

        .dash .ibtn.green {
            background: #e1f7ea;
            color: #14a44d;
        }

        .dash .ibtn.red {
            background: #fde7e7;
            color: #e03131;
        }

        .dash .kosong {
            text-align: center;
            color: #94a3b8;
            padding: 24px 0;
            font-size: 13px;
        }

        .dash .ttd-form {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 12px;
            align-items: end;
            margin-bottom: 16px;
        }

        .dash .ttd-form label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 4px;
        }

        .dash .ttd-form input {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 10px 12px;
            font-size: 14px;
        }

        .dash .pg {
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid #e8edf5;
            border-radius: 14px;
            padding: 10px 14px;
            margin-bottom: 8px;
        }

        .dash .pg .ava {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e8efff;
            color: #1d5cff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .dash .pg .info {
            flex: 1;
        }

        .dash .pg .info b {
            font-size: 14px;
        }

        .dash .chip {
            display: inline-block;
            background: #f1f5f9;
            color: #475569;
            border-radius: 999px;
            padding: 2px 10px;
            font-size: 11px;
            margin-right: 6px;
            margin-top: 4px;
        }

        .dash .err {
            background: #fde7e7;
            color: #b42318;
            border-radius: 12px;
            padding: 10px 14px;
            margin-bottom: 14px;
            font-size: 13px;
        }

        @media (max-width: 900px) {
            .dash .row {
                grid-template-columns: 1fr 1fr;
            }

            .dash .ttd-form {
                grid-template-columns: 1fr;
            }

            .dash .bar {
                flex-direction: column;
            }
        }
    </style>
@endpush

@section('content')
    @use('App\Models\PemantauanForm', 'F')
    @php
        $ikon = [
            'papan' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 9h8M8 13h8M8 17h4"/>',
            'cari' => '<circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/>',
            'mata' => '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
            'pensil' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/>',
            'printer' =>
                '<path d="M6 9V2h12v7"/><rect x="6" y="14" width="12" height="8"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>',
            'sampah' => '<path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/>',
            'orang' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
            'kartu' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18"/>',
            'tas' => '<rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V4h6v3"/>',
            'plus' => '<path d="M12 5v14M5 12h14"/>',
        ];
        $svg = fn($n) => '<svg viewBox="0 0 24 24">' . $ikon[$n] . '</svg>';
        $totalItem = count(F::SUBJECTS) * F::JUMLAH_MINGGU;
    @endphp

    <div class="dash">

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
                <div class="logo">{!! $svg('papan') !!}</div>
                <div>
                    <h1>Monitoring Ruang Jaringan</h1>
                    <p>Checklist pemantauan ruang perangkat jaringan kantor IT</p>
                </div>
            </div>

            <div class="bar">
                <form class="search" method="GET" action="{{ route('dashboard') }}">
                    {!! $svg('cari') !!}
                    <input type="text" name="q" value="{{ $q }}" placeholder="Cari data...">
                </form>
                <a class="btn" href="{{ route('pemantauan.create') }}">{!! $svg('plus') !!} Tambah Formulir</a>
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
                    <div><small>Bulan</small>{{ (F::BULAN[$f->bulan] ?? '-') . ' ' . $f->tahun }}</div>
                    <div><small>Nama Petugas</small>{{ $f->petugas_nama ?: '-' }}</div>
                    <div><small>Tgl Pelaksanaan</small>{{ $tgl }}</div>
                    <div><small>Items</small>{{ $filled }}/{{ $totalItem }}</div>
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
        <div class="card" id="penandatangan">
            <div class="head">
                <div class="logo">{!! $svg('kartu') !!}</div>
                <div>
                    <h1>Data Penandatangan Formulir</h1>
                    <p>Nama yang muncul di dropdown Mengetahui &amp; Petugas</p>
                </div>
            </div>

            <form class="ttd-form" method="POST" action="{{ route('pegawai.store') }}">
                @csrf
                <div><label>NAMA *</label><input name="nama" value="{{ old('nama') }}" required></div>
                <div><label>NIPP *</label><input name="nipp" value="{{ old('nipp') }}" required></div>
                <div><label>JABATAN</label><input name="jabatan" value="{{ old('jabatan') }}"></div>
                <button class="btn" type="submit">{!! $svg('plus') !!} Tambah</button>
            </form>

            @forelse ($pegawai as $p)
                <div class="pg">
                    <div class="ava">{!! $svg('orang') !!}</div>
                    <div class="info">
                        <b>{{ $p->nama }}</b><br>
                        <span class="chip">NIPP: {{ $p->nipp }}</span>
                        @if ($p->jabatan)
                            <span class="chip">{{ $p->jabatan }}</span>
                        @endif
                    </div>
                    <div class="acts">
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
