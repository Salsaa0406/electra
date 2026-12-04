<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Pendukung Keputusan Pemilihan Mobil Listrik')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg: #f4f7fb;
            --surface: #ffffff;
            --navy: #0b1f44;
            --navy-mid: #16336b;
            --blue: #1d4ed8;
            --blue-hover: #1e40af;
            --blue-bright: #3b82f6;
            --blue-soft: #eff6ff;
            --blue-tint: #dbeafe;
            --blue-border: #bfdbfe;
            --border: #e2e8f0;
            --text: #0f172a;
            --text-soft: #475569;
            --muted: #64748b;
            --success-bg: #ecfdf5;
            --success-text: #065f46;
            --success-border: #a7f3d0;
            --danger-bg: #fef2f2;
            --danger-text: #b91c1c;
            --danger-border: #fecaca;
            --shadow-sm: 0 2px 10px rgba(11, 31, 68, 0.04);
            --shadow-md: 0 12px 32px rgba(11, 31, 68, 0.07);
            --shadow-blue: 0 12px 28px rgba(29, 78, 216, 0.22);
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: radial-gradient(circle at 12% 0%, #e8f1ff 0%, var(--bg) 42%, #f8fafc 100%);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        /* MINIMAL TOP BAR (NO SIDEBAR) */
        .topbar {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .topbar-inner {
            max-width: 1080px;
            margin: 0 auto;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: var(--navy);
        }

        .brand-logo {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--navy) 0%, var(--blue) 100%);
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 14px rgba(29, 78, 216, 0.22);
            flex-shrink: 0;
        }

        .brand-title {
            font-size: 14.5px;
            font-weight: 800;
            letter-spacing: -0.2px;
            color: var(--navy);
            display: block;
        }

        .brand-sub {
            font-size: 11px;
            font-weight: 600;
            color: var(--muted);
            display: block;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .mode-chip {
            font-size: 11.5px;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 999px;
            background: var(--blue-soft);
            color: var(--blue);
            border: 1px solid var(--blue-border);
        }

        .home-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-soft);
            padding: 7px 13px;
            border-radius: 9px;
            border: 1px solid transparent;
            transition: all 0.18s ease;
        }

        .home-link:hover {
            background: var(--blue-soft);
            color: var(--blue);
            border-color: var(--blue-border);
        }

        /* CONTAINER */
        .page-container {
            max-width: 1080px;
            width: 100%;
            margin: 0 auto;
            padding: 30px 24px 56px;
            flex: 1;
            animation: pageFade 0.28s ease;
        }

        @keyframes pageFade {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* WIZARD STEPPER */
        .wizard-wrap {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 16px 20px;
            margin-bottom: 26px;
            box-shadow: var(--shadow-sm);
        }

        .wizard-track {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
        }

        .wizard-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 11px;
            border: 1px solid transparent;
            color: var(--muted);
            font-size: 12.5px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .wizard-badge {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background: #f1f5f9;
            color: var(--muted);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11.5px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .wizard-item.active {
            background: var(--blue-soft);
            border-color: var(--blue-border);
            color: var(--navy);
            font-weight: 700;
        }

        .wizard-item.active .wizard-badge {
            background: var(--blue);
            color: white;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.16);
        }

        .wizard-item.done {
            background: #f8fafc;
            color: var(--blue);
        }

        .wizard-item.done .wizard-badge {
            background: var(--blue-tint);
            color: var(--blue);
        }

        /* PAGE HEAD */
        .page-head {
            margin-bottom: 22px;
        }

        .page-head h1 {
            font-size: 25px;
            font-weight: 800;
            color: var(--navy);
            letter-spacing: -0.4px;
        }

        .page-head p {
            font-size: 14px;
            color: var(--muted);
            margin-top: 6px;
            line-height: 1.55;
        }

        /* CARDS */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 26px;
            margin-bottom: 20px;
            box-shadow: var(--shadow-sm);
        }

        .card h3 {
            font-size: 17px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 6px;
        }

        .description {
            font-size: 13.5px;
            color: var(--muted);
            line-height: 1.6;
            margin-bottom: 18px;
        }

        /* ALERTS */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13.5px;
            line-height: 1.5;
            border: 1px solid transparent;
        }

        .alert-success {
            background: var(--blue-soft);
            color: var(--navy);
            border-color: var(--blue-border);
        }

        .alert-error {
            background: var(--danger-bg);
            color: var(--danger-text);
            border-color: var(--danger-border);
        }

        .alert-info {
            background: #f8fafc;
            color: var(--text-soft);
            border-color: var(--border);
        }

        /* BUTTONS */
        .btn {
            padding: 11px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn:disabled {
            opacity: 0.48;
            cursor: not-allowed;
        }

        .btn-primary {
            background: var(--blue);
            color: white;
            box-shadow: 0 6px 16px rgba(29, 78, 216, 0.2);
        }

        .btn-primary:hover:not(:disabled) {
            background: var(--blue-hover);
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(29, 78, 216, 0.26);
        }

        .btn-navy {
            background: var(--navy);
            color: white;
        }

        .btn-navy:hover:not(:disabled) {
            background: var(--navy-mid);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: var(--text-soft);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover:not(:disabled) {
            background: #e2e8f0;
            color: var(--navy);
        }

        .btn-outline {
            background: white;
            color: var(--blue);
            border: 1px solid var(--blue-border);
        }

        .btn-outline:hover:not(:disabled) {
            background: var(--blue-soft);
            border-color: var(--blue);
        }

        .btn-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-danger:hover:not(:disabled) {
            background: #fecaca;
        }

        .btn-sm {
            padding: 7px 12px;
            font-size: 12px;
            border-radius: 8px;
        }

        .action-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

        /* FORMS & TABLES */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        th, td {
            padding: 13px 14px;
            border-bottom: 1px solid var(--border);
            text-align: left;
        }

        th {
            background: #f8fafc;
            color: var(--text-soft);
            font-weight: 700;
            font-size: 12.5px;
            white-space: nowrap;
        }

        input[type="text"],
        input[type="number"],
        input[type="file"],
        select {
            width: 100%;
            padding: 10px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-family: inherit;
            font-size: 13.5px;
            background: white;
            color: var(--text);
            transition: border-color 0.18s ease, box-shadow 0.18s ease;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .badge-blue {
            background: var(--blue-tint);
            color: var(--blue);
        }

        .badge-navy {
            background: var(--navy);
            color: white;
        }

        .badge-benefit {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
        }

        .badge-cost {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
        }

        .footer {
            text-align: center;
            padding: 18px 24px;
            color: var(--muted);
            font-size: 12px;
            border-top: 1px solid var(--border);
            background: rgba(255, 255, 255, 0.7);
        }

        /* LOADING OVERLAY */
        .loading-overlay {
            position: fixed;
            inset: 0;
            background: rgba(11, 31, 68, 0.56);
            backdrop-filter: blur(4px);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .loading-overlay.active {
            display: flex;
        }

        .loading-box {
            background: white;
            border-radius: 18px;
            padding: 32px 36px;
            max-width: 400px;
            width: 100%;
            text-align: center;
            box-shadow: 0 24px 48px rgba(11, 31, 68, 0.25);
        }

        .spinner-ring {
            width: 48px;
            height: 48px;
            border: 4px solid var(--blue-tint);
            border-top-color: var(--blue);
            border-radius: 50%;
            margin: 0 auto 16px;
            animation: spin 0.75s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* WIZARD STEPPER TABLET & HP: tetap berjejer ke samping */
        @media (max-width: 860px) {
            .wizard-wrap {
                padding: 14px 10px 12px;
                border-radius: 14px;
                margin-bottom: 20px;
            }

            .wizard-track {
                grid-template-columns: repeat(5, minmax(0, 1fr));
                gap: 0;
            }

            .wizard-item {
                position: relative;
                flex-direction: column;
                justify-content: flex-start;
                gap: 6px;
                padding: 0 2px;
                border: 0;
                border-radius: 0;
                background: transparent !important;
                text-align: center;
                font-size: 11px;
                line-height: 1.25;
                min-width: 0;
            }

            .wizard-item > span:last-child {
                display: block;
                max-width: 100%;
                overflow-wrap: break-word;
            }

            /* Garis penghubung antar tahapan */
            .wizard-item:not(:first-child)::before {
                content: '';
                position: absolute;
                top: 13px;
                right: calc(50% + 17px);
                left: calc(-50% + 17px);
                height: 2px;
                border-radius: 2px;
                background: var(--border);
            }

            .wizard-item.done::before,
            .wizard-item.active::before {
                background: var(--blue-bright) !important;
            }

            .wizard-badge {
                position: relative;
                z-index: 1;
                width: 28px;
                height: 28px;
                font-size: 12px;
                border: 2px solid var(--border);
                background: var(--surface);
            }

            .wizard-item.done .wizard-badge {
                border-color: var(--blue-tint);
            }

            .wizard-item.active .wizard-badge {
                border-color: var(--blue);
            }

            .wizard-item.active {
                color: var(--blue);
                font-weight: 800;
            }
        }

        @media (max-width: 560px) {
            .wizard-wrap {
                padding: 12px 6px 10px;
                margin-bottom: 16px;
            }

            .wizard-item {
                font-size: 10px;
                gap: 5px;
            }

            .wizard-badge {
                width: 26px;
                height: 26px;
                font-size: 11px;
            }

            .wizard-item:not(:first-child)::before {
                top: 12px;
                right: calc(50% + 16px);
                left: calc(-50% + 16px);
            }

            .wizard-item.active .wizard-badge {
                box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.16);
            }

            .topbar-inner {
                padding: 10px 16px;
                gap: 10px;
            }

            .brand {
                gap: 9px;
                min-width: 0;
            }

            .brand-logo {
                width: 34px;
                height: 34px;
                border-radius: 10px;
            }

            .brand-title {
                font-size: 13.5px;
                white-space: nowrap;
            }

            .brand-sub {
                display: none;
            }

            .topbar-right {
                gap: 6px;
                flex-shrink: 0;
            }

            .mode-chip {
                font-size: 10.5px;
                padding: 5px 9px;
                white-space: nowrap;
            }

            .home-link {
                padding: 7px 9px;
                font-size: 12.5px;
            }

            .page-head {
                margin-bottom: 16px;
            }

            .page-head h1 {
                font-size: 20px;
            }

            .page-head p {
                font-size: 13px;
            }
        }

        /* HP sangat kecil: tombol Beranda cukup ikon */
        @media (max-width: 400px) {
            .home-link {
                font-size: 0;
                gap: 0;
            }

            .wizard-wrap {
                padding-left: 2px;
                padding-right: 2px;
            }

            .wizard-item {
                padding: 0;
                font-size: 9.5px;
                letter-spacing: -0.1px;
            }
            .page-container {
                padding: 20px 16px 40px;
            }
            .card {
                padding: 20px;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('dashboard') }}" class="brand">
                <span class="brand-logo" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
                        <polyline points="2 17 12 22 22 17"></polyline>
                        <polyline points="2 12 12 17 22 12"></polyline>
                    </svg>
                </span>
                <span>
                  <span class="brand-title">ELECTRA</span>
                <span class="brand-sub">Sistem Pendukung Keputusan Mobil Listrik</span>
                </span>
            </a>

            <div class="topbar-right">
                @php
                    $navState = $state ?? \App\Models\DecisionState::current();
                @endphp
                @if(!request()->routeIs('dashboard') && $navState->mode === 'default')
                    <span class="mode-chip">Data Default</span>
                @elseif(!request()->routeIs('dashboard') && $navState->mode === 'custom')
                    <span class="mode-chip">Atur Sendiri</span>
                @endif

                @if(!request()->routeIs('dashboard'))
                    <a href="{{ route('dashboard') }}" class="home-link">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        Beranda
                    </a>
                @endif
            </div>
        </div>
    </header>

    <main class="page-container">
        @hasSection('wizard-step')
            @php
                $currentStep = (int) View::getSection('wizard-step');
                $wizardSteps = [
                    1 => 'Kriteria',
                    2 => 'Pembobotan AHP',
                    3 => 'Alternatif',
                    4 => 'Penilaian',
                    5 => 'Hasil',
                ];
            @endphp
            <div class="wizard-wrap" aria-label="Indikator Tahapan">
                <div class="wizard-track">
                    @foreach($wizardSteps as $num => $label)
                        @php
                            $cls = $num === $currentStep ? 'active' : ($num < $currentStep ? 'done' : '');
                        @endphp
                        <div class="wizard-item {{ $cls }}">
                            <span class="wizard-badge">
                                @if($num < $currentStep)
                                    ✓
                                @else
                                    {{ $num }}
                                @endif
                            </span>
                            <span>{{ $label }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @hasSection('page-title')
            <div class="page-head">
                <h1>@yield('page-title')</h1>
                @hasSection('page-subtitle')
                    <p>@yield('page-subtitle')</p>
                @endif
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0; margin-top:1px;">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0; margin-top:1px;">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <div>
                    @foreach($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        Sistem Pendukung Keputusan Pemilihan Mobil Listrik • Metode AHP &amp; TOPSIS
    </footer>

    <div id="global-loading-overlay" class="loading-overlay" role="status" aria-live="polite">
        <div class="loading-box">
            <div class="spinner-ring"></div>
            <h4 id="loading-title" style="color:var(--navy); font-size:16px; margin-bottom:6px;">Memproses Perhitungan</h4>
            <p id="loading-message" style="color:var(--muted); font-size:13.5px; line-height:1.5;">Sistem sedang memproses data...</p>
        </div>
    </div>

    <script>
        function showLoading(message, title = 'Memproses Perhitungan') {
            document.getElementById('loading-title').textContent = title;
            document.getElementById('loading-message').textContent = message;
            document.getElementById('global-loading-overlay').classList.add('active');
        }
    </script>

    @stack('scripts')
</body>
</html>