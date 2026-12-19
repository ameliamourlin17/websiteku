<style>
    body {
        background: #8a9099;
    }

    .toolbar {
        max-width: 1100px;
        margin: 20px auto 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 0 12px;
        color: #fff;
        font-size: 13px;
    }

    .toolbar .act {
        display: flex;
        gap: 10px;
    }

    .paper {
        max-width: 1100px;
        margin: 0 auto 40px;
        background: #fff;
        padding: 26px 30px 34px;
        color: #000;
        font-family: Arial, Helvetica, sans-serif;
        font-size: 11px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, .25);
    }

    .paper table {
        border-collapse: collapse;
        width: 100%;
    }

    .paper td,
    .paper th {
        border: 1px solid #000;
        padding: 2px 6px;
        vertical-align: middle;
    }

    .gray {
        background: #d9d9d9;
        font-weight: 700;
    }

    /* input di dalam kolom formulir */
    .in {
        width: 100%;
        border: 0;
        background: transparent;
        font: inherit;
        color: #000;
        padding: 2px 0;
        outline: 0;
        text-align: inherit;
    }

    select.in {
        -webkit-appearance: none;
        appearance: none;
        text-align: center;
        text-align-last: center;
        font-weight: 700;
        font-size: 15px;
        cursor: pointer;
        min-height: 26px;
    }

    textarea.in {
        resize: vertical;
        min-height: 80px;
    }

    .in::placeholder {
        color: #e00000;
        font-weight: 700;
        opacity: 1;
    }

    .ph {
        color: #777;
    }

    .ph.red {
        color: #e00000;
        font-weight: 700;
    }

    .edit .in:hover,
    .edit .in:focus {
        background: #fff6e0;
    }

    /* header */
    .hdr .logo {
        width: 150px;
        text-align: center;
        padding: 6px;
    }

    .hdr .logo img {
        width: 110px;
        display: block;
        margin: 0 auto;
    }

    .hdr .judul {
        text-align: center;
        font-weight: 700;
        line-height: 1.55;
    }

    .hdr .lbl {
        width: 105px;
    }

    .hdr .val {
        width: 185px;
    }

    .terbatas {
        display: inline-block;
        border: 2px solid #f2d600;
        color: #e0b800;
        font-weight: 700;
        font-size: 15px;
        padding: 5px 14px;
    }

    /* ===== No Ref / Tanggal / Business Area: satu kotak, garis antarbaris saja ===== */
    .paper table.ref2 {
        width: 100%;
        table-layout: fixed;
        margin: 10px 0 14px;
    }

    .paper .ref2 td {
        height: 30px;
        padding: 0 8px;
        vertical-align: middle;
        border-left: 0;
        border-right: 0;
    }

    .paper .ref2 tr:first-child td {
        border-top: 1px solid #000;
    }

    .paper .ref2 tr:last-child td {
        border-bottom: 1px solid #000;
    }

    .paper .ref2 tr td:first-child {
        border-left: 1px solid #000;
    }

    .paper .ref2 tr td:last-child {
        border-right: 1px solid #000;
    }

    .ref2 td.k {
        width: 150px;
    }

    .ref2 td.c {
        width: 20px;
        padding: 0;
        text-align: center;
    }

    .ref2 td.v {
        padding: 0 6px;
    }

    .paper.edit .ref2 .in {
        width: 240px;
        height: 24px;
        min-height: 0;
        padding: 0 8px;
        text-align: left;
    }

    /* tabel checklist */
    .tbl td.lab {
        font-weight: 700;
        width: 175px;
        background: #d9d9d9;
    }

    .tbl th.m {
        background: #d9d9d9;
        text-align: center;
        font-weight: 700;
    }

    .tbl td.c {
        text-align: center;
    }

    .tbl td.ctr {
        text-align: center;
        font-weight: 700;
    }

    .tbl td.sub {
        font-weight: 400;
    }

    .tbl td.chk {
        height: 30px;
        text-align: center;
    }

    .tbl td.nomor {
        width: 34px;
        text-align: center;
    }

    .catatan {
        margin-top: 14px;
    }

    .catatan .box {
        border: 1px solid #000;
        min-height: 90px;
        padding: 4px 6px;
        white-space: pre-line;
    }

    /* ===== Tanda tangan: Mengetahui & Petugas sejajar per baris ===== */
    .paper table.ttd2 {
        margin-top: 12px;
        table-layout: fixed;
    }

    .paper .ttd2 td {
        border: 0;
        padding: 2px 10px;
        text-align: center;
        vertical-align: middle;
    }

    .paper .ttd2 td.ket {
        padding-left: 4px;
        text-align: left;
        vertical-align: top;
        font-size: 9px;
    }

    .ttd2 .ruang-ttd {
        height: 44px;
    }

    .ttd2 .kota-tgl {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 4px;
    }

    /* Halaman lihat/cetak: kota + tanggal rapat dalam satu baris, mis. "Yogyakarta, 19 Desember 2026" */
    .paper:not(.edit) .ttd2 .kota-tgl {
        display: block;
    }

    .ttd2 .nama-box {
        min-height: 26px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-bottom: 1px solid #000;
        font-weight: 700;
    }

    .ttd2 .nipp-box {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
    }

    .ttd2 .nipp-box .isi {
        flex: 0 0 auto;
    }

    .paper.edit .ttd2 .nipp-box .isi {
        flex: 0 1 200px;
    }

    /* Halaman lihat/cetak: angka NIPP menempel pada tulisan "NIPP." */
    .paper:not(.edit) .ttd2 .nipp-box .isi {
        flex: 0 0 auto;
    }

    .paper.edit .ttd2 .in {
        height: 26px;
        min-height: 0;
        text-align: center;
    }

    .ttd2 select.in {
        font-size: 11px;
        font-weight: 700;
        text-align-last: center;
    }

    /* ===== CETAK: A4 landscape, 1 halaman ===== */
    @media print {
        @page {
            size: A4 landscape;
            margin: 8mm;
        }

        html,
        body {
            background: #fff !important;
            height: auto !important;
        }

        .no-print {
            display: none !important;
        }

        /* zoom 0.82 hanya cadangan; skrip di bawah menimpanya dengan nilai pas */
        .paper {
            max-width: none;
            margin: 0;
            padding: 0;
            box-shadow: none;
            zoom: 0.82;
            width: calc(100% / 0.82);
        }

        .paper table,
        .paper tr {
            page-break-inside: avoid;
        }

        input::-webkit-calendar-picker-indicator {
            display: none;
        }

        * {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<script>
    // Cetak 1 halaman: ukur tinggi formulir pada lebar kertas A4 landscape (281 mm),
    // lalu perkecil seperlunya supaya muat dalam tinggi 188 mm.
    (function() {
        var gaya = ['zoom', 'width', 'maxWidth', 'margin', 'padding', 'boxShadow'];

        function ambil() {
            var el = document.getElementById('kertas');
            return el && !el.classList.contains('edit') ? el : null;
        }

        function pasKeSatuHalaman() {
            var el = ambil();
            if (!el) return;
            var mm = 96 / 25.4;
            var lebar = 281 * mm;
            var tinggiMax = 188 * mm;

            gaya.forEach(function(k) {
                el.style[k] = '';
            });
            el.style.width = lebar + 'px';
            el.style.maxWidth = 'none';
            el.style.margin = '0';
            el.style.padding = '0';
            el.style.boxShadow = 'none';

            var z = Math.min(1, tinggiMax / el.offsetHeight);
            el.style.zoom = z;
            el.style.width = (lebar / z) + 'px';
        }

        function kembalikan() {
            var el = ambil();
            if (!el) return;
            gaya.forEach(function(k) {
                el.style[k] = '';
            });
        }

        window.addEventListener('beforeprint', pasKeSatuHalaman);
        window.addEventListener('afterprint', kembalikan);
    })();
</script>
