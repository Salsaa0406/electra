@extends('layouts.app')

@section('title', 'Pengaturan Kriteria - SPK Mobil Listrik')
@section('wizard-step', 1)
@section('page-title', 'Pengaturan Kriteria')
@section('page-subtitle', 'Tentukan kriteria yang akan dipakai untuk menilai mobil listrik. Kode kriteria dibuat otomatis oleh sistem.')

@push('styles')
<style>
    /* =========================================================
       TEMA (mengikuti beranda: navy & biru)
       ========================================================= */
    .crit-page {
        --c-navy: #0b1f44;
        --c-navy-2: #153a7a;
        --c-blue: #1d4ed8;
        --c-blue-2: #2563eb;
        --c-blue-soft: #eff6ff;
        --c-blue-border: #bfdbfe;
        --c-line: #e2e8f0;
        --c-text: #334155;
        --c-muted: #64748b;
        --c-benefit: #15803d;
        --c-benefit-bg: #dcfce7;
        --c-cost: #b45309;
        --c-cost-bg: #fef3c7;
    }

    /* Penyesuaian tombol & elemen bawaan layout agar senada */
    .crit-page .btn-electric {
        background: linear-gradient(135deg, var(--c-blue-2) 0%, var(--c-blue) 100%);
        border-color: var(--c-blue);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(29, 78, 216, 0.22);
    }

    .crit-page .btn-electric:hover:not(:disabled) {
        background: linear-gradient(135deg, var(--c-blue) 0%, var(--c-navy-2) 100%);
        transform: translateY(-1px);
    }

    .crit-page .btn-electric:disabled {
        background: #cbd5e1;
        border-color: #cbd5e1;
        color: #64748b;
        box-shadow: none;
        cursor: not-allowed;
    }

    .crit-page .btn-dark {
        background: var(--c-navy);
        border-color: var(--c-navy);
        color: #ffffff;
    }

    .crit-page .btn-dark:hover {
        background: var(--c-navy-2);
    }

    .crit-page .btn-outline {
        border-color: var(--c-blue-border);
        color: var(--c-blue);
        background: #ffffff;
    }

    .crit-page .btn-outline:hover {
        background: var(--c-blue-soft);
        border-color: var(--c-blue);
    }

    .crit-page input[type="text"]:focus,
    .crit-page select:focus {
        outline: none;
        border-color: var(--c-blue-2);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .crit-page input[type="checkbox"] {
        accent-color: var(--c-blue);
    }

    .crit-page .card {
        border-radius: 20px;
        border: 1px solid var(--c-line);
        box-shadow: 0 4px 14px rgba(11, 31, 68, 0.05);
    }

    .crit-page thead th {
        background: #f8fafc;
        color: var(--c-navy);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .crit-page tbody tr {
        transition: background 0.15s ease;
    }

    .crit-page tbody tr:hover {
        background: #f8fbff;
    }

    /* =========================================================
       BANNER MODE
       ========================================================= */
    .mode-banner {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px 24px;
        border-radius: 18px;
        margin-bottom: 20px;
        color: #ffffff;
        background:
            radial-gradient(circle at 90% 0%, rgba(96, 165, 250, 0.3) 0%, transparent 45%),
            linear-gradient(135deg, var(--c-navy) 0%, var(--c-navy-2) 60%, var(--c-blue) 100%);
        box-shadow: 0 14px 30px rgba(11, 31, 68, 0.15);
    }

    .mode-banner-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(191, 219, 254, 0.3);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .mode-banner small {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        color: #bfdbfe;
        margin-bottom: 2px;
    }

    .mode-banner strong {
        font-size: 16.5px;
        font-weight: 800;
    }

    .mode-banner p {
        font-size: 13px;
        color: #dbeafe;
        margin: 3px 0 0;
        line-height: 1.55;
    }

    /* =========================================================
       KEPALA KARTU
       ========================================================= */
    .card-head {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 18px;
    }

    .card-head-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: var(--c-blue-soft);
        color: var(--c-blue);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .card-head h3 {
        font-size: 17px;
        font-weight: 800;
        color: var(--c-navy);
        margin: 0 0 4px;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .card-head .description {
        margin: 0;
        line-height: 1.6;
    }

    .count-pill {
        font-size: 12px;
        font-weight: 800;
        color: var(--c-blue);
        background: var(--c-blue-soft);
        border: 1px solid var(--c-blue-border);
        padding: 3px 10px;
        border-radius: 999px;
    }

    /* =========================================================
       FORM TAMBAH
       ========================================================= */
    .add-grid {
        display: grid;
        grid-template-columns: 2fr 1.3fr auto;
        gap: 14px;
        align-items: end;
        background: #f8fafc;
        border: 1px solid var(--c-line);
        border-radius: 15px;
        padding: 18px;
    }

    .field-label {
        display: block;
        font-size: 12.5px;
        font-weight: 700;
        color: var(--c-navy);
        margin-bottom: 7px;
    }

    .add-grid .btn {
        height: 44px;
        padding: 0 22px;
        white-space: nowrap;
    }

    .type-hint {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 18px;
        margin-top: 12px;
        font-size: 12.5px;
        color: var(--c-muted);
    }

    .type-hint span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    /* Label jenis kriteria */
    .type-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11.5px;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 999px;
        letter-spacing: 0.2px;
    }

    .type-chip.benefit {
        background: var(--c-benefit-bg);
        color: var(--c-benefit);
    }

    .type-chip.cost {
        background: var(--c-cost-bg);
        color: var(--c-cost);
    }

    /* =========================================================
       KRITERIA BAWAAN (DETAILS)
       ========================================================= */
    details.preset-box {
        margin-top: 18px;
        border: 1px solid var(--c-line);
        border-radius: 15px;
        background: #ffffff;
        overflow: hidden;
    }

    details.preset-box summary {
        cursor: pointer;
        list-style: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 15px 18px;
        font-weight: 700;
        font-size: 14px;
        color: var(--c-navy);
        transition: background 0.15s ease;
    }

    details.preset-box summary::-webkit-details-marker {
        display: none;
    }

    details.preset-box summary:hover {
        background: var(--c-blue-soft);
    }

    details.preset-box summary .summary-left {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    details.preset-box summary .summary-left small {
        font-weight: 500;
        color: var(--c-muted);
        font-size: 12.5px;
    }

    details.preset-box .chev {
        color: var(--c-blue);
        transition: transform 0.2s ease;
        flex-shrink: 0;
    }

    details.preset-box[open] .chev {
        transform: rotate(180deg);
    }

    details.preset-box[open] summary {
        border-bottom: 1px solid var(--c-line);
    }

    .preset-body {
        padding: 16px 18px 18px;
    }

    .preset-footer {
        margin-top: 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        font-size: 12.5px;
        color: var(--c-muted);
    }

    /* =========================================================
       TABEL KRITERIA AKTIF
       ========================================================= */
    .code-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 42px;
        padding: 5px 10px;
        border-radius: 9px;
        background: var(--c-navy);
        color: #ffffff;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.4px;
    }

    .crit-name {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .crit-name strong {
        color: var(--c-navy);
    }

    .inline-edit-form {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
    }

    .inline-edit-form input[type="text"] {
        min-width: 170px;
        flex: 1;
    }

    .inline-edit-form select {
        width: 120px;
    }

    .empty-state {
        text-align: center;
        padding: 34px 16px !important;
        color: var(--c-muted);
    }

    .empty-state .empty-icon {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background: var(--c-blue-soft);
        color: var(--c-blue);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 10px;
    }

    .empty-state strong {
        display: block;
        color: var(--c-navy);
        font-size: 14.5px;
        margin-bottom: 4px;
    }

    /* Status syarat minimal */
    .req-status {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 16px;
        padding: 12px 16px;
        border-radius: 12px;
        font-size: 13px;
        line-height: 1.5;
    }

    .req-status.ok {
        background: var(--c-benefit-bg);
        color: var(--c-benefit);
    }

    .req-status.warn {
        background: var(--c-blue-soft);
        color: var(--c-blue);
        border: 1px dashed var(--c-blue-border);
    }

    .crit-page .action-row {
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid var(--c-line);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    /* Baris kriteria bawaan yang dicentang diberi sorotan */
    .preset-table tr:has(input[type="checkbox"]:checked) td {
        background: var(--c-blue-soft);
    }

    .preset-name {
        cursor: pointer;
        display: block;
    }

    @media (max-width: 720px) {
        .add-grid {
            grid-template-columns: 1fr;
        }
        .add-grid .btn {
            width: 100%;
        }
        .mode-banner {
            align-items: flex-start;
            padding: 18px;
        }
        .crit-page .action-row .btn {
            width: 100%;
            justify-content: center;
            text-align: center;
        }
    }

    /* =========================================================
       TAMPILAN HP (≤ 640px): tabel diubah menjadi kartu
       ========================================================= */
    @media (max-width: 640px) {
        .crit-page .card {
            padding: 18px 16px;
            border-radius: 18px;
        }

        .mode-banner {
            gap: 12px;
            padding: 16px;
            border-radius: 16px;
        }

        .mode-banner-icon {
            width: 40px;
            height: 40px;
            border-radius: 11px;
        }

        .mode-banner strong {
            font-size: 15.5px;
        }

        .card-head {
            gap: 12px;
            margin-bottom: 14px;
        }

        .card-head-icon {
            width: 38px;
            height: 38px;
        }

        .card-head h3 {
            font-size: 16px;
        }

        /* Isian lebih mudah disentuh & tidak memicu zoom otomatis di iPhone */
        .crit-page input[type="text"],
        .crit-page select {
            font-size: 16px;
            min-height: 46px;
        }

        .add-grid {
            padding: 14px;
            gap: 12px;
        }

        .add-grid .btn {
            height: 48px;
        }

        .type-hint {
            flex-direction: column;
            gap: 8px;
        }

        details.preset-box summary {
            padding: 14px;
        }

        .preset-body {
            padding: 14px;
        }

        /* ---------- Kriteria bawaan: tabel -> kartu centang ---------- */
        .crit-page .table-wrapper:has(.mobile-cards) {
            border: none;
            box-shadow: none;
            background: transparent;
            overflow: visible;
        }

        .mobile-cards thead {
            display: none;
        }

        .mobile-cards,
        .mobile-cards tbody {
            display: block;
            width: 100%;
        }

        .mobile-cards td {
            display: block;
            padding: 0;
            border: none;
            background: transparent !important;
        }

        .preset-table tr {
            display: grid;
            grid-template-columns: auto 1fr;
            align-items: center;
            gap: 10px 12px;
            padding: 14px;
            margin-bottom: 10px;
            border: 1.5px solid var(--c-line);
            border-radius: 14px;
            background: #ffffff;
            transition: border-color 0.15s ease, background 0.15s ease;
        }

        .preset-table tr:has(input[type="checkbox"]:checked) {
            border-color: var(--c-blue-2);
            background: var(--c-blue-soft);
        }

        .preset-table input[type="checkbox"] {
            width: 22px !important;
            height: 22px !important;
        }

        .preset-table .col-type {
            grid-column: 1 / -1;
        }

        .preset-table .col-type select {
            width: 100%;
        }

        .preset-footer {
            flex-direction: column;
            align-items: stretch;
            text-align: center;
        }

        .preset-footer .btn {
            width: 100%;
            min-height: 46px;
            justify-content: center;
            box-sizing: border-box;
        }

        /* ---------- Daftar kriteria aktif: tabel -> kartu ---------- */
        .active-table tr {
            display: grid;
            grid-template-columns: auto 1fr auto;
            align-items: center;
            gap: 12px;
            padding: 14px;
            margin-bottom: 10px;
            border: 1px solid var(--c-line);
            border-radius: 14px;
            background: #ffffff;
            box-shadow: 0 2px 8px rgba(11, 31, 68, 0.04);
        }

        .active-table .col-code {
            grid-column: 1;
            grid-row: 1;
        }

        .active-table .col-del {
            grid-column: 3;
            grid-row: 1;
            justify-self: end;
        }

        .active-table .col-main {
            grid-column: 1 / -1;
            grid-row: 2;
        }

        /* Mode default: kode & nama sejajar dalam satu baris */
        .active-table.is-default .col-main {
            grid-column: 2 / -1;
            grid-row: 1;
        }

        .active-table td.empty-state {
            grid-column: 1 / -1;
        }

        .active-table .col-del .btn {
            min-height: 38px;
            padding: 0 14px;
        }

        .inline-edit-form {
            gap: 10px;
        }

        .inline-edit-form input[type="text"] {
            flex: 1 1 100%;
            min-width: 0;
        }

        .inline-edit-form select {
            flex: 1 1 auto;
            width: auto;
        }

        .inline-edit-form .btn {
            flex: 0 0 auto;
            min-height: 46px;
            padding: 0 18px;
        }

        .req-status {
            align-items: flex-start;
        }

        .req-status svg {
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* Tombol utama tampil paling atas & penuh selebar layar */
        .crit-page .action-row {
            flex-direction: column-reverse;
            align-items: stretch;
            gap: 10px;
        }

        .crit-page .action-row .btn {
            min-height: 48px;
            box-sizing: border-box;
        }
    }

    /* =========================================================
       PENYESUAIAN HP TAMBAHAN (font fluid + susunan card)
       ========================================================= */
    .crit-page {
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    .crit-page .card-head h3,
    .crit-page .crit-name strong,
    .crit-page .description {
        overflow-wrap: anywhere;
    }

    @media (max-width: 640px) {
        .crit-page .card {
            margin-bottom: 14px;
        }

        /* ---------- Banner ---------- */
        .mode-banner small {
            font-size: 10.5px;
        }

        .mode-banner strong {
            font-size: clamp(14.5px, 4.2vw, 16px);
        }

        .mode-banner p {
            font-size: clamp(12px, 3.4vw, 13px);
            line-height: 1.5;
        }

        /* ---------- Kepala kartu ---------- */
        .card-head h3 {
            font-size: clamp(15px, 4.3vw, 17px);
            gap: 6px 8px;
        }

        .card-head .description {
            font-size: clamp(12px, 3.4vw, 13px);
            line-height: 1.55;
        }

        .count-pill {
            font-size: 11px;
            padding: 2px 9px;
        }

        /* ---------- Form tambah ---------- */
        .field-label {
            font-size: 12.5px;
            margin-bottom: 6px;
        }

        .add-grid .btn {
            font-size: 14px;
        }

        .type-hint {
            font-size: 12px;
            line-height: 1.5;
            gap: 6px;
        }

        .type-hint span {
            flex-wrap: wrap;
        }

        .type-chip {
            font-size: 11px;
            padding: 3px 9px;
        }

        /* ---------- Kriteria bawaan ---------- */
        details.preset-box summary {
            font-size: 13.5px;
            line-height: 1.4;
        }

        details.preset-box summary .summary-left {
            gap: 10px;
            align-items: flex-start;
            min-width: 0;
        }

        details.preset-box summary .summary-left small {
            font-size: 11.5px;
            line-height: 1.45;
            display: inline-block;
            margin-top: 2px;
        }

        .preset-name strong {
            font-size: clamp(13.5px, 3.9vw, 15px);
            line-height: 1.35;
        }

        .preset-footer {
            font-size: 12px;
            gap: 10px;
        }

        .preset-footer .btn {
            font-size: 14px;
        }

        /* ---------- Daftar aktif ---------- */
        .code-badge {
            min-width: 38px;
            font-size: 11.5px;
            padding: 4px 9px;
        }

        .crit-name {
            gap: 8px;
        }

        .crit-name strong {
            font-size: clamp(14px, 4vw, 15.5px);
            line-height: 1.35;
        }

        .active-table .col-del .btn {
            font-size: 12.5px;
        }

        .inline-edit-form .btn {
            font-size: 13.5px;
        }

        .req-status {
            font-size: 12.5px;
            padding: 10px 12px;
            line-height: 1.5;
        }

        .empty-state strong {
            font-size: 14px;
        }

        .empty-state {
            font-size: 12.5px;
        }

        .crit-page .action-row .btn {
            font-size: 14px;
        }
    }

    /* HP kecil (≤ 380px) */
    @media (max-width: 380px) {
        .crit-page .card {
            padding: 14px 12px;
            border-radius: 16px;
        }

        .mode-banner {
            padding: 14px 12px;
            gap: 10px;
        }

        .mode-banner-icon,
        .card-head-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
        }

        .mode-banner-icon svg,
        .card-head-icon svg {
            width: 18px;
            height: 18px;
        }

        .add-grid {
            padding: 12px;
        }

        .preset-table tr,
        .active-table tr {
            padding: 12px;
            gap: 8px 10px;
        }

        /* Pilihan jenis & tombol Simpan: tombol turun ke baris sendiri */
        .inline-edit-form select {
            flex: 1 1 100%;
            width: 100%;
        }

        .inline-edit-form .btn {
            flex: 1 1 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="crit-page">

    {{-- ======================= BANNER MODE ======================= --}}
    <div class="mode-banner">
        <div class="mode-banner-icon">
            @if($state->mode === 'default')
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                </svg>
            @else
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="4" y1="21" x2="4" y2="14"></line>
                    <line x1="4" y1="10" x2="4" y2="3"></line>
                    <line x1="12" y1="21" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12" y2="3"></line>
                    <line x1="20" y1="21" x2="20" y2="16"></line>
                    <line x1="20" y1="12" x2="20" y2="3"></line>
                    <line x1="1" y1="14" x2="7" y2="14"></line>
                    <line x1="9" y1="8" x2="15" y2="8"></line>
                    <line x1="17" y1="16" x2="23" y2="16"></line>
                </svg>
            @endif
        </div>
        <div>
            <small>Mode yang dipilih</small>
            @if($state->mode === 'default')
                <strong>Kriteria Bawaan</strong>
                <p>Kriteria sudah disiapkan sistem. Silakan periksa daftarnya, lalu lanjutkan ke penilaian kepentingan.</p>
            @else
                <strong>Atur Kriteria Sendiri</strong>
                <p>Tambahkan kriteria sendiri atau pilih dari kriteria bawaan. Minimal 2 kriteria untuk melanjutkan.</p>
            @endif
        </div>
    </div>

    {{-- ============ TAMBAH & PILIH KRITERIA (khusus mode custom) ============ --}}
    @if($state->mode !== 'default')
        <section class="card">
            <div class="card-head">
                <div class="card-head-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                </div>
                <div>
                    <h3>Tambah Kriteria Baru</h3>
                    <p class="description">Tulis nama kriteria, lalu pilih jenisnya: <strong>Benefit</strong> jika nilai tinggi lebih baik, atau <strong>Cost</strong> jika nilai rendah lebih baik.</p>
                </div>
            </div>

            <form action="{{ route('criteria.custom.store') }}" method="POST">
                @csrf
                <div class="add-grid">
                    <div>
                        <label class="field-label" for="criteria-name">Nama Kriteria</label>
                        <input id="criteria-name" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Harga atau Jarak Tempuh" required>
                    </div>

                    <div>
                        <label class="field-label" for="criteria-type">Jenis Kriteria</label>
                        <select id="criteria-type" name="type" required>
                            <option value="benefit" @selected(old('type') === 'benefit')>Benefit (semakin tinggi semakin baik)</option>
                            <option value="cost" @selected(old('type') === 'cost')>Cost (semakin rendah semakin baik)</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-electric">+ Tambah Kriteria</button>
                </div>
            </form>

            <div class="type-hint">
                <span><span class="type-chip benefit">Benefit</span> contoh: jarak tempuh, kapasitas baterai</span>
                <span><span class="type-chip cost">Cost</span> contoh: harga, waktu pengisian daya</span>
            </div>

            <details class="preset-box">
                <summary>
                    <span class="summary-left">
                        <span class="card-head-icon" style="width:34px; height:34px; border-radius:10px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M9 11l3 3L22 4"></path>
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                            </svg>
                        </span>
                        <span>
                            Pilih dari Kriteria Bawaan Sistem<br>
                            <small>Centang kriteria yang ingin dipakai, lalu klik Terapkan.</small>
                        </span>
                    </span>
                    <svg class="chev" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </summary>

                <div class="preset-body">
                    <form action="{{ route('criteria.store') }}" method="POST">
                        @csrf
                        <div class="table-wrapper">
                            <table class="preset-table mobile-cards">
                                <thead>
                                    <tr>
                                        <th style="width: 70px;">Pilih</th>
                                        <th>Kriteria</th>
                                        <th style="width: 160px;">Jenis</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($availableCriteria as $criterion)
                                        @php
                                            $isChecked = in_array($criterion['key'], $selectedCriteria, true);
                                            $currentType = $activeFieldTypes[$criterion['key']] ?? $criterion['type'];
                                        @endphp
                                        <tr>
                                            <td class="col-check">
                                                <input
                                                    type="checkbox"
                                                    id="preset-{{ $criterion['key'] }}"
                                                    name="criteria[]"
                                                    value="{{ $criterion['key'] }}"
                                                    style="width:18px; height:18px; cursor:pointer;"
                                                    @checked($isChecked)
                                                >
                                            </td>
                                            <td class="col-name">
                                                <label for="preset-{{ $criterion['key'] }}" class="preset-name">
                                                    <strong style="color: var(--c-navy);">{{ $criterion['label'] }}</strong>
                                                </label>
                                            </td>
                                            <td class="col-type">
                                                <select name="types[{{ $criterion['key'] }}]">
                                                    <option value="benefit" @selected($currentType === 'benefit')>Benefit</option>
                                                    <option value="cost" @selected($currentType === 'cost')>Cost</option>
                                                </select>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="preset-footer">
                            <span>Kriteria yang tidak dicentang tidak akan dipakai.</span>
                            <button type="submit" class="btn btn-dark btn-sm">Terapkan Kriteria Terpilih</button>
                        </div>
                    </form>
                </div>
            </details>
        </section>
    @else
        <section class="card">
            <div class="card-head" style="margin-bottom: 0;">
                <div class="card-head-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="16" x2="12" y2="12"></line>
                        <line x1="12" y1="8" x2="12.01" y2="8"></line>
                    </svg>
                </div>
                <div>
                    <h3>Tentang Kriteria Bawaan</h3>
                    <p class="description">
                        Kriteria pada mode ini sudah ditentukan sistem berdasarkan data spesifikasi mobil listrik,
                        sehingga tidak dapat ditambah, dihapus, atau diubah. Jika ingin menyesuaikan kriteria,
                        kembali ke beranda dan pilih <strong>Atur Kriteria Sendiri</strong>.
                    </p>
                </div>
            </div>
        </section>
    @endif

    {{-- ======================= DAFTAR KRITERIA AKTIF ======================= --}}
    <section class="card">
        <div class="card-head">
            <div class="card-head-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="8" y1="6" x2="21" y2="6"></line>
                    <line x1="8" y1="12" x2="21" y2="12"></line>
                    <line x1="8" y1="18" x2="21" y2="18"></line>
                    <line x1="3" y1="6" x2="3.01" y2="6"></line>
                    <line x1="3" y1="12" x2="3.01" y2="12"></line>
                    <line x1="3" y1="18" x2="3.01" y2="18"></line>
                </svg>
            </div>
            <div>
                <h3>
                    Daftar Kriteria Aktif
                    <span class="count-pill">{{ $activeCriteria->count() }} kriteria</span>
                </h3>
                @if($state->mode === 'default')
                    <p class="description">Kriteria berikut akan dipakai dalam perhitungan.</p>
                @else
                    <p class="description">Ubah nama atau jenis langsung di tabel lalu klik <strong>Simpan</strong>. Kriteria yang tidak diperlukan bisa dihapus.</p>
                @endif
            </div>
        </div>

        <div class="table-wrapper">
            <table class="active-table mobile-cards {{ $state->mode === 'default' ? 'is-default' : '' }}">
                <thead>
                    <tr>
                        <th style="width: 80px;">Kode</th>
                        <th>Nama &amp; Jenis Kriteria</th>
                        @if($state->mode !== 'default')
                            <th style="width: 100px;">Hapus</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($activeCriteria as $criterion)
                        <tr>
                            <td class="col-code"><span class="code-badge">{{ $criterion->code }}</span></td>
                            <td class="col-main">
                                @if($state->mode === 'default')
                                    <div class="crit-name">
                                        <strong>{{ $criterion->name }}</strong>
                                        <span class="type-chip {{ $criterion->type }}">{{ ucfirst($criterion->type) }}</span>
                                    </div>
                                @else
                                    <form action="{{ route('criteria.update', $criterion) }}" method="POST" class="inline-edit-form">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" value="{{ $criterion->name }}" required aria-label="Nama kriteria {{ $criterion->code }}">
                                        <select name="type" required aria-label="Jenis kriteria {{ $criterion->code }}">
                                            <option value="benefit" @selected($criterion->type === 'benefit')>Benefit</option>
                                            <option value="cost" @selected($criterion->type === 'cost')>Cost</option>
                                        </select>
                                        <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
                                    </form>
                                @endif
                            </td>

                            @if($state->mode !== 'default')
                                <td class="col-del">
                                    <form action="{{ route('criteria.destroy', $criterion) }}" method="POST" onsubmit="return confirm('Hapus kriteria {{ $criterion->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $state->mode === 'default' ? 2 : 3 }}" class="empty-state">
                                <div class="empty-icon">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                                        <line x1="3" y1="10" x2="21" y2="10"></line>
                                    </svg>
                                </div>
                                <strong>Belum ada kriteria aktif</strong>
                                @if($state->mode !== 'default')
                                    Tambahkan minimal 2 kriteria melalui form di atas.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($state->mode !== 'default')
            @if($activeCriteria->count() >= 2)
                <div class="req-status ok">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    Jumlah kriteria sudah cukup. Anda bisa melanjutkan ke penilaian kepentingan.
                </div>
            @else
                <div class="req-status warn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    Dibutuhkan minimal 2 kriteria untuk melanjutkan. Saat ini baru ada {{ $activeCriteria->count() }} kriteria.
                </div>
            @endif
        @endif

        <div class="action-row">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">← Kembali ke Beranda</a>

            @if($activeCriteria->count() >= 2)
                <a href="{{ route('ahp.index') }}" class="btn btn-electric">
                    Lanjut ke Penilaian Kepentingan →
                </a>
            @else
                <button type="button" class="btn btn-electric" disabled>
                    Tambahkan Minimal 2 Kriteria
                </button>
            @endif
        </div>
    </section>

</div>
@endsection