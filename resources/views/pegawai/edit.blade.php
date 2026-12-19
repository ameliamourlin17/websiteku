@extends('layouts.app')
@section('title', 'Data Pegawai')

@section('content')
    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px">
            <h2 style="margin:0">Data Pegawai</h2>
            <a href="{{ route('pemantauan.create') }}" class="btn gray sm">← Kembali ke Formulir</a>
        </div>

        @if (session('sukses'))
            <div class="alert">{{ session('sukses') }}</div>
        @endif
        @if ($errors->any())
            <div class="err">
                <ul>
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <p class="muted" style="margin-top:0">Daftar ini menjadi pilihan dropdown "Nama" pada kolom Petugas di formulir.</p>

        <form action="{{ route('pegawai.store') }}" method="POST" class="grid g3"
            style="align-items:end; margin-bottom:22px">
            @csrf
            <div><label>Nama</label><input type="text" name="nama" required placeholder="Nama lengkap"></div>
            <div><label>NIPP</label><input type="text" name="nipp" placeholder="NIPP"></div>
            <div><label>Jabatan</label><input type="text" name="jabatan" placeholder="Jabatan"></div>
            <div><button class="btn orange">+ Tambah Pegawai</button></div>
        </form>

        <div class="scroll">
            <table class="list">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NIPP</th>
                        <th>Jabatan</th>
                        <th style="width:170px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pegawais as $p)
                        <tr>
                            <td><input form="u{{ $p->id }}" type="text" name="nama" value="{{ $p->nama }}"
                                    required></td>
                            <td><input form="u{{ $p->id }}" type="text" name="nipp"
                                    value="{{ $p->nipp }}"></td>
                            <td><input form="u{{ $p->id }}" type="text" name="jabatan"
                                    value="{{ $p->jabatan }}"></td>
                            <td style="white-space:nowrap">
                                <button form="u{{ $p->id }}" class="btn sm green">Simpan</button>
                                <button form="d{{ $p->id }}" class="btn sm red"
                                    onclick="return confirm('Hapus {{ e($p->nama) }}?')">Hapus</button>
                                <form id="u{{ $p->id }}" action="{{ route('pegawai.update', $p) }}" method="POST"
                                    style="display:none">
                                    @csrf @method('PUT')
                                </form>
                                <form id="d{{ $p->id }}" action="{{ route('pegawai.destroy', $p) }}"
                                    method="POST">
                                    @csrf @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="muted">Belum ada pegawai. Tambahkan di atas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
