@extends('layouts.shell')

@section('title', 'Monitoring Ruang Jaringan')
@section('judul', 'Monitoring Ruang Jaringan')

@push('head')
    @include('pemantauan._dash_css')
@endpush

@section('content')
    @use('App\Models\PemantauanForm', 'F')
    @php
        $ikon = [
            'panah' => '<path d="M19 12H5M11 18l-6-6 6-6"/>',
            'kotak' => '<path d="M12 3 3 7.5v9L12 21l9-4.5v-9z"/><path d="M3 7.5 12 12l9-4.5M12 12v9"/>',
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
            'cek' => '<path d="M5 12.5l4.5 4.5L19 7.5"/>',
            'x' => '<path d="M6 6l12 12M18 6 6 18"/>',
        ];
        $svg = fn($n) => '<svg viewBox="0 0 24 24">' . $ikon[$n] . '</svg>';
        $totalItem = count(F::SUBJECTS) * F::JUMLAH_MINGGU;
    @endphp

    <div class="dash">
        <a class="back" href="{{ route('formulir.index') }}">{!! $svg('panah') !!} Kembali ke Katalog</a>

        @if ($errors->any())
            <div class="err">
                @foreach ($errors->all() as $e)
                    {{ $e }}<br>
                @endforeach
            </div>
        @endif

        @include('pemantauan._dash_formulir')
        @include('pemantauan._dash_penandatangan')
    </div>
@endsection
