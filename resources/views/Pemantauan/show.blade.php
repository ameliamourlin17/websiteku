@extends('layouts.app')
@section('title', 'Log Pemantauan Ruang Jaringan KAI')

@push('head')
    @include('pemantauan._css')
@endpush

@section('bare')
    <div class="toolbar no-print">
        <span>{{ session('sukses') }}</span>
        <div class="act">
            <a href="{{ route('dashboard') }}" class="btn red">Kembali</a>
            <a href="{{ route('pemantauan.edit', $form) }}" class="btn gray">Edit</a>
            <button type="button" class="btn green" onclick="window.print()">Print PDF</button>
        </div>
    </div>

    @include('pemantauan._kertas', ['edit' => false])

    {{-- Tombol cetak di dashboard: buka halaman ini lalu langsung tampilkan kotak Print --}}
    @if (request('cetak'))
        <script>
            window.addEventListener('load', function() {
                setTimeout(function() {
                    window.print();
                }, 300);
            });
        </script>
    @endif
@endsection
