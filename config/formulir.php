<?php

/*
|--------------------------------------------------------------------------
| Katalog Formulir
|--------------------------------------------------------------------------
| Setiap formulir yang tampil di menu "Formulir" didaftarkan di sini.
| Untuk menambah formulir baru cukup tambahkan satu entri:
|   nama      : judul kartu
|   deskripsi : keterangan singkat
|   route     : nama route halaman daftarnya
|   icon      : nama ikon (lihat resources/views/components/ikon.blade.php)
|   model     : (opsional) model Eloquent untuk menghitung jumlah data
*/

return [
    'katalog' => [
        [
            'nama'      => 'Pemantauan Ruang Jaringan',
            'deskripsi' => 'Checklist pemantauan ruang perangkat jaringan kantor IT (FR.SM/TI/015.010)',
            'route'     => 'pemantauan.index',
            'icon'      => 'shield',
            'model'     => \App\Models\PemantauanForm::class,
        ],
        // [
        //     'nama'      => 'Formulir berikutnya',
        //     'deskripsi' => '...',
        //     'route'     => 'nama-route.index',
        //     'icon'      => 'file',
        //     'model'     => \App\Models\NamaModel::class,
        // ],
    ],
];
