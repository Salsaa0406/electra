@extends('layouts.app')

@section('title', 'Penilaian Kepentingan Kriteria - SPK Mobil Listrik')
@section('wizard-step', 2)
@section('page-title', 'Penilaian Kepentingan Kriteria')
@section('page-subtitle', 'Bandingkan kriteria secara berpasangan agar sistem dapat menghitung bobot masing-masing kriteria.')

@push('styles')
<style>
    /* =========================================================
       TEMA (mengikuti beranda: navy & biru)
       ========================================================= */
    .ahp-page,
    .saaty-pop {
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
        --c-warn: #9a3412;
        --c-warn-bg: #fff7ed;
        --c-amber: #b45309;
        --c-amber-soft: #fffbeb;
        --c-amber-border: #fde68a;
    }

    .ahp-page .btn-electric {
        background: linear-gradient(135deg, var(--c-blue-2) 0%, var(--c-blue) 100%);
        border-color: var(--c-blue);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(29, 78, 216, 0.22);
    }

    .ahp-page .btn-electric:hover {
        background: linear-gradient(135deg, var(--c-blue) 0%, var(--c-navy-2) 100%);
        transform: translateY(-1px);
    }

    .ahp-page .btn-dark {
        background: var(--c-navy);
        border-color: var(--c-navy);
        color: #ffffff;
    }

    .ahp-page .btn-dark:hover {
        background: var(--c-navy-2);
    }

    .ahp-page .btn-outline {
        border-color: var(--c-blue-border);
        color: var(--c-blue);
        background: #ffffff;
    }

    .ahp-page .btn-outline:hover {
        background: var(--c-blue-soft);
        border-color: var(--c-blue);
    }

    .ahp-page .card {
        border-radius: 20px;
        border: 1px solid var(--c-line);
        box-shadow: 0 4px 14px rgba(11, 31, 68, 0.05);
    }

    .ahp-page thead th {
        background: #f8fafc;
        color: var(--c-navy);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .ahp-page .action-row {
        margin-top: 24px;
        padding-top: 18px;
        border-top: 1px solid var(--c-line);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .ahp-page .action-row > div {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    /* =========================================================
       PENJELASAN SINGKAT
       ========================================================= */
    .quiz-wrap {
        max-width: 980px;
        margin: 0 auto 20px;
    }

    .quiz-intro {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        padding: 18px 22px;
        border-radius: 18px;
        margin-bottom: 18px;
        color: #ffffff;
        background:
            radial-gradient(circle at 92% 0%, rgba(96, 165, 250, 0.3) 0%, transparent 45%),
            linear-gradient(135deg, var(--c-navy) 0%, var(--c-navy-2) 60%, var(--c-blue) 100%);
        box-shadow: 0 14px 30px rgba(11, 31, 68, 0.15);
    }

    .quiz-intro-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(191, 219, 254, 0.3);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .quiz-intro strong {
        display: block;
        font-size: 15.5px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .quiz-intro p {
        font-size: 13px;
        color: #dbeafe;
        line-height: 1.65;
        margin: 0;
    }

    .quiz-intro p + p {
        margin-top: 6px;
    }

    .quiz-card {
        background: #ffffff;
        border: 1px solid var(--c-line);
        border-radius: 22px;
        padding: 28px;
        box-shadow: 0 12px 30px rgba(11, 31, 68, 0.06);
    }

    /* =========================================================
       MATRIKS PERBANDINGAN BERPASANGAN (INTERAKTIF)
       ========================================================= */
    .matrix-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .matrix-head h4 {
        font-size: 16px;
        font-weight: 800;
        color: var(--c-navy);
        margin: 0 0 4px;
    }

    .matrix-head p {
        font-size: 12.5px;
        color: var(--c-muted);
        line-height: 1.6;
        margin: 0;
        max-width: 620px;
    }

    .matrix-count {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
        background: var(--c-blue-soft);
        color: var(--c-blue);
        border: 1px solid var(--c-blue-border);
    }

    .matrix-count.done {
        background: var(--c-ok-bg);
        color: var(--c-ok);
        border-color: var(--c-ok-border);
    }

    .matrix-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 18px;
        margin-bottom: 14px;
        font-size: 12.5px;
        color: var(--c-text);
    }

    .matrix-legend span {
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .legend-swatch {
        width: 18px;
        height: 18px;
        border-radius: 5px;
        flex-shrink: 0;
        display: inline-block;
    }

    .legend-swatch.input { background: #dbeafe; border: 1.5px solid #60a5fa; }
    .legend-swatch.auto { background: #f1f5f9; border: 1.5px dashed #94a3b8; }
    .legend-swatch.diag { background: var(--c-navy); border: 1.5px solid var(--c-navy); }

    .matrix-caption {
        position: relative;
        margin-bottom: 14px;
        padding: 12px 16px 12px 40px;
        border-radius: 12px;
        background: var(--c-blue-soft);
        border: 1px solid var(--c-blue-border);
        color: #1e40af;
        font-size: 13px;
        line-height: 1.6;
    }

    .matrix-caption::before {
        content: 'i';
        position: absolute;
        left: 13px;
        top: 12px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: var(--c-blue);
        color: #ffffff;
        font-size: 11px;
        font-weight: 800;
        font-style: italic;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-family: Georgia, serif;
    }

    .matrix-caption strong {
        display: block;
        color: var(--c-navy);
        font-size: 14px;
    }

    .matrix-caption span {
        display: block;
        color: #1e40af;
    }

    .matrix-alert {
        display: none;
        margin-bottom: 14px;
        padding: 11px 14px;
        border-radius: 11px;
        background: var(--c-bad-bg);
        border: 1px solid var(--c-bad-border);
        color: var(--c-bad);
        font-size: 12.5px;
        font-weight: 600;
        line-height: 1.6;
    }

    .matrix-alert.show {
        display: block;
    }

    .matrix-scroll {
        overflow-x: auto;
        border: 1px solid var(--c-line);
        border-radius: 14px;
    }

    .matrix-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 13px;
        min-width: max-content;
    }

    .matrix-table th,
    .matrix-table td {
        padding: 0;
        text-align: center;
        border-right: 1px solid var(--c-line);
        border-bottom: 1px solid var(--c-line);
        white-space: nowrap;
    }

    .matrix-table thead th {
        padding: 10px 12px;
        background: #f8fafc;
        color: var(--c-navy);
        font-size: 11.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        min-width: 96px;
    }

    .matrix-table tr > *:last-child { border-right: 0; }
    .matrix-table tbody tr:last-child > * { border-bottom: 0; }

    .matrix-table tbody th {
        position: sticky;
        left: 0;
        z-index: 1;
        padding: 10px 12px;
        background: #f8fafc;
        color: var(--c-navy);
        font-size: 12.5px;
        font-weight: 800;
        text-align: left;
        min-width: 130px;
    }

    .matrix-table thead th.corner {
        position: sticky;
        left: 0;
        z-index: 2;
        text-align: left;
    }

    .matrix-table td {
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        min-width: 96px;
        height: 52px;
    }

    .cell-inner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        height: 100%;
        min-height: 52px;
        padding: 0 12px;
    }

    /* Diagonal utama */
    .matrix-table td.cell-diag {
        background: var(--c-navy);
        color: #ffffff;
    }

    /* Segitiga atas: diisi pengguna */
    .matrix-table td.cell-input {
        background: #dbeafe;
        color: var(--c-navy);
        padding: 0;
        position: relative; /* menahan select tersembunyi tetap di dalam sel */
    }

    /* Tombol pemicu dropdown kustom (mengisi seluruh sel) */
    .cell-trigger {
        appearance: none;
        -webkit-appearance: none;
        border: 0;
        margin: 0;
        background: transparent;
        font: inherit;
        font-weight: 800;
        font-size: 14px;
        color: inherit;
        cursor: pointer;
        transition: background 0.15s ease, box-shadow 0.15s ease;
    }

    .cell-trigger:hover {
        background: #bfdbfe;
    }

    .cell-trigger:focus-visible {
        outline: none;
        box-shadow: inset 0 0 0 3px var(--c-blue-2);
        background: #ffffff;
    }

    .cell-trigger .chev {
        color: var(--c-blue);
        flex-shrink: 0;
        transition: transform 0.2s ease;
    }

    .cell-trigger[aria-expanded="true"] {
        background: #ffffff;
        box-shadow: inset 0 0 0 3px var(--c-blue-2);
    }

    .cell-trigger[aria-expanded="true"] .chev {
        transform: rotate(180deg);
    }

    .matrix-table td.cell-input.is-empty .cell-value {
        color: #64748b;
        font-weight: 600;
    }

    /* Warna nilai menurut sisi yang lebih penting */
    .matrix-table td.cell-input.side-left .cell-value { color: var(--c-blue); }
    .matrix-table td.cell-input.side-right .cell-value { color: var(--c-amber); }
    .matrix-table td.cell-input.side-equal .cell-value { color: #475569; }

    .matrix-table td.cell-input.is-active .cell-trigger {
        box-shadow: inset 0 0 0 3px var(--c-blue-2);
        background: #ffffff;
    }

    .matrix-table td.cell-input.is-missing .cell-trigger {
        box-shadow: inset 0 0 0 2px #ef4444;
        background: #fef2f2;
    }

    /* Select asli tetap ada untuk dikirim ke server, tetapi disembunyikan. */
    .matrix-select {
        position: absolute;
        width: 1px;
        height: 1px;
        opacity: 0;
        pointer-events: none;
        overflow: hidden;
        border: 0;
        margin: 0;
        padding: 0;
    }

    /* Segitiga bawah: terisi otomatis (kebalikan) */
    .matrix-table td.cell-auto {
        background: #f1f5f9;
        color: var(--c-muted);
        font-style: italic;
        background-image: repeating-linear-gradient(
            135deg,
            transparent 0,
            transparent 6px,
            rgba(148, 163, 184, 0.12) 6px,
            rgba(148, 163, 184, 0.12) 7px
        );
    }

    .matrix-table td.cell-auto.is-empty {
        color: #94a3b8;
        font-weight: 600;
    }

    .matrix-table td.cell-auto.is-active {
        box-shadow: inset 0 0 0 3px var(--c-blue-2);
        color: var(--c-blue);
    }

    /* =========================================================
       POPOVER PILIHAN SKALA SAATY (DROPDOWN KUSTOM)
       ========================================================= */
    .saaty-backdrop {
        position: fixed;
        inset: 0;
        z-index: 9998;
        background: transparent;
        display: none;
    }

    .saaty-backdrop.open {
        display: block;
    }

    .saaty-pop {
        position: fixed;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        width: 360px;
        max-width: calc(100vw - 20px);
        background: #ffffff;
        border: 1px solid var(--c-line);
        border-radius: 18px;
        box-shadow: 0 28px 64px rgba(11, 31, 68, 0.24), 0 4px 14px rgba(11, 31, 68, 0.08);
        overflow: hidden;
        visibility: hidden;
        opacity: 0;
        transform: translateY(-6px) scale(0.98);
        transform-origin: top center;
        transition: opacity 0.15s ease, transform 0.15s ease, visibility 0s linear 0.15s;
        font-family: inherit;
    }

    .saaty-pop.open {
        visibility: visible;
        opacity: 1;
        transform: none;
        transition: opacity 0.15s ease, transform 0.15s ease;
    }

    .saaty-pop-head {
        flex-shrink: 0;
        padding: 14px 16px 14px;
        color: #ffffff;
        background:
            radial-gradient(circle at 95% 0%, rgba(96, 165, 250, 0.35) 0%, transparent 50%),
            linear-gradient(135deg, var(--c-navy) 0%, var(--c-navy-2) 65%, var(--c-blue) 100%);
    }

    .saaty-pop-tag {
        display: inline-block;
        font-size: 10.5px;
        font-weight: 800;
        letter-spacing: 0.7px;
        text-transform: uppercase;
        color: #bfdbfe;
        margin-bottom: 6px;
    }

    .saaty-pop-title {
        font-size: 14.5px;
        font-weight: 800;
        line-height: 1.4;
        margin: 0 0 10px;
    }

    .saaty-pop-vs {
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 8px;
    }

    .saaty-chip {
        padding: 7px 10px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 800;
        text-align: center;
        line-height: 1.3;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(191, 219, 254, 0.35);
        word-break: break-word;
    }

    .saaty-chip.right {
        background: rgba(251, 191, 36, 0.18);
        border-color: rgba(253, 224, 71, 0.45);
    }

    .saaty-vs {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #ffffff;
        color: var(--c-navy);
        font-size: 9.5px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .saaty-pop-body {
        position: relative;
        flex: 1 1 auto;
        overflow-y: auto;
        padding: 6px 8px 8px;
        overscroll-behavior: contain;
    }

    .saaty-group-title {
        position: sticky;
        top: 0;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 6px 0 4px;
        padding: 7px 10px;
        border-radius: 9px;
        background: #ffffff;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        line-height: 1.4;
    }

    .saaty-group-title i {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .saaty-group.left .saaty-group-title { color: var(--c-blue); background: var(--c-blue-soft); }
    .saaty-group.left .saaty-group-title i { background: var(--c-blue-2); }
    .saaty-group.equal .saaty-group-title { color: #475569; background: #f1f5f9; }
    .saaty-group.equal .saaty-group-title i { background: #64748b; }
    .saaty-group.right .saaty-group-title { color: var(--c-amber); background: var(--c-amber-soft); }
    .saaty-group.right .saaty-group-title i { background: #f59e0b; }

    .saaty-opt {
        appearance: none;
        -webkit-appearance: none;
        display: grid;
        grid-template-columns: 44px 1fr 18px;
        align-items: center;
        gap: 12px;
        width: 100%;
        margin: 2px 0;
        padding: 8px 10px;
        text-align: left;
        font: inherit;
        color: var(--c-text);
        background: transparent;
        border: 1.5px solid transparent;
        border-radius: 12px;
        cursor: pointer;
        transition: background 0.12s ease, border-color 0.12s ease;
    }

    .saaty-opt:hover,
    .saaty-opt:focus-visible {
        outline: none;
        background: var(--c-blue-soft);
    }

    .saaty-opt:focus-visible {
        border-color: var(--c-blue-border);
    }

    .saaty-group.right .saaty-opt:hover,
    .saaty-group.right .saaty-opt:focus-visible {
        background: var(--c-amber-soft);
    }

    .saaty-group.right .saaty-opt:focus-visible {
        border-color: var(--c-amber-border);
    }

    .saaty-group.equal .saaty-opt:hover,
    .saaty-group.equal .saaty-opt:focus-visible {
        background: #f1f5f9;
    }

    .saaty-opt.selected {
        background: var(--c-blue-soft);
        border-color: var(--c-blue-2);
    }

    .saaty-group.right .saaty-opt.selected {
        background: var(--c-amber-soft);
        border-color: #f59e0b;
    }

    .saaty-group.equal .saaty-opt.selected {
        background: #f1f5f9;
        border-color: #64748b;
    }

    .saaty-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 44px;
        height: 34px;
        padding: 0 6px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        color: #ffffff;
        background: var(--c-navy);
    }

    .saaty-group.left .saaty-badge { background: var(--c-blue-2); }
    .saaty-group.equal .saaty-badge { background: #64748b; }
    .saaty-group.right .saaty-badge { background: #d97706; }

    .saaty-opt-text {
        min-width: 0;
    }

    .saaty-opt-title {
        display: block;
        font-size: 13px;
        font-weight: 800;
        color: var(--c-navy);
        line-height: 1.35;
    }

    .saaty-opt-sub {
        display: block;
        font-size: 11.5px;
        color: var(--c-muted);
        line-height: 1.45;
        margin-top: 1px;
    }

    .saaty-opt-bar {
        display: block;
        height: 4px;
        margin-top: 6px;
        border-radius: 999px;
        background: #e2e8f0;
        overflow: hidden;
    }

    .saaty-opt-bar b {
        display: block;
        height: 100%;
        border-radius: 999px;
        background: var(--c-blue-2);
    }

    .saaty-group.equal .saaty-opt-bar b { background: #64748b; }
    .saaty-group.right .saaty-opt-bar b { background: #f59e0b; }

    .saaty-check {
        width: 18px;
        height: 18px;
        color: var(--c-blue);
        opacity: 0;
    }

    .saaty-group.right .saaty-check { color: #d97706; }
    .saaty-group.equal .saaty-check { color: #475569; }
    .saaty-opt.selected .saaty-check { opacity: 1; }

    .saaty-pop-foot {
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 14px;
        border-top: 1px solid var(--c-line);
        background: #f8fafc;
        font-size: 11.5px;
        color: var(--c-muted);
        line-height: 1.5;
    }

    .saaty-clear {
        appearance: none;
        -webkit-appearance: none;
        flex-shrink: 0;
        padding: 6px 11px;
        font: inherit;
        font-size: 11.5px;
        font-weight: 700;
        color: var(--c-bad);
        background: #ffffff;
        border: 1px solid var(--c-bad-border);
        border-radius: 8px;
        cursor: pointer;
    }

    .saaty-clear:hover {
        background: var(--c-bad-bg);
    }

    /* Layar sempit: tampil sebagai panel dari bawah */
    @media (max-width: 560px) {
        .saaty-backdrop.open {
            background: rgba(11, 31, 68, 0.45);
        }

        .saaty-pop {
            left: 0 !important;
            right: 0 !important;
            top: auto !important;
            bottom: 0 !important;
            width: 100% !important;
            max-width: 100%;
            max-height: 82vh !important;
            border-radius: 20px 20px 0 0;
            transform: translateY(24px);
            transform-origin: bottom center;
        }

        .saaty-pop.open {
            transform: none;
        }
    }

    /* Penjelasan skala */
    details.scale-help {
        margin-top: 16px;
        border: 1px solid var(--c-line);
        border-radius: 13px;
        overflow: hidden;
    }

    details.scale-help summary {
        cursor: pointer;
        list-style: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        font-size: 13px;
        font-weight: 700;
        color: var(--c-navy);
    }

    details.scale-help summary::-webkit-details-marker {
        display: none;
    }

    details.scale-help summary:hover {
        background: #f8fafc;
    }

    details.scale-help .chev {
        color: var(--c-blue);
        transition: transform 0.2s ease;
    }

    details.scale-help[open] .chev {
        transform: rotate(180deg);
    }

    .scale-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 8px;
        padding: 4px 16px 16px;
    }

    .scale-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 9px 11px;
        background: #f8fafc;
        border-radius: 10px;
        font-size: 12.5px;
        color: var(--c-text);
    }

    .scale-item b {
        min-width: 26px;
        height: 26px;
        border-radius: 8px;
        background: var(--c-navy);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }

    .scale-note {
        padding: 0 16px 14px;
        font-size: 12px;
        color: var(--c-muted);
        line-height: 1.6;
    }

    /* =========================================================
       HASIL
       ========================================================= */
    .result-box {
        max-width: 820px;
        margin: 0 auto;
    }

    .result-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .result-head-left {
        display: flex;
        gap: 14px;
        align-items: flex-start;
    }

    .result-head-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: var(--c-blue-soft);
        color: var(--c-blue);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .result-head h3 {
        font-size: 17.5px;
        font-weight: 800;
        color: var(--c-navy);
        margin: 0 0 4px;
    }

    .result-head .description {
        margin: 0;
        line-height: 1.6;
        max-width: 520px;
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-pill.valid {
        background: var(--c-ok-bg);
        color: var(--c-ok);
        border: 1px solid var(--c-ok-border);
    }

    .status-pill.invalid {
        background: var(--c-bad-bg);
        color: var(--c-bad);
        border: 1px solid var(--c-bad-border);
    }

    .status-pill.info {
        background: var(--c-blue-soft);
        color: var(--c-blue);
        border: 1px solid var(--c-blue-border);
    }

    .consistency-panel {
        display: grid;
        grid-template-columns: auto 1fr;
        gap: 20px;
        align-items: center;
        padding: 20px;
        border-radius: 16px;
        margin-bottom: 20px;
        border: 1px solid var(--c-line);
        background: #f8fafc;
    }

    .consistency-panel.ok {
        background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);
        border-color: var(--c-ok-border);
    }

    .consistency-panel.bad {
        background: linear-gradient(180deg, #fef2f2 0%, #ffffff 100%);
        border-color: var(--c-bad-border);
    }

    .cr-value {
        text-align: center;
        min-width: 120px;
        padding: 14px 18px;
        border-radius: 14px;
        background: #ffffff;
        border: 1px solid var(--c-line);
    }

    .cr-value small {
        display: block;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--c-muted);
    }

    .cr-value strong {
        display: block;
        font-size: 26px;
        font-weight: 800;
        line-height: 1.2;
        margin-top: 2px;
    }

    .consistency-panel.ok .cr-value strong { color: var(--c-ok); }
    .consistency-panel.bad .cr-value strong { color: var(--c-bad); }

    .cr-text strong.cr-title {
        display: block;
        font-size: 14.5px;
        color: var(--c-navy);
        margin-bottom: 4px;
    }

    .cr-text p {
        font-size: 13px;
        color: var(--c-text);
        line-height: 1.65;
        margin: 0 0 12px;
    }

    .cr-gauge {
        position: relative;
        height: 9px;
        background: #e2e8f0;
        border-radius: 999px;
        overflow: visible;
    }

    .cr-gauge-fill {
        height: 100%;
        border-radius: 999px;
    }

    .consistency-panel.ok .cr-gauge-fill { background: #22c55e; }
    .consistency-panel.bad .cr-gauge-fill { background: #ef4444; }

    .cr-gauge-mark {
        position: absolute;
        left: 50%;
        top: -4px;
        width: 2px;
        height: 17px;
        background: var(--c-navy);
        border-radius: 2px;
    }

    .cr-gauge-labels {
        display: flex;
        justify-content: space-between;
        font-size: 11px;
        color: var(--c-muted);
        margin-top: 6px;
    }

    .cr-gauge-labels span:nth-child(2) {
        font-weight: 700;
        color: var(--c-navy);
    }

    .review-box {
        margin-bottom: 20px;
        padding: 20px;
        border: 1px solid var(--c-bad-border);
        background: #fffafa;
        border-radius: 16px;
    }

    .review-box h4 {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 8px;
        color: #991b1b;
        font-size: 15.5px;
        font-weight: 800;
    }

    .review-box > p {
        font-size: 13px;
        color: var(--c-text);
        line-height: 1.7;
        margin: 0;
    }

    .review-item {
        padding: 14px 16px;
        margin-top: 10px;
        background: #ffffff;
        border: 1px solid var(--c-line);
        border-left: 4px solid #f87171;
        border-radius: 11px;
    }

    .review-item strong.pair-title {
        display: block;
        color: var(--c-navy);
        font-size: 14px;
        margin-bottom: 6px;
    }

    .review-item .vs-word {
        color: var(--c-muted);
        font-weight: 600;
        margin: 0 4px;
    }

    .review-row {
        display: flex;
        flex-wrap: wrap;
        gap: 6px 14px;
        font-size: 12.5px;
        color: var(--c-muted);
        line-height: 1.6;
    }

    .review-row strong {
        color: var(--c-navy);
    }

    .review-note {
        font-size: 12px !important;
        color: var(--c-muted) !important;
        margin-top: 14px !important;
        padding-top: 12px;
        border-top: 1px dashed var(--c-bad-border);
    }

    .weight-cell {
        min-width: 200px;
    }

    .weight-line {
        display: flex;
        align-items: center;
        gap: 12px;
        justify-content: flex-end;
    }

    .weight-bar {
        flex: 1;
        max-width: 150px;
        height: 8px;
        background: #f1f5f9;
        border-radius: 999px;
        overflow: hidden;
    }

    .weight-bar span {
        display: block;
        height: 100%;
        background: linear-gradient(90deg, var(--c-blue-2) 0%, #60a5fa 100%);
        border-radius: 999px;
    }

    .weight-num {
        min-width: 92px;
        text-align: right;
    }

    .weight-num strong {
        color: var(--c-navy);
    }

    .weight-num span {
        color: var(--c-muted);
        font-size: 12px;
    }

    .ahp-page tfoot tr {
        background: #f8fafc;
        font-weight: 800;
        color: var(--c-navy);
    }

    @media (max-width: 720px) {
        .quiz-card {
            padding: 20px 14px;
        }
        .consistency-panel {
            grid-template-columns: 1fr;
        }
        .weight-bar {
            display: none;
        }
        .ahp-page .action-row,
        .ahp-page .action-row > div {
            flex-direction: column;
            align-items: stretch;
            width: 100%;
        }
        .ahp-page .action-row .btn {
            justify-content: center;
            text-align: center;
        }
    }

    /* =========================================================
       TAMPILAN HP (hanya tampilan, tidak mengubah alur)
       ========================================================= */
    .matrix-swipe-hint {
        display: none;
    }

    @media (max-width: 640px) {
        .quiz-wrap {
            margin-bottom: 12px;
        }

        /* Penjelasan singkat lebih ringkas */
        .quiz-intro {
            padding: 14px 15px;
            gap: 11px;
            border-radius: 16px;
            margin-bottom: 12px;
        }

        .quiz-intro-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
        }

        .quiz-intro strong {
            font-size: 14.5px;
        }

        .quiz-intro p {
            font-size: 12.5px;
            line-height: 1.6;
        }

        .quiz-card {
            padding: 16px 12px 14px;
            border-radius: 18px;
        }

        /* Judul matriks + penghitung terjawab */
        .matrix-head {
            flex-direction: column;
            gap: 10px;
            margin-bottom: 12px;
        }

        .matrix-head h4 {
            font-size: 15px;
        }

        .matrix-head p {
            font-size: 12px;
        }

        .matrix-count {
            align-self: stretch;
            justify-content: center;
            padding: 8px 12px;
            font-size: 12.5px;
        }

        /* Legenda: satu kolom, teks kecil */
        .matrix-legend {
            display: grid;
            grid-template-columns: 1fr;
            gap: 7px;
            padding: 10px 12px;
            margin-bottom: 12px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid var(--c-line);
            font-size: 11.5px;
            line-height: 1.45;
        }

        .matrix-legend span {
            align-items: flex-start;
        }

        .legend-swatch {
            width: 15px;
            height: 15px;
            border-radius: 4px;
            margin-top: 1px;
        }

        /* Keterangan pertanyaan aktif menempel di atas saat matriks digulir */
        .matrix-caption {
            position: sticky;
            top: 64px; /* di bawah topbar yang menempel */
            z-index: 5;
            padding: 10px 12px 10px 36px;
            font-size: 12px;
            line-height: 1.5;
            box-shadow: 0 8px 18px rgba(11, 31, 68, 0.08);
        }

        .matrix-caption::before {
            left: 11px;
            top: 11px;
            width: 16px;
            height: 16px;
            font-size: 10px;
        }

        .matrix-caption strong {
            font-size: 13px;
        }

        .matrix-alert {
            font-size: 12px;
            padding: 10px 12px;
        }

        /* Petunjuk geser */
        .matrix-swipe-hint {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-bottom: 8px;
            font-size: 11.5px;
            font-weight: 700;
            color: var(--c-blue);
        }

        /* Matriks lebih rapat agar lebih banyak kolom terlihat */
        .matrix-scroll {
            border-radius: 12px;
            -webkit-overflow-scrolling: touch;
            scroll-snap-type: x proximity;
        }

        .matrix-table {
            font-size: 12px;
        }

        .matrix-table thead th {
            min-width: 70px;
            max-width: 92px;
            padding: 9px 6px;
            font-size: 10px;
            letter-spacing: 0.2px;
            white-space: normal;
            line-height: 1.3;
            word-break: break-word;
            vertical-align: bottom;
        }

        .matrix-table thead th.corner,
        .matrix-table tbody th {
            min-width: 92px;
            max-width: 92px;
            width: 92px;
            box-shadow: 4px 0 8px -4px rgba(11, 31, 68, 0.18);
        }

        .matrix-table tbody th {
            padding: 8px 8px;
            font-size: 11px;
            white-space: normal;
            line-height: 1.3;
            word-break: break-word;
        }

        .matrix-table td {
            min-width: 70px;
            height: 50px;
            scroll-snap-align: start;
        }

        .cell-inner {
            min-height: 50px;
            padding: 0 6px;
            gap: 3px;
        }

        .cell-trigger {
            font-size: 14px;
            min-height: 50px;
            touch-action: manipulation;
            -webkit-tap-highlight-color: transparent;
        }

        .matrix-table td.cell-input .cell-trigger {
            box-shadow: inset 0 0 0 1.5px #93c5fd;
            border-radius: 0;
        }

        .matrix-table td.cell-input.is-empty .cell-trigger {
            background:
                repeating-linear-gradient(
                    135deg,
                    transparent 0,
                    transparent 5px,
                    rgba(37, 99, 235, 0.06) 5px,
                    rgba(37, 99, 235, 0.06) 6px
                );
        }

        .cell-trigger .chev {
            width: 10px;
            height: 10px;
        }

        /* Penjelasan skala */
        details.scale-help {
            margin-top: 12px;
        }

        details.scale-help summary {
            padding: 12px 14px;
            min-height: 46px;
        }

        .scale-grid {
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            padding: 2px 12px 12px;
        }

        .scale-item {
            padding: 8px 9px;
            font-size: 11.5px;
            gap: 8px;
        }

        .scale-item b {
            min-width: 24px;
            height: 24px;
            font-size: 11px;
            padding: 0 4px;
        }

        .scale-note {
            padding: 0 12px 12px;
            font-size: 11.5px;
        }

        /* Tombol bawah menempel saat menggulir */
        .quiz-card .action-row {
            position: sticky;
            bottom: 0;
            z-index: 6;
            flex-direction: column-reverse;
            gap: 6px;
            width: auto;
            margin: 14px -12px -14px;
            padding: 10px 12px calc(10px + env(safe-area-inset-bottom));
            border-top: 1px solid var(--c-line);
            border-radius: 0 0 18px 18px;
            background: rgba(255, 255, 255, 0.94);
            -webkit-backdrop-filter: blur(10px);
            backdrop-filter: blur(10px);
            box-shadow: 0 -10px 24px rgba(11, 31, 68, 0.08);
        }

        .quiz-card .action-row .btn-electric {
            min-height: 48px;
            font-size: 15px;
        }

        .quiz-card .action-row .btn-secondary {
            min-height: 38px;
            padding-top: 6px;
            padding-bottom: 6px;
            font-size: 12.5px;
            background: transparent;
            border-color: transparent;
            box-shadow: none;
        }

        /* Panel pilihan skala dari bawah */
        .saaty-pop {
            padding-bottom: env(safe-area-inset-bottom);
        }

        .saaty-pop-head {
            position: relative;
            padding: 22px 16px 14px;
        }

        .saaty-pop-head::before {
            content: '';
            position: absolute;
            top: 8px;
            left: 50%;
            width: 40px;
            height: 4px;
            margin-left: -20px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.45);
        }

        .saaty-pop-title {
            font-size: 14px;
        }

        .saaty-opt {
            min-height: 56px;
            padding: 9px 10px;
            gap: 10px;
            grid-template-columns: 42px 1fr 18px;
        }

        .saaty-badge {
            min-width: 42px;
            height: 36px;
        }

        .saaty-opt-title {
            font-size: 13.5px;
        }

        .saaty-pop-foot {
            padding: 10px 14px;
        }

        .saaty-clear {
            min-height: 38px;
            padding: 8px 13px;
        }

        /* ---------- Halaman hasil ---------- */
        .result-head {
            gap: 12px;
            margin-bottom: 16px;
        }

        .result-head-left {
            gap: 11px;
        }

        .result-head-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
        }

        .result-head h3 {
            font-size: 16px;
        }

        .status-pill {
            width: 100%;
            justify-content: center;
        }

        .consistency-panel {
            gap: 14px;
            padding: 14px;
            border-radius: 14px;
        }

        .cr-value {
            min-width: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
        }

        .cr-value strong {
            font-size: 22px;
            margin-top: 0;
        }

        .cr-text p {
            font-size: 12.5px;
        }

        .review-box {
            padding: 14px;
            border-radius: 14px;
        }

        .review-box h4 {
            font-size: 14.5px;
        }

        .review-item {
            padding: 12px;
        }

        .review-row {
            flex-direction: column;
            gap: 3px;
        }

        /* Tabel bobot menjadi kartu */
        .result-box .table-wrapper {
            overflow: visible;
            border: 0;
        }

        .result-box .table-wrapper table,
        .result-box .table-wrapper tbody,
        .result-box .table-wrapper tfoot {
            display: block;
            width: 100%;
        }

        .result-box .table-wrapper thead {
            display: none;
        }

        .result-box .table-wrapper tbody tr {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            grid-template-areas:
                "name type"
                "weight weight";
            gap: 8px 10px;
            align-items: center;
            padding: 12px 14px;
            margin-bottom: 8px;
            background: #ffffff;
            border: 1px solid var(--c-line);
            border-radius: 14px;
        }

        .result-box .table-wrapper td {
            display: block;
            padding: 0;
            border: 0;
        }

        .result-box .table-wrapper tbody td:nth-child(1) { grid-area: name; min-width: 0; }
        .result-box .table-wrapper tbody td:nth-child(2) { grid-area: type; }
        .result-box .table-wrapper tbody td:nth-child(3) { grid-area: weight; }

        .weight-cell {
            min-width: 0;
        }

        .weight-line {
            justify-content: space-between;
        }

        .weight-bar {
            display: block;
            max-width: none;
        }

        .weight-num {
            min-width: 0;
            white-space: nowrap;
        }

        .result-box .table-wrapper tfoot tr {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid var(--c-blue-border);
            background: var(--c-blue-soft);
        }

        .result-box .table-wrapper tfoot td {
            text-align: left !important;
        }

        .result-box .action-row {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .result-box .action-row .btn {
            justify-content: center;
            text-align: center;
            min-height: 46px;
        }
    }

    /* =========================================================
       PENYESUAIAN HP TAMBAHAN (font fluid + susunan card)
       ========================================================= */
    .ahp-page {
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }

    .quiz-intro p,
    .matrix-head p,
    .matrix-caption,
    .review-item,
    .cr-text p,
    .result-head .description {
        overflow-wrap: anywhere;
    }

    @media (max-width: 640px) {
        /* ---------- Penjelasan & judul ---------- */
        .quiz-intro strong {
            font-size: clamp(14px, 4vw, 15.5px);
        }

        .quiz-intro p {
            font-size: clamp(12px, 3.4vw, 13px);
            line-height: 1.55;
        }

        .matrix-head h4 {
            font-size: clamp(14.5px, 4.1vw, 16px);
        }

        .matrix-head p {
            font-size: clamp(11.5px, 3.3vw, 12.5px);
        }

        .matrix-count {
            font-size: 12px;
        }

        .matrix-legend {
            font-size: 11.5px;
        }

        .matrix-caption strong {
            font-size: clamp(12.5px, 3.6vw, 13.5px);
        }

        .matrix-caption span {
            font-size: clamp(11.5px, 3.3vw, 12.5px);
        }

        .matrix-swipe-hint {
            font-size: 11px;
        }

        /* ---------- Matriks ---------- */
        .matrix-table thead th {
            font-size: clamp(9.5px, 2.7vw, 10.5px);
        }

        .matrix-table tbody th {
            font-size: clamp(10.5px, 3vw, 11.5px);
        }

        .cell-trigger {
            font-size: clamp(13px, 3.8vw, 14.5px);
        }

        .matrix-table td.cell-auto {
            font-size: 12.5px;
        }

        /* ---------- Panel pilihan skala ---------- */
        .saaty-pop-tag {
            font-size: 10px;
        }

        .saaty-pop-title {
            font-size: clamp(13.5px, 3.9vw, 14.5px);
            line-height: 1.4;
        }

        .saaty-chip {
            font-size: 11.5px;
            padding: 6px 8px;
        }

        .saaty-group-title {
            font-size: 10.5px;
        }

        .saaty-opt-title {
            font-size: clamp(13px, 3.7vw, 14px);
        }

        .saaty-opt-sub {
            font-size: 11px;
            line-height: 1.4;
        }

        .saaty-pop-foot {
            font-size: 11px;
        }

        /* ---------- Penjelasan skala ---------- */
        details.scale-help summary {
            font-size: 13px;
        }

        /* ---------- Tombol ---------- */
        .ahp-page .action-row .btn {
            font-size: 14px;
        }

        /* ---------- Hasil ---------- */
        .result-head h3 {
            font-size: clamp(15px, 4.3vw, 16.5px);
        }

        .result-head .description {
            font-size: clamp(12px, 3.4vw, 13px);
        }

        .status-pill {
            font-size: 12px;
            padding: 7px 12px;
        }

        .cr-value small {
            font-size: 10.5px;
        }

        .cr-value strong {
            font-size: clamp(20px, 6vw, 24px);
        }

        .cr-text strong.cr-title {
            font-size: 14px;
        }

        .cr-gauge-labels {
            font-size: 10.5px;
        }

        .review-item strong.pair-title {
            font-size: 13.5px;
            line-height: 1.4;
        }

        .review-row {
            font-size: 12px;
        }

        .review-note {
            font-size: 11.5px !important;
        }

        .result-box .table-wrapper tbody td:nth-child(1) strong {
            font-size: clamp(13.5px, 3.9vw, 15px);
            line-height: 1.35;
        }

        .weight-num strong {
            font-size: 14px;
        }

        .weight-num span {
            font-size: 11.5px;
        }
    }

    /* HP kecil (≤ 380px) */
    @media (max-width: 380px) {
        .quiz-intro {
            flex-direction: column;
            gap: 8px;
        }

        .quiz-card {
            padding: 14px 10px 12px;
            border-radius: 16px;
        }

        .quiz-card .action-row {
            margin: 12px -10px -12px;
            padding-left: 10px;
            padding-right: 10px;
        }

        .scale-grid {
            grid-template-columns: 1fr;
        }

        .matrix-table thead th {
            min-width: 64px;
            max-width: 84px;
        }

        .matrix-table td {
            min-width: 64px;
        }

        .matrix-table thead th.corner,
        .matrix-table tbody th {
            min-width: 80px;
            max-width: 80px;
            width: 80px;
        }

        .result-head-left {
            flex-direction: column;
            gap: 8px;
        }

        .consistency-panel {
            padding: 12px;
        }

        .result-box .table-wrapper tbody tr {
            padding: 10px 12px;
        }
    }

    /* Tombol tunggal di hasil (mode bawaan): rata kanan di layar lebar */
    @media (min-width: 721px) {
        .ahp-page .action-row .btn-single {
            margin-left: auto;
        }
    }
</style>
@endpush

@section('content')
<div class="ahp-page">
    @if($showWizard)
        @php
            // Jumlah dropdown = k(k-1)/2, dihitung dari jumlah kriteria aktif.
            $criteriaCount = $criteria->count();
            $questionTotal = $totalQuestions ?? intdiv($criteriaCount * ($criteriaCount - 1), 2);
            $levels = $saatyLevels ?? [];
            $saved = $savedLabels ?? [];
        @endphp

        <div class="quiz-wrap">
            {{-- Penjelasan singkat --}}
            <div class="quiz-intro">
                <div class="quiz-intro-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v18"></path>
                        <path d="M3 7h18"></path>
                        <path d="M5 7l-2 7h4l-2-7z"></path>
                        <path d="M19 7l-2 7h4l-2-7z"></path>
                    </svg>
                </div>
                <div>
                    <strong>Cara mengisi</strong>
                    <p>
                        Klik setiap sel berwarna biru pada matriks di bawah, lalu pilih seberapa penting kriteria
                        di baris tersebut dibandingkan kriteria di kolomnya. Tidak ada jawaban benar atau salah,
                        jawablah sesuai kebutuhan Anda.
                    </p>
                    <p>
                        Dengan {{ $criteriaCount }} kriteria aktif, terdapat {{ $questionTotal }} perbandingan
                        yang perlu diisi (k(k−1)/2). Sel lainnya terisi otomatis.
                    </p>
                </div>
            </div>

            <div class="quiz-card">
                <form id="ahp-question-form" action="{{ route('ahp.calculate') }}" method="POST" novalidate>
                    @csrf

                    <div class="matrix-head">
                        <div>
                            <h4 id="matrix-title">Matriks Perbandingan Berpasangan</h4>
                            <p>
                                Matriks {{ $criteriaCount }} × {{ $criteriaCount }} ini diperbarui langsung setiap kali Anda
                                memilih jawaban, dan sama dengan matriks yang dipakai untuk menghitung bobot AHP.
                            </p>
                        </div>
                        <span class="matrix-count" id="matrix-filled">Terjawab 0 dari {{ $questionTotal }}</span>
                    </div>

                    <div class="matrix-legend">
                        <span><i class="legend-swatch input"></i> Segitiga atas: diisi oleh Anda (klik untuk memilih)</span>
                        <span><i class="legend-swatch auto"></i> Segitiga bawah: terisi otomatis oleh sistem (kebalikan)</span>
                        <span><i class="legend-swatch diag"></i> Diagonal utama: selalu bernilai 1</span>
                    </div>

                    <div class="matrix-caption" id="matrix-caption" aria-live="polite">
                        <strong id="caption-question">Klik salah satu sel biru untuk mulai mengisi.</strong>
                        <span id="caption-detail">Pertanyaan perbandingan dan arti nilai yang dipilih akan tampil di sini.</span>
                    </div>

                    <div class="matrix-alert" id="matrix-alert" role="alert"></div>

                    @if($errors->has('comparisons'))
                        <div class="matrix-alert show" role="alert">{{ $errors->first('comparisons') }}</div>
                    @endif

                    {{-- Petunjuk geser (hanya tampil di HP) --}}
                    <div class="matrix-swipe-hint" aria-hidden="true">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                        Geser tabel ke samping untuk melihat semua kolom
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                    </div>

                    <div class="matrix-scroll">
                        <table class="matrix-table" aria-labelledby="matrix-title">
                            <thead>
                                <tr>
                                    <th class="corner" scope="col">Kriteria</th>
                                    @foreach($criteria as $colCrit)
                                        <th scope="col">{{ $colCrit->name }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($criteria as $rowCrit)
                                    @php $rowIdx = $loop->index; @endphp
                                    <tr>
                                        <th scope="row">{{ $rowCrit->name }}</th>

                                        @foreach($criteria as $colCrit)
                                            @php
                                                $colIdx = $loop->index;
                                                $leftName = $rowCrit->name;
                                                $rightName = $colCrit->name;
                                            @endphp

                                            @if($rowIdx === $colIdx)
                                                <td class="cell-diag"><div class="cell-inner">1</div></td>
                                            @elseif($rowIdx < $colIdx)
                                                @php
                                                    $currentValue = old(
                                                        "comparisons.{$rowCrit->id}.{$colCrit->id}",
                                                        $saved[$rowCrit->id][$colCrit->id] ?? null
                                                    );
                                                    $currentValue = ($currentValue === null || $currentValue === '')
                                                        ? null
                                                        : (string) $currentValue;

                                                    $sideClass = '';
                                                    if ($currentValue === '1') {
                                                        $sideClass = 'side-equal';
                                                    } elseif ($currentValue !== null && str_starts_with($currentValue, '1/')) {
                                                        $sideClass = 'side-right';
                                                    } elseif ($currentValue !== null) {
                                                        $sideClass = 'side-left';
                                                    }
                                                @endphp
                                                <td class="cell-input {{ $currentValue === null ? 'is-empty' : $sideClass }}"
                                                    data-cell="{{ $rowCrit->id }}-{{ $colCrit->id }}">
                                                    <button type="button"
                                                            class="cell-inner cell-trigger"
                                                            aria-haspopup="listbox"
                                                            aria-expanded="false"
                                                            aria-label="Seberapa penting {{ $leftName }} dibandingkan {{ $rightName }}?"
                                                            title="Seberapa penting {{ $leftName }} dibandingkan {{ $rightName }}?">
                                                        <span class="cell-value">{{ $currentValue ?? '-' }}</span>
                                                        <svg class="chev" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 12 15 18 9"></polyline></svg>
                                                    </button>

                                                    {{-- Select asli: sumber nilai yang dikirim ke server --}}
                                                    <select
                                                        class="matrix-select"
                                                        name="comparisons[{{ $rowCrit->id }}][{{ $colCrit->id }}]"
                                                        data-left-id="{{ $rowCrit->id }}"
                                                        data-right-id="{{ $colCrit->id }}"
                                                        data-left-name="{{ $leftName }}"
                                                        data-right-name="{{ $rightName }}"
                                                        tabindex="-1"
                                                        aria-hidden="true"
                                                        required
                                                    >
                                                        <option value="" disabled {{ $currentValue === null ? 'selected' : '' }}>
                                                            Seberapa penting {{ $leftName }} dibandingkan {{ $rightName }}?
                                                        </option>

                                                        {{-- Kriteria baris (A) lebih penting: 9 sampai 2 --}}
                                                        <optgroup label="{{ $leftName }} lebih penting daripada {{ $rightName }}">
                                                            @for($v = 9; $v >= 2; $v--)
                                                                <option value="{{ $v }}"
                                                                    data-side="left"
                                                                    data-level="{{ $levels[(string) $v] ?? '' }}"
                                                                    {{ $currentValue === (string) $v ? 'selected' : '' }}>
                                                                    {{ $v }} — {{ $levels[(string) $v] ?? '' }}
                                                                </option>
                                                            @endfor
                                                        </optgroup>

                                                        {{-- Sama penting --}}
                                                        <optgroup label="Sama penting">
                                                            <option value="1"
                                                                data-side="equal"
                                                                data-level="{{ $levels['1'] ?? 'Sama penting' }}"
                                                                {{ $currentValue === '1' ? 'selected' : '' }}>
                                                                1 — {{ $levels['1'] ?? 'Sama penting' }}
                                                            </option>
                                                        </optgroup>

                                                        {{-- Kriteria kolom (B) lebih penting: kebalikan 1/2 sampai 1/9 --}}
                                                        <optgroup label="{{ $rightName }} lebih penting daripada {{ $leftName }}">
                                                            @for($v = 2; $v <= 9; $v++)
                                                                <option value="1/{{ $v }}"
                                                                    data-side="right"
                                                                    data-level="{{ $levels[(string) $v] ?? '' }}"
                                                                    {{ $currentValue === '1/' . $v ? 'selected' : '' }}>
                                                                    1/{{ $v }} — {{ $levels[(string) $v] ?? '' }} (kebalikan {{ $v }})
                                                                </option>
                                                            @endfor
                                                        </optgroup>
                                                    </select>
                                                </td>
                                            @else
                                                <td class="cell-auto is-empty"
                                                    data-cell="{{ $rowCrit->id }}-{{ $colCrit->id }}">
                                                    <div class="cell-inner">-</div>
                                                </td>
                                            @endif
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Penjelasan skala Saaty (hanya informasi) --}}
                    <details class="scale-help">
                        <summary>
                            Apa arti angka 1 sampai 9?
                            <svg class="chev" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </summary>
                        <div class="scale-grid">
                            <div class="scale-item"><b>1</b> Sama penting</div>
                            <div class="scale-item"><b>3</b> Sedikit lebih penting</div>
                            <div class="scale-item"><b>5</b> Lebih penting</div>
                            <div class="scale-item"><b>7</b> Sangat lebih penting</div>
                            <div class="scale-item"><b>9</b> Mutlak lebih penting</div>
                            <div class="scale-item"><b>2,4,6,8</b> Nilai antara</div>
                        </div>
                        <p class="scale-note">
                            Nilai pecahan (misalnya 1/3) berarti kriteria di kolom (sisi kanan) yang lebih penting
                            daripada kriteria di baris.
                        </p>
                    </details>

                    <div class="action-row">
                        <div>
                            <a href="{{ route('criteria.index') }}" id="back-to-criteria" class="btn btn-secondary">
                                ← Kembali ke Kriteria
                            </a>
                        </div>

                        <div>
                            <button type="submit" id="submit-ahp-btn" class="btn btn-electric">
                                Hitung Bobot Kriteria →
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @else
        <div class="result-box">
            <section class="card">
                <div class="result-head">
                    <div class="result-head-left">
                        <div class="result-head-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <line x1="18" y1="20" x2="18" y2="10"></line>
                                <line x1="12" y1="20" x2="12" y2="4"></line>
                                <line x1="6" y1="20" x2="6" y2="14"></line>
                            </svg>
                        </div>
                        <div>
                            @if($state->mode === 'default')
                                <h3>Bobot Kriteria Bawaan</h3>
                                <p class="description">
                                    Bobot ini sudah ditetapkan sistem dan akan dipakai langsung saat
                                    mengurutkan mobil listrik dengan metode TOPSIS.
                                </p>
                            @else
                                <h3>Hasil Bobot Kriteria (AHP)</h3>
                                <p class="description">
                                    Bobot dihitung otomatis dari jawaban Anda. Semakin besar bobotnya,
                                    semakin besar pengaruh kriteria tersebut terhadap hasil rekomendasi.
                                </p>
                            @endif
                        </div>
                    </div>

                    @if($state->mode === 'default')
                        <span class="status-pill info">✓ Bobot Bawaan Sistem</span>
                    @elseif($ahpResult['is_consistent'])
                        <span class="status-pill valid">✓ Penilaian Konsisten</span>
                    @else
                        <span class="status-pill invalid">✕ Belum Konsisten</span>
                    @endif
                </div>

                {{-- Informasi konsistensi hanya ditampilkan pada mode custom --}}
                @if($state->mode !== 'default')
                    @php
                        $crGauge = min(max((float) $ahpResult['cr'], 0) / 0.2, 1) * 100;
                    @endphp

                    <div class="consistency-panel {{ $ahpResult['is_consistent'] ? 'ok' : 'bad' }}">
                        <div class="cr-value">
                            <small>Nilai CR</small>
                            <strong>{{ number_format($ahpResult['cr'], 4, ',', '.') }}</strong>
                        </div>

                        <div class="cr-text">
                            @if($ahpResult['is_consistent'])
                                <strong class="cr-title">Jawaban Anda sudah konsisten</strong>
                                <p>Nilai CR tidak lebih dari batas 0,10, jadi bobot di bawah ini dapat dipakai untuk tahap berikutnya.</p>
                            @else
                                <strong class="cr-title">Jawaban Anda belum konsisten</strong>
                                <p>Nilai CR melebihi batas 0,10. Artinya ada jawaban yang saling bertentangan, sehingga perlu diperiksa kembali.</p>
                            @endif

                            <div class="cr-gauge" aria-hidden="true">
                                <div class="cr-gauge-fill" style="width: {{ $crGauge }}%;"></div>
                                <div class="cr-gauge-mark"></div>
                            </div>
                            <div class="cr-gauge-labels">
                                <span>0</span>
                                <span>Batas 0,10</span>
                                <span>0,20+</span>
                            </div>
                        </div>
                    </div>

                    {{-- Saran perbandingan yang perlu ditinjau --}}
                    @if(!$ahpResult['is_consistent'])
                        <div class="review-box">
                            <h4>
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                                Perbandingan yang Sebaiknya Ditinjau
                            </h4>

                            <p>
                                Sistem mencoba mengubah satu per satu jawaban Anda dan melihat mana yang paling
                                menurunkan nilai CR. Berikut perbandingan yang bisa Anda periksa lebih dulu.
                            </p>

                            @if(!empty($ahpResult['review_suggestions']))
                                @foreach($ahpResult['review_suggestions'] as $suggestion)
                                    <div class="review-item">
                                        <strong class="pair-title">
                                            {{ $suggestion['criterion_a'] }}
                                            <span class="vs-word">vs</span>
                                            {{ $suggestion['criterion_b'] }}
                                        </strong>

                                        <div class="review-row">
                                            <span>Jawaban saat ini: <strong>{{ $suggestion['comparison_label'] }}</strong></span>

                                            @if(!empty($suggestion['recommended_label']))
                                                <span>Coba ubah menjadi: <strong>{{ $suggestion['recommended_label'] }}</strong></span>
                                            @endif

                                            <span>Perkiraan CR setelah diubah: <strong>{{ number_format($suggestion['candidate_cr'], 4, ',', '.') }}</strong></span>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <p style="margin-top: 12px;">
                                    Sistem belum menemukan satu perbandingan yang cukup menurunkan nilai CR.
                                    Silakan periksa kembali seluruh jawaban Anda.
                                </p>
                            @endif

                            <p class="review-note">
                                Catatan: saran ini hanya hasil simulasi untuk membantu Anda, bukan berarti jawaban
                                Anda salah. Keputusan akhir tetap ada di tangan Anda.
                            </p>
                        </div>
                    @endif
                @endif

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Nama Kriteria</th>
                                <th>Jenis</th>
                                <th style="text-align:right;">Bobot</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($criteria as $idx => $crit)
                                @php
                                    $weight = $state->mode === 'default'
                                        ? (float) $crit->weight
                                        : (float) $ahpResult['weights'][$idx];
                                @endphp

                                <tr>
                                    <td><strong style="color: var(--c-navy);">{{ $crit->name }}</strong></td>

                                    <td>
                                        <span class="badge {{ $crit->type === 'benefit' ? 'badge-benefit' : 'badge-cost' }}">
                                            {{ ucfirst($crit->type) }}
                                        </span>
                                    </td>

                                    <td class="weight-cell">
                                        <div class="weight-line">
                                            <div class="weight-bar">
                                                <span style="width: {{ min(max($weight * 100, 0), 100) }}%;"></span>
                                            </div>
                                            <div class="weight-num">
                                                <strong>{{ number_format($weight, 2, ',', '.') }}</strong>
                                                <span>({{ number_format($weight * 100, 1, ',', '.') }}%)</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot>
                            <tr>
                                <td colspan="2">Total Bobot</td>
                                <td style="text-align:right; color: var(--c-blue);">
                                    {{ number_format($criteria->sum('weight'), 2, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="action-row">
                    @if($state->mode === 'default')
                        <a href="{{ route('alternatives.index') }}" class="btn btn-electric btn-single">
                            Kelola Alternatif →
                        </a>
                    @else
                        <a href="{{ route('ahp.index', ['ulang' => 1]) }}" class="btn btn-outline">
                            ↺ Ulangi Penilaian
                        </a>

                        @if($ahpResult['is_consistent'])
                            <a href="{{ route('alternatives.index') }}" class="btn btn-electric">
                                Lanjut ke Alternatif →
                            </a>
                        @else
                            <a href="{{ route('ahp.index', ['ulang' => 1]) }}" class="btn btn-dark">
                                Perbaiki Jawaban →
                            </a>
                        @endif
                    @endif
                </div>
            </section>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const selects = Array.from(document.querySelectorAll('.matrix-select'));
        if (selects.length === 0) return;

        // Jumlah dropdown = jumlah sel segitiga atas = k(k-1)/2 (dari DOM, bukan angka manual).
        const total = selects.length;

        const form = document.getElementById('ahp-question-form');
        const matrixFilled = document.getElementById('matrix-filled');
        const alertBox = document.getElementById('matrix-alert');
        const capQuestion = document.getElementById('caption-question');
        const capDetail = document.getElementById('caption-detail');

        // Sama dengan AhpService::reciprocalLabel() agar matriks identik dengan perhitungan server.
        function reciprocalLabel(label) {
            if (label === '1') return '1';
            if (label.startsWith('1/')) return label.substring(2);
            return '1/' + label;
        }

        function ratioFromLabel(label) {
            if (label.startsWith('1/')) {
                return 1 / Number(label.substring(2));
            }
            return Number(label);
        }

        function getCell(rowId, colId) {
            return document.querySelector('[data-cell="' + rowId + '-' + colId + '"]');
        }

        function triggerOf(select) {
            return select.closest('td').querySelector('.cell-trigger');
        }

        function sideOfValue(value) {
            if (value === '1') return 'equal';
            if (value.startsWith('1/')) return 'right';
            return 'left';
        }

        function setUpperCell(cell, label) {
            if (!cell) return;
            const valueEl = cell.querySelector('.cell-value');

            cell.classList.remove('side-left', 'side-right', 'side-equal');

            if (label) {
                valueEl.textContent = label;
                cell.classList.remove('is-empty', 'is-missing');
                cell.classList.add('side-' + sideOfValue(label));
            } else {
                valueEl.textContent = '-';
                cell.classList.add('is-empty');
            }
        }

        function setLowerCell(cell, label) {
            if (!cell) return;
            const inner = cell.querySelector('.cell-inner');

            if (label) {
                inner.textContent = label;
                cell.title = 'Nilai desimal: ' + ratioFromLabel(label).toFixed(4);
                cell.classList.remove('is-empty');
            } else {
                inner.textContent = '-';
                cell.removeAttribute('title');
                cell.classList.add('is-empty');
            }
        }

        // Segitiga atas = pilihan pengguna, segitiga bawah = kebalikannya.
        function updateMatrix() {
            let answered = 0;

            selects.forEach((select) => {
                const value = select.value;
                const upper = getCell(select.dataset.leftId, select.dataset.rightId);
                const lower = getCell(select.dataset.rightId, select.dataset.leftId);

                if (value) {
                    answered++;
                    setUpperCell(upper, value);
                    setLowerCell(lower, reciprocalLabel(value));
                } else {
                    setUpperCell(upper, null);
                    setLowerCell(lower, null);
                }
            });

            matrixFilled.textContent = 'Terjawab ' + answered + ' dari ' + total;
            matrixFilled.classList.toggle('done', answered === total);
        }

        function clearActive() {
            document.querySelectorAll('.matrix-table .is-active')
                .forEach(cell => cell.classList.remove('is-active'));
        }

        // Keterangan nama kedua kriteria + arti nilai yang dipilih.
        function showCaption(select) {
            const left = select.dataset.leftName;
            const right = select.dataset.rightName;

            clearActive();
            const upper = getCell(select.dataset.leftId, select.dataset.rightId);
            const lower = getCell(select.dataset.rightId, select.dataset.leftId);
            if (upper) upper.classList.add('is-active');
            if (lower) lower.classList.add('is-active');

            capQuestion.textContent = 'Seberapa penting ' + left + ' dibandingkan ' + right + '?';

            const option = select.options[select.selectedIndex];

            if (!select.value || !option) {
                capDetail.textContent =
                    'Belum dijawab. Semua pilihan Skala Saaty tersedia, silakan pilih sesuai penilaian Anda.';
                return;
            }

            const side = option.dataset.side;
            const level = option.dataset.level;
            let detail;

            if (side === 'equal') {
                detail = 'Nilai 1: ' + left + ' dan ' + right + ' sama penting.';
            } else if (side === 'left') {
                detail = 'Nilai ' + select.value + ' (' + level + '): ' + left + ' lebih penting daripada ' + right + '.';
            } else {
                detail = 'Nilai ' + select.value + ' (' + level + ' untuk ' + right + '): '
                    + right + ' lebih penting daripada ' + left + '.';
            }

            detail += ' Kebalikannya (' + reciprocalLabel(select.value) + ') terisi otomatis pada segitiga bawah.';
            capDetail.textContent = detail;
        }

        /* =====================================================
           DROPDOWN KUSTOM (POPOVER)
           Select asli tetap menyimpan nilai untuk dikirim ke server.
           ===================================================== */
        function el(tag, className, text) {
            const node = document.createElement(tag);
            if (className) node.className = className;
            if (text !== undefined) node.textContent = text;
            return node;
        }

        function parseLevel(text) {
            const match = /^(.*?)\s*\((.*)\)$/.exec(text || '');
            return match
                ? { title: match[1], range: match[2] }
                : { title: text || '', range: '' };
        }

        function capitalize(text) {
            return text ? text.charAt(0).toUpperCase() + text.slice(1) : text;
        }

        function numberOf(value) {
            return value.startsWith('1/') ? Number(value.substring(2)) : Number(value);
        }

        const CHECK_SVG =
            '<svg class="saaty-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>';

        const backdrop = el('div', 'saaty-backdrop');
        const pop = el('div', 'saaty-pop');
        pop.setAttribute('role', 'listbox');
        document.body.appendChild(backdrop);
        document.body.appendChild(pop);

        let openSelect = null;
        let openTrigger = null;

        function buildPopover(select) {
            const left = select.dataset.leftName;
            const right = select.dataset.rightName;

            pop.innerHTML = '';
            pop.setAttribute('aria-label', 'Seberapa penting ' + left + ' dibandingkan ' + right + '?');

            // Kepala: pertanyaan + nama kedua kriteria
            const head = el('div', 'saaty-pop-head');
            head.appendChild(el('span', 'saaty-pop-tag', 'Perbandingan Kriteria'));
            head.appendChild(el('p', 'saaty-pop-title', 'Seberapa penting ' + left + ' dibandingkan ' + right + '?'));

            const vs = el('div', 'saaty-pop-vs');
            vs.appendChild(el('div', 'saaty-chip', left));
            vs.appendChild(el('span', 'saaty-vs', 'VS'));
            vs.appendChild(el('div', 'saaty-chip right', right));
            head.appendChild(vs);
            pop.appendChild(head);

            // Isi: pilihan skala per kelompok
            const body = el('div', 'saaty-pop-body');

            select.querySelectorAll('optgroup').forEach((group) => {
                const options = Array.from(group.querySelectorAll('option'));
                if (options.length === 0) return;

                const side = options[0].dataset.side;
                const wrap = el('div', 'saaty-group ' + side);

                const title = el('div', 'saaty-group-title');
                title.appendChild(el('i'));
                title.appendChild(document.createTextNode(group.label));
                wrap.appendChild(title);

                options.forEach((option) => {
                    const value = option.value;
                    const level = parseLevel(option.dataset.level);
                    const num = numberOf(value);

                    const row = el('button', 'saaty-opt' + (select.value === value ? ' selected' : ''));
                    row.type = 'button';
                    row.dataset.value = value;
                    row.setAttribute('role', 'option');
                    row.setAttribute('aria-selected', select.value === value ? 'true' : 'false');

                    row.appendChild(el('span', 'saaty-badge', value));

                    const text = el('span', 'saaty-opt-text');
                    text.appendChild(el('span', 'saaty-opt-title', level.title));

                    let sub;
                    if (side === 'equal') {
                        sub = left + ' dan ' + right + ' setara';
                    } else {
                        const winner = side === 'left' ? left : right;
                        sub = winner + ' lebih penting';
                        if (level.range) sub += ' · ' + capitalize(level.range);
                        if (side === 'right') sub += ' · kebalikan dari ' + num;
                    }
                    text.appendChild(el('span', 'saaty-opt-sub', sub));

                    const bar = el('span', 'saaty-opt-bar');
                    const fill = document.createElement('b');
                    fill.style.width = Math.round((num / 9) * 100) + '%';
                    bar.appendChild(fill);
                    text.appendChild(bar);

                    row.appendChild(text);
                    row.insertAdjacentHTML('beforeend', CHECK_SVG);

                    row.addEventListener('click', () => chooseValue(value));
                    wrap.appendChild(row);
                });

                body.appendChild(wrap);
            });

            pop.appendChild(body);

            // Kaki: petunjuk + tombol hapus
            const foot = el('div', 'saaty-pop-foot');
            foot.appendChild(el('span', '', 'Kebalikan terisi otomatis di segitiga bawah.'));

            if (select.value) {
                const clear = el('button', 'saaty-clear', 'Hapus jawaban');
                clear.type = 'button';
                clear.addEventListener('click', () => chooseValue(''));
                foot.appendChild(clear);
            }

            pop.appendChild(foot);

            return body;
        }

        function placePopover(trigger, body) {
            if (window.innerWidth <= 560) {
                // Mode panel bawah diatur lewat CSS.
                pop.style.maxHeight = '';
                pop.style.width = '';
                pop.style.left = '';
                pop.style.top = '';
                return;
            }

            const margin = 10;
            const gap = 6;
            const vw = window.innerWidth;
            const vh = window.innerHeight;
            const rect = trigger.getBoundingClientRect();
            const width = Math.min(360, vw - margin * 2);

            pop.style.width = width + 'px';
            pop.style.maxHeight = 'none';
            const fullHeight = pop.getBoundingClientRect().height;

            const spaceBelow = vh - rect.bottom - margin - gap;
            const spaceAbove = rect.top - margin - gap;
            const below = fullHeight <= spaceBelow || spaceBelow >= spaceAbove;
            const available = below ? spaceBelow : spaceAbove;

            const maxHeight = Math.min(fullHeight, vh - margin * 2, Math.max(available, 300));
            pop.style.maxHeight = maxHeight + 'px';

            let top = below ? rect.bottom + gap : rect.top - gap - maxHeight;
            top = Math.max(margin, Math.min(top, vh - margin - maxHeight));

            let leftPos = rect.left + rect.width / 2 - width / 2;
            leftPos = Math.max(margin, Math.min(leftPos, vw - margin - width));

            pop.style.top = top + 'px';
            pop.style.left = leftPos + 'px';
            pop.style.transformOrigin = (below ? 'top' : 'bottom') + ' center';
        }

        function openPopover(select) {
            if (openSelect && openSelect !== select) closePopover(false);

            const trigger = triggerOf(select);
            const body = buildPopover(select);

            openSelect = select;
            openTrigger = trigger;
            trigger.setAttribute('aria-expanded', 'true');

            backdrop.classList.add('open');
            pop.classList.add('open');
            placePopover(trigger, body);

            // Gulir daftar ke pilihan yang aktif, lalu fokus ke sana.
            const selected = pop.querySelector('.saaty-opt.selected');
            const focusTarget = selected || pop.querySelector('.saaty-opt');

            if (selected) {
                body.scrollTop = selected.offsetTop - body.clientHeight / 2 + selected.offsetHeight / 2;
            }

            if (focusTarget) focusTarget.focus({ preventScroll: true });

            showCaption(select);
        }

        function closePopover(returnFocus) {
            if (!openSelect) return;

            openTrigger.setAttribute('aria-expanded', 'false');
            pop.classList.remove('open');
            backdrop.classList.remove('open');

            const trigger = openTrigger;
            openSelect = null;
            openTrigger = null;

            if (returnFocus) trigger.focus({ preventScroll: true });
        }

        function chooseValue(value) {
            if (!openSelect) return;

            const select = openSelect;
            select.value = value;
            select.dispatchEvent(new Event('change', { bubbles: true }));
            closePopover(true);
        }

        backdrop.addEventListener('click', () => closePopover(false));

        document.addEventListener('keydown', (event) => {
            if (!openSelect) return;

            const items = Array.from(pop.querySelectorAll('.saaty-opt'));
            const index = items.indexOf(document.activeElement);

            if (event.key === 'Escape') {
                event.preventDefault();
                closePopover(true);
            } else if (event.key === 'ArrowDown') {
                event.preventDefault();
                items[Math.min(index + 1, items.length - 1)]?.focus();
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                items[Math.max(index - 1, 0)]?.focus();
            } else if (event.key === 'Home') {
                event.preventDefault();
                items[0]?.focus();
            } else if (event.key === 'End') {
                event.preventDefault();
                items[items.length - 1]?.focus();
            } else if (event.key === 'Tab') {
                closePopover(false);
            }
        });

        window.addEventListener('resize', () => {
            if (!openSelect) return;
            placePopover(openTrigger, pop.querySelector('.saaty-pop-body'));
        });

        // Tutup saat halaman/matriks digulir (kecuali di dalam popover atau mode panel bawah).
        window.addEventListener('scroll', (event) => {
            if (!openSelect) return;
            if (window.innerWidth <= 560) return;
            if (pop.contains(event.target)) return;
            closePopover(false);
        }, true);

        selects.forEach((select) => {
            const trigger = triggerOf(select);

            trigger.addEventListener('click', () => {
                if (openSelect === select) {
                    closePopover(true);
                } else {
                    openPopover(select);
                }
            });

            trigger.addEventListener('focus', () => {
                if (!openSelect) showCaption(select);
            });

            trigger.addEventListener('mouseenter', () => {
                if (!openSelect) showCaption(select);
            });

            select.addEventListener('change', () => {
                alertBox.classList.remove('show');
                updateMatrix();
                showCaption(select);

                const value = select.value;
                trigger.title = value
                    ? 'Nilai ' + value + ' — klik untuk mengubah'
                    : 'Seberapa penting ' + select.dataset.leftName + ' dibandingkan ' + select.dataset.rightName + '?';
            });
        });

        form.addEventListener('submit', (event) => {
            const empty = selects.filter(select => !select.value);

            if (empty.length > 0) {
                event.preventDefault();
                closePopover(false);

                empty.forEach((select) => {
                    const cell = getCell(select.dataset.leftId, select.dataset.rightId);
                    if (cell) cell.classList.add('is-missing');
                });

                alertBox.textContent = 'Masih ada ' + empty.length +
                    ' perbandingan yang belum diisi (ditandai merah pada matriks). Silakan lengkapi dahulu.';
                alertBox.classList.add('show');

                const first = empty[0];
                const firstTrigger = triggerOf(first);
                firstTrigger.scrollIntoView({ behavior: 'smooth', block: 'center', inline: 'center' });
                firstTrigger.focus({ preventScroll: true });
                showCaption(first);
                return;
            }

            if (typeof showLoading === 'function') {
                showLoading(
                    'Sistem sedang menghitung bobot kriteria dan memeriksa konsistensi jawaban Anda...',
                    'Menghitung Bobot'
                );
            }
        });

        updateMatrix();
    })();
</script>
@endpush