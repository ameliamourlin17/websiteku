@extends('layouts.app')
@section('title', 'Dashboard Formulir')

@use('App\Models\PemantauanForm', 'F')

@push('head')
    <style>
        .dash .alert {
            border-radius: 12px;
        }

        .dash .panel {
            background: #fff;
            border: 1px solid #e5e9f2;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 1px 3px rgba(16, 24, 40, .06);
            margin-bottom: 28px;
        }

        .dash .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .dash .title-wrap {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .dash .ico-box {
            width: 62px;
            height: 62px;
            display: grid;
            place-items: center;
            border: 1px solid #e5e9f2;
            border-radius: 16px;
            background: #fff;
            color: #f59e0b;
            box-shadow: 0 2px 6px rgba(16, 24, 40, .08);
        }

        .dash .ico-box .ik {
            width: 28px;
            height: 28px;
        }

        .dash h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            color: #111827;
        }

        .dash .sub {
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
            position: relative;
        }

        .dash .search .ik {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            color: #94a3b8;
        }

        .dash .search input {
            width: 260px;
            padding: 11px 12px 11px 38px;
            border: 1px solid #e5e9f2;
            border-radius: 10px;
            background: #f8fafc;
            font: inherit;
        }

        .dash .btn-primary {
            display: inline-block;
            border: 0;
            border-radius: 10px;
            padding: 11px 18px;
            background: #1d5cff;
            color: #fff;
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .dash .btn-primary:hover {
            background: #1448d6;
        }

        /* baris formulir */
        .dash .row {
            display: grid;
            grid-template-columns: 1.1fr 1.1fr 1.2fr 1.4fr .7fr auto;
            align-items: center;
            gap: 16px;
            padding: 16px 20px;
            margin-bottom: 12px;
            background: #fff;
            border: 1px solid #e5e9f2;
            border-radius: 14px;
            box-shadow: 0 2px 6px rgba(16, 24, 40, .06);
        }

        .dash .lbl {
            display: block;
            margin-bottom: 4px;
            font-size: 12px;
            font-weight: 400;
            color: #64748b;
        }

        .dash .val {
            font-size: 15px;
            font-weight: 700;
            color: #111827;
            word-break: break-word;
        }

        .dash .acts {
            display: flex;
            gap: 10px;
        }

        .dash .acts form {
            margin: 0;
        }

        .dash .ibtn {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border: 0;
            border-radius: 10px;
            cursor: pointer;
            text-decoration: none;
        }

        .dash .ibtn.blue {
            background: #eaf1ff;
            color: #1d5cff;
        }

        .dash .ibtn.amber {
            background: #fff6dc;
            color: #e0a100;
        }

        .dash .ibtn.green {
            background: #e6f8ee;
            color: #12a150;
        }

        .dash .ibtn.red {
            background: #fdeceb;
            color: #e03131;
        }

        .dash .ik {
            width: 18px;
            height: 18px;
        }

        .dash .kosong {
            padding: 28px;
            text-align: center;
            color: #64748b;
            border: 1px dashed #d9dfeb;
            border-radius: 14px;
        }

        .dash .paging {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 16px;
            font-size: 14px;
            color: #64748b;
        }

        /* data penandatangan */
        .dash .sec-head {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }

        .dash .sec-ico {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: #eaf1ff;
            color: #1d5cff;
        }

        .dash .sec-head h2 {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            color: #111827;
        }

        .dash .ttd-form {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            align-items: end;
            gap: 14px;
            margin-bottom: 22px;
        }

        .dash .ttd-form label {
            margin-bottom: 6px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
            color: #475569;
        }

        .dash .ttd-form label i {
            color: #e03131;
            font-style: normal;
        }

        .dash .field {
            position: relative;
        }

        .dash .field .ik {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #94a3b8;
        }

        .dash .field input {
            width: 100%;
            padding: 12px 12px 12px 38px;
            border: 1px solid #d9dfeb;
            border-radius: 10px;
            background: #f8fafc;
            font: inherit;
        }

        .dash .pg {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            margin-bottom: 10px;
            background: #f8fafc;
            border: 1px solid #e5e9f2;
            border-radius: 12px;
        }

        .dash .pg .info {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .dash .pg .nama {
            font-weight: 700;
            color: #111827;
        }

        .dash .chip {
            padding: 4px 10px;
            border-radius: 999px;
            background: #e5e9f2;
            color: #475569;
            font-size: 12px;
        }

        .dash .pg .ibtn {
            width: 36px;
            height: 36px;
        }

        @media (max-width: 900px) {
            .dash .row {
                grid-template-columns: 1fr 1fr;
            }

            .dash .row .acts {
                grid-column: 1 / -1;
            }

            .dash .ttd-form {
                grid-template-columns: 1fr;
            }

            .dash .search input {
                width: 100%;
            }

            .dash .tools {
                width: 100%;
                flex-wrap: wrap;
            }
        }
    </style>
@endpush

@php
    $ikon = fn(
        string $isi,
    ) => '<svg class="ik" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' .
        $isi .
        '</svg>';

    $svg = [
        'papan' =>
            '<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="m9 14 2 2 4-4"/>',
        'cari' => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
        'mata' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
        'pensil' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
        'printer' =>
            '<polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/>',
        'sampah' =>
            '<polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>',
        'orang' => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'kartu' =>
            '<rect x="2" y="5" width="20" height="14" rx="2"/><circle cx="8" cy="12" r="2"/><path d="M13 10h5M13 14h5"/>',
        'tas' =>
            '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>',
    ];

    $totalItem = count(F::SUBJECTS) * F::JUMLAH_MINGGU;
@endphp

@section('content')
    <div class="dash">

        @if (session('sukses'))
            <div class="alert">{{ session('sukses') }}</div>
        @endif

        {{-- ===== DAFTAR FORMULIR ===== --}}
        <section class="panel">
            <div class="panel-head">
                <div class="title-wrap">
                    <div class="ico-box">{!! $ikon($svg['papan']) !!}</div>
                    <div>
                        <h1>Monitoring Ruang Jaringan</h1>
                        <p class="sub">Daftar semua formulir checklist pemantauan ruang perangkat jaringan kantor IT</p>
                    </div>
                </div>

                <div class="tools">
                    <form method="GET" action="{{ route('dashboard') }}" class="search">
                        {!! $ikon($svg['cari']) !!}
                        <input type="text" name="q" value="{{ $q }}" placeholder="Cari data...">
                    </form>
                    <a href="{{ route('pemantauan.create') }}" class="btn-primary">Tambah Formulir</a>
                </div>
            </div>

            @forelse ($forms as $f)
                @php
                    $terisi = collect($f->checklist ?? [])
                        ->flatten()
                        ->filter()
                        ->count();
                    $tglPelaksanaan = $f->tanggal
                        ? $f->tanggal->format('d') . ' ' . F::BULAN[$f->tanggal->month] . ' ' . $f->tanggal->format('Y')
                        : '-';
                @endphp
                <div class="row">
                    <div>
                        <span class="lbl">No. Ref</span>
                        <span class="val">{{ $f->no_ref ?: '-' }}</span>
                    </div>
                    <div>
                        <span class="lbl">Bulan</span>
                        <span class="val">{{ $f->bulan ? F::BULAN[$f->bulan] . ' ' . $f->tahun : '-' }}</span>
                    </div>
                    <div>
                        <span class="lbl">Nama Petugas</span>
                        <span class="val">{{ $f->petugas_nama ?: '-' }}</span>
                    </div>
                    <div>
                        <span class="lbl">Tgl Pelaksanaan</span>
                        <span class="val">{{ $tglPelaksanaan }}</span>
                    </div>
                    <div>
                        <span class="lbl">Items</span>
                        <span class="val">{{ $terisi }}/{{ $totalItem }}</span>
                    </div>
                    <div class="acts">
                        <a href="{{ route('pemantauan.show', $f) }}" class="ibtn blue"
                            title="Lihat">{!! $ikon($svg['mata']) !!}</a>
                        <a href="{{ route('pemantauan.edit', $f) }}" class="ibtn amber"
                            title="Edit">{!! $ikon($svg['pensil']) !!}</a>
                        <a href="{{ route('pemantauan.show', ['pemantauan' => $f, 'cetak' => 1]) }}" target="_blank"
                            class="ibtn green" title="Cetak">{!! $ikon($svg['printer']) !!}</a>
                        <form action="{{ route('pemantauan.destroy', $f) }}" method="POST"
                            onsubmit="return confirm('Hapus formulir ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ibtn red" title="Hapus">{!! $ikon($svg['sampah']) !!}</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="kosong">
                    {{ $q !== '' ? 'Tidak ada formulir yang cocok dengan pencarian.' : 'Belum ada formulir. Klik “Tambah Formulir”.' }}
                </div>
            @endforelse

            @if ($forms->hasPages())
                <div class="paging">
                    @if ($forms->previousPageUrl())
                        <a class="btn sm gray" href="{{ $forms->previousPageUrl() }}">‹ Sebelumnya</a>
                    @endif
                    <span>Halaman {{ $forms->currentPage() }} dari {{ $forms->lastPage() }}</span>
                    @if ($forms->nextPageUrl())
                        <a class="btn sm gray" href="{{ $forms->nextPageUrl() }}">Berikutnya ›</a>
                    @endif
                </div>
            @endif
        </section>

        {{-- ===== DATA PENANDATANGAN FORMULIR ===== --}}
        <section class="panel" id="penandatangan">
            <div class="sec-head">
                <div class="sec-ico">{!! $ikon($svg['pensil']) !!}</div>
                <h2>Data Penandatangan Formulir</h2>
            </div>

            @if ($errors->any())
                <div class="err">
                    <b>Periksa kembali isian Anda:</b>
                    <ul>
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('pegawai.store') }}" class="ttd-form">
                @csrf
                <div>
                    <label>Nama <i>*</i></label>
                    <div class="field">
                        {!! $ikon($svg['orang']) !!}
                        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama" required>
                    </div>
                </div>
                <div>
                    <label>NIPP <i>*</i></label>
                    <div class="field">
                        {!! $ikon($svg['kartu']) !!}
                        <input type="text" name="nipp" value="{{ old('nipp') }}" placeholder="NIPP" required>
                    </div>
                </div>
                <div>
                    <label>Jabatan</label>
                    <div class="field">
                        {!! $ikon($svg['tas']) !!}
                        <input type="text" name="jabatan" value="{{ old('jabatan') }}" placeholder="Jabatan">
                    </div>
                </div>
                <button type="submit" class="btn-primary">Tambah</button>
            </form>

            @forelse ($pegawai as $p)
                <div class="pg">
                    <div class="info">
                        <span class="nama">{{ $p->nama }}</span>
                        <span class="chip">NIPP: {{ $p->nipp }}</span>
                        @if ($p->jabatan)
                            <span class="chip">{{ $p->jabatan }}</span>
                        @endif
                    </div>
                    <div class="acts">
                        <a href="{{ route('pegawai.edit', $p) }}" class="ibtn amber"
                            title="Edit">{!! $ikon($svg['pensil']) !!}</a>
                        <form action="{{ route('pegawai.destroy', $p) }}" method="POST"
                            onsubmit="return confirm('Hapus penandatangan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ibtn red" title="Hapus">{!! $ikon($svg['sampah']) !!}</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="kosong">Belum ada penandatangan. Isi form di atas lalu klik “Tambah”.</div>
            @endforelse
        </section>
    </div>
@endsection
