@php
    $ttdData = ($penandatangan ?? collect())
        ->map(fn($p) => ['nama' => $p->nama, 'nipp' => $p->nipp, 'jabatan' => $p->jabatan])
        ->values();
@endphp

@if ($ttdData->isNotEmpty())
    <script>
        // Menambahkan dropdown "pilih penandatangan" di atas nama Mengetahui & Petugas.
        // Nama dan NIPP terisi otomatis; tidak mengubah kode formulir.
        (function() {
            var data = @json($ttdData);

            ['mengetahui', 'petugas'].forEach(function(t) {
                var nama = document.querySelector('[name="' + t + '_nama"]'),
                    nipp = document.querySelector('[name="' + t + '_nipp"]');
                if (!nama || !nipp) return;

                var s = document.createElement('select');
                s.className = 'no-print';
                s.style.cssText =
                    'width:92%; font-size:11px; padding:2px; margin:3px 0; border:1px dashed #999; border-radius:4px';
                s.innerHTML = '<option value="">— pilih dari data penandatangan —</option>';
                data.forEach(function(p, i) {
                    var o = document.createElement('option');
                    o.value = i;
                    o.textContent = p.nama + (p.jabatan ? ' — ' + p.jabatan : '');
                    s.appendChild(o);
                });
                s.addEventListener('change', function() {
                    if (s.value === '') return;
                    nama.value = data[s.value].nama;
                    nipp.value = data[s.value].nipp;
                });

                var td = nama.closest('td');
                td.insertBefore(s, td.querySelector('.garis'));
            });
        })();
    </script>
@endif
