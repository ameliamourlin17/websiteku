@extends('layouts.dashboard')
@section('title', 'Pemantauan Ruang Jaringan')
@section('judul', 'Pemantauan Ruang Jaringan Formulir Checklist')

@push('head')
    <style>
        .gt {
            display: grid;
            grid-template-columns: 1.15fr 1fr 1.1fr 1.1fr 156px;
            gap: 14px;
            align-items: center;
        }

        .thead {
            padding: 0 17px 17px;
            margin-bottom: 14px;
            border-bottom: 1px solid #eceef3;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .03em;
            color: #4b5563;
            text-transform: uppercase;
        }

        .thead span:last-child {
            text-align: right;
        }

        .tr {
            padding: 19px 17px;
            border: 1px solid #eef0f4;
            border-radius: 12px;
            margin-bottom: 12px;
            font-size: 15px;
            background: #fff;
        }

        .tr b {
            font-weight: 800;
        }

        .gs {
            display: grid;
            grid-template-columns: 1fr 1.35fr 1fr 204px;
            gap: 17px;
            align-items: center;
        }

        .frm label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .03em;
            color: #4b5563;
            margin-bottom: 7px;
            text-transform: uppercase;
        }

        .frm label i {
            color: #dc2626;
            font-style: normal;
        }

        .frm input {
            width: 100%;
            height: 40px;
            padding: 0 14px;
            border: 1px solid #e3e6ee;
            background: #fff;
            border-radius: 10px;
            font: inherit;
            font-size: 15px;
            outline: 0;
        }

        .frm input::placeholder {
            color: #9ca3af;
        }

        .frm .btns {
            display: flex;
            gap: 10px;
        }

        .frm .btns .btn-blue {
            flex: 1;
            padding: 0;
            text-align: center;
        }

        .ttdrow {
            padding: 14px 17px;
            border: 1px solid #eef0f4;
            border-radius: 12px;
            margin-bottom: 12px;
            font-size: 15px;
            background: #fff;
        }

        .ttdrow .nm {
            font-weight: 800;
        }

        .ttdrow .mut {
            color: #4b5563;
        }

        .sep {
            height: 1px;
            background: #eceef3;
            margin: 24px 0 19px;
        }

        @media (max-width:860px) {

            .gt,
            .gs {
                grid-template-columns: 1fr 1fr;
            }

            .thead {
                display: none;
            }

            .acts {
                justify-content: flex-start;
            }
        }
    </style>
@endpush

@section('content')
    <a class="back" href="{{ route('formulir.katalog') }}"><x-ikon name="left" :size="17" /> Kembali ke Katalog</a>

    {{-- ================= DAFTAR FORMULIR ================= --}}
    <section class="card">
        <div class="head">
            <div class="ttl">
                <span class="ico"><x-ikon name="shield" :size="24" /></span>
                <div>
                    <h2>Formulir Pemantauan Ruang Jaringan</h2>
                    <p>Daftar semua formulir checklist pemantauan ruang perangkat jaringan kantor IT</p>
                </div>
            </div>
            <div class="tools">
                <div class="search"><x-ikon name="search" :size="18" /><input id="cari" type="text"
                        placeholder="Cari data..."></div>
                <a href="{{ route('pemantauan.create') }}" class="btn-blue">Tambah Formulir</a>
            </div>
        </div>

        <div class="gt thead"><span>No. Ref</span><span>Periode</span><span>Nama Petugas</span><span>Tanggal
                Pelaksanaan</span><span>Aksi</span></div>

        <div id="daftar">
            @forelse ($forms as $f)
                <div class="gt tr"
                    data-text="{{ strtolower($f->no_ref . ' ' . $f->nama_bulan . ' ' . $f->tahun . ' ' . $f->petugas_nama . ' ' . $f->business_area) }}">
                    <b>{{ $f->no_ref ?: '-' }}</b>
                    <span>{{ $f->nama_bulan ? $f->nama_bulan . ' ' . $f->tahun : '-' }}</span>
                    <span>{{ $f->petugas_nama ?: '-' }}</span>
                    <span>{{ $f->petugas_tanggal?->translatedFormat('d M Y') ?: '-' }}</span>
                    <div class="acts">
                        <a class="ab blue" href="{{ route('pemantauan.show', $f) }}" title="Lihat"><x-ikon
                                name="eye" /></a>
                        <a class="ab yellow" href="{{ route('pemantauan.edit', $f) }}" title="Edit"><x-ikon
                                name="edit" /></a>
                        <a class="ab green js-print" href="#" data-url="{{ route('pemantauan.show', $f) }}"
                            title="Print"><x-ikon name="print" /></a>
                        <form action="{{ route('pemantauan.destroy', $f) }}" method="POST"
                            onsubmit="return confirm('Hapus formulir ini?')">
                            @csrf @method('DELETE')
                            <button class="ab red" title="Hapus"><x-ikon name="trash" /></button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="kosong">Belum ada formulir. Klik “Tambah Formulir”.</div>
            @endforelse
            <div class="kosong" id="tidakAda" style="display:none">Data tidak ditemukan.</div>
        </div>
    </section>

    {{-- ================= DATA PENANDATANGAN ================= --}}
    <section class="card" id="penandatangan">
        <div class="head" style="margin-bottom:22px">
            <div class="ttl">
                <span class="ico"><x-ikon name="edit" :size="24" /></span>
                <div>
                    <h2>Data Penandatangan Formulir</h2>
                </div>
            </div>
        </div>

        <form id="formTtd" action="{{ route('penandatangan.store') }}" method="POST" class="frm gs">
            @csrf
            <input type="hidden" name="_method" value="PUT" id="ttdMethod" disabled>
            <div><label for="nama">Nama <i>*</i></label><input id="nama" name="nama" type="text"
                    placeholder="Nama Lengkap" value="{{ old('nama') }}" required></div>
            <div><label for="jabatan">Jabatan</label><input id="jabatan" name="jabatan" type="text"
                    placeholder="Jabatan" value="{{ old('jabatan') }}"></div>
            <div><label for="nipp">NIPP <i>*</i></label><input id="nipp" name="nipp" type="text"
                    placeholder="NIPP" value="{{ old('nipp') }}" required></div>
            <div>
                <label style="text-align:right">Aksi</label>
                <div class="btns">
                    <button type="submit" class="btn-blue" id="ttdBtn">Tambah</button>
                    <button type="button" class="btn-blue gray" id="ttdBatal" style="display:none">Batal</button>
                </div>
            </div>
        </form>

        <div class="sep"></div>

        @forelse ($penandatangan as $p)
            <div class="gs ttdrow">
                <span class="nm">{{ $p->nama }}</span>
                <span class="mut">{{ $p->jabatan ?: '-' }}</span>
                <span class="mut">NIPP: {{ $p->nipp }}</span>
                <div class="acts">
                    <button type="button" class="ab plain yellow js-edit-ttd" title="Edit" data-id="{{ $p->id }}"
                        data-nama="{{ $p->nama }}" data-nipp="{{ $p->nipp }}"
                        data-jabatan="{{ $p->jabatan }}"><x-ikon name="edit" /></button>
                    <form action="{{ route('penandatangan.destroy', $p) }}" method="POST"
                        onsubmit="return confirm('Hapus penandatangan ini?')">
                        @csrf @method('DELETE')
                        <button class="ab plain red" title="Hapus"><x-ikon name="trash" /></button>
                    </form>
                </div>
            </div>
        @empty
            <div class="kosong">Belum ada data penandatangan.</div>
        @endforelse
    </section>
@endsection

@push('scripts')
    <script>
        // pencarian daftar formulir
        document.getElementById('cari').addEventListener('input', function() {
            var q = this.value.toLowerCase().trim(),
                ada = 0;
            document.querySelectorAll('#daftar .tr').forEach(function(r) {
                var cocok = r.dataset.text.indexOf(q) !== -1;
                r.style.display = cocok ? '' : 'none';
                if (cocok) ada++;
            });
            document.getElementById('tidakAda').style.display = (ada === 0 && document.querySelector(
                '#daftar .tr')) ? '' : 'none';
        });

        // tombol print: muat formulir di iframe tersembunyi lalu cetak
        document.querySelectorAll('.js-print').forEach(function(a) {
            a.addEventListener('click', function(e) {
                e.preventDefault();
                var fr = document.createElement('iframe');
                fr.style.cssText = 'position:fixed; right:0; bottom:0; width:0; height:0; border:0';
                fr.onload = function() {
                    setTimeout(function() {
                        fr.contentWindow.focus();
                        fr.contentWindow.print();
                    }, 300);
                };
                fr.src = a.dataset.url;
                document.body.appendChild(fr);
            });
        });

        // edit penandatangan: isi form di atas, kirim sebagai PUT
        var f = document.getElementById('formTtd'),
            m = document.getElementById('ttdMethod'),
            btn = document.getElementById('ttdBtn'),
            batal = document.getElementById('ttdBatal'),
            base = '{{ route('penandatangan.store') }}';

        document.querySelectorAll('.js-edit-ttd').forEach(function(b) {
            b.addEventListener('click', function() {
                f.action = base + '/' + b.dataset.id;
                m.disabled = false;
                f.nama.value = b.dataset.nama;
                f.nipp.value = b.dataset.nipp;
                f.jabatan.value = b.dataset.jabatan;
                btn.textContent = 'Simpan';
                batal.style.display = 'inline-block';
                f.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                f.nama.focus();
            });
        });

        batal.addEventListener('click', function() {
            f.reset();
            f.action = base;
            m.disabled = true;
            btn.textContent = 'Tambah';
            batal.style.display = 'none';
        });
    </script>
@endpush