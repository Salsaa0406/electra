@extends('layouts.app')

@section('title', 'Tambah Mobil Listrik - SPK Mobil Listrik')
@section('wizard-step', 3)
@section('page-title', 'Tambah Mobil Listrik Lengkap')
@section('page-subtitle', 'Masukkan nama dan spesifikasi kendaraan listrik untuk proses penilaian.')

@push('styles')
<style>
    /* Penyesuaian khusus layar HP; tampilan desktop tetap mengikuti style bawaan. */
    @media (max-width: 720px) {
        .alternative-form-page {
            width: 100%;
            min-width: 0;
        }

        .alternative-form-page > .card {
            width: 100%;
            max-width: 100% !important;
            box-sizing: border-box;
            padding: 17px 14px;
            border-radius: 15px;
        }

        .alternative-form-page .vehicle-fields {
            grid-template-columns: minmax(0, 1fr) !important;
            gap: 13px !important;
        }

        .alternative-form-page label {
            font-size: 12px !important;
            line-height: 1.45;
        }

        .alternative-form-page input {
            width: 100%;
            max-width: 100%;
            min-width: 0;
            box-sizing: border-box;
            font-size: 14px;
        }

        .alternative-form-page small {
            font-size: 10.5px !important;
            line-height: 1.5;
        }

        .alternative-form-page .form-section-heading {
            margin-top: 4px;
            margin-bottom: 14px !important;
        }

        .alternative-form-page .form-section-heading h3 {
            font-size: 14px !important;
        }

        .alternative-form-page .form-section-heading p {
            font-size: 11.5px !important;
            line-height: 1.55;
        }

        .alternative-form-page .form-note {
            margin-top: 15px !important;
            padding: 11px 12px !important;
        }

        .alternative-form-page .form-note p {
            font-size: 11px !important;
            line-height: 1.6 !important;
        }

        .alternative-form-page .action-row {
            display: flex;
            flex-direction: column-reverse;
            align-items: stretch;
            gap: 9px;
            margin-top: 17px;
        }

        .alternative-form-page .action-row .btn {
            width: 100%;
            min-height: 42px;
            box-sizing: border-box;
            justify-content: center;
            text-align: center;
            font-size: 12px;
            padding: 11px 14px;
        }
    }

    @media (max-width: 380px) {
        .alternative-form-page > .card {
            padding: 15px 11px;
        }

        .alternative-form-page .vehicle-fields {
            gap: 11px !important;
        }
    }
</style>
@endpush

@section('content')
    <div class="alternative-form-page">
        <section class="card" style="max-width: 780px;">
            <form action="{{ route('alternatives.store') }}" method="POST">
                @csrf

                <div style="margin-bottom: 20px;">
                    <label style="display:block; font-size:13px; font-weight:700; margin-bottom:6px;">
                        Nama Mobil Listrik <span style="color:#dc2626;">*</span>
                    </label>
                    <input
                        type="text"
                        name="vehicle_name"
                        value="{{ old('vehicle_name') }}"
                        placeholder="Contoh: VinFast VF 5"
                        required
                    >
                    <small style="display:block; margin-top:5px; color:#64748b; font-size:11px;">
                        Masukkan nama atau merek kendaraan listrik yang ingin dinilai.
                    </small>
                </div>

                <div class="form-section-heading" style="margin-bottom:16px;">
                    <h3 style="font-size:15px; font-weight:700; margin-bottom:5px;">
                        Spesifikasi Kendaraan
                    </h3>
                    <p style="font-size:12px; color:#64748b; margin:0;">
                        Isi nilai sesuai spesifikasi kendaraan. Perhatikan satuan dan contoh pada setiap kolom.
                        Data spesifikasi dapat dikosongkan jika belum tersedia.
                    </p>
                </div>

                <div class="vehicle-fields" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:16px;">

                    <div>
                        <label style="display:block; font-size:12px; font-weight:700; margin-bottom:6px;">
                            1. Harga Kendaraan (Juta Rupiah)
                        </label>
                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            name="vehicle_price"
                            value="{{ old('vehicle_price') }}"
                            placeholder="Contoh: 389"
                        >
                        <small style="display:block; margin-top:5px; color:#64748b; font-size:11px;">
                            Harga jual kendaraan dalam juta rupiah. Contoh: 389 berarti Rp389.000.000.
                        </small>
                    </div>

                    <div>
                        <label style="display:block; font-size:12px; font-weight:700; margin-bottom:6px;">
                            2. Kapasitas Baterai (kWh)
                        </label>
                        <input
                            type="number"
                            step="0.01"
                            min="0"
                            name="battery_capacity"
                            value="{{ old('battery_capacity') }}"
                            placeholder="Contoh: 60.13"
                        >
                        <small style="display:block; margin-top:5px; color:#64748b; font-size:11px;">
                            Jumlah energi yang dapat disimpan baterai kendaraan. Contoh: 60,13 kWh.
                        </small>
                    </div>

                    <div>
                        <label style="display:block; font-size:12px; font-weight:700; margin-bottom:6px;">
                            3. Jarak Tempuh (km)
                        </label>
                        <input
                            type="number"
                            step="1"
                            min="0"
                            name="range_km"
                            value="{{ old('range_km') }}"
                            placeholder="Contoh: 400"
                        >
                        <small style="display:block; margin-top:5px; color:#64748b; font-size:11px;">
                            Jarak maksimal yang dapat ditempuh dalam satu kali pengisian baterai.
                        </small>
                    </div>

                    <div>
                        <label style="display:block; font-size:12px; font-weight:700; margin-bottom:6px;">
                            4. Tenaga Kendaraan (HP)
                        </label>
                        <input
                            type="number"
                            step="1"
                            min="0"
                            name="horsepower"
                            value="{{ old('horsepower') }}"
                            placeholder="Contoh: 201"
                        >
                        <small style="display:block; margin-top:5px; color:#64748b; font-size:11px;">
                            Besarnya tenaga atau daya yang dihasilkan motor listrik kendaraan.
                        </small>
                    </div>

                    <div>
                        <label style="display:block; font-size:12px; font-weight:700; margin-bottom:6px;">
                            5. Kapasitas Kursi (orang)
                        </label>
                        <input
                            type="number"
                            step="1"
                            min="0"
                            name="seating_capacity"
                            value="{{ old('seating_capacity') }}"
                            placeholder="Contoh: 7"
                        >
                        <small style="display:block; margin-top:5px; color:#64748b; font-size:11px;">
                            Jumlah orang yang dapat ditampung, termasuk pengemudi.
                        </small>
                    </div>

                    <div>
                        <label style="display:block; font-size:12px; font-weight:700; margin-bottom:6px;">
                            6. Waktu Pengisian Baterai (menit)
                        </label>
                        <input
                            type="number"
                            step="1"
                            min="0"
                            name="charging_time"
                            value="{{ old('charging_time') }}"
                            placeholder="Contoh: 30"
                        >
                        <small style="display:block; margin-top:5px; color:#64748b; font-size:11px;">
                            Perkiraan waktu yang dibutuhkan untuk mengisi baterai sesuai spesifikasi pengisian yang digunakan.
                        </small>
                    </div>

                </div>

                <div class="form-note" style="margin-top:18px; padding:12px 14px; background:#eff6ff; border:1px solid #bfdbfe; border-radius:8px;">
                    <p style="font-size:12px; color:#1e40af; margin:0; line-height:1.6;">
                        <strong>Catatan:</strong> Gunakan data spesifikasi yang sesuai dengan sumber resmi atau informasi produsen kendaraan.
                        Harga dan waktu pengisian yang lebih kecil serta kapasitas baterai, jarak tempuh, tenaga, dan kapasitas kursi yang lebih besar akan dipertimbangkan sesuai jenis kriterianya dalam perhitungan SPK.
                    </p>
                </div>

                <div class="action-row">
                    <a href="{{ route('alternatives.index') }}" class="btn btn-secondary">
                        ← Kembali
                    </a>
                    <button type="submit" class="btn btn-electric">
                        Simpan Alternatif
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
