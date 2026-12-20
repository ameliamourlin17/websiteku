<style>
    .dash {
        max-width: 1240px;
        margin: 0;
        font-family: inherit;
        color: #111827;
    }

    .dash svg {
        width: 18px;
        height: 18px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.9;
        stroke-linecap: round;
        stroke-linejoin: round;
        flex-shrink: 0;
    }

    .dash .back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        margin-bottom: 18px;
    }

    .dash .back svg {
        width: 15px;
        height: 15px;
    }

    .dash .card {
        background: #fff;
        border: 1px solid #e6e9f2;
        border-radius: 18px;
        padding: 24px 24px 20px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, .05);
        margin-bottom: 36px;
    }

    .dash .head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .dash .judul {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .dash .judul .ikon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #eaf1ff;
        border: 1px solid #dbe6ff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #1b5cff;
    }

    .dash .judul .ikon svg {
        width: 22px;
        height: 22px;
    }

    .dash .judul h1 {
        margin: 0;
        font-size: 17px;
        font-weight: 800;
        text-transform: uppercase;
    }

    .dash .judul p {
        margin: 3px 0 0;
        font-size: 13px;
        color: #64748b;
    }

    .dash .tools {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .dash .search {
        display: flex;
        align-items: center;
        gap: 10px;
        width: 262px;
        height: 42px;
        background: #fff;
        border: 1px solid #e0e4ee;
        border-radius: 12px;
        padding: 0 14px;
        color: #94a3b8;
        margin: 0;
    }

    .dash .search input {
        flex: 1;
        min-width: 0;
        border: 0;
        outline: 0;
        background: transparent;
        font-size: 14px;
        color: #111827;
        font-family: inherit;
    }

    .dash .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 42px;
        padding: 0 20px;
        border: 0;
        border-radius: 12px;
        background: #2347d6;
        color: #fff;
        font-size: 14px;
        font-weight: 700;
        font-family: inherit;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .dash .btn:hover {
        background: #1a39b3;
    }

    .dash .row {
        display: grid;
        grid-template-columns: 1.15fr 1.15fr 1.7fr 1.5fr .6fr auto;
        align-items: center;
        gap: 14px;
        background: #fff;
        border: 1px solid #eceff5;
        border-radius: 16px;
        padding: 16px 20px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
        margin-bottom: 14px;
    }

    .dash .row small {
        display: block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .05em;
        text-transform: uppercase;
        color: #475569;
        margin-bottom: 4px;
    }

    .dash .row b {
        display: block;
        font-size: 15px;
        font-weight: 700;
        color: #111827;
    }

    .dash .acts {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dash .ibtn {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        border: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        text-decoration: none;
    }

    .dash .ibtn svg {
        width: 17px;
        height: 17px;
    }

    .dash .ibtn.blue {
        background: #eaf1ff;
        color: #1b5cff;
    }

    .dash .ibtn.amber {
        background: #fff6dc;
        color: #f0a000;
    }

    .dash .ibtn.green {
        background: #e6f8ee;
        color: #12a150;
    }

    .dash .ibtn.red {
        background: #ffecec;
        color: #e5383b;
    }

    .dash .ibtn.gray {
        background: #eef0f5;
        color: #64748b;
    }

    .dash .kosong {
        text-align: center;
        color: #94a3b8;
        padding: 22px 0;
        font-size: 14px;
    }

    /* ===== Data Penandatangan: semua kotak satu grid ===== */
    .dash .card.ttd {
        padding: 26px 24px 22px;
    }

    .dash .ttd .head2 {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 22px;
    }

    .dash .ttd .head2 .ikon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #eaf1ff;
        color: #1b5cff;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dash .ttd .head2 h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
    }

    .dash .prow {
        display: grid;
        grid-template-columns: 1.2fr 1fr 1.4fr 96px;
        gap: 14px;
        align-items: center;
        margin-bottom: 10px;
    }

    .dash .prow.label {
        margin-bottom: 8px;
    }

    .dash .prow.label span {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: .06em;
        color: #64748b;
        text-transform: uppercase;
    }

    .dash .prow.label i {
        color: #e5383b;
        font-style: normal;
    }

    .dash .prow.add {
        margin-bottom: 14px;
    }

    .dash .fld {
        position: relative;
        min-width: 0;
    }

    .dash .fld>svg {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 15px;
        height: 15px;
        color: #94a3b8;
        pointer-events: none;
    }

    .dash .fld input,
    .dash .fld .v {
        display: block;
        width: 100%;
        height: 42px;
        box-sizing: border-box;
        background: #f6f7fb;
        border: 1px solid #e0e4ee;
        border-radius: 10px;
        padding: 0 14px 0 40px;
        font-size: 14px;
        font-family: inherit;
        color: #111827;
        outline: 0;
    }

    .dash .fld .v {
        display: flex;
        align-items: center;
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }

    .dash .fld .v.nama {
        font-weight: 700;
    }

    .dash .fld input:focus {
        border-color: #1b5cff;
        background: #fff;
    }

    .dash .fld input.e {
        display: none;
        background: #fff;
        border-color: #bcd0ff;
    }

    .dash .prow.editing .fld input.e {
        display: block;
    }

    .dash .prow.editing .fld .v {
        display: none;
    }

    .dash .prow.add .btn {
        width: 100%;
        height: 42px;
        padding: 0;
        border-radius: 10px;
    }

    .dash .prow .acts {
        gap: 8px;
        justify-content: flex-end;
    }

    .dash .prow.data .ibtn {
        width: 42px;
        height: 42px;
        border-radius: 10px;
    }

    .dash .prow .on-edit {
        display: none;
    }

    .dash .prow.editing .on-edit {
        display: inline-flex;
    }

    .dash .prow.editing .off-edit {
        display: none;
    }

    /* baris data pegawai: tanpa ikon, teks mulai dari tepi kiri kotak */
    .dash .prow.data .fld .v,
    .dash .prow.data .fld input.e {
        padding-left: 14px;
    }

    .dash form.h {
        display: none;
    }

    .dash .err {
        background: #ffecec;
        color: #b42318;
        border-radius: 12px;
        padding: 10px 14px;
        margin-bottom: 16px;
        font-size: 13px;
    }

    @media (max-width: 980px) {
        .dash .row {
            grid-template-columns: 1fr 1fr;
        }

        .dash .prow {
            grid-template-columns: 1fr;
        }

        .dash .prow.label {
            display: none;
        }

        .dash .prow .acts {
            justify-content: flex-start;
        }

        .dash .tools {
            width: 100%;
        }

        .dash .search {
            flex: 1;
            width: auto;
        }
    }
</style>
