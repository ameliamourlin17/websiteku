@use('App\Models\PemantauanForm', 'F')
@php
    $edit = $edit ?? false;
    $dok = F::DOKUMEN;
    $daftarPetugas = $daftarPetugas ?? collect();

    // nilai: old() -> data tersimpan
    $val = fn(string $name, $default) => old(str_replace(['[', ']'], ['.', ''], $name), $default);

    // kolom isian: input saat mode edit, teks biasa saat mode lihat/cetak
    $in = function (string $name, $default, string $type = 'text', string $ph = '', string $cls = '') use (
        $edit,
        $val,
    ) {
        $v = $val($name, $default);
        if ($edit) {
            $raw = $type === 'date' && $v ? \Illuminate\Support\Carbon::parse($v)->format('Y-m-d') : $v;
            return '<input class="in ' .
                $cls .
                '" type="' .
                $type .
                '" name="' .
                e($name) .
                '" value="' .
                e($raw) .
                '" placeholder="' .
                e($ph) .
                '">';
        }
        if ($v === null || $v === '') {
            return '<span class="ph ' . $cls . '">' . e($ph) . '</span>';
        }
        $t = $type === 'date' ? \Illuminate\Support\Carbon::parse($v)->translatedFormat('d F Y') : $v;
        return e($t);
    };

    // pilihan V / X
    $sel = function (string $name, $default) use ($edit, $val) {
        $v = $val($name, $default);
        if (!$edit) {
            return e($v);
        }
        return '<select class="in" name="' .
            e($name) .
            '"><option value=""></option>' .
            '<option value="V"' .
            ($v === 'V' ? ' selected' : '') .
            '>V</option>' .
            '<option value="X"' .
            ($v === 'X' ? ' selected' : '') .
            '>X</option></select>';
    };

    // dropdown nama pegawai (Mengetahui & Petugas): pilih nama -> NIPP & jabatan terisi otomatis
    $pilihPegawai = function (string $name, $terpilih) use ($edit, $daftarPetugas) {
        if (!$edit) {
            return e($terpilih);
        }
        $html =
            '<select class="in" name="' .
            e($name) .
            '" data-pilih-pegawai>' .
            '<option value="">— Pilih pegawai —</option>';
        foreach ($daftarPetugas as $p) {
            $html .=
                '<option value="' .
                e($p->nama) .
                '" data-nipp="' .
                e($p->nipp) .
                '" data-jabatan="' .
                e($p->jabatan) .
                '"' .
                ($terpilih === $p->nama ? ' selected' : '') .
                '>' .
                e($p->nama) .
                '</option>';
        }
        // nama lama yang sudah tidak ada di Data Pegawai tetap tampil agar tidak hilang saat edit
        if ($terpilih && !$daftarPetugas->contains('nama', $terpilih)) {
            $html .= '<option value="' . e($terpilih) . '" selected>' . e($terpilih) . '</option>';
        }
        return $html . '</select>';
    };

    $bulanVal = old('bulan', $form->bulan ?? ($edit && !$form->exists ? now()->month : null));

    // Nama terpilih (dropdown)
    $mengetahuiNama = old('mengetahui_nama', $form->mengetahui_nama);
    $petugasNama = old('petugas_nama', $form->petugas_nama);

    // Kota + tanggal tanda tangan (mode lihat/cetak): "Yogyakarta, 19 Desember 2026"
    $tglTtd = $form->petugas_tanggal
        ? $form->petugas_tanggal->format('d') .
            ' ' .
            F::BULAN[$form->petugas_tanggal->month] .
            ' ' .
            $form->petugas_tanggal->format('Y')
        : null;
    $kotaTtd = trim(($form->petugas_kota ?? '') . ($form->petugas_kota && $tglTtd ? ', ' : '') . ($tglTtd ?? ''));
@endphp

<div class="paper {{ $edit ? 'edit' : '' }}" id="kertas">

    {{-- ===== HEADER (nilai tetap, teks biasa, tidak bisa diubah) ===== --}}
    <table class="hdr">
        <tr>
            <td class="logo" rowspan="2" style="height:68px">
                <img src="{{ asset('images/logo-kai.png') }}" alt="KAI">
            </td>
            <td class="judul" rowspan="2">{{ $dok['perusahaan'] }}<br>{{ $dok['divisi'] }}</td>
            <td class="lbl">Nomor</td>
            <td class="val">
                <div style="display:flex; gap:4px; align-items:center">:&nbsp;{{ $dok['nomor'] }}</div>
            </td>
        </tr>
        <tr>
            <td class="lbl">Tanggal Terbit</td>
            <td class="val">
                <div style="display:flex; gap:4px; align-items:center">:&nbsp;{{ $dok['tanggal'] }}</div>
            </td>
        </tr>
        <tr>
            <td class="logo" rowspan="2" style="height:68px"><span class="terbatas">TERBATAS</span></td>
            <td class="judul" rowspan="2">
                @foreach ($dok['judul'] as $baris)
                    {{ $baris }}<br>
                @endforeach
            </td>
            <td class="lbl">Status Revisi</td>
            <td class="val">
                <div style="display:flex; gap:4px; align-items:center">:&nbsp;{{ $dok['revisi'] }}</div>
            </td>
        </tr>
        <tr>
            <td class="lbl">Halaman</td>
            <td class="val">
                <div style="display:flex; gap:4px; align-items:center">:&nbsp;{{ $dok['halaman'] }}</div>
            </td>
        </tr>
    </table>

    {{-- ===== NO REF (3 digit/2 digit/4 digit) / TANGGAL / BUSINESS AREA ===== --}}
    <table class="ref2">
        <tr>
            <td class="k">No Ref</td>
            <td class="c">:</td>
            <td class="v">{!! $in('no_ref', $form->no_ref, 'text', '___/__/____') !!}</td>
        </tr>
        <tr>
            <td class="k">Tanggal</td>
            <td class="c">:</td>
            <td class="v">
                @if ($edit)
                    {!! $in('tanggal', $form->tanggal, 'date', '__/__/____') !!}
                @else
                    {{ $form->tanggal ? $form->tanggal->format('d/m/Y') : '__/__/____' }}
                @endif
            </td>
        </tr>
        <tr>
            <td class="k">Business Area</td>
            <td class="c">:</td>
            <td class="v">{!! $in('business_area', $form->business_area, 'text', '____') !!}</td>
        </tr>
    </table>

    {{-- ===== TABEL CHECKLIST ===== --}}
    <table class="tbl">
        <colgroup>
            <col style="width:34px">
            <col style="width:175px">
            @for ($m = 0; $m < F::JUMLAH_MINGGU; $m++)
                <col>
            @endfor
        </colgroup>

        <tr>
            <td class="lab nomor" rowspan="6" style="background:#d9d9d9">No</td>
            <td class="lab">Periode</td>
            <td colspan="{{ F::JUMLAH_MINGGU }}" class="ctr">
                Bulan :
                @if ($edit)
                    <select name="bulan" class="in"
                        style="width:auto; font-size:11px; text-align:left; text-align-last:left">
                        <option value=""></option>
                        @foreach (F::BULAN as $n => $nama)
                            <option value="{{ $n }}" @selected($bulanVal == $n)>{{ $nama }}
                            </option>
                        @endforeach
                    </select>
                @else
                    {{ F::BULAN[$bulanVal] ?? '.................' }}
                @endif
                &nbsp;&nbsp;&nbsp;&nbsp; Tahun :
                @if ($edit)
                    <input class="in" type="number" name="tahun" min="2000" max="2100"
                        style="width:70px; font-weight:700" value="{{ old('tahun', $form->tahun ?? now()->year) }}">
                @else
                    {{ $form->tahun ?: '…............' }}
                @endif
            </td>
        </tr>
        <tr>
            <td class="lab">Minggu ke-</td>
            @for ($m = 0; $m < F::JUMLAH_MINGGU; $m++)
                <th class="m">M{{ $m + 1 }}</th>
            @endfor
        </tr>
        <tr>
            <td class="lab">Ruangan</td>
            @for ($m = 0; $m < F::JUMLAH_MINGGU; $m++)
                <td class="ctr">{!! $in("minggu[$m][ruangan]", $form->infoMinggu($m, 'ruangan') ?: 'Network') !!}</td>
            @endfor
        </tr>
        <tr>
            <td class="lab">Tanggal Pelaksanaan</td>
            @for ($m = 0; $m < F::JUMLAH_MINGGU; $m++)
                <td class="ctr">{!! $in("minggu[$m][tanggal]", $form->infoMinggu($m, 'tanggal'), 'date', '(tanggal pemantauan)', 'red') !!}</td>
            @endfor
        </tr>
        <tr>
            <td class="lab">Jam Pengecekan</td>
            @for ($m = 0; $m < F::JUMLAH_MINGGU; $m++)
                <td class="ctr">{!! $in("minggu[$m][jam]", $form->infoMinggu($m, 'jam'), 'time', '(waktu / jam pemantauan)', 'red') !!}</td>
            @endfor
        </tr>
        <tr>
            <td class="lab">Subject</td>
            @for ($m = 0; $m < F::JUMLAH_MINGGU; $m++)
                <td class="gray"></td>
            @endfor
        </tr>

        @foreach (F::SUBJECTS as $i => $subject)
            <tr>
                <td class="nomor c">{{ $i + 1 }}</td>
                <td class="sub">{{ $subject }}</td>
                @for ($m = 0; $m < F::JUMLAH_MINGGU; $m++)
                    <td class="chk">{!! $sel("checklist[$i][$m]", $form->nilai($i, $m)) !!}</td>
                @endfor
            </tr>
        @endforeach
    </table>

    {{-- ===== CATATAN ===== --}}
    <div class="catatan">
        Catatan :
        <div class="box">
            @if ($edit)
                <textarea class="in" name="catatan" rows="4"
                    placeholder="(catatan mengenai pemantauan ruang network/jaringan, jika ada)">{{ old('catatan', $form->catatan) }}</textarea>
            @else
                @if ($form->catatan)
                    {{ $form->catatan }}
                @else
                    <span class="ph red">(catatan mengenai pemantauan ruang network/jaringan, jika ada)</span>
                @endif
            @endif
        </div>
    </div>

    {{-- ===== KETERANGAN + TANDA TANGAN (Mengetahui & Petugas sejajar per baris) ===== --}}
    <table class="ttd2">
        <colgroup>
            <col style="width:30%">
            <col style="width:35%">
            <col style="width:35%">
        </colgroup>

        {{-- baris 1: kota, tanggal (kanan) --}}
        <tr>
            <td class="ket" rowspan="6">
                Keterangan :<br>V : Kondisi Baik<br>X : Kondisi Kurang Baik
            </td>
            <td></td>
            <td>
                @if ($edit)
                    <div class="kota-tgl">
                        <span style="width:150px">{!! $in('petugas_kota', $form->petugas_kota, 'text', '..............................') !!}</span>,
                        <span style="width:170px">{!! $in('petugas_tanggal', $form->petugas_tanggal, 'date', '..............................') !!}</span>
                    </div>
                @else
                    {{ $kotaTtd !== '' ? $kotaTtd : '......................, ......................' }}
                @endif
            </td>
        </tr>

        {{-- baris 2: judul kolom --}}
        <tr>
            <td>Mengetahui,</td>
            <td>Petugas</td>
        </tr>

        {{-- baris 3: jabatan --}}
        <tr>
            <td>{!! $in('mengetahui_jabatan', $form->mengetahui_jabatan, 'text', $edit ? 'Jabatan' : '', 'ctr') !!}</td>
            <td>{!! $in('petugas_jabatan', $form->petugas_jabatan, 'text', $edit ? 'Jabatan' : '', 'ctr') !!}</td>
        </tr>

        {{-- baris 4: ruang tanda tangan --}}
        <tr>
            <td class="ruang-ttd"></td>
            <td class="ruang-ttd"></td>
        </tr>

        {{-- baris 5: nama (keduanya dropdown) --}}
        <tr>
            <td>
                <div class="nama-box">{!! $pilihPegawai('mengetahui_nama', $mengetahuiNama) !!}</div>
            </td>
            <td>
                <div class="nama-box">{!! $pilihPegawai('petugas_nama', $petugasNama) !!}</div>
            </td>
        </tr>

        {{-- baris 6: NIPP --}}
        <tr>
            <td>
                <div class="nipp-box">NIPP. <span class="isi">{!! $in('mengetahui_nipp', $form->mengetahui_nipp, 'text', '........................') !!}</span></div>
            </td>
            <td>
                <div class="nipp-box">NIPP. <span class="isi">{!! $in('petugas_nipp', $form->petugas_nipp, 'text', '........................') !!}</span></div>
            </td>
        </tr>
    </table>
</div>

{{-- Pilih nama (Mengetahui / Petugas) -> NIPP & jabatan terisi otomatis dari Data Pegawai --}}
<script>
    (function() {
        document.querySelectorAll('select[data-pilih-pegawai]').forEach(function(pilih) {
            var awalan = pilih.name.replace('_nama', ''); // "mengetahui" atau "petugas"
            pilih.addEventListener('change', function() {
                var opt = pilih.options[pilih.selectedIndex];
                if (!opt || !opt.value) return;
                var nipp = document.querySelector('[name="' + awalan + '_nipp"]');
                var jabatan = document.querySelector('[name="' + awalan + '_jabatan"]');
                if (nipp) nipp.value = opt.dataset.nipp || '';
                if (jabatan) jabatan.value = opt.dataset.jabatan || '';
            });
        });
    })();
</script>

{{-- Masker No Ref: ketik angka saja -> otomatis menjadi 3 digit / 2 digit / 4 digit (contoh 001/12/2026) --}}
@if ($edit)
    <script>
        (function() {
            var noRef = document.querySelector('input[name="no_ref"]');
            if (!noRef) return;

            noRef.setAttribute('inputmode', 'numeric');
            noRef.setAttribute('maxlength', '11');

            noRef.addEventListener('input', function(e) {
                // No Ref lama yang berisi huruf dibiarkan apa adanya
                if (/[^0-9\/\s]/.test(noRef.value)) return;

                var hapus = e.inputType && e.inputType.indexOf('delete') === 0;
                var d = noRef.value.replace(/\D/g, '').slice(0, 9);

                var hasil = d.slice(0, 3);
                if (d.length > 3 || (d.length === 3 && !hapus)) hasil += '/';
                if (d.length > 3) hasil += d.slice(3, 5);
                if (d.length > 5 || (d.length === 5 && !hapus)) hasil += '/';
                if (d.length > 5) hasil += d.slice(5, 9);

                noRef.value = hasil;
            });
        })();
    </script>
@endif
