@extends('layouts.app')

@section('title', 'Rekomendasi Mobil Listrik')
@section('wizard-step', 5)
@section('page-title', 'Rekomendasi Mobil Listrik')
@section('page-subtitle', 'Berikut urutan mobil listrik yang paling sesuai dengan kriteria dan penilaian Anda, dihitung dengan metode AHP–TOPSIS.')

@php
    $maxPref = collect($results)->max('preference') ?: 1;
@endphp

@push('styles')
<style>
    /* =========================================================
       TEMA (mengikuti beranda: navy & biru)
       ========================================================= */
    .rank-page {
        --c-navy: #0b1f44;
        --c-navy-2: #153a7a;
        --c-blue: #1d4ed8;
        --c-blue-2: #2563eb;
        --c-blue-soft: #eff6ff;
        --c-blue-border: #bfdbfe;
        --c-line: #e2e8f0;
        --c-text: #334155;
        --c-muted: #64748b;
        --c-gold: #f59e0b;
        --c-silver: #94a3b8;
        --c-bronze: #c2410c;
    }

    .rank-page .btn-electric {
        background: linear-gradient(135deg, var(--c-blue-2) 0%, var(--c-blue) 100%);
        border-color: var(--c-blue);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(29, 78, 216, 0.22);
    }

    .rank-page .btn-electric:hover {
        background: linear-gradient(135deg, var(--c-blue) 0%, var(--c-navy-2) 100%);
        transform: translateY(-1px);
    }

    .rank-page .btn-outline {
        border-color: var(--c-blue-border);
        color: var(--c-blue);
        background: #ffffff;
    }

    .rank-page .btn-outline:hover {
        background: var(--c-blue-soft);
        border-color: var(--c-blue);
    }

    .rank-page .card {
        border-radius: 20px;
        border: 1px solid var(--c-line);
        box-shadow: 0 4px 14px rgba(11, 31, 68, 0.05);
    }

    /* =========================================================
       KARTU PEMENANG
       ========================================================= */
    .winner-card {
        position: relative;
        overflow: hidden;
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 28px;
        align-items: center;
        padding: 34px 36px;
        border-radius: 24px;
        margin-bottom: 22px;
        color: #ffffff;
        background:
            radial-gradient(circle at 88% 0%, rgba(96, 165, 250, 0.32) 0%, transparent 45%),
            radial-gradient(circle at 0% 120%, rgba(59, 130, 246, 0.22) 0%, transparent 45%),
            linear-gradient(135deg, var(--c-navy) 0%, #123266 55%, var(--c-blue) 100%);
        box-shadow: 0 24px 50px rgba(11, 31, 68, 0.18);
    }

    .winner-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
        background-size: 22px 22px;
        mask-image: linear-gradient(90deg, transparent 0%, #000 70%);
        -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 70%);
        pointer-events: none;
    }

    .winner-main {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .winner-trophy {
        width: 68px;
        height: 68px;
        border-radius: 20px;
        background: linear-gradient(135deg, #fde68a 0%, #f59e0b 100%);
        color: #78350f;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 10px 24px rgba(245, 158, 11, 0.35);
    }

    .winner-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(191, 219, 254, 0.3);
        color: #dbeafe;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        padding: 5px 12px;
        border-radius: 999px;
        margin-bottom: 10px;
    }

    .winner-card h2 {
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -0.5px;
        color: #ffffff;
        margin: 0 0 6px;
        line-height: 1.2;
    }

    .winner-card p {
        font-size: 13.5px;
        color: #dbeafe;
        margin: 0;
        line-height: 1.6;
    }

    .winner-score {
        position: relative;
        z-index: 1;
        background: #ffffff;
        color: var(--c-navy);
        padding: 18px 26px;
        border-radius: 16px;
        text-align: center;
        min-width: 190px;
        box-shadow: 0 12px 26px rgba(2, 8, 23, 0.25);
    }

    .winner-score span {
        display: block;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--c-muted);
    }

    .winner-score strong {
        display: block;
        font-size: 28px;
        font-weight: 900;
        color: var(--c-blue);
        line-height: 1.25;
        margin-top: 2px;
    }

    .winner-score small {
        display: block;
        font-size: 11.5px;
        color: var(--c-muted);
        margin-top: 2px;
    }

    /* =========================================================
       KEPALA KARTU
       ========================================================= */
    .card-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .card-head-left {
        display: flex;
        gap: 14px;
        align-items: flex-start;
    }

    .card-head-icon {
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

    .card-head h3 {
        font-size: 17.5px;
        font-weight: 800;
        color: var(--c-navy);
        margin: 0 0 4px;
    }

    .card-head .description {
        margin: 0;
        line-height: 1.6;
    }

    .head-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .head-actions .btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* =========================================================
       TABEL PERINGKAT
       ========================================================= */
    .ranking-table thead th {
        background: #f8fafc;
        color: var(--c-navy);
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 12px;
    }

    .ranking-table td {
        border-bottom: 1px solid var(--c-line);
        padding: 14px 12px;
        vertical-align: middle;
    }

    .ranking-table tbody tr {
        transition: background 0.15s ease;
    }

    .ranking-table tbody tr:hover {
        background: #f8fbff;
    }

    .ranking-table tr.first-row {
        background: linear-gradient(90deg, #eff6ff 0%, #ffffff 100%);
    }

    .ranking-table tr.first-row td {
        border-bottom-color: var(--c-blue-border);
    }

    .rank-medal {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 900;
        background: #f1f5f9;
        color: var(--c-muted);
    }

    .rank-medal.r1 {
        background: linear-gradient(135deg, #fde68a 0%, var(--c-gold) 100%);
        color: #78350f;
        box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3);
    }

    .rank-medal.r2 {
        background: linear-gradient(135deg, #e2e8f0 0%, var(--c-silver) 100%);
        color: #1e293b;
    }

    .rank-medal.r3 {
        background: linear-gradient(135deg, #fed7aa 0%, #fb923c 100%);
        color: #7c2d12;
    }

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

    .car-name {
        font-weight: 800;
        color: var(--c-navy);
    }

    .best-pill {
        display: inline-block;
        margin-left: 8px;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: var(--c-blue);
        background: var(--c-blue-soft);
        border: 1px solid var(--c-blue-border);
        padding: 2px 8px;
        border-radius: 999px;
        vertical-align: middle;
    }

    .pref-cell {
        min-width: 230px;
    }

    .pref-line {
        display: flex;
        align-items: center;
        gap: 12px;
        justify-content: flex-end;
    }

    .pref-bar {
        flex: 1;
        max-width: 170px;
        height: 8px;
        background: #f1f5f9;
        border-radius: 999px;
        overflow: hidden;
    }

    .pref-bar span {
        display: block;
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #93c5fd 0%, var(--c-blue-2) 100%);
    }

    .first-row .pref-bar span {
        background: linear-gradient(90deg, var(--c-blue-2) 0%, var(--c-navy) 100%);
    }

    .pref-num {
        min-width: 86px;
        text-align: right;
        font-weight: 800;
        color: var(--c-navy);
        font-variant-numeric: tabular-nums;
    }

    .table-note {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-top: 16px;
        padding: 12px 16px;
        border-radius: 12px;
        background: var(--c-blue-soft);
        border: 1px solid var(--c-blue-border);
        color: #1e40af;
        font-size: 12.5px;
        line-height: 1.6;
    }

    .table-note svg {
        flex-shrink: 0;
        margin-top: 2px;
    }

    .rank-page .action-row {
        margin-top: 20px;
        padding-top: 18px;
        border-top: 1px solid var(--c-line);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .rank-page .action-row > div {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    @media (max-width: 720px) {
        .winner-card {
            grid-template-columns: 1fr;
            padding: 26px 22px;
        }
        .winner-main {
            align-items: flex-start;
        }
        .winner-trophy {
            width: 54px;
            height: 54px;
            border-radius: 16px;
        }
        .winner-card h2 {
            font-size: 23px;
        }
        .winner-score {
            min-width: 0;
        }
        .pref-bar {
            display: none;
        }
        .pref-cell {
            min-width: 0;
        }
        .rank-page .action-row,
        .rank-page .action-row > div {
            flex-direction: column;
            align-items: stretch;
            width: 100%;
        }
        .rank-page .action-row .btn {
            justify-content: center;
            text-align: center;
        }
    }

    @media print {
        .winner-card {
            box-shadow: none;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .ranking-table tr.first-row,
        .rank-medal,
        .code-badge,
        .pref-bar span {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>
@endpush

@section('content')
<div class="rank-page">

    {{-- ======================= PEMENANG ======================= --}}
    @if($bestAlternative)
        <section class="winner-card">
            <div class="winner-main">
                <div class="winner-trophy" aria-hidden="true">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 21h8"></path>
                        <path d="M12 17v4"></path>
                        <path d="M7 4h10v5a5 5 0 0 1-10 0V4z"></path>
                        <path d="M17 5h2a2 2 0 0 1 0 4h-2"></path>
                        <path d="M7 5H5a2 2 0 0 0 0 4h2"></path>
                    </svg>
                </div>
                <div>
                    <h2>{{ $bestAlternative['vehicle_name'] }}</h2>
                    <p>Mobil listrik ini paling sesuai dengan kriteria dan bobot kepentingan yang Anda tentukan.</p>
                </div>
            </div>

            <div class="winner-score">
                <span>Nilai Preferensi</span>
                <strong>{{ number_format($bestAlternative['preference'], 6) }}</strong>
                <small>Semakin mendekati 1, semakin baik</small>
            </div>
        </section>
    @endif

    {{-- ======================= TABEL PERINGKAT ======================= --}}
    <section class="card">
        <div class="card-head">
            <div class="card-head-left">
                <div class="card-head-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10"></line>
                        <line x1="12" y1="20" x2="12" y2="4"></line>
                        <line x1="6" y1="20" x2="6" y2="14"></line>
                    </svg>
                </div>
                <div>
                    <h3>Peringkat Mobil Listrik</h3>
                    <p class="description">Diurutkan dari nilai preferensi tertinggi (paling direkomendasikan) hingga terendah.</p>
                </div>
            </div>

            <div class="head-actions no-print">
                <button type="button" onclick="window.print()" class="btn btn-outline btn-sm">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
                    Cetak
                </button>
                <a href="{{ route('ranking.export') }}" class="btn btn-outline btn-sm">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                    Ekspor CSV
                </a>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="ranking-table">
                <thead>
                    <tr>
                        <th style="width: 90px; text-align:center;">Peringkat</th>
                        <th style="width: 85px;">Kode</th>
                        <th>Nama Mobil Listrik</th>
                        <th style="text-align:right;">Nilai Preferensi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($results as $result)
                        @php
                            $rank = $result['rank'];
                            $barWidth = $maxPref > 0 ? max(0, min(100, ($result['preference'] / $maxPref) * 100)) : 0;
                        @endphp
                        <tr class="{{ $rank === 1 ? 'first-row' : '' }}">
                            <td style="text-align:center;">
                                <span class="rank-medal {{ $rank <= 3 ? 'r' . $rank : '' }}">{{ $rank }}</span>
                            </td>
                            <td><span class="code-badge">{{ $result['code'] }}</span></td>
                            <td>
                                <span class="car-name">{{ $result['vehicle_name'] }}</span>
                                @if($rank === 1)
                                    <span class="best-pill">Terbaik</span>
                                @endif
                            </td>
                            <td class="pref-cell">
                                <div class="pref-line">
                                    <div class="pref-bar"><span style="width: {{ $barWidth }}%;"></span></div>
                                    <div class="pref-num">{{ number_format($result['preference'], 6) }}</div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="table-note">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
            <span>
                Nilai preferensi berkisar antara 0 sampai 1. Semakin besar nilainya, semakin dekat mobil tersebut
                dengan kondisi ideal berdasarkan kriteria Anda. Lihat <strong>Detail Perhitungan</strong> untuk melihat proses lengkapnya.
            </span>
        </div>

        <div class="action-row no-print">
            <a href="{{ route('alternatives.values') }}" class="btn btn-secondary">
                ← Kembali ke Penilaian Alternatif
            </a>

            <div>
                <a href="{{ route('topsis.index') }}" class="btn btn-outline">
                    Lihat Detail Perhitungan
                </a>
                <a href="{{ route('dashboard') }}" class="btn btn-electric">
                    Selesai &amp; Kembali ke Beranda
                </a>
            </div>
        </div>
    </section>

</div>
@endsection