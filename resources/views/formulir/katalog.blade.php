@extends('layouts.shell')
@section('title', 'Kategori Formulir')
@section('judul', 'Kategori Formulir')

@push('head')
    <style>
        .kt {
            display: grid;
            grid-template-columns: 2.2fr 1fr 2fr 1.4fr 1fr 1fr auto;
            gap: 16px;
            align-items: center;
            background: #fff;
            border: 1px solid #e6e9f2;
            border-radius: 14px;
            padding: 14px 18px;
            box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
        }

        .kt small {
            display: block;
            font-size: 11px;
            color: #64748b;
            margin-bottom: 2px;
        }

        .kt b {
            font-size: 13px;
            font-weight: 700;
        }

        .kt .r {
            text-align: right;
        }

        .kt .e {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #fff6dc;
            color: #e0a000;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        @media (max-width: 1000px) {
            .kt {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
@endpush

@section('content')
    @use('App\Models\PemantauanForm', 'F')
    <a class="kt" href="{{ route('formulir.monitoring') }}" style="color:inherit;text-decoration:none">
        <div><small>Formulir</small><b>{{ implode(' ', F::DOKUMEN['judul']) }}</b></div>
        <div><small>Kategori</small><b>Terbatas</b></div>
        <div><small>No Dokumen</small><b>{{ F::DOKUMEN['nomor'] }}</b></div>
        <div><small>Tanggal</small><b>{{ F::DOKUMEN['tanggal'] }}</b></div>
        <div><small>Versi</small><b>{{ F::DOKUMEN['revisi'] }}</b></div>
        <div class="r"><small>Total Data</small><b>{{ $total }} Formulir</b></div>
        <span class="e"><svg class="i" viewBox="0 0 24 24">
                <path d="M12 20h9" />
                <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z" />
            </svg></span>
    </a>
@endsection
