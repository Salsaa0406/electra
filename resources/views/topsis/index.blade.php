@extends('layouts.app')

@section('title', 'Detail Perhitungan TOPSIS - SPK Mobil Listrik')
@section('wizard-step', 5)
@section('page-title', 'Detail Perhitungan AHP–TOPSIS')
@section('page-subtitle', 'Rincian setiap tahap perhitungan, mulai dari bobot kriteria sampai nilai preferensi akhir.')

@push('styles')
<style>
    /* =========================================================
       TEMA (mengikuti beranda: navy & biru)
       ========================================================= */
    .calc-page {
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
        --c-bad: #b91c1c;
        --c-bad-bg: #fef2f2;
        --c-benefit: #15803d;
        --c-benefit-bg: #dcfce7;
        --c-cost: #b45309;
        --c-cost-bg: #fef3c7;
    }

    .calc-page .btn-electric {
        background: linear-gradient(135deg, var(--c-blue-2) 0%, var(--c-blue) 100%);
        border-color: var(--c-blue);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(29, 78, 216, 0.22);
    }

    .calc-page .btn-electric:hover {
        background: linear-gradient(135deg, var(--c-blue) 0%, var(--c-navy-2) 100%);
        transform: translateY(-1px);
    }

    /* =========================================================
       BANNER & NAVIGASI TAHAP
       ========================================================= */
    .calc-banner {
        padding: 24px 28px;
        border-radius: 22px;
        margin-bottom: 18px;
        color: #ffffff;
        background:
            radial-gradient(circle at 92% 0%, rgba(96, 165, 250, 0.3) 0%, transparent 45%),
            linear-gradient(135deg, var(--c-navy) 0%, var(--c-navy-2) 60%, var(--c-blue) 100%);
        box-shadow: 0 14px 30px rgba(11, 31, 68, 0.15);
    }

    .calc-banner h3 {
        font-size: 18px;
        font-weight: 800;
        color: #ffffff;
        margin: 0 0 6px;
    }

    .calc-banner p {
        font-size: 13px;
        color: #dbeafe;
        line-height: 1.65;
        margin: 0 0 16px;
        max-width: 720px;
    }

    .step-nav {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .step-nav a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 13px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(191, 219, 254, 0.25);
        color: #ffffff;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.15s ease;
    }

    .step-nav a:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    .step-nav a b {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        background: #ffffff;
        color: var(--c-navy);
        font-size: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    /* =========================================================
       KARTU TAHAP
       ========================================================= */
    .step-card {
        background: #ffffff;
        border: 1px solid var(--c-line);
        border-radius: 20px;
        padding: 24px;
        margin-bottom: 18px;
        box-shadow: 0 4px 14px rgba(11, 31, 68, 0.05);
        scroll-margin-top: 20px;
    }

    .step-head {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 16px;
    }

    .step-num {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: var(--c-navy);
        color: #ffffff;
        font-size: 15px;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .step-card.is-final .step-num {
        background: linear-gradient(135deg, var(--c-blue-2) 0%, var(--c-navy) 100%);
    }

    .step-head h3 {
        font-size: 17px;
        font-weight: 800;
        color: var(--c-navy);
        margin: 0 0 4px;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .symbol {
        font-size: 12px;
        font-weight: 800;
        color: var(--c-blue);
        background: var(--c-blue-soft);
        border: 1px solid var(--c-blue-border);
        padding: 2px 9px;
        border-radius: 999px;
    }

    .step-head p {
        margin: 0;
        font-size: 13px;
        color: var(--c-muted);
        line-height: 1.65;
    }

    .formula {
        display: inline-block;
        margin-top: 8px;
        padding: 6px 12px;
        border-radius: 9px;
        background: #f8fafc;
        border: 1px dashed var(--c-line);
        font-family: 'Cambria Math', Georgia, serif;
        font-size: 13.5px;
        color: var(--c-navy);
    }

    .sub-title {
        font-size: 13px;
        font-weight: 800;
        color: var(--c-navy);
        margin: 18px 0 10px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* =========================================================
       TABEL
       ========================================================= */
    .calc-page .table-wrapper {
        border: 1px solid var(--c-line);
        border-radius: 14px;
        overflow-x: auto;
    }

    .calc-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-variant-numeric: tabular-nums;
    }

    .calc-table thead th {
        background: #f8fafc;
        color: var(--c-navy);
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 11px 14px;
        border-bottom: 1px solid var(--c-line);
        white-space: nowrap;
    }

    .calc-table td {
        padding: 11px 14px;
        border-bottom: 1px solid var(--c-line);
        font-size: 13px;
        color: var(--c-text);
        white-space: nowrap;
    }

    .calc-table tbody tr:last-child td {
        border-bottom: none;
    }

    .calc-table tbody tr:hover td {
        background: #f8fbff;
    }

    .calc-table .num {
        text-align: right;
    }

    /* Kolom pertama lengket saat tabel digeser */
    .calc-table .sticky-col {
        position: sticky;
        left: 0;
        z-index: 1;
        background: #ffffff;
        box-shadow: 1px 0 0 var(--c-line);
    }

    .calc-table thead .sticky-col {
        background: #f8fafc;
        z-index: 2;
    }

    .calc-table tbody tr:hover .sticky-col {
        background: #f8fbff;
    }

    .car-cell strong {
        color: var(--c-navy);
    }

    .code-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
        padding: 4px 9px;
        border-radius: 8px;
        background: var(--c-navy);
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 800;
        letter-spacing: 0.3px;
    }

    .type-chip {
        display: inline-block;
        font-size: 11px;
        font-weight: 800;
        padding: 3px 9px;
        border-radius: 999px;
    }

    .type-chip.benefit { background: var(--c-benefit-bg); color: var(--c-benefit); }
    .type-chip.cost { background: var(--c-cost-bg); color: var(--c-cost); }

    .weight-line {
        display: flex;
        align-items: center;
        gap: 12px;
        justify-content: flex-end;
    }

    .weight-bar {
        width: 120px;
        height: 7px;
        background: #f1f5f9;
        border-radius: 999px;
        overflow: hidden;
    }

    .weight-bar span {
        display: block;
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #93c5fd 0%, var(--c-blue-2) 100%);
    }

    .weight-num {
        min-width: 64px;
        text-align: right;
        font-weight: 800;
        color: var(--c-navy);
    }

    /* Legenda kode kriteria */
    .crit-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 6px 14px;
        margin-bottom: 12px;
        font-size: 12px;
        color: var(--c-muted);
    }

    .crit-legend span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .crit-legend b {
        color: var(--c-navy);
    }

    /* Solusi ideal */
    .ideal-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 800;
        font-size: 12.5px;
        padding: 3px 10px;
        border-radius: 999px;
    }

    .ideal-tag.pos { background: var(--c-ok-bg); color: var(--c-ok); }
    .ideal-tag.neg { background: var(--c-bad-bg); color: var(--c-bad); }

    .ideal-tag small {
        font-weight: 600;
        opacity: 0.85;
    }

    .pref-strong {
        font-weight: 900;
        color: var(--c-blue);
    }

    .calc-page .action-row {
        margin-top: 6px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    /* =========================================================
       RESPONSIVE KHUSUS HP
       Tidak mengubah struktur, data, maupun proses perhitungan.
       ========================================================= */
    @media (max-width: 720px) {
        .calc-page {
            width: 100%;
            min-width: 0;
        }

        .calc-banner {
            padding: 20px 17px;
            border-radius: 17px;
            margin-bottom: 14px;
        }

        .calc-banner h3 {
            font-size: 17px;
            line-height: 1.35;
        }

        .calc-banner p {
            font-size: 12.5px;
            line-height: 1.6;
            margin-bottom: 14px;
        }

        .step-nav {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 7px;
        }

        .step-nav a {
            min-width: 0;
            padding: 8px 9px;
            gap: 6px;
            font-size: 11px;
            line-height: 1.3;
            border-radius: 10px;
        }

        .step-nav a b {
            width: 19px;
            height: 19px;
            flex: 0 0 19px;
            font-size: 10px;
        }

        .step-card {
            padding: 17px 13px;
            margin-bottom: 13px;
            border-radius: 16px;
        }

        .step-head {
            gap: 10px;
            margin-bottom: 13px;
        }

        .step-num {
            width: 34px;
            height: 34px;
            flex: 0 0 34px;
            border-radius: 10px;
            font-size: 14px;
        }

        .step-head h3 {
            font-size: 15px;
            line-height: 1.45;
            gap: 6px;
        }

        .step-head p {
            font-size: 12px;
            line-height: 1.6;
        }

        .symbol {
            font-size: 10.5px;
            padding: 2px 7px;
        }

        .formula {
            max-width: 100%;
            white-space: normal;
            font-size: 12px;
            line-height: 1.5;
            padding: 6px 9px;
        }

        .sub-title {
            font-size: 11.5px;
        }

        .crit-legend {
            gap: 7px 11px;
            font-size: 11px;
            line-height: 1.45;
        }

        .calc-page .table-wrapper {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
            border-radius: 11px;
            scrollbar-width: thin;
        }

        .calc-table {
            width: max-content;
            min-width: 100%;
        }

        .calc-table thead th {
            padding: 10px 11px;
            font-size: 10.5px;
        }

        .calc-table td {
            padding: 10px 11px;
            font-size: 11.5px;
        }

        .calc-table .sticky-col {
            max-width: 145px;
            min-width: 105px;
        }

        .calc-table .car-cell strong {
            display: block;
            max-width: 125px;
            white-space: normal;
            overflow-wrap: anywhere;
            line-height: 1.4;
        }

        .code-badge {
            min-width: 34px;
            padding: 4px 7px;
            font-size: 10.5px;
        }

        .type-chip {
            font-size: 10px;
            padding: 3px 7px;
        }

        .weight-line {
            gap: 0;
        }

        .weight-bar {
            display: none;
        }

        .weight-num {
            min-width: 0;
            font-size: 11.5px;
        }

        .ideal-tag {
            font-size: 11px;
            padding: 4px 8px;
        }

        .calc-page .action-row {
            margin-top: 3px;
            gap: 9px;
        }

        .calc-page .action-row .btn {
            width: 100%;
            justify-content: center;
            text-align: center;
            white-space: normal;
            padding: 11px 14px;
            font-size: 12px;
            line-height: 1.45;
        }
    }

    @media (max-width: 380px) {
        .calc-banner {
            padding: 17px 13px;
        }

        .step-nav {
            grid-template-columns: 1fr;
        }

        .step-card {
            padding: 15px 10px;
        }

        .step-head {
            gap: 8px;
        }

        .step-head h3 {
            font-size: 14px;
        }

        .step-head p {
            font-size: 11.5px;
        }

        .calc-table thead th,
        .calc-table td {
            padding: 9px;
            font-size: 10.5px;
        }

        .calc-table .sticky-col {
            max-width: 125px;
            min-width: 95px;
        }

        .calc-table .car-cell strong {
            max-width: 105px;
        }
    }
</style>
@endpush

@section('content')
<div class="calc-page">

    {{-- ======================= BANNER ======================= --}}
    <div class="calc-banner">
        <h3>Bagaimana Rekomendasi Dihitung?</h3>
        <p>
            Halaman ini menampilkan seluruh proses perhitungan secara berurutan. Bobot kriteria berasal dari
            metode AHP, lalu metode TOPSIS mencari mobil yang paling dekat dengan kondisi ideal dan paling jauh
            dari kondisi terburuk.
        </p>
        <nav class="step-nav" aria-label="Tahapan perhitungan">
            <a href="#tahap-1"><b>1</b> Bobot Kriteria</a>
            <a href="#tahap-2"><b>2</b> Matriks Keputusan</a>
            <a href="#tahap-3"><b>3</b> Normalisasi</a>
            <a href="#tahap-4"><b>4</b> Normalisasi Terbobot</a>
            <a href="#tahap-5"><b>5</b> Solusi Ideal</a>
            <a href="#tahap-6"><b>6</b> Nilai Preferensi</a>
        </nav>
    </div>

    {{-- ======================= TAHAP 1: BOBOT ======================= --}}
    <section class="step-card" id="tahap-1">
        <div class="step-head">
            <div class="step-num">1</div>
            <div>
                <h3>Bobot Kriteria <span class="symbol">AHP</span></h3>
                <p>Bobot menunjukkan seberapa besar pengaruh setiap kriteria. Nilai ini diperoleh dari penilaian kepentingan (AHP) dan totalnya sama dengan 1.</p>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="calc-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Jenis</th>
                        <th class="num">Bobot</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($criteria as $c)
                        <tr>
                            <td><span class="code-badge">{{ $c->code }}</span></td>
                            <td><strong style="color: var(--c-navy);">{{ $c->name }}</strong></td>
                            <td><span class="type-chip {{ $c->type }}">{{ ucfirst($c->type) }}</span></td>
                            <td class="num">
                                <div class="weight-line">
                                    <div class="weight-bar"><span style="width: {{ max(0, min(100, (float) $c->weight * 100)) }}%;"></span></div>
                                    <div class="weight-num">{{ number_format((float) $c->weight, 4) }}</div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Legenda kode kriteria (dipakai di tabel berikutnya) --}}
    @php
        $legend = $criteria->map(fn ($c) => ['code' => $c->code, 'name' => $c->name]);
    @endphp

    {{-- ======================= TAHAP 2: MATRIKS X ======================= --}}
    <section class="step-card" id="tahap-2">
        <div class="step-head">
            <div class="step-num">2</div>
            <div>
                <h3>Matriks Keputusan <span class="symbol">X</span></h3>
                <p>Data asli setiap mobil listrik pada masing-masing kriteria, sesuai yang diisi pada tahap penilaian alternatif.</p>
            </div>
        </div>

        <div class="crit-legend">
            @foreach($legend as $l)
                <span><b>{{ $l['code'] }}</b> = {{ $l['name'] }}</span>
            @endforeach
        </div>

        <div class="table-wrapper">
            <table class="calc-table">
                <thead>
                    <tr>
                        <th class="sticky-col">Mobil Listrik</th>
                        @foreach($criteria as $c)
                            <th class="num">{{ $c->code }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($alternatives as $i => $a)
                        <tr>
                            <td class="sticky-col car-cell"><strong>{{ $a->vehicle_name }}</strong></td>
                            @foreach($criteria as $c)
                                <td class="num">{{ number_format($matrix[$i][$c->code], 4) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- ======================= TAHAP 3: NORMALISASI R ======================= --}}
    <section class="step-card" id="tahap-3">
        <div class="step-head">
            <div class="step-num">3</div>
            <div>
                <h3>Matriks Normalisasi <span class="symbol">R</span></h3>
                <p>Setiap nilai dibagi dengan akar jumlah kuadrat nilai pada kriteria yang sama, agar semua kriteria punya skala yang setara meskipun satuannya berbeda.</p>
                <span class="formula">r<sub>ij</sub> = x<sub>ij</sub> / √(Σ x<sub>ij</sub>²)</span>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="calc-table">
                <thead>
                    <tr>
                        <th class="sticky-col">Mobil Listrik</th>
                        @foreach($criteria as $c)
                            <th class="num">{{ $c->code }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($alternatives as $i => $a)
                        <tr>
                            <td class="sticky-col car-cell"><strong>{{ $a->vehicle_name }}</strong></td>
                            @foreach($criteria as $c)
                                <td class="num">{{ number_format($normalized[$i][$c->code], 6) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- ======================= TAHAP 4: TERBOBOT Y ======================= --}}
    <section class="step-card" id="tahap-4">
        <div class="step-head">
            <div class="step-num">4</div>
            <div>
                <h3>Matriks Normalisasi Terbobot <span class="symbol">Y</span></h3>
                <p>Nilai normalisasi dikalikan dengan bobot kriteria dari AHP, sehingga kriteria yang lebih penting memberi pengaruh lebih besar.</p>
                <span class="formula">y<sub>ij</sub> = w<sub>j</sub> × r<sub>ij</sub></span>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="calc-table">
                <thead>
                    <tr>
                        <th class="sticky-col">Mobil Listrik</th>
                        @foreach($criteria as $c)
                            <th class="num">{{ $c->code }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($alternatives as $i => $a)
                        <tr>
                            <td class="sticky-col car-cell"><strong>{{ $a->vehicle_name }}</strong></td>
                            @foreach($criteria as $c)
                                <td class="num">{{ number_format($weighted[$i][$c->code], 6) }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- ======================= TAHAP 5: SOLUSI IDEAL ======================= --}}
    <section class="step-card" id="tahap-5">
        <div class="step-head">
            <div class="step-num">5</div>
            <div>
                <h3>Solusi Ideal Positif &amp; Negatif <span class="symbol">A⁺ / A⁻</span></h3>
                <p>
                    <strong>A⁺</strong> adalah nilai terbaik pada setiap kriteria (terbesar untuk Benefit, terkecil untuk Cost),
                    sedangkan <strong>A⁻</strong> adalah nilai terburuknya.
                </p>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="calc-table">
                <thead>
                    <tr>
                        <th class="sticky-col">Solusi Ideal</th>
                        @foreach($criteria as $c)
                            <th class="num">{{ $c->code }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="sticky-col"><span class="ideal-tag pos">A⁺ <small>terbaik</small></span></td>
                        @foreach($criteria as $c)
                            <td class="num">{{ number_format($idealPositive[$c->code], 6) }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td class="sticky-col"><span class="ideal-tag neg">A⁻ <small>terburuk</small></span></td>
                        @foreach($criteria as $c)
                            <td class="num">{{ number_format($idealNegative[$c->code], 6) }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    {{-- ======================= TAHAP 6: JARAK & PREFERENSI ======================= --}}
    <section class="step-card is-final" id="tahap-6">
        <div class="step-head">
            <div class="step-num">6</div>
            <div>
                <h3>Jarak Solusi Ideal &amp; Nilai Preferensi <span class="symbol">D⁺ · D⁻ · V</span></h3>
                <p>
                    <strong>D⁺</strong> adalah jarak mobil ke kondisi terbaik (semakin kecil semakin baik),
                    <strong>D⁻</strong> adalah jarak ke kondisi terburuk (semakin besar semakin baik).
                    Nilai preferensi <strong>V</strong> menggabungkan keduanya, dan mobil dengan V tertinggi menjadi rekomendasi utama.
                </p>
                <span class="formula">V<sub>i</sub> = D<sub>i</sub>⁻ / (D<sub>i</sub>⁺ + D<sub>i</sub>⁻)</span>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="calc-table">
                <thead>
                    <tr>
                        <th class="sticky-col">Mobil Listrik</th>
                        <th class="num">D⁺</th>
                        <th class="num">D⁻</th>
                        <th class="num">Nilai Preferensi (V)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($unsortedResults as $result)
                        <tr>
                            <td class="sticky-col car-cell"><strong>{{ $result['vehicle_name'] }}</strong></td>
                            <td class="num">{{ number_format($result['d_positive'], 6) }}</td>
                            <td class="num">{{ number_format($result['d_negative'], 6) }}</td>
                            <td class="num"><span class="pref-strong">{{ number_format($result['preference'], 6) }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="action-row">
        <a href="{{ route('alternatives.values') }}" class="btn btn-electric">
            ← Kembali ke Rekomendasi Mobil Listrik
        </a>
    </div>

</div>
@endsection