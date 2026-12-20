@extends('layouts.shell')
@section('title', 'Dashboard')
@section('judul', 'Dashboard')

@push('head')
    <style>
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 26px;
            margin-bottom: 30px;
        }

        .stat {
            background: #fff;
            border: 1px solid #e6e9f2;
            border-radius: 16px;
            padding: 22px 22px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
        }

        .stat .ic {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat .ic.b {
            background: #eaf1ff;
            color: #1b5cff;
        }

        .stat .ic.g {
            background: #e6f8ee;
            color: #12a150;
        }

        .stat .ic.y {
            background: #fff6dc;
            color: #e0a000;
        }

        .stat .ic.r {
            background: #ffecec;
            color: #e5383b;
        }

        .stat small {
            display: block;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .06em;
            color: #64748b;
            text-transform: uppercase;
        }

        .stat b {
            font-size: 24px;
            font-weight: 800;
        }

        .akt {
            background: #fff;
            border: 1px solid #e6e9f2;
            border-radius: 16px;
            padding: 26px 24px;
            width: 100%;
            max-width: 700px;
            box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
        }

        .akt h2 {
            margin: 0 0 20px;
            font-size: 18px;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .akt h2 svg {
            color: #1b5cff;
            width: 17px;
            height: 17px;
        }

        .it {
            display: flex;
            gap: 14px;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid #eef0f5;
        }

        .it:last-child {
            border: 0;
            margin: 0;
            padding: 0;
        }

        .it .ic {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #eaf1ff;
            color: #1b5cff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .it .ic svg {
            width: 15px;
            height: 15px;
        }

        .it p {
            margin: 0;
            font-size: 13px;
            font-weight: 600;
        }

        .it p a {
            color: #1b5cff;
            text-decoration: none;
        }

        .it small {
            color: #64748b;
            font-size: 11px;
        }

        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $p = [
            'doc' =>
                '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
            'cek' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4h6v3H9zM9 14l2 2 4-4"/>',
            'jam' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
            'warn' => '<path d="M12 4 2.5 20h19z"/><path d="M12 10v4M12 17h.01"/>',
        ];
        $s = fn($n) => '<svg class="i" viewBox="0 0 24 24">' . $p[$n] . '</svg>';
    @endphp

    <div class="stats">
        <div class="stat">
            <div class="ic b">{!! $s('doc') !!}</div>
            <div><small>Total Kategori</small><b>{{ $totalKategori }}</b></div>
        </div>
        <div class="stat">
            <div class="ic g">{!! $s('cek') !!}</div>
            <div><small>Jenis Formulir</small><b>{{ $jenisFormulir }}</b></div>
        </div>
        <div class="stat">
            <div class="ic y">{!! $s('jam') !!}</div>
            <div><small>Terisi (Bulan Ini)</small><b>{{ $terisiBulanIni }}</b></div>
        </div>
        <div class="stat">
            <div class="ic r">{!! $s('warn') !!}</div>
            <div><small>Total Pengguna</small><b>{{ $totalPengguna }}</b></div>
        </div>
    </div>

    <div class="akt">
        <h2>{!! $s('jam') !!} Aktivitas Terbaru</h2>
        @forelse ($aktivitas as $a)
            <div class="it">
                <div class="ic">{!! $s('doc') !!}</div>
                <div>
                    <p>Checklist Pemantauan <a
                            href="{{ route('pemantauan.show', $a) }}">{{ $a->no_ref ?: '#' . $a->id }}</a> ditambahkan</p>
                    <small>{{ $a->created_at?->locale('id')->diffForHumans() }} (Petugas: {{ $a->petugas_nama }})</small>
                </div>
            </div>
        @empty
            <p style="color:#94a3b8;font-size:13px">Belum ada aktivitas.</p>
        @endforelse
    </div>
@endsection
