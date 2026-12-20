@use('App\Models\PemantauanForm', 'F')

<div class="card">
    <div class="head">
        <div class="judul">
            <div class="ikon">{!! $svg('kotak') !!}</div>
            <div>
                <h1>Monitoring Ruang Jaringan</h1>
                <p>Daftar semua formulir monitoring ruang jaringan</p>
            </div>
        </div>

        <div class="tools">
            <form class="search" method="GET" action="{{ route('formulir.monitoring') }}">
                {!! $svg('cari') !!}
                <input type="text" name="q" value="{{ $q }}" placeholder="Cari data...">
            </form>
            <a class="btn" href="{{ route('pemantauan.create') }}">Tambah Formulir</a>
        </div>
    </div>

    @forelse ($forms as $f)
        @php
            $filled = collect($f->checklist ?? [])
                ->flatten()
                ->filter()
                ->count();
            $tgl = $f->tanggal
                ? $f->tanggal->format('d') . ' ' . F::BULAN[$f->tanggal->month] . ' ' . $f->tanggal->format('Y')
                : '-';
            $periode = trim((F::BULAN[$f->bulan] ?? '-') . ' ' . $f->tahun);
            $total = count(F::SUBJECTS) * F::JUMLAH_MINGGU;
        @endphp
        <div class="row">
            <div><small>No. Ref</small><b>{{ $f->no_ref ?: '-' }}</b></div>
            <div><small>Bulan</small><b>{{ $periode }}</b></div>
            <div><small>Nama Petugas</small><b>{{ $f->petugas_nama ?: '-' }}</b></div>
            <div><small>Tgl Pelaksanaan</small><b>{{ $tgl }}</b></div>
            <div><small>Items</small><b>{{ $filled }}/{{ $total }}</b></div>
            <div class="acts">
                <a class="ibtn blue" title="Lihat"
                    href="{{ route('pemantauan.show', $f) }}">{!! $svg('mata') !!}</a>
                <a class="ibtn amber" title="Edit"
                    href="{{ route('pemantauan.edit', $f) }}">{!! $svg('pensil') !!}</a>
                <a class="ibtn green" title="Print"
                    href="{{ route('pemantauan.show', ['pemantauan' => $f, 'cetak' => 1]) }}">{!! $svg('printer') !!}</a>
                <form method="POST" action="{{ route('pemantauan.destroy', $f) }}"
                    onsubmit="return confirm('Hapus formulir ini?')" style="margin:0">
                    @csrf
                    @method('DELETE')
                    <button class="ibtn red" title="Hapus" type="submit">{!! $svg('sampah') !!}</button>
                </form>
            </div>
        </div>
    @empty
        <div class="kosong">Belum ada formulir. Klik "Tambah Formulir" untuk membuat.</div>
    @endforelse

    <div>{{ $forms->links() }}</div>
</div>
