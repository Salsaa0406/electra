@extends('layouts.app')

@section('title', 'Alternatif Mobil Listrik - SPK Mobil Listrik')
@section('wizard-step', 3)
@section('page-title', 'Alternatif Mobil Listrik')
@section('page-subtitle', 'Pilih mobil listrik bawaan sistem atau tambahkan pilihan mobil listrik Anda sendiri.')

@push('styles')
<style>
    /* =========================================================
       TEMA (disamakan dengan halaman AHP: navy & biru, kartu putih)
       ========================================================= */
    .alt-page {
        --c-navy: #0b1f44;
        --c-navy-2: #153a7a;
        --c-blue: #1d4ed8;
        --c-blue-2: #2563eb;
        --c-blue-soft: #eff6ff;
        --c-blue-border: #bfdbfe;
        --c-line: #e2e8f0;
        --c-text: #334155;
        --c-muted: #64748b;
        --c-ok: #15803d;
        --c-ok-bg: #dcfce7;
        --c-ok-border: #bbf7d0;
        --c-bad: #b91c1c;
        --c-bad-bg: #fef2f2;
        --c-bad-border: #fecaca;
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    .alt-page *,
    .alt-page *::before,
    .alt-page *::after { box-sizing: border-box; }

    /* Teks pendek khusus HP */
    .only-m { display: none; }

    .alt-page .card h3,
    .alt-page .description,
    .alt-alert p { overflow-wrap: anywhere; }

    /* ---------- Tombol ---------- */
    .alt-page .btn {
        min-height: 42px;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        -webkit-tap-highlight-color: transparent;
    }
    .alt-page .btn-sm { min-height: 36px; }

    .alt-page .btn-electric {
        background: linear-gradient(135deg, var(--c-blue-2) 0%, var(--c-blue) 100%);
        border: 1px solid var(--c-blue);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(29, 78, 216, 0.22);
    }
    .alt-page .btn-electric:hover:not(:disabled) {
        background: linear-gradient(135deg, var(--c-blue) 0%, var(--c-navy-2) 100%);
        transform: translateY(-1px);
    }
    .alt-page .btn-electric:disabled {
        background: #cbd5e1;
        border-color: #cbd5e1;
        color: #64748b;
        box-shadow: none;
        cursor: not-allowed;
    }

    .alt-page .btn-dark {
        background: var(--c-navy);
        border: 1px solid var(--c-navy);
        color: #ffffff;
    }
    .alt-page .btn-dark:hover { background: var(--c-navy-2); }

    .alt-page .btn-outline {
        background: #ffffff;
        border: 1px solid var(--c-blue-border);
        color: var(--c-blue);
    }
    .alt-page .btn-outline:hover {
        background: var(--c-blue-soft);
        border-color: var(--c-blue);
    }

    .alt-page .btn-secondary {
        background: #ffffff;
        border: 1px solid var(--c-line);
        color: var(--c-text);
    }
    .alt-page .btn-secondary:hover { background: #f8fafc; }

    .alt-page .btn-danger {
        background: var(--c-bad-bg);
        border: 1px solid var(--c-bad-border);
        color: var(--c-bad);
    }
    .alt-page .btn-danger:hover { background: #ef4444; border-color: #ef4444; color: #ffffff; }
    .alt-page .btn-danger .del-ico { display: none; }

    /* ---------- Badge ---------- */
    .alt-page .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .4px;
        text-transform: uppercase;
        background: var(--c-blue-soft);
        color: var(--c-blue);
        border: 1px solid var(--c-blue-border);
    }
    .alt-page .badge.badge-dark {
        background: var(--c-navy);
        color: #ffffff;
        border-color: var(--c-navy);
    }

    /* ---------- Kartu ---------- */
    .alt-page .card {
        background: #ffffff;
        border: 1px solid var(--c-line);
        border-radius: 20px;
        padding: clamp(16px, 3.4vw, 28px);
        box-shadow: 0 4px 14px rgba(11, 31, 68, 0.05);
        color: var(--c-text);
        margin-bottom: 20px;
    }
    .alt-page .card h3 { color: var(--c-navy); font-weight: 800; }
    .alt-page .card .description { color: var(--c-muted); line-height: 1.6; }

    /* ---------- Isian ---------- */
    .alt-page input[type="text"] {
        min-height: 46px;
        padding: 10px 14px;
        border-radius: 12px;
        border: 1.5px solid var(--c-line);
        background: #ffffff;
        color: var(--c-navy);
        font-size: 14px;
        font-weight: 600;
        font-family: inherit;
    }
    .alt-page input[type="text"]:focus {
        outline: none;
        border-color: var(--c-blue-2);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }
    .alt-page input[type="file"] {
        color: var(--c-text);
        font-size: 13px;
        max-width: 100%;
    }
    .alt-page input[type="file"]::file-selector-button {
        margin-right: 10px;
        padding: 8px 12px;
        border: 1px solid var(--c-blue-border);
        border-radius: 9px;
        background: #ffffff;
        color: var(--c-blue);
        font-weight: 700;
        cursor: pointer;
    }

    /* ========== Notifikasi ========== */
    .alt-alert {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        padding: 14px 18px;
        border-radius: 14px;
        margin-bottom: 16px;
        border: 1px solid;
        animation: altFadeIn .35s ease;
    }
    .alt-alert-success { background: var(--c-ok-bg); border-color: var(--c-ok-border); color: var(--c-ok); }
    .alt-alert-error   { background: var(--c-bad-bg); border-color: var(--c-bad-border); color: var(--c-bad); }
    .alt-alert-icon {
        flex-shrink: 0;
        width: 30px; height: 30px;
        border-radius: 50%;
        display: grid; place-items: center;
        color: #ffffff;
    }
    .alt-alert-success .alt-alert-icon { background: #16a34a; }
    .alt-alert-error .alt-alert-icon   { background: #ef4444; }
    .alt-alert strong { display: block; font-size: 14px; }
    .alt-alert p { margin: 2px 0 0; font-size: 13px; }

    /* ========== Pilihan Mode ========== */
    .mode-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }
    .mode-box {
        position: relative;
        border-radius: 20px;
        padding: clamp(16px, 3vw, 24px);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 18px;
        min-width: 0;
        background: #ffffff;
        border: 1.5px solid var(--c-line);
        box-shadow: 0 4px 14px rgba(11, 31, 68, 0.05);
        transition: border-color .2s ease, box-shadow .2s ease, background .2s ease;
    }
    .mode-box:hover { border-color: var(--c-blue-border); }
    .mode-box.active {
        background: var(--c-blue-soft);
        border-color: var(--c-blue-2);
        box-shadow: 0 8px 22px rgba(29, 78, 216, 0.12);
    }

    .mode-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 12px;
    }
    .mode-icon {
        width: 46px; height: 46px;
        border-radius: 13px;
        display: grid; place-items: center;
        background: var(--c-blue-soft);
        border: 1px solid var(--c-blue-border);
        color: var(--c-blue);
        flex-shrink: 0;
    }
    .mode-box.active .mode-icon { background: #ffffff; }
    .mode-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 800;
        padding: 5px 10px;
        border-radius: 999px;
        background: var(--c-blue);
        color: #ffffff;
        letter-spacing: .3px;
        white-space: nowrap;
    }
    .mode-box h3 { font-size: clamp(15px, 3.4vw, 17px); margin: 10px 0 6px; color: var(--c-navy); }
    .mode-box .description { color: var(--c-muted); font-size: 13px; }

    /* ========== Kartu Tambah ========== */
    .alt-section-head {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 4px;
    }
    .alt-section-icon {
        width: 42px; height: 42px;
        border-radius: 12px;
        display: grid; place-items: center;
        background: var(--c-blue-soft);
        color: var(--c-blue);
        flex-shrink: 0;
    }
    .alt-section-head h3 { margin: 0; font-size: clamp(15px, 3.4vw, 17px); }

    .alt-add-form {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 16px;
    }
    .alt-input-wrap {
        position: relative;
        flex: 1;
        min-width: 220px;
    }
    .alt-input-wrap svg {
        position: absolute;
        left: 14px; top: 50%;
        transform: translateY(-50%);
        color: var(--c-muted);
        pointer-events: none;
    }
    .alt-input-wrap input[type="text"] {
        width: 100%;
        padding-left: 42px;
    }

    details.csv-box {
        margin-top: 18px;
        border: 1.5px dashed var(--c-blue-border);
        border-radius: 14px;
        padding: 14px 16px;
        background: #f8fafc;
        transition: border-color .2s ease, background .2s ease;
    }
    details.csv-box[open] {
        border-color: var(--c-blue-2);
        background: var(--c-blue-soft);
    }
    details.csv-box summary {
        cursor: pointer;
        font-weight: 700;
        font-size: 13px;
        color: var(--c-navy);
        list-style: none;
        display: flex;
        align-items: center;
        gap: 10px;
        line-height: 1.4;
    }
    details.csv-box summary::-webkit-details-marker { display: none; }
    details.csv-box summary::before {
        content: '+';
        width: 24px; height: 24px;
        border-radius: 7px;
        display: grid; place-items: center;
        background: var(--c-blue);
        color: #ffffff;
        font-weight: 900;
        font-size: 15px;
        line-height: 1;
        flex-shrink: 0;
    }
    details.csv-box[open] summary::before { content: '−'; }
    .csv-body {
        margin-top: 14px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
    }

    /* ========== Daftar Mobil ========== */
    .list-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 16px;
    }
    .list-head h3 { margin: 0 0 4px; font-size: clamp(16px, 3.6vw, 18px); }
    .list-head .description { margin: 0; }

    .stat-pills { display: flex; gap: 8px; }
    .stat-pill {
        min-width: 80px;
        padding: 9px 16px;
        border-radius: 14px;
        text-align: center;
        border: 1px solid var(--c-line);
        background: #f8fafc;
    }
    .stat-pill b { display: block; font-size: 22px; line-height: 1.1; color: var(--c-navy); }
    .stat-pill span { font-size: 11px; color: var(--c-muted); font-weight: 700; text-transform: uppercase; letter-spacing: .4px; }
    .stat-pill.is-active { background: var(--c-blue-soft); border-color: var(--c-blue-border); }
    .stat-pill.is-active b { color: var(--c-blue); }
    .stat-pill.is-active span { color: var(--c-blue); }

    .min-progress {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        font-size: 12px;
        color: var(--c-muted);
        font-weight: 700;
    }
    .min-progress-bar {
        flex: 1;
        height: 9px;
        border-radius: 999px;
        background: #e2e8f0;
        overflow: hidden;
    }
    .min-progress-bar div {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, var(--c-blue-2) 0%, #60a5fa 100%);
        transition: width .4s ease;
    }

    .alt-page .table-wrapper {
        overflow-x: auto;
        border-radius: 14px;
        border: 1px solid var(--c-line);
        background: #ffffff;
    }
    .alt-table {
        width: 100%;
        border-collapse: collapse;
        color: var(--c-text);
    }
    .alt-table thead th {
        background: #f8fafc;
        color: var(--c-navy);
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 12px 14px;
        text-align: left;
        border: 0;
    }
    .alt-table td {
        vertical-align: middle;
        padding: 12px 14px;
        border: 0;
        border-top: 1px solid var(--c-line);
        color: var(--c-text);
    }
    .alt-table tbody tr { transition: background .15s ease; }
    .alt-table tbody tr:hover { background: #f8fbff; }
    .alt-table tbody tr.is-selected { background: var(--c-blue-soft); }
    .alt-table tbody tr.is-selected:hover { background: #e6f0ff; }

    .code-badge {
        display: inline-grid;
        place-items: center;
        min-width: 42px;
        height: 32px;
        padding: 0 10px;
        border-radius: 9px;
        background: var(--c-navy);
        color: #ffffff;
        font-weight: 800;
        font-size: 12px;
        letter-spacing: .4px;
    }

    .inline-name-form {
        display: flex;
        gap: 8px;
        align-items: center;
    }
    .alt-page .inline-name-form input[type="text"] {
        min-width: 180px;
        flex: 1;
        border-color: transparent;
        background: transparent;
        color: var(--c-navy);
        transition: all .15s ease;
    }
    .alt-page .inline-name-form input[type="text"]:hover {
        border-color: var(--c-line);
        background: #ffffff;
    }
    .alt-page .inline-name-form input[type="text"]:focus {
        border-color: var(--c-blue-2);
        background: #ffffff;
        color: var(--c-navy);
    }
    .inline-name-form .btn {
        opacity: 0;
        transition: opacity .15s ease;
    }
    .alt-table tr:hover .inline-name-form .btn,
    .inline-name-form:focus-within .btn { opacity: 1; }

    .status-btn { min-width: 96px; border-radius: 999px !important; }
    .alt-page .btn-secondary.status-btn { color: var(--c-muted); }

    .empty-state {
        text-align: center;
        padding: 40px 20px !important;
        color: var(--c-muted) !important;
    }
    .empty-state .empty-icon {
        width: 56px; height: 56px;
        margin: 0 auto 12px;
        border-radius: 50%;
        display: grid; place-items: center;
        background: var(--c-blue-soft);
        color: var(--c-blue);
    }
    .empty-state strong { display: block; color: var(--c-navy); margin-bottom: 4px; }

    .alt-page .action-row {
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid var(--c-line);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    @keyframes altFadeIn {
        from { opacity: 0; transform: translateY(-6px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* =========================================================
       TABLET
       ========================================================= */
    @media (max-width: 780px) {
        .stat-pills { width: 100%; }
        .stat-pill { flex: 1; }
        .inline-name-form .btn { opacity: 1; }
    }

    /* =========================================================
       HP (≤ 640px): kartu dipadatkan, tabel menjadi kartu
       ========================================================= */
    @media (max-width: 640px) {
        .only-d { display: none !important; }
        .only-m { display: inline !important; }

        .alt-page .card {
            padding: 16px 14px;
            border-radius: 18px;
            margin-bottom: 14px;
        }

        /* Notifikasi */
        .alt-alert { padding: 10px 12px; gap: 10px; margin-bottom: 12px; border-radius: 12px; }
        .alt-alert-icon { width: 26px; height: 26px; }
        .alt-alert strong { font-size: clamp(12.5px, 3.6vw, 13.5px); }
        .alt-alert p { font-size: clamp(11.5px, 3.3vw, 12.5px); }

        /* Dua mode berdampingan, tanpa deskripsi */
        .mode-grid { gap: 8px; margin-bottom: 14px; }
        .mode-box { padding: 12px; gap: 10px; border-radius: 16px; }
        .mode-head { margin-bottom: 6px; align-items: center; }
        .mode-icon { width: 32px; height: 32px; border-radius: 10px; }
        .mode-icon svg { width: 16px; height: 16px; }
        .mode-chip { font-size: 9.5px; padding: 3px 7px; }
        .mode-box .badge,
        .mode-box .description { display: none; }
        .mode-box h3 { font-size: clamp(12.5px, 3.6vw, 14px); margin: 0; line-height: 1.3; }
        .mode-box .btn { font-size: clamp(11.5px, 3.3vw, 12.5px); line-height: 1.25; min-height: 38px; padding: 8px 6px; }

        /* Form tambah */
        .alt-section-icon { width: 36px; height: 36px; border-radius: 10px; }
        .alt-section-head { gap: 10px; }
        .alt-section-head h3 { font-size: clamp(14px, 4vw, 15.5px); }
        .alt-section-head .description { font-size: clamp(11.5px, 3.3vw, 12.5px); line-height: 1.45; margin-top: 0 !important; }
        .alt-add-form { flex-wrap: nowrap; margin-top: 12px; gap: 8px; }
        .alt-input-wrap { min-width: 0; flex: 1 1 auto; }
        /* 16px agar iPhone tidak otomatis zoom saat mengetik */
        .alt-page input[type="text"] { min-height: 46px; font-size: 16px; }
        .alt-input-wrap input[type="text"] { padding-left: 40px; }
        .alt-add-form .btn { width: auto; flex-shrink: 0; padding: 0 14px; font-size: clamp(12.5px, 3.6vw, 13.5px); min-height: 46px; }

        details.csv-box { margin-top: 12px; padding: 10px 12px; }
        details.csv-box summary { font-size: clamp(11.5px, 3.3vw, 12.5px); }
        .csv-body { flex-direction: column; align-items: stretch; margin-top: 10px; gap: 8px; }
        .csv-body form { flex-direction: column; align-items: stretch !important; }
        .csv-body .btn,
        .csv-body input[type="file"] { max-width: 100% !important; width: 100%; }
        .csv-body .btn { font-size: 13px; }
        .alt-page input[type="file"] { font-size: 12.5px; }

        /* Kepala daftar + statistik */
        .list-head { flex-wrap: nowrap; align-items: center; gap: 10px; margin-bottom: 10px; }
        .list-head h3 { font-size: clamp(14.5px, 4.1vw, 16px); margin-bottom: 2px; }
        .list-head .description { font-size: clamp(11px, 3.2vw, 12px); line-height: 1.4; }
        .stat-pills { width: auto; flex-shrink: 0; gap: 6px; }
        .stat-pill { flex: none; min-width: 54px; padding: 6px 10px; border-radius: 12px; }
        .stat-pill b { font-size: 17px; }
        .stat-pill span { font-size: 9.5px; }

        .min-progress { margin-bottom: 12px; font-size: clamp(10.5px, 3vw, 11.5px); gap: 8px; }
        .min-progress-bar { height: 7px; }

        /* Tabel -> satu kartu per mobil */
        .alt-page .table-wrapper { background: transparent; border: 0; overflow: visible; }
        .alt-table, .alt-table tbody { display: block; width: 100%; }
        .alt-table thead { display: none; }

        /* Baris 1: kode + nama + hapus. Baris 2: tombol status di bawah nama */
        .alt-table tbody tr {
            display: grid;
            grid-template-columns: auto minmax(0, 1fr) auto;
            grid-template-areas:
                "code name   del"
                ".    status status";
            align-items: center;
            column-gap: 10px;
            row-gap: 8px;
            margin-bottom: 10px;
            padding: 12px;
            border-radius: 14px;
            background: #ffffff;
            border: 1px solid var(--c-line);
            box-shadow: 0 2px 8px rgba(11, 31, 68, 0.04);
        }
        .alt-table tbody tr:hover { background: #ffffff; }
        .alt-table tbody tr.is-selected {
            background: var(--c-blue-soft);
            border-color: var(--c-blue-2);
        }
        .alt-table tbody tr td { padding: 0; border: 0; width: auto !important; }
        .alt-table tbody tr form { margin: 0; }
        .alt-table tbody tr td:nth-child(1) { grid-area: code; }
        .alt-table tbody tr td:nth-child(2) { grid-area: name; min-width: 0; }
        .alt-table tbody tr td:nth-child(3) { grid-area: status; }
        .alt-table tbody tr td:nth-child(4) { grid-area: del; }

        .code-badge { min-width: 36px; height: 30px; font-size: 11.5px; padding: 0 8px; }

        /* Nama: terlihat bisa diedit (garis putus-putus), tombol Simpan muncul saat diketik */
        .inline-name-form { flex-wrap: wrap; gap: 8px; }
        .alt-page .inline-name-form input[type="text"] {
            min-width: 0;
            width: 100%;
            flex: 1 1 100%;
            min-height: 40px;
            padding: 6px 8px;
            font-size: 16px;
            font-weight: 700;
            line-height: 1.3;
            border: 1.5px dashed var(--c-blue-border);
            background: #ffffff;
            text-overflow: ellipsis;
        }
        .inline-name-form .btn { display: none; width: 100%; opacity: 1; min-height: 40px; }
        .inline-name-form:focus-within .btn { display: inline-flex; justify-content: center; }

        /* Status: tombol lebar di bawah nama, mudah disentuh */
        .alt-table .status-btn {
            width: 100%;
            min-width: 0;
            min-height: 40px;
            padding: 0 12px;
            font-size: clamp(12.5px, 3.6vw, 13.5px);
            justify-content: center;
        }
        .alt-table tbody tr td:nth-child(3) form { width: 100%; }

        /* Hapus jadi ikon */
        .alt-table .btn-danger { min-height: 40px; width: 40px; padding: 0; justify-content: center; }
        .alt-table .btn-danger .del-text { display: none; }
        .alt-page .btn-danger .del-ico { display: block; }

        /* Keadaan kosong */
        .alt-table tbody tr:has(.empty-state) { display: block; padding: 0; background: transparent; border: 0; box-shadow: none; }
        .alt-table td.empty-state { display: block; padding: 24px 12px !important; font-size: 12.5px; }
        .empty-state strong { font-size: 14px; }
        .empty-state .empty-icon { width: 48px; height: 48px; margin-bottom: 8px; }

        /* Tombol bawah: tetap terlihat di bawah layar saat daftar digulir */
        .alt-page .action-row {
            position: sticky;
            bottom: 0;
            z-index: 5;
            flex-direction: column-reverse;
            align-items: stretch;
            margin: 14px -14px -16px;
            padding: 10px 14px calc(10px + env(safe-area-inset-bottom));
            gap: 6px;
            border-top: 1px solid var(--c-line);
            border-radius: 0 0 18px 18px;
            background: rgba(255, 255, 255, 0.94);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
            box-shadow: 0 -10px 24px rgba(11, 31, 68, 0.08);
        }
        .alt-page .action-row .btn {
            width: 100%;
            justify-content: center;
            text-align: center;
            text-decoration: none;
            min-height: 46px;
            font-size: clamp(13px, 3.8vw, 14.5px);
        }
        /* Tombol kembali dibuat lebih ringan agar bar bawah tidak terlalu tinggi */
        .alt-page .action-row .btn-secondary {
            min-height: 38px;
            font-size: 12.5px;
            background: transparent;
            border-color: transparent;
            box-shadow: none;
        }
    }

    /* HP kecil (≤ 400px): kartu mode ditumpuk agar teks tidak sesak */
    @media (max-width: 400px) {
        .mode-grid { grid-template-columns: 1fr; gap: 8px; }

        .mode-box {
            flex-direction: row;
            align-items: center;
            gap: 10px;
            padding: 12px;
        }

        .mode-box > div:first-child { flex: 1; min-width: 0; }

        .mode-box > div:first-child .mode-head {
            display: none; /* ikon disembunyikan; status tetap terlihat lewat warna kartu */
        }

        .mode-box.active > div:first-child::before {
            content: '● Aktif';
            display: inline-block;
            margin-bottom: 4px;
            padding: 2px 8px;
            border-radius: 999px;
            background: var(--c-blue);
            color: #ffffff;
            font-size: 10px;
            font-weight: 800;
        }

        .mode-box form { flex: 0 0 46%; }
        .mode-box .btn { min-height: 40px; }

        .stat-pill { min-width: 48px; padding: 5px 8px; }

        .alt-page .card { padding: 14px 12px; }

        .alt-page .action-row {
            margin: 12px -12px -14px;
            padding-left: 12px;
            padding-right: 12px;
        }
    }

    @media (hover: none) {
        .mode-box:hover { border-color: var(--c-line); }
        .mode-box.active:hover { border-color: var(--c-blue-2); }
    }

    @media (prefers-reduced-motion: reduce) {
        .alt-alert { animation: none; }
    }
</style>
@endpush

@section('content')
<div class="alt-page">

    {{-- Notifikasi Berhasil --}}
    @if(session('success'))
        <div class="alt-alert alt-alert-success">
            <div class="alt-alert-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <div>
                <strong>Berhasil!</strong>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    {{-- Notifikasi Error --}}
    @if(session('error'))
        <div class="alt-alert alt-alert-error">
            <div class="alt-alert-icon">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="7" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            </div>
            <div>
                <strong>Perhatian!</strong>
                <p>{{ session('error') }}</p>
            </div>
        </div>
    @endif

    {{-- Pilihan Mode --}}
    <div class="mode-grid">
        <div class="mode-box {{ $state->alternative_mode !== 'custom' ? 'active' : '' }}">
            <div>
                <div class="mode-head">
                    <div class="mode-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    </div>
                    @if($state->alternative_mode !== 'custom')
                        <span class="mode-chip">● <span class="only-d">Sedang Digunakan</span><span class="only-m">Aktif</span></span>
                    @endif
                </div>
                <span class="badge badge-benefit">Opsi 1</span>
                <h3>Gunakan Alternatif Mobil Bawaan Sistem</h3>
                <p class="description" style="margin-bottom:0;">
                    Mengaktifkan {{ $defaultCount }} Alternatif mobil listrik yang tersedia di sistem. Anda tetap dapat menambahkan mobil lain.
                </p>
            </div>
            <form action="{{ route('alternatives.mode', 'default') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-electric" style="width:100%;">
                    <span class="only-d">Gunakan Alternatif Mobil Dari Sistem ({{ $defaultCount }})</span>
                    <span class="only-m">Pakai Bawaan ({{ $defaultCount }})</span>
                </button>
            </form>
        </div>

        <div class="mode-box {{ $state->alternative_mode === 'custom' ? 'active' : '' }}">
            <div>
                <div class="mode-head">
                    <div class="mode-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                    </div>
                    @if($state->alternative_mode === 'custom')
                        <span class="mode-chip">● <span class="only-d">Sedang Digunakan</span><span class="only-m">Aktif</span></span>
                    @endif
                </div>
                <span class="badge badge-dark">Opsi 2</span>
                <h3>Tambahkan Alternatif Mobil Sendiri</h3>
                <p class="description" style="margin-bottom:0;">
                    Fokus pada daftar mobil listrik yang Anda masukkan sendiri tanpa mencampur data bawaan.
                </p>
            </div>
            <form action="{{ route('alternatives.mode', 'custom') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-dark" style="width:100%;">
                    <span class="only-d">Gunakan Alternatif Mobil Sendiri</span>
                    <span class="only-m">Pakai Alternatif Mobil Sendiri</span>
                </button>
            </form>
        </div>
    </div>

    {{-- Form Tambah (mode custom) --}}
    @if($state->alternative_mode === 'custom')
        <section class="card">
            <div class="alt-section-head">
                <div class="alt-section-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                </div>
                <div>
                    <h3>Tambah Alternatif Mobil Listrik</h3>
                    <p class="description" style="margin:2px 0 0;">Cukup masukkan nama mobil listrik. Kode alternatif (A1, A2, ...) dibuat otomatis.</p>
                </div>
            </div>

            <form action="{{ route('alternatives.store') }}" method="POST">
                @csrf
                <div class="alt-add-form">
                    <div class="alt-input-wrap">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 17h14v-5l-2-5H7l-2 5v5z"/><circle cx="7.5" cy="17" r="1.5"/><circle cx="16.5" cy="17" r="1.5"/></svg>
                        <input type="text" name="vehicle_name" value="{{ old('vehicle_name') }}" placeholder="Contoh: Hyundai Ioniq 5 / BYD Seal" required>
                    </div>
                    <button type="submit" class="btn btn-electric">+ Tambah Alternatif Mobil</button>
                </div>
            </form>

            <details class="csv-box">
                <summary>Impor Banyak Data via File CSV atau Formulir Lengkap</summary>
                <div class="csv-body">
                    <form action="{{ route('alternatives.import') }}" method="POST" enctype="multipart/form-data" style="display:flex; gap:8px; flex:1; flex-wrap:wrap; align-items:center;">
                        @csrf
                        <input type="file" name="file" accept=".csv,.txt" required style="max-width:300px;">
                        <button type="submit" class="btn btn-outline btn-sm">Unggah CSV</button>
                    </form>
                    <a href="{{ route('alternatives.create') }}" class="btn btn-outline btn-sm">Buka Formulir Spesifikasi Lengkap →</a>
                </div>
            </details>
        </section>
    @endif

    {{-- Daftar Mobil --}}
    <section class="card" id="daftar-mobil">
        <div class="list-head">
            <div>
                <h3>Daftar Alternatif Mobil Listrik</h3>
                <p class="description">Minimal 2 alternatif berstatus Aktif untuk melihat hasil perangkingan.</p>
            </div>
            <div class="stat-pills">
                <div class="stat-pill is-active">
                    <b>{{ $selectedCount }}</b>
                    <span>Aktif</span>
                </div>
                <div class="stat-pill">
                    <b>{{ $alternatives->count() }}</b>
                    <span>Total</span>
                </div>
            </div>
        </div>

        <div class="min-progress">
            <span>Syarat minimal</span>
            <div class="min-progress-bar">
                <div style="width: {{ min($selectedCount, 2) / 2 * 100 }}%;"></div>
            </div>
            <span style="color: {{ $selectedCount >= 2 ? '#ffffff' : '#bfdbfe' }};">
                {{ min($selectedCount, 2) }}/2 {{ $selectedCount >= 2 ? '✓' : '' }}
            </span>
        </div>

        <div class="table-wrapper">
            <table class="alt-table">
                <thead>
                    <tr>
                        <th style="width: 75px;">Kode</th>
                        <th>Nama Mobil Listrik</th>
                        <th style="width: 120px;">Status</th>
                        <th style="width: 90px;">Hapus</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alternatives as $idx => $item)
                        <tr class="{{ $item->is_selected ? 'is-selected' : '' }}">
                            <td><span class="code-badge">{{ $item->code ?? ('A' . ($idx + 1)) }}</span></td>
                            <td>
                                <form action="{{ route('alternatives.update', $item) }}" method="POST" class="inline-name-form">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="vehicle_name" value="{{ $item->vehicle_name }}" required>
                                    <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('alternatives.toggle', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    @if($item->is_selected)
                                        <button type="submit" class="btn btn-electric btn-sm status-btn">✓ Aktif</button>
                                    @else
                                        <button type="submit" class="btn btn-secondary btn-sm status-btn">Nonaktif</button>
                                    @endif
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('alternatives.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus {{ $item->vehicle_name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" aria-label="Hapus {{ $item->vehicle_name }}">
                                        <span class="del-text">Hapus</span>
                                        <svg class="del-ico" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty-state">
                                <div class="empty-icon">
                                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 17h14v-5l-2-5H7l-2 5v5z"/><circle cx="7.5" cy="17" r="1.5"/><circle cx="16.5" cy="17" r="1.5"/></svg>
                                </div>
                                <strong>Belum ada Alternatif</strong>
                                Tambahkan minimal 2 alternatif di atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="action-row">
            @if($state->mode === 'default')
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">← Kembali ke Beranda</a>
            @else
                <a href="{{ route('ahp.index') }}" class="btn btn-secondary">← Kembali ke Penilaian Kepentingan</a>
            @endif

            @if($selectedCount >= 2)
                <a href="{{ route('alternatives.values') }}" class="btn btn-electric">
                    Lanjut Isi Data Alternatif →
                </a>
            @else
                <button type="button" class="btn btn-electric" disabled>
                    Pilih Minimal 2 Alternatif Aktif
                </button>
            @endif
        </div>
    </section>
</div>
@endsection