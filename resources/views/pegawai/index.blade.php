@extends('layouts.app')
@section('title', 'Data Pegawai')

@section('content')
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

    <div class="card">
        <h2>Tambah Pegawai</h2>
        <form action="{{ route('pegawai.store') }}" method="POST">
            @csrf
            <div class="grid g3">
                <div>
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
                </div>
                <div>
                    <label for="jabatan">Jabatan</label>
                    <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan') }}" required>
                </div>
                <div>
                    <label for="nipp">NIPP</label>
                    <input type="text" id="nipp" name="nipp" value="{{ old('nipp') }}">
                </div>
            </div>
            <div style="margin-top:14px">
                <button class="btn orange">+ Simpan Pegawai</button>
            </div>
        </form>
    </div>

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <h2 style="margin:0">Daftar Pegawai</h2>
            <a href="{{ route('pemantauan.create') }}" class="btn gray">Kembali ke Formulir</a>
        </div>
        <div class="scroll">
            <table class="list">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Jabatan</th>
                        <th>NIPP</th>
                        <th style="width:160px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pegawai as $p)
                        <tr>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->jabatan }}</td>
                            <td>{{ $p->nipp ?: '-' }}</td>
                            <td>
                                <a class="btn sm gray" href="{{ route('pegawai.edit', $p) }}">Edit</a>
                                <form action="{{ route('pegawai.destroy', $p) }}" method="POST" style="display:inline"
                                    onsubmit="return confirm('Hapus pegawai ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn sm red">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="muted">Belum ada pegawai. Tambahkan lewat form di atas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
