@extends('layouts.app')

@section('title', 'Penilaian Alternatif - SPK Mobil Listrik')
@section('wizard-step', 4)
@section('page-title', 'Penilaian Alternatif')
@section('page-subtitle', 'Isi data setiap mobil listrik sesuai kriteria. Satuan setiap kolom sudah dicantumkan agar tidak salah isi.')

@php
    /*
    |--------------------------------------------------------------------------
    | Satuan & contoh pengisian (HANYA TAMPILAN)
    |--------------------------------------------------------------------------
    | Dicocokkan dengan kata kunci pada nama kriteria (huruf kecil).
    | Silakan sesuaikan bila satuan di database berbeda.
    */
    $unitRules = [
        ['keys' => ['harga', 'price'],                          'unit' => 'juta Rp', 'hint' => 'Contoh: 450 untuk Rp450 juta'],
        ['keys' => ['jarak', 'range', 'jangkauan'],             'unit' => 'km',      'hint' => 'Jarak tempuh sekali isi penuh, contoh: 400'],
        ['keys' => ['baterai', 'battery', 'kapasitas baterai'], 'unit' => 'kWh',     'hint' => 'Kapasitas baterai, contoh: 60'],
        ['keys' => ['pengisian', 'charging', 'charge', 'cas'],  'unit' => 'jam',     'hint' => 'Lama pengisian daya, contoh: 6.5'],
        ['keys' => ['kecepatan', 'top speed', 'speed'],         'unit' => 'km/jam',  'hint' => 'Kecepatan maksimum, contoh: 160'],
        ['keys' => ['akselerasi', 'acceleration'],              'unit' => 'detik',   'hint' => '0–100 km/jam, contoh: 7.9'],
        ['keys' => ['tenaga', 'power', 'daya motor'],           'unit' => 'kW',      'hint' => 'Tenaga motor listrik, contoh: 150'],
        ['keys' => ['torsi', 'torque'],                         'unit' => 'Nm',      'hint' => 'Torsi maksimum, contoh: 310'],
        ['keys' => ['penumpang', 'kursi', 'seat'],              'unit' => 'orang',   'hint' => 'Jumlah tempat duduk, contoh: 5'],
        ['keys' => ['bagasi', 'cargo'],                         'unit' => 'liter',   'hint' => 'Kapasitas bagasi, contoh: 400'],
        ['keys' => ['garansi', 'warranty'],                     'unit' => 'tahun',   'hint' => 'Masa garansi baterai, contoh: 8'],
        ['keys' => ['efisiensi', 'konsumsi'],                   'unit' => 'km/kWh',  'hint' => 'Contoh: 6.2'],
    ];

    $resolveUnit = function (string $name) use ($unitRules) {
        $lower = mb_strtolower($name);
        foreach ($unitRules as $rule) {
            foreach ($rule['keys'] as $key) {
                if (str_contains($lower, $key)) {
                    return $rule;
                }
            }
        }
        return ['unit' => null, 'hint' => 'Isi dengan angka (0 atau lebih)'];
    };

    $critMeta = [];
    foreach ($activeCriteria as $crit) {
        $critMeta[$crit->id] = $resolveUnit($crit->name);
    }

    $totalFields = $alternatives->count() * $activeCriteria->count();
@endphp

@push('styles')
<style>
    /* =========================================================
       TEMA (mengikuti beranda: navy & biru)
       ========================================================= */
    .val-page {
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
        --c-warn: #9a3412;
        --c-warn-bg: #fff7ed;
        --c-benefit: #15803d;
        --c-benefit-bg: #dcfce7;
        --c-cost: #b45309;
        --c-cost-bg: #fef3c7;
    }

    .val-page .btn-electric {
        background: linear-gradient(135deg, var(--c-blue-2) 0%, var(--c-blue) 100%);
        border-color: var(--c-blue);
        color: #ffffff;
        box-shadow: 0 8px 18px rgba(29, 78, 216, 0.22);
    }

    .val-page .btn-electric:hover {
        background: linear-gradient(135deg, var(--c-blue) 0%, var(--c-navy-2) 100%);
        transform: translateY(-1px);
    }

    /* =========================================================
       BANNER RINGKASAN
       ========================================================= */
    .val-banner {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 20px;
        align-items: center;
        padding: 22px 26px;
        border-radius: 20px;
        margin-bottom: 18px;
        color: #ffffff;
        background:
            radial-gradient(circle at 92% 0%, rgba(96, 165, 250, 0.3) 0%, transparent 45%),
            linear-gradient(135deg, var(--c-navy) 0%, var(--c-navy-2) 60%, var(--c-blue) 100%);
        box-shadow: 0 14px 30px rgba(11, 31, 68, 0.15);
    }

    .val-banner h3 {
        font-size: 17px;
        font-weight: 800;
        color: #ffffff;
        margin: 0 0 4px;
    }

    .val-banner p {
        font-size: 13px;
        color: #dbeafe;
        line-height: 1.6;
        margin: 0;
    }

    .val-stats {
        display: flex;
        gap: 10px;
    }

    .val-stat {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(191, 219, 254, 0.25);
        border-radius: 13px;
        padding: 10px 16px;
        text-align: center;
        min-width: 92px;
    }

    .val-stat strong {
        display: block;
        font-size: 20px;
        font-weight: 800;
        line-height: 1.2;
    }

    .val-stat span {
        font-size: 11.5px;
        color: #bfdbfe;
    }

    /* =========================================================
       PROGRES & NAVIGASI (lengket di atas)
       ========================================================= */
    .fill-bar {
        position: sticky;
        top: 0;
        z-index: 5;
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(6px);
        border: 1px solid var(--c-line);
        border-radius: 16px;
        padding: 14px 18px;
        margin-bottom: 18px;
        box-shadow: 0 6px 18px rgba(11, 31, 68, 0.06);
    }

    .fill-bar-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        font-weight: 700;
        color: var(--c-navy);
        margin-bottom: 9px;
    }

    #fill-percent {
        color: var(--c-blue);
        font-weight: 800;
    }

    .fill-track {
        height: 7px;
        background: #f1f5f9;
        border-radius: 999px;
        overflow: hidden;
    }

    .fill-track span {
        display: block;
        height: 100%;
        width: 0;
        background: linear-gradient(90deg, var(--c-blue-2) 0%, #60a5fa 100%);
        border-radius: 999px;
        transition: width 0.25s ease;
    }

    .fill-track.done span {
        background: linear-gradient(90deg, #16a34a 0%, #4ade80 100%);
    }

    .car-nav {
        display: flex;
        gap: 8px;
        margin-top: 12px;
        overflow-x: auto;
        padding-bottom: 2px;
        scrollbar-width: thin;
    }

    .car-chip {
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 12px;
        border-radius: 999px;
        border: 1px solid var(--c-line);
        background: #ffffff;
        font-size: 12.5px;
        font-weight: 700;
        color: var(--c-text);
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .car-chip:hover {
        border-color: var(--c-blue-border);
        background: var(--c-blue-soft);
        color: var(--c-blue);
    }

    .car-chip .chip-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #cbd5e1;
    }

    .car-chip.complete {
        border-color: var(--c-ok-border);
        background: var(--c-ok-bg);
        color: var(--c-ok);
    }

    .car-chip.complete .chip-dot {
        background: #16a34a;
    }

    /* =========================================================
       KARTU PER MOBIL
       ========================================================= */
    .car-card {
        background: #ffffff;
        border: 1px solid var(--c-line);
        border-radius: 20px;
        margin-bottom: 16px;
        box-shadow: 0 4px 14px rgba(11, 31, 68, 0.05);
        overflow: hidden;
        scroll-margin-top: 140px;
        transition: border-color 0.2s ease;
    }

    .car-card.complete {
        border-color: var(--c-ok-border);
    }

    .car-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 16px 22px;
        background: #f8fafc;
        border-bottom: 1px solid var(--c-line);
    }

    .car-card.complete .car-head {
        background: linear-gradient(90deg, #f0fdf4 0%, #ffffff 100%);
    }

    .car-head-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .car-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: var(--c-navy);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .car-code {
        display: inline-block;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.5px;
        color: var(--c-blue);
        background: var(--c-blue-soft);
        border: 1px solid var(--c-blue-border);
        padding: 2px 8px;
        border-radius: 999px;
        margin-bottom: 3px;
    }

    .car-name {
        display: block;
        font-size: 16px;
        font-weight: 800;
        color: var(--c-navy);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .car-status {
        flex-shrink: 0;
        font-size: 12px;
        font-weight: 800;
        padding: 5px 11px;
        border-radius: 999px;
        background: var(--c-warn-bg);
        color: var(--c-warn);
        border: 1px solid #fed7aa;
    }

    .car-card.complete .car-status {
        background: var(--c-ok-bg);
        color: var(--c-ok);
        border-color: var(--c-ok-border);
    }

    .car-body {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 16px;
        padding: 20px 22px 22px;
    }

    /* =========================================================
       FIELD INPUT
       ========================================================= */
    .field-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-bottom: 7px;
    }

    .field-label {
        font-size: 13px;
        font-weight: 700;
        color: var(--c-navy);
        line-height: 1.35;
    }

    .type-chip {
        flex-shrink: 0;
        font-size: 10.5px;
        font-weight: 800;
        padding: 3px 8px;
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

    .input-group {
        display: flex;
        align-items: stretch;
        border: 2px solid #cbd5e1;
        border-radius: 12px;
        background: #ffffff;
        overflow: hidden;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .input-group:hover {
        border-color: #93c5fd;
    }

    .input-group:focus-within {
        border-color: var(--c-blue-2);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.13);
    }

    .input-group.filled {
        border-color: var(--c-blue-border);
    }

    .input-group .prefix,
    .input-group .suffix {
        display: inline-flex;
        align-items: center;
        padding: 0 12px;
        font-size: 12.5px;
        font-weight: 700;
        color: var(--c-muted);
        background: #f8fafc;
        white-space: nowrap;
    }

    .input-group .prefix {
        border-right: 1px solid var(--c-line);
    }

    .input-group .suffix {
        border-left: 1px solid var(--c-line);
    }

    .val-page .matrix-input {
        flex: 1;
        min-width: 0;
        border: none !important;
        box-shadow: none !important;
        outline: none;
        padding: 12px 14px;
        font-size: 15px;
        font-weight: 700;
        color: var(--c-navy);
        text-align: right;
        background: transparent;
        width: 100%;
    }

    .val-page .matrix-input::placeholder {
        color: #cbd5e1;
        font-weight: 600;
    }

    .field-hint {
        display: block;
        margin-top: 6px;
        font-size: 11.5px;
        color: var(--c-muted);
        line-height: 1.45;
    }

    /* =========================================================
       KETERANGAN & AKSI
       ========================================================= */
    .legend {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 20px;
        padding: 12px 16px;
        border-radius: 13px;
        background: var(--c-blue-soft);
        border: 1px solid var(--c-blue-border);
        font-size: 12.5px;
        color: #1e40af;
        margin-bottom: 18px;
        line-height: 1.5;
    }

    .legend span {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .submit-panel {
        background: #ffffff;
        border: 1px solid var(--c-line);
        border-radius: 20px;
        padding: 18px 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        box-shadow: 0 4px 14px rgba(11, 31, 68, 0.05);
    }

    .submit-panel .submit-note {
        font-size: 12.5px;
        color: var(--c-muted);
    }

    .submit-panel .btn-electric {
        padding: 13px 26px;
    }

    @media (max-width: 720px) {
        .val-banner {
            grid-template-columns: 1fr;
            padding: 20px;
        }
        .val-stats {
            width: 100%;
        }
        .val-stat {
            flex: 1;
        }
        .car-head {
            padding: 14px 16px;
        }
        .car-body {
            grid-template-columns: 1fr;
            padding: 16px;
        }
        .submit-panel {
            flex-direction: column-reverse;
            align-items: stretch;
        }
        .submit-panel .btn {
            justify-content: center;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')
<div class="val-page">

    {{-- ======================= BANNER ======================= --}}
    <div class="val-banner">
        <div>
            <h3>Isi Data Setiap Mobil Listrik</h3>
            <p>
                Masukkan angka spesifikasi setiap mobil sesuai satuan yang tertera di setiap kolom.
                Untuk angka desimal gunakan titik, misalnya 6.5.
            </p>
        </div>
        <div class="val-stats">
            <div class="val-stat">
                <strong>{{ $alternatives->count() }}</strong>
                <span>Mobil</span>
            </div>
            <div class="val-stat">
                <strong>{{ $activeCriteria->count() }}</strong>
                <span>Kriteria</span>
            </div>
            <div class="val-stat">
                <strong>{{ $totalFields }}</strong>
                <span>Kolom isian</span>
            </div>
        </div>
    </div>

    {{-- ======================= KETERANGAN ======================= --}}
    <div class="legend">
        <span><span class="type-chip benefit">Benefit</span> semakin besar angkanya semakin baik</span>
        <span><span class="type-chip cost">Cost</span> semakin kecil angkanya semakin baik</span>
        <span>Harga diisi dalam <strong>juta rupiah</strong> (contoh: 450 = Rp450 juta)</span>
    </div>

    <form id="matrix-form" action="{{ route('alternatives.values.store') }}" method="POST">
        @csrf

        {{-- ============ PROGRES PENGISIAN + NAVIGASI MOBIL ============ --}}
        <div class="fill-bar">
            <div class="fill-bar-top">
                <span id="fill-label">0 dari {{ $totalFields }} kolom terisi</span>
                <span id="fill-percent">0%</span>
            </div>
            <div class="fill-track" id="fill-track"><span id="fill-progress"></span></div>

            @if($alternatives->count() > 1)
                <nav class="car-nav" aria-label="Lompat ke mobil">
                    @foreach($alternatives as $idx => $alt)
                        <a href="#car-{{ $alt->id }}" class="car-chip" data-chip-for="{{ $alt->id }}">
                            <span class="chip-dot"></span>
                            {{ $alt->code ?? ('A' . ($idx + 1)) }}
                        </a>
                    @endforeach
                </nav>
            @endif
        </div>

        {{-- ======================= KARTU PER MOBIL ======================= --}}
        @foreach($alternatives as $idx => $alt)
            <section class="car-card" id="car-{{ $alt->id }}" data-car="{{ $alt->id }}">
                <div class="car-head">
                    <div class="car-head-left">
                        <div class="car-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 17h14"></path>
                                <path d="M3 13l2-6a2 2 0 0 1 1.9-1.4h10.2A2 2 0 0 1 19 7l2 6v4a1 1 0 0 1-1 1h-1"></path>
                                <path d="M4 18H3v-5h18"></path>
                                <circle cx="7.5" cy="17.5" r="1.5"></circle>
                                <circle cx="16.5" cy="17.5" r="1.5"></circle>
                                <path d="M12 8.5l-1.5 2.5h3L12 13.5"></path>
                            </svg>
                        </div>
                        <div style="min-width:0;">
                            <span class="car-code">{{ $alt->code ?? ('A' . ($idx + 1)) }}</span>
                            <span class="car-name">{{ $alt->vehicle_name }}</span>
                        </div>
                    </div>
                    <span class="car-status" data-status-for="{{ $alt->id }}">0/{{ $activeCriteria->count() }} terisi</span>
                </div>

                <div class="car-body">
                    @foreach($activeCriteria as $crit)
                        @php
                            $storedVal = $matrixValues[$alt->id][$crit->id] ?? null;
                            $displayVal = old("values.{$alt->id}.{$crit->id}", $storedVal !== null ? (string) +$storedVal : '');
                            $meta = $critMeta[$crit->id];
                            $isPrice = $meta['unit'] === 'juta Rp';
                            $inputId = "val-{$alt->id}-{$crit->id}";
                        @endphp

                        <div class="field">
                            <div class="field-top">
                                <label class="field-label" for="{{ $inputId }}">{{ $crit->name }}</label>
                                <span class="type-chip {{ $crit->type }}">{{ ucfirst($crit->type) }}</span>
                            </div>

                            <div class="input-group">
                                @if($isPrice)
                                    <span class="prefix">Rp</span>
                                @endif

                                <input
                                    id="{{ $inputId }}"
                                    type="number"
                                    step="any"
                                    min="0"
                                    name="values[{{ $alt->id }}][{{ $crit->id }}]"
                                    value="{{ $displayVal }}"
                                    class="matrix-input"
                                    placeholder="0"
                                    inputmode="decimal"
                                    data-car-input="{{ $alt->id }}"
                                    required
                                >

                                @if($meta['unit'])
                                    <span class="suffix">{{ $isPrice ? 'juta' : $meta['unit'] }}</span>
                                @endif
                            </div>

                            <small class="field-hint">{{ $meta['hint'] }}</small>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach

        {{-- ======================= AKSI ======================= --}}
        <div class="submit-panel">
            <a href="{{ route('alternatives.index') }}" class="btn btn-secondary; align-items-center" style="gap:6px;">
                ← Kembali ke Daftar Mobil
            </a>

            <div style="display:flex; align-items:center; justify-content:center; gap:14px; flex-wrap:wrap;">
                <span class="submit-note">Pastikan semua kolom sudah terisi.</span>
                <button type="submit" class="btn btn-electric align-items-center" style="gap:6px;">
                    Lihat Rekomendasi Mobil →
                </button>
            </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const inputs = Array.from(document.querySelectorAll('.matrix-input'));
        const total = inputs.length;
        const label = document.getElementById('fill-label');
        const percent = document.getElementById('fill-percent');
        const progress = document.getElementById('fill-progress');
        const track = document.getElementById('fill-track');

        // Hanya untuk tampilan: menghitung kolom terisi & menandai mobil yang sudah lengkap.
        function refresh() {
            let filled = 0;
            const perCar = {};

            inputs.forEach((input) => {
                const carId = input.dataset.carInput;
                const isFilled = input.value.trim() !== '';
                perCar[carId] = perCar[carId] || { filled: 0, total: 0 };
                perCar[carId].total++;

                if (isFilled) {
                    filled++;
                    perCar[carId].filled++;
                }

                input.closest('.input-group')?.classList.toggle('filled', isFilled);
            });

            const pct = total ? Math.round((filled / total) * 100) : 0;
            label.textContent = filled + ' dari ' + total + ' kolom terisi';
            percent.textContent = pct + '%';
            progress.style.width = pct + '%';
            track.classList.toggle('done', filled === total && total > 0);

            Object.entries(perCar).forEach(([carId, data]) => {
                const done = data.filled === data.total;
                document.querySelector('[data-car="' + carId + '"]')?.classList.toggle('complete', done);
                document.querySelector('[data-chip-for="' + carId + '"]')?.classList.toggle('complete', done);

                const status = document.querySelector('[data-status-for="' + carId + '"]');
                if (status) {
                    status.textContent = done ? '✓ Lengkap' : data.filled + '/' + data.total + ' terisi';
                }
            });
        }

        inputs.forEach((input) => input.addEventListener('input', refresh));
        refresh();
    })();

    document.getElementById('matrix-form')?.addEventListener('submit', () => {
        showLoading(
            'Sistem sedang menghitung peringkat mobil listrik menggunakan metode AHP-TOPSIS...',
            'Menghitung Rekomendasi'
        );
    });
</script>
@endpush