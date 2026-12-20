<div class="card ttd" id="penandatangan">
    <div class="head2">
        <div class="ikon">{!! $svg('pensil') !!}</div>
        <h2>Data Penandatangan Formulir</h2>
    </div>

    <div class="prow label">
        <span>Nama <i>*</i></span>
        <span>NIPP <i>*</i></span>
        <span>Jabatan</span>
        <span></span>
    </div>

    {{-- form tambah --}}
    <form class="prow add" method="POST" action="{{ route('pegawai.store') }}">
        @csrf
        <div class="fld">{!! $svg('orang') !!}<input name="nama" value="{{ old('nama') }}" placeholder="Nama"
                required></div>
        <div class="fld">{!! $svg('kartu') !!}<input name="nipp" value="{{ old('nipp') }}" placeholder="NIPP"
                required></div>
        <div class="fld">{!! $svg('tas') !!}<input name="jabatan" value="{{ old('jabatan') }}"
                placeholder="Jabatan"></div>
        <button class="btn" type="submit">Tambah</button>
    </form>

    {{-- daftar: tanpa ikon, edit langsung di baris yang sama --}}
    @forelse ($pegawai as $p)
        <div class="prow data" id="baris-{{ $p->id }}">
            <form class="h" id="ubah-{{ $p->id }}" method="POST"
                action="{{ route('pegawai.update', $p->id) }}">
                @csrf
                @method('PUT')
            </form>
            <form class="h" id="hapus-{{ $p->id }}" method="POST"
                action="{{ route('pegawai.destroy', $p->id) }}" onsubmit="return confirm('Hapus data ini?')">
                @csrf
                @method('DELETE')
            </form>

            <div class="fld">
                <span class="v nama">{{ $p->nama }}</span>
                <input class="e" form="ubah-{{ $p->id }}" name="nama" value="{{ $p->nama }}"
                    required>
            </div>
            <div class="fld">
                <span class="v">{{ $p->nipp }}</span>
                <input class="e" form="ubah-{{ $p->id }}" name="nipp" value="{{ $p->nipp }}"
                    required>
            </div>
            <div class="fld">
                <span class="v">{{ $p->jabatan ?: '-' }}</span>
                <input class="e" form="ubah-{{ $p->id }}" name="jabatan" value="{{ $p->jabatan }}">
            </div>

            <div class="acts">
                <button type="button" class="ibtn amber off-edit" title="Edit"
                    data-edit="{{ $p->id }}">{!! $svg('pensil') !!}</button>
                <button class="ibtn red off-edit" title="Hapus" type="submit"
                    form="hapus-{{ $p->id }}">{!! $svg('sampah') !!}</button>
                <button class="ibtn green on-edit" title="Simpan" type="submit"
                    form="ubah-{{ $p->id }}">{!! $svg('cek') !!}</button>
                <button type="button" class="ibtn gray on-edit" title="Batal"
                    data-batal="{{ $p->id }}">{!! $svg('x') !!}</button>
            </div>
        </div>
    @empty
        <div class="kosong">Belum ada data penandatangan.</div>
    @endforelse
</div>

<script>
    document.querySelectorAll('[data-edit]').forEach(function(b) {
        b.addEventListener('click', function() {
            var baris = document.getElementById('baris-' + b.dataset.edit);
            baris.classList.add('editing');
            var input = baris.querySelector('input.e');
            if (input) input.focus();
        });
    });
    document.querySelectorAll('[data-batal]').forEach(function(b) {
        b.addEventListener('click', function() {
            var baris = document.getElementById('baris-' + b.dataset.batal);
            baris.classList.remove('editing');
            baris.querySelectorAll('input.e').forEach(function(i) {
                i.value = i.defaultValue;
            });
        });
    });
</script>
