@extends('layouts.app')
@section('title', $pegawai->exists ? 'Edit Pegawai' : 'Tambah Pegawai')

@section('content')
    <div class="card" style="max-width:560px">
        <h2>{{ $pegawai->exists ? 'Edit Pegawai' : 'Tambah Pegawai' }}</h2>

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

        <form method="POST" action="{{ $pegawai->exists ? route('pegawai.update', $pegawai) : route('pegawai.store') }}">
            @csrf
            @if ($pegawai->exists)
                @method('PUT')
            @endif

            <div class="grid" style="gap:14px">
                <div>
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $pegawai->nama) }}" required>
                </div>
                <div>
                    <label for="nipp">NIPP</label>
                    <input type="text" id="nipp" name="nipp" value="{{ old('nipp', $pegawai->nipp) }}" required>
                </div>
                <div>
                    <label for="jabatan">Jabatan</label>
                    <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan', $pegawai->jabatan) }}">
                </div>
            </div>

            <div style="margin-top:18px; display:flex; gap:10px">
                <button type="submit" class="btn green">Simpan</button>
                <a href="{{ route('dashboard') }}#penandatangan" class="btn gray">Batal</a>
            </div>
        </form>
    </div>
@endsection
