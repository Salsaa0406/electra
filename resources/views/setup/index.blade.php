@extends('layouts.app')

@section('title', 'Pilih Jenis Perhitungan - SPK AHP TOPSIS')
@section('page-title', 'Pilih Jenis Perhitungan')
@section('page-subtitle', 'Pilih jalur pengaturan kriteria sebelum menentukan bobot AHP.')

@push('styles')
<style>
    .choice-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .choice-card {
        background: white;
        border-radius: 18px;
        padding: 28px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 20px;
        box-shadow: var(--shadow-sm);
    }

    .choice-card.default-card {
        border: 2px solid #bfdbfe;
        background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
    }

    .choice-card.custom-card {
        border: 2px solid #cbd5e1;
    }

    .choice-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 14px;
    }

    @media (max-width: 760px) {
        .choice-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
    <div class="choice-grid">
        <div class="choice-card default-card">
            <div>
                <div class="choice-icon" style="background:#dbeafe; color:#1d4ed8;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                        <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                        <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                        <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                    </svg>
                </div>
                <h3 style="font-size:19px;">Gunakan Data Default</h3>
                <p class="description" style="margin-bottom:0;">
                    Gunakan kriteria yang telah disediakan oleh sistem dan tentukan tingkat kepentingannya sendiri.
                </p>
            </div>

            <form action="{{ route('setup.default') }}" method="POST" onsubmit="showLoading('Menyiapkan kriteria bawaan sistem...')">
                @csrf
                <button type="submit" class="btn btn-primary" style="width:100%; padding:13px;">
                    Pilih Data Default →
                </button>
            </form>
        </div>

        <div class="choice-card custom-card">
            <div>
                <div class="choice-icon" style="background:#0b1f44; color:#ffffff;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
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
                </div>
                <h3 style="font-size:19px;">Atur Sendiri</h3>
                <p class="description" style="margin-bottom:0;">
                    Atur kriteria sesuai kebutuhan dan tentukan tingkat kepentingannya melalui penilaian AHP.
                </p>
            </div>

            <form action="{{ route('setup.custom') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-navy" style="width:100%; padding:13px;">
                    Pilih Atur Sendiri →
                </button>
            </form>
        </div>
    </div>

    <div class="action-row">
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">← Kembali</a>
    </div>
@endsection
