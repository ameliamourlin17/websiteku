@extends('layouts.dashboard')
@section('title', 'Katalog Formulir')
@section('judul', 'Katalog Formulir')

@push('head')
    <style>
        .kat {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .kartu {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 19px;
            padding: 24px;
            text-decoration: none;
            color: inherit;
            display: flex;
            flex-direction: column;
            gap: 14px;
            box-shadow: 0 1px 4px rgba(16, 24, 40, .05);
            transition: .15s;
        }

        .kartu:hover {
            border-color: #b9cdfd;
            box-shadow: 0 7px 22px rgba(31, 95, 255, .10);
            transform: translateY(-2px);
        }

        .kartu h3 {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
        }

        .kartu p {
            margin: 0;
            font-size: 14px;
            color: var(--mut);
            line-height: 1.5;
            flex: 1;
        }

        .kartu .foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            font-weight: 700;
            color: var(--blue);
        }

        .chip {
            background: #eef0f4;
            color: #4b5563;
            border-radius: 8px;
            padding: 4px 11px;
            font-size: 13px;
            font-weight: 600;
        }

        @media (max-width:860px) {
            .kat {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <div class="head" style="margin-bottom:22px">
        <div class="ttl">
            <span class="ico"><x-ikon name="layers" :size="24" /></span>
            <div>
                <h2>Katalog Formulir</h2>
                <p>Pilih jenis formulir yang ingin dikelola</p>
            </div>
        </div>
    </div>

    <div class="kat">
        @forelse ($katalog as $k)
            <a class="kartu" href="{{ route($k['route']) }}">
                <span class="ico"><x-ikon :name="$k['icon'] ?? 'file'" :size="24" /></span>
                <h3>{{ $k['nama'] }}</h3>
                <p>{{ $k['deskripsi'] ?? '' }}</p>
                <div class="foot"><span class="chip">{{ $k['jumlah'] }} formulir</span><span>Buka <x-ikon name="right"
                            :size="16" style="vertical-align:-2px" /></span></div>
            </a>
        @empty
            <div class="kosong">Belum ada formulir terdaftar.</div>
        @endforelse
    </div>
@endsection
