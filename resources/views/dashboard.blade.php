@extends('layouts.app')

@section('title', 'Sistem Pendukung Keputusan Pemilihan Mobil Listrik')

@push('styles')
<style>
    /* =========================================================
       TEMA BIRU (hanya berlaku di halaman ini)
       ========================================================= */
    .home-page {
        --h-ink: #061633;
        --h-navy: #0b1f44;
        --h-navy-2: #123266;
        --h-blue: #1d4ed8;
        --h-blue-2: #2563eb;
        --h-sky: #60a5fa;
        --h-sky-2: #93c5fd;
        --h-ice: #dbeafe;
        --h-ice-2: #eff6ff;

        position: relative;
        padding: clamp(12px, 2.6vw, 26px);
        border-radius: clamp(18px, 3vw, 30px);
        background:
            radial-gradient(circle at 100% 0%, rgba(96, 165, 250, 0.35) 0%, transparent 40%),
            radial-gradient(circle at 0% 100%, rgba(37, 99, 235, 0.22) 0%, transparent 45%),
            linear-gradient(180deg, #dbeafe 0%, #bfdbfe 100%);
    }

    .home-page *,
    .home-page *::before,
    .home-page *::after {
        box-sizing: border-box;
    }

    .home-page svg {
        max-width: 100%;
    }

    /* =========================================================
       HERO
       ========================================================= */
    .hero-card {
        background:
            radial-gradient(circle at 85% 10%, rgba(96, 165, 250, 0.45) 0%, transparent 42%),
            radial-gradient(circle at 8% 115%, rgba(59, 130, 246, 0.35) 0%, transparent 48%),
            linear-gradient(135deg, #061633 0%, #0f2a5c 45%, #1d4ed8 100%);
        border-radius: clamp(18px, 3vw, 28px);
        padding: clamp(24px, 5vw, 56px);
        color: #ffffff;
        display: grid;
        grid-template-columns: 1.1fr 0.9fr;
        gap: clamp(20px, 4vw, 40px);
        align-items: center;
        box-shadow: 0 26px 56px rgba(6, 22, 51, 0.32);
        margin-bottom: clamp(18px, 3vw, 28px);
        position: relative;
        overflow: hidden;
    }

    .hero-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.1) 1px, transparent 1px);
        background-size: 22px 22px;
        mask-image: linear-gradient(90deg, transparent 0%, #000 65%);
        -webkit-mask-image: linear-gradient(90deg, transparent 0%, #000 65%);
        pointer-events: none;
    }

    .hero-content {
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.12);
        border: 1px solid rgba(191, 219, 254, 0.35);
        color: #dbeafe;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: clamp(10.5px, 2.8vw, 11.5px);
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 18px;
        backdrop-filter: blur(6px);
    }

    .hero-eyebrow .dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #4ade80;
        box-shadow: 0 0 0 4px rgba(74, 222, 128, 0.22);
        flex-shrink: 0;
    }

    .hero-card h1 {
        font-size: clamp(26px, 5.4vw, 42px);
        line-height: 1.16;
        font-weight: 800;
        letter-spacing: -0.8px;
        color: #ffffff;
        margin: 0 0 16px;
    }

    .hero-card h1 .highlight {
        background: linear-gradient(90deg, #7dd3fc 0%, #bfdbfe 100%);
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .hero-desc {
        font-size: clamp(14px, 2.4vw, 16px);
        line-height: 1.75;
        color: #dbeafe;
        margin: 0 0 24px;
        max-width: 560px;
    }

    .hero-desc strong {
        color: #ffffff;
        font-weight: 700;
    }

    .hero-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px 20px;
    }

    .hero-cta {
        background: linear-gradient(135deg, #ffffff 0%, #dbeafe 100%);
        color: #0b1f44;
        border: none;
        min-height: 52px;
        padding: 14px 28px;
        border-radius: 14px;
        font-family: inherit;
        font-size: clamp(13.5px, 3.6vw, 15px);
        font-weight: 800;
        letter-spacing: 0.4px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 14px 30px rgba(2, 8, 23, 0.35);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        -webkit-tap-highlight-color: transparent;
    }

    .hero-cta svg {
        transition: transform 0.2s ease;
    }

    .hero-cta:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 38px rgba(2, 8, 23, 0.42);
    }

    .hero-cta:hover svg {
        transform: translateX(3px);
    }

    .hero-cta:active {
        transform: scale(0.98);
    }

    .hero-cta:focus-visible {
        outline: 3px solid #93c5fd;
        outline-offset: 3px;
    }

    .hero-note {
        font-size: 12.5px;
        color: #bfdbfe;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .hero-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin-top: 28px;
        padding-top: 22px;
        border-top: 1px solid rgba(191, 219, 254, 0.22);
    }

    .hero-stat {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(191, 219, 254, 0.22);
        border-radius: 14px;
        padding: 11px 14px;
        min-width: 0;
    }

    .hero-stat strong {
        display: block;
        font-size: clamp(14px, 3.4vw, 18px);
        font-weight: 800;
        color: #ffffff;
        line-height: 1.2;
    }

    .hero-stat span {
        font-size: 12px;
        color: #bfdbfe;
    }

    .hero-visual {
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        z-index: 1;
        min-width: 0;
    }

    .hero-visual svg {
        width: 100%;
        max-width: 360px;
        height: auto;
        filter: drop-shadow(0 18px 30px rgba(2, 8, 23, 0.4));
        animation: floaty 6s ease-in-out infinite;
    }

    @keyframes floaty {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-8px); }
    }

    /* =========================================================
       PILIHAN JENIS PERHITUNGAN
       ========================================================= */
    .choices-section {
        display: none;
        margin-bottom: clamp(18px, 3vw, 28px);
        padding: clamp(18px, 3.4vw, 32px);
        border-radius: clamp(18px, 3vw, 26px);
        background:
            radial-gradient(circle at 95% 0%, rgba(96, 165, 250, 0.35) 0%, transparent 45%),
            linear-gradient(135deg, #0b1f44 0%, #1e3a8a 100%);
        box-shadow: 0 22px 46px rgba(6, 22, 51, 0.28);
        animation: slideDown 0.3s ease;
    }

    .choices-section.open {
        display: block;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .block-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .block-head h2 {
        font-size: clamp(18px, 3.6vw, 22px);
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.3px;
        margin: 0;
    }

    .block-head p {
        font-size: clamp(12.5px, 2.4vw, 14px);
        color: #bfdbfe;
        margin: 4px 0 0;
        line-height: 1.6;
    }

    .step-pill {
        flex-shrink: 0;
        font-size: 12px;
        font-weight: 700;
        color: #ffffff;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(191, 219, 254, 0.4);
        padding: 7px 13px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .choice-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: clamp(14px, 2.4vw, 22px);
    }

    .choice-card {
        position: relative;
        border-radius: 22px;
        padding: clamp(20px, 3.4vw, 30px);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 22px;
        color: #ffffff;
        transition: transform 0.22s ease, box-shadow 0.22s ease;
        box-shadow: 0 14px 32px rgba(2, 8, 23, 0.25);
        min-width: 0;
    }

    .choice-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 22px 44px rgba(2, 8, 23, 0.34);
    }

    .choice-card.default-card {
        background:
            radial-gradient(circle at 100% 0%, rgba(255, 255, 255, 0.22) 0%, transparent 45%),
            linear-gradient(145deg, #3b82f6 0%, #1d4ed8 100%);
        border: 2px solid rgba(191, 219, 254, 0.7);
    }

    .choice-card.custom-card {
        background:
            radial-gradient(circle at 100% 0%, rgba(96, 165, 250, 0.25) 0%, transparent 45%),
            linear-gradient(145deg, #12306b 0%, #061633 100%);
        border: 2px solid rgba(147, 197, 253, 0.35);
    }

    .choice-badge {
        position: absolute;
        top: 18px;
        right: 18px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        padding: 5px 10px;
        border-radius: 999px;
    }

    .default-card .choice-badge {
        background: #ffffff;
        color: #1d4ed8;
    }

    .custom-card .choice-badge {
        background: rgba(147, 197, 253, 0.2);
        color: #bfdbfe;
        border: 1px solid rgba(147, 197, 253, 0.4);
    }

    .choice-icon {
        width: 54px;
        height: 54px;
        border-radius: 15px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 18px;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
    }

    .choice-card h3 {
        font-size: clamp(17px, 3.4vw, 20px);
        font-weight: 800;
        color: #ffffff;
        margin: 0 0 8px;
        padding-right: 80px;
    }

    .choice-card > div > p {
        font-size: clamp(13px, 2.4vw, 14px);
        color: #dbeafe;
        line-height: 1.7;
        margin: 0 0 16px;
    }

    .choice-points {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 10px;
    }

    .choice-points li {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        font-size: 13px;
        color: #eff6ff;
        line-height: 1.5;
    }

    .choice-points svg {
        flex-shrink: 0;
        margin-top: 1px;
        color: #86efac;
    }

    .choice-card .btn {
        width: 100%;
        min-height: 50px;
        padding: 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-weight: 800;
        border-radius: 13px;
        border: 0;
        cursor: pointer;
        -webkit-tap-highlight-color: transparent;
    }

    .default-card .btn {
        background: #ffffff;
        color: #0b1f44;
        box-shadow: 0 10px 22px rgba(2, 8, 23, 0.28);
    }

    .default-card .btn:hover {
        background: #eff6ff;
    }

    .custom-card .btn {
        background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
        color: #06183a;
        box-shadow: 0 10px 22px rgba(2, 8, 23, 0.3);
    }

    .custom-card .btn:hover {
        background: linear-gradient(135deg, #93c5fd 0%, #60a5fa 100%);
    }

    /* =========================================================
       KARTU METODE
       ========================================================= */
    .section-head {
        margin: clamp(6px, 1.4vw, 12px) 4px 14px;
    }

    .section-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #1d4ed8;
        margin-bottom: 6px;
    }

    .section-label::before {
        content: '';
        width: 18px;
        height: 3px;
        border-radius: 3px;
        background: #1d4ed8;
    }

    .section-title {
        font-size: clamp(18px, 3.8vw, 24px);
        font-weight: 800;
        color: #0b1f44;
        letter-spacing: -0.3px;
        margin: 0;
    }

    .methods-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: clamp(14px, 2.4vw, 22px);
        margin-bottom: clamp(18px, 3vw, 28px);
    }

    .method-card {
        background: linear-gradient(160deg, #2563eb 0%, #1e40af 100%);
        border: 1px solid rgba(191, 219, 254, 0.45);
        border-radius: 20px;
        padding: clamp(20px, 3.2vw, 28px);
        box-shadow: 0 16px 34px rgba(29, 78, 216, 0.3);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        flex-direction: column;
        color: #ffffff;
        min-width: 0;
    }

    .method-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 22px 42px rgba(29, 78, 216, 0.4);
    }

    .method-top {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 14px;
    }

    .method-icon {
        width: 48px;
        height: 48px;
        border-radius: 13px;
        background: rgba(255, 255, 255, 0.18);
        border: 1px solid rgba(255, 255, 255, 0.32);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .method-tag {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        color: #bfdbfe;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 2px;
    }

    .method-card h3 {
        font-size: clamp(15px, 3.2vw, 17px);
        font-weight: 800;
        color: #ffffff;
        margin: 0;
        line-height: 1.35;
    }

    .method-card p {
        font-size: clamp(13px, 2.4vw, 14px);
        color: #dbeafe;
        line-height: 1.75;
        margin: 0 0 16px;
    }

    .method-output {
        margin-top: auto;
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(6, 22, 51, 0.35);
        border: 1px dashed rgba(191, 219, 254, 0.5);
        border-radius: 13px;
        padding: 11px 14px;
        font-size: 13px;
        color: #dbeafe;
    }

    .method-output svg {
        flex-shrink: 0;
        color: #86efac;
    }

    .method-output strong {
        color: #ffffff;
    }

    /* =========================================================
       ALUR 5 TAHAP
       ========================================================= */
    .flow-card {
        background:
            radial-gradient(circle at 0% 0%, rgba(96, 165, 250, 0.3) 0%, transparent 45%),
            linear-gradient(135deg, #0b1f44 0%, #1d4ed8 100%);
        border-radius: clamp(18px, 3vw, 26px);
        padding: clamp(20px, 3.6vw, 34px);
        box-shadow: 0 22px 46px rgba(6, 22, 51, 0.28);
    }

    .flow-card .block-head {
        margin-bottom: 24px;
    }

    .flow-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
        position: relative;
    }

    .flow-grid::before {
        content: '';
        position: absolute;
        top: 35px;
        left: 10%;
        right: 10%;
        height: 2px;
        background: repeating-linear-gradient(90deg, rgba(191, 219, 254, 0.65) 0 8px, transparent 8px 14px);
        z-index: 0;
    }

    .flow-step {
        position: relative;
        z-index: 1;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(191, 219, 254, 0.3);
        border-radius: 16px;
        padding: 18px 14px;
        text-align: center;
        backdrop-filter: blur(4px);
        transition: background 0.2s ease, border-color 0.2s ease, transform 0.2s ease;
        min-width: 0;
    }

    .flow-step:hover {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.6);
        transform: translateY(-3px);
    }

    .flow-num {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #ffffff;
        color: #1d4ed8;
        font-size: 14px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 12px;
        box-shadow: 0 0 0 5px #123a8f, 0 0 0 6px rgba(191, 219, 254, 0.7);
    }

    .flow-step.is-result .flow-num {
        background: #22c55e;
        color: #ffffff;
        box-shadow: 0 0 0 5px #123a8f, 0 0 0 6px #86efac;
    }

    .flow-step h4 {
        font-size: 13.5px;
        font-weight: 800;
        color: #ffffff;
        line-height: 1.4;
        margin: 0 0 6px;
    }

    .flow-step p {
        font-size: 12.5px;
        color: #cfe0ff;
        line-height: 1.55;
        margin: 0;
    }

    /* =========================================================
       RESPONSIF (tablet & HP)
       ========================================================= */
    @media (max-width: 980px) {
        .hero-card {
            grid-template-columns: 1fr;
        }
        .hero-visual {
            order: -1;
        }
        .hero-visual svg {
            max-width: 280px;
        }
        .flow-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .flow-grid::before {
            display: none;
        }
    }

    @media (max-width: 720px) {
        .hero-cta {
            width: 100%;
        }
        .hero-visual svg {
            max-width: 220px;
        }
        .choice-grid,
        .methods-grid {
            grid-template-columns: 1fr;
        }
        .block-head {
            flex-direction: column;
            align-items: flex-start;
        }
        .flow-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }
        .flow-step {
            text-align: left;
            display: grid;
            grid-template-columns: auto 1fr;
            column-gap: 14px;
            align-items: center;
            padding: 14px;
        }
        .flow-num {
            grid-row: span 2;
            margin-bottom: 0;
        }
        .choice-card h3 {
            padding-right: 0;
            margin-top: 6px;
        }
        .choice-badge {
            top: 14px;
            right: 14px;
        }
    }

    @media (max-width: 480px) {
        .hero-stats {
            grid-template-columns: 1fr 1fr;
        }
        .hero-stat:last-child {
            grid-column: span 2;
        }
        .hero-note {
            width: 100%;
            justify-content: center;
        }
    }

    @media (hover: none) {
        .choice-card:hover,
        .method-card:hover,
        .flow-step:hover,
        .hero-cta:hover {
            transform: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .hero-visual svg,
        .choices-section {
            animation: none;
        }
    }

/* =========================================================
   OPTIMASI TAMPILAN HERO DI HP
   ========================================================= */
@media (max-width: 720px) {
    .home-page {
        padding: 10px;
        border-radius: 16px;
    }

    .hero-card {
        padding: 20px 17px;
        gap: 12px;
        border-radius: 18px;
        margin-bottom: 16px;
    }

    .hero-content {
        text-align: center;
    }

    .hero-eyebrow {
        font-size: 10px;
        padding: 6px 11px;
        margin-bottom: 13px;
        gap: 7px;
    }

    .hero-eyebrow .dot {
        width: 6px;
        height: 6px;
    }

    .hero-card h1 {
        font-size: clamp(22px, 6vw, 27px);
        line-height: 1.25;
        letter-spacing: -0.5px;
        margin-bottom: 12px;
    }

    .hero-desc {
        font-size: 12.5px;
        line-height: 1.65;
        margin-bottom: 18px;
    }

    .hero-actions {
        gap: 10px;
    }

    .hero-cta {
        min-height: 44px;
        padding: 11px 16px;
        font-size: 13px;
        border-radius: 11px;
    }

    .hero-note {
        font-size: 11px;
        justify-content: center;
    }

    .hero-stats {
        margin-top: 19px;
        padding-top: 15px;
        gap: 7px;
    }

    .hero-stat {
        padding: 9px 7px;
        border-radius: 10px;
    }

    .hero-stat strong {
        font-size: 14px;
    }

    .hero-stat span {
        font-size: 10px;
    }

    .hero-visual {
        order: -1;
    }

    .hero-visual svg {
        max-width: 175px;
    }
}

/* HP dengan layar kecil */
@media (max-width: 380px) {
    .hero-card {
        padding: 17px 13px;
    }

    .hero-card h1 {
        font-size: 22px;
    }

    .hero-desc {
        font-size: 12px;
    }

    .hero-visual svg {
        max-width: 145px;
    }

    .hero-stat strong {
        font-size: 12px;
    }

    .hero-stat span {
        font-size: 9px;
    }
}

/* =========================================================
   OPTIMASI BAGAN 5 TAHAPAN DI HP
   ========================================================= */
@media (max-width: 720px) {
    .flow-card {
        padding: 17px 14px;
        border-radius: 17px;
    }

    .flow-card .block-head {
        margin-bottom: 15px;
    }

    .flow-card .block-head h2 {
        font-size: 17px;
        line-height: 1.35;
    }

    .flow-card .block-head p {
        font-size: 12px;
        line-height: 1.5;
        margin-top: 5px;
    }

    .flow-grid {
        grid-template-columns: 1fr;
        gap: 8px;
    }

    .flow-grid::before {
        display: none;
    }

    .flow-step {
        display: grid;
        grid-template-columns: 30px minmax(0, 1fr);
        grid-template-rows: auto auto;
        column-gap: 11px;
        align-items: center;
        text-align: left;
        padding: 10px 12px;
        border-radius: 11px;
        min-height: 0;
    }

    .flow-num {
        width: 27px;
        height: 27px;
        font-size: 11px;
        grid-column: 1;
        grid-row: 1 / 3;
        margin: 0;
        box-shadow: 0 0 0 3px #123a8f, 0 0 0 4px rgba(191, 219, 254, 0.7);
    }

    .flow-step.is-result .flow-num {
        box-shadow: 0 0 0 3px #123a8f, 0 0 0 4px #86efac;
    }

    .flow-step h4 {
        grid-column: 2;
        grid-row: 1;
        font-size: 12.5px;
        line-height: 1.35;
        margin: 0 0 2px;
    }

    .flow-step p {
        grid-column: 2;
        grid-row: 2;
        font-size: 11px;
        line-height: 1.4;
    }
}

@media (max-width: 380px) {
    .flow-card {
        padding: 15px 11px;
    }

    .flow-step {
        padding: 9px 10px;
        column-gap: 10px;
    }

    .flow-step h4 {
        font-size: 12px;
    }

    .flow-step p {
        font-size: 10.5px;
    }
}

</style>

@endpush

@section('content')
<div class="home-page">
    {{-- ======================= HERO ======================= --}}
    <section class="hero-card">
        <div class="hero-content">
            <span class="hero-eyebrow">
                <span class="dot"></span>
                Sistem Pendukung Keputusan
            </span>

            <h1>
                Temukan <span class="highlight">Mobil Listrik</span><br>
                yang Paling Sesuai untuk Anda
            </h1>

            <p class="hero-desc">
                ELECTRA (Electric Vehicle Ranking System) ini membantu Anda memilih mobil listrik secara objektif berdasarkan kriteria yang
                Anda anggap penting. Bobot kriteria dihitung dengan metode <strong>AHP</strong>, lalu setiap
                mobil diurutkan dengan metode <strong>TOPSIS</strong> sehingga Anda mendapatkan rekomendasi
                yang jelas dan terukur.
            </p>

            <div class="hero-actions">
                <button type="button" id="use-calculation-btn" class="hero-cta">
                    MULAI PERHITUNGAN
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                        <polyline points="12 5 19 12 12 19"></polyline>
                    </svg>
                </button>
                <span class="hero-note">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <path d="M12 6v6l4 2"></path>
                    </svg>
                    Hanya 5 langkah sederhana
                </span>
            </div>

            <div class="hero-stats">
                <div class="hero-stat">
                    <strong>2 Metode</strong>
                    <span>AHP &amp; TOPSIS</span>
                </div>
                <div class="hero-stat">
                    <strong>5 Tahap</strong>
                    <span>Proses terarah</span>
                </div>
                <div class="hero-stat">
                    <strong>Peringkat</strong>
                    <span>Hasil rekomendasi</span>
                </div>
            </div>
        </div>

        {{-- Ilustrasi: hierarki AHP + grafik peringkat TOPSIS --}}
        <div class="hero-visual" aria-hidden="true">
            <svg viewBox="0 0 320 260" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="10" y="10" width="300" height="240" rx="22" fill="rgba(255,255,255,0.08)" stroke="rgba(191,219,254,0.3)" stroke-width="1.5"/>

                {{-- Judul panel --}}
                <circle cx="34" cy="34" r="4" fill="#f87171"/>
                <circle cx="48" cy="34" r="4" fill="#fbbf24"/>
                <circle cx="62" cy="34" r="4" fill="#4ade80"/>

                {{-- Tujuan (AHP) --}}
                <rect x="115" y="52" width="90" height="30" rx="9" fill="#ffffff"/>
                <path d="M146 67h6m-3-4v8" stroke="#1d4ed8" stroke-width="2" stroke-linecap="round"/>
                <rect x="157" y="64" width="34" height="6" rx="3" fill="#1d4ed8"/>

                <path d="M160 82 V96 M160 96 H70 V108 M160 96 V108 M160 96 H250 V108" stroke="#93c5fd" stroke-width="2" stroke-linecap="round"/>

                {{-- Kriteria --}}
                <rect x="38" y="108" width="64" height="26" rx="8" fill="rgba(219,234,254,0.18)" stroke="#93c5fd" stroke-width="1.2"/>
                <rect x="50" y="118" width="40" height="6" rx="3" fill="#bfdbfe"/>
                <rect x="128" y="108" width="64" height="26" rx="8" fill="rgba(219,234,254,0.18)" stroke="#93c5fd" stroke-width="1.2"/>
                <rect x="140" y="118" width="40" height="6" rx="3" fill="#bfdbfe"/>
                <rect x="218" y="108" width="64" height="26" rx="8" fill="rgba(219,234,254,0.18)" stroke="#93c5fd" stroke-width="1.2"/>
                <rect x="230" y="118" width="40" height="6" rx="3" fill="#bfdbfe"/>

                {{-- Peringkat (TOPSIS) --}}
                <rect x="38" y="150" width="244" height="82" rx="14" fill="rgba(11,31,68,0.5)" stroke="rgba(191,219,254,0.22)"/>

                <text x="52" y="174" fill="#ffffff" font-size="10" font-weight="700" font-family="inherit">#1</text>
                <rect x="72" y="166" width="150" height="9" rx="4.5" fill="#60a5fa"/>

                <text x="52" y="194" fill="#bfdbfe" font-size="10" font-weight="700" font-family="inherit">#2</text>
                <rect x="72" y="186" width="116" height="9" rx="4.5" fill="#3b82f6"/>

                <text x="52" y="214" fill="#93c5fd" font-size="10" font-weight="700" font-family="inherit">#3</text>
                <rect x="72" y="206" width="86" height="9" rx="4.5" fill="#93c5fd" fill-opacity="0.7"/>

                <circle cx="254" cy="190" r="14" fill="#22c55e" stroke="#ffffff" stroke-width="2.5"/>
                <path d="M248 190l4 4 7-7" stroke="#ffffff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </section>

    {{-- ============ PILIHAN JENIS PERHITUNGAN (muncul setelah tombol diklik) ============ --}}
    <section id="calculation-choices" class="choices-section">
        <div class="block-head">
            <div>
                <h2>Pilih Cara Menentukan Kriteria</h2>
                <p>Sebelum memberi penilaian kepentingan (AHP), tentukan dulu kriteria yang ingin Anda gunakan.</p>
            </div>
            <span class="step-pill">Langkah 1 dari 5</span>
        </div>

        <div class="choice-grid">
            {{-- KARTU 1: GUNAKAN DATA DEFAULT --}}
            <div class="choice-card default-card">
                <span class="choice-badge">Disarankan</span>
                <div>
                    <div class="choice-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                            <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                            <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                            <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                        </svg>
                    </div>
                    <h3>Gunakan Kriteria Bawaan</h3>
                    <p>Pakai kriteria yang sudah disiapkan sistem. Anda cukup menentukan seberapa penting setiap kriteria.</p>
                    <ul class="choice-points">
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Lebih cepat, cocok untuk pengguna baru
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Kriteria umum pemilihan mobil listrik sudah tersedia
                        </li>
                    </ul>
                </div>

                <form action="{{ route('setup.default') }}" method="POST" onsubmit="showLoading('Menyiapkan kriteria bawaan sistem...')">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        Gunakan Kriteria Bawaan
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </button>
                </form>
            </div>

            {{-- KARTU 2: ATUR SENDIRI --}}
            <div class="choice-card custom-card">
                <span class="choice-badge">Fleksibel</span>
                <div>
                    <div class="choice-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                    <h3>Atur Kriteria Sendiri</h3>
                    <p>Buat daftar kriteria sesuai kebutuhan Anda, lalu tentukan tingkat kepentingannya melalui penilaian AHP.</p>
                    <ul class="choice-points">
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Bebas menambah dan menyesuaikan kriteria
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
                            Hasil lebih personal sesuai prioritas Anda
                        </li>
                    </ul>
                </div>

                <form action="{{ route('setup.custom') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-navy">
                        Atur Kriteria Sendiri
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </button>
                </form>
            </div>
        </div>
    </section>

    {{-- ======================= METODE ======================= --}}
    <div class="section-head">
        <div class="section-label">Metode yang Digunakan</div>
        <h2 class="section-title">Bagaimana Sistem Menghitung Rekomendasi?</h2>
    </div>

    <section class="methods-grid">
        <div class="method-card">
            <div class="method-top">
                <div class="method-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v18"></path>
                        <path d="M3 7h18"></path>
                        <path d="M5 7l-2 7h4l-2-7z"></path>
                        <path d="M19 7l-2 7h4l-2-7z"></path>
                    </svg>
                </div>
                <div>
                    <span class="method-tag">Tahap pembobotan</span>
                    <h3>Analytical Hierarchy Process (AHP)</h3>
                </div>
            </div>
            <p>
                Anda membandingkan kriteria secara berpasangan, misalnya "harga lebih penting daripada jarak tempuh".
                Dari perbandingan tersebut, sistem menghitung bobot setiap kriteria dan memeriksa apakah penilaian
                Anda sudah konsisten.
            </p>
            <div class="method-output">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                <span>Hasil: <strong>bobot prioritas tiap kriteria</strong></span>
            </div>
        </div>

        <div class="method-card">
            <div class="method-top">
                <div class="method-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="18" y1="20" x2="18" y2="10"></line>
                        <line x1="12" y1="20" x2="12" y2="4"></line>
                        <line x1="6" y1="20" x2="6" y2="14"></line>
                    </svg>
                </div>
                <div>
                    <span class="method-tag">Tahap perankingan</span>
                    <h3>TOPSIS</h3>
                </div>
            </div>
            <p>
                Setiap mobil listrik dinilai berdasarkan kriteria dan bobot dari AHP. Mobil yang paling dekat dengan
                kondisi ideal dan paling jauh dari kondisi terburuk akan mendapat nilai preferensi tertinggi.
            </p>
            <div class="method-output">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"></polyline><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg>
                <span>Hasil: <strong>Perangkingan Mobil Listrik</strong></span>
            </div>
        </div>
    </section>

    {{-- ======================= ALUR 5 TAHAP ======================= --}}
    <section class="flow-card">
        <div class="block-head">
            <div>
                <h2>Tahapan Penggunaan Sistem</h2>
                <p>Ikuti lima langkah berikut untuk mendapatkan rekomendasi mobil listrik.</p>
            </div>
        </div>

        <div class="flow-grid">
            <div class="flow-step">
                <div class="flow-num">1</div>
                <h4>Tentukan Kriteria</h4>
                <p>Gunakan kriteria bawaan atau buat sendiri.</p>
            </div>
            <div class="flow-step">
                <div class="flow-num">2</div>
                <h4>Beri Bobot (AHP)</h4>
                <p>Bandingkan tingkat kepentingan antarkriteria.</p>
            </div>
            <div class="flow-step">
                <div class="flow-num">3</div>
                <h4>Tentukan Alternatif</h4>
                <p>Pilih mobil listrik yang ingin dibandingkan.</p>
            </div>
            <div class="flow-step">
                <div class="flow-num">4</div>
                <h4>Nilai Alternatif</h4>
                <p>Isi nilai setiap mobil pada tiap kriteria.</p>
            </div>
            <div class="flow-step is-result">
                <div class="flow-num">5</div>
                <h4>Lihat Peringkat (TOPSIS)</h4>
                <p>Dapatkan urutan rekomendasi mobil terbaik.</p>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('use-calculation-btn')?.addEventListener('click', () => {
        const panel = document.getElementById('calculation-choices');
        panel.classList.add('open');
        panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
</script>
@endpush