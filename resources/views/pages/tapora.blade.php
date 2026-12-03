@extends('layouts.app')

@section('title', 'Tapora Weather Monitoring')

@section('styles')
    <style>
        html,
        body {
            height: auto !important;
            min-height: 100vh;
            overflow-y: auto !important;
            background-color: #f8fafc !important;
            color: #1e293b;
            font-family: 'Google Sans', 'Inter', 'Roboto', sans-serif;
        }

        .tapora-container {
            padding: 0;
            margin: 0;
            width: 100%;
            min-height: 100vh;
            background: #f8fafc;
            box-sizing: border-box;
        }

        /* Header senada dengan /evaluasi-konsol-presensi */
        .tp-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 40px 10px 72px;
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            min-height: 60px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 40;
        }

        .tp-header-logo {
            width: 130px;
            height: 42px;
            display: flex;
            align-items: center;
        }

        .tp-header-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .tp-header-center {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 2px;
        }

        .tp-header-center h1 {
            font-size: 1.35rem;
            font-weight: 700;
            color: #166534;
            margin: 0;
            line-height: 1.2;
            letter-spacing: -0.3px;
        }

        .tp-header-center p {
            font-size: 0.78rem;
            color: #64748b;
            margin: 0;
        }

        .tp-header-right {
            display: flex;
            align-items: center;
        }

        .tp-header-right img {
            height: 42px;
            width: auto;
            object-fit: contain;
        }

        .tp-content {
            max-width: 100%;
            margin: 0;
            padding: 20px 40px 48px;
        }

        @media (max-width: 1024px) {
            .tp-header { padding: 10px 16px 10px 64px; }
            .tp-content { padding: 16px; }
        }

        /* Status Banner */
        .tp-status-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            padding: 12px 18px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 0.85rem;
        }

        .tp-status-banner.demo {
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
        }

        .tp-status-banner.live {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .tp-status-banner.error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        /* Filter Card */
        .tp-filter-card {
            background: #ffffff;
            border: 1px solid #d1fae5;
            border-left: 4px solid #166534;
            border-radius: 10px;
            padding: 16px 22px;
            margin-bottom: 22px;
            box-shadow: 0 2px 6px rgba(22, 101, 52, 0.06);
        }

        .tp-filter-title {
            color: #166534;
            font-size: 0.9rem;
            font-weight: 700;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tp-filter-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            align-items: flex-end;
        }

        .tp-form-group {
            display: flex;
            flex-direction: column;
            min-width: 180px;
        }

        .tp-form-label {
            color: #374151;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .tp-input,
        .tp-select {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.85rem;
            color: #1e293b;
            background: #ffffff;
            outline: none;
            transition: border-color 0.2s;
        }

        .tp-input:focus,
        .tp-select:focus {
            border-color: #166534;
            box-shadow: 0 0 0 3px rgba(22, 101, 52, 0.12);
        }

        .tp-btn-primary {
            padding: 9px 18px;
            border-radius: 8px;
            background: #166534;
            color: #ffffff;
            font-size: 0.85rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.2s;
        }

        .tp-btn-primary:hover {
            background: #14532d;
        }

        .tp-btn-outline {
            padding: 7px 14px;
            border-radius: 8px;
            background: #ffffff;
            color: #166534;
            border: 1px solid #166534;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .tp-btn-outline:hover {
            background: #166534;
            color: #ffffff;
        }

        /* KPI Cards */
        .tp-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 22px;
        }

        @media (max-width: 1100px) {
            .tp-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 640px) {
            .tp-kpi-grid { grid-template-columns: 1fr; }
        }

        .tp-kpi-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            padding: 18px 20px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }

        .tp-kpi-top {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }

        .tp-kpi-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .tp-kpi-label {
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
        }

        .tp-kpi-value {
            font-size: 1.55rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
        }

        .tp-kpi-sub {
            font-size: 0.78rem;
            color: #64748b;
            margin-top: 4px;
        }

        /* Current Weather Panel (Blok Hijau) & Periode Terpilih (Blok Teal) */
        .tp-current-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #bbf7d0;
            border-left: 4px solid #166534;
            padding: 18px 22px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(22, 101, 52, 0.06);
        }

        .tp-period-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #99f6e4;
            border-left: 4px solid #0d9488;
            padding: 18px 22px;
            margin-bottom: 22px;
            box-shadow: 0 2px 6px rgba(13, 148, 136, 0.07);
        }

        .tp-period-card .tp-cw-tile {
            background: #f0fdfa;
            border-color: #ccfbf1;
        }

        .tp-current-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px;
        }

        .tp-current-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 18px;
            align-items: stretch;
        }

        @media (max-width: 1024px) {
            .tp-current-grid { grid-template-columns: 1fr; }
        }

        .tp-current-metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        @media (max-width: 640px) {
            .tp-current-metrics { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        .tp-cw-tile {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 4px;
        }

        .tp-cw-tile i {
            font-size: 1.35rem;
            margin-bottom: 4px;
        }

        .tp-cw-val {
            font-size: 1.15rem;
            font-weight: 800;
            color: #0f172a;
        }

        .tp-cw-lbl {
            font-size: 0.72rem;
            font-weight: 600;
            color: #64748b;
        }

        .tp-cw-rain-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            gap: 6px;
        }

        /* Charts */
        .tp-charts-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 22px;
        }

        @media (max-width: 1200px) {
            .tp-charts-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 1024px) {
            .tp-charts-grid { grid-template-columns: 1fr; }
        }

        .tp-chart-box {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #d1fae5;
            padding: 18px 20px;
            box-shadow: 0 2px 6px rgba(22, 101, 52, 0.05);
        }

        .tp-chart-box h3 {
            font-size: 0.92rem;
            font-weight: 700;
            color: #166534;
            margin: 0 0 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Table Section */
        .tp-section-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #d1fae5;
            border-left: 4px solid #166534;
            padding: 20px 24px;
            box-shadow: 0 2px 6px rgba(22, 101, 52, 0.06);
        }

        .tp-table-wrap {
            overflow: auto;
            max-height: 520px;
        }

        .tp-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.83rem;
        }

        .tp-table th {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.72rem;
            letter-spacing: 0.04em;
            padding: 10px 12px;
            border-bottom: 2px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            box-shadow: inset 0 -2px 0 #e2e8f0;
            white-space: nowrap;
        }

        .tp-table th:nth-child(even) { background: #f1f5f9; }
        .tp-table th:last-child { border-right: none; }

        .tp-table td {
            padding: 9px 12px;
            border-bottom: 1px solid #f1f5f9;
            border-right: 1px solid #eef2f6;
            color: #1e293b;
            white-space: nowrap;
        }

        .tp-table tbody td:nth-child(even) { background-color: rgba(241, 245, 249, 0.55); }
        .tp-table td:last-child { border-right: none; }
        .tp-table tbody tr:hover td { background-color: #ecfdf5 !important; }

        .text-num {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        /* Badges */
        .rain-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 700;
        }
        .rain-dry { background: #f1f5f9; color: #475569; }
        .rain-light { background: #ccfbf1; color: #0f766e; }
        .rain-moderate { background: #ffedd5; color: #c2410c; }
        .rain-heavy { background: #fee2e2; color: #b91c1c; }

        /* Token Modal */
        .tp-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(3px);
            z-index: 100000;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .tp-modal-backdrop.open { display: flex; }
        .tp-modal {
            background: #ffffff;
            border-radius: 14px;
            width: 100%;
            max-width: 540px;
            padding: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
    </style>
@endsection

@section('content')
    <div class="tapora-container">
        <!-- Header -->
        <header class="tp-header">
            <div class="tp-header-logo">
                <img src="{{ asset('danantara.png') }}" alt="Danantara">
            </div>
            <div class="tp-header-center">
                <h1>Monitoring Cuaca Tapora</h1>
                <p>Data Cuaca Harian Stasiun Cuaca &bull; Waktu WIB (UTC+7), Pengamatan 23:01 &ndash; 23:00</p>
            </div>
            <div class="tp-header-right">
                <img src="{{ asset('ptpn1.png') }}" alt="PTPN 1">
            </div>
        </header>

        <main class="tp-content">
            <!-- Status Banner (hanya tampil default untuk admin/superadmin, atau saat error) -->
            <div id="statusBanner" class="tp-status-banner {{ $hasToken ? 'live' : 'demo' }}" style="{{ $canManageToken ? '' : 'display: none;' }}">
                <div class="flex items-center gap-2.5">
                    <i class="fas {{ $hasToken ? 'fa-check-circle' : 'fa-info-circle' }} text-base"></i>
                    <span id="statusBannerText">
                        @if ($hasToken)
                            <strong>Terhubung ke Tapora API</strong> ({{ $baseUrl }}). Token tersimpan aman di server dan auto-refresh aktif.
                        @else
                            <strong>Mode Preview (Data Contoh)</strong> &mdash; Token API Tapora belum diisi karena belum ada akun admin. Tampilan tetap dapat diuji dan otomatis terhubung ke API asli setelah token dimasukkan.
                        @endif
                    </span>
                </div>
                @if ($canManageToken)
                    <button type="button" class="tp-btn-outline" onclick="openTokenModal()">
                        <i class="fas fa-key"></i>
                        <span>{{ $hasToken ? 'Update Token API' : 'Atur Token API' }}</span>
                    </button>
                @endif
            </div>

            <!-- Filter Card -->
            <div class="tp-filter-card">
                <div class="tp-filter-title">
                    <i class="fas fa-sliders-h"></i> Filter Data Cuaca Harian
                </div>
                <div class="tp-filter-grid">
                    <div class="tp-form-group" style="min-width: 260px;">
                        <label class="tp-form-label" for="deviceSelect">Stasiun / Device</label>
                        <select id="deviceSelect" class="tp-select"></select>
                    </div>
                    <div class="tp-form-group">
                        <label class="tp-form-label" for="startDate">Tanggal Mulai</label>
                        <input type="date" id="startDate" class="tp-input" value="{{ now()->subDays(13)->format('Y-m-d') }}">
                    </div>
                    <div class="tp-form-group">
                        <label class="tp-form-label" for="endDate">Tanggal Akhir</label>
                        <input type="date" id="endDate" class="tp-input" value="{{ now()->format('Y-m-d') }}">
                    </div>
                    <div class="tp-form-group" style="min-width: 220px;">
                        <label class="tp-form-label" for="searchInput">Pencarian</label>
                        <input type="text" id="searchInput" class="tp-input" placeholder="Cari tanggal / kategori...">
                    </div>
                    <div>
                        <button type="button" class="tp-btn-primary" onclick="loadDailyWeather()">
                            <i class="fas fa-sync-alt" id="loadIcon"></i>
                            <span>Muat Data</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Nama Kebun (di bawah form filter, rata tengah) -->
            <div id="selectedKebunBanner" class="mb-5 px-4 py-2.5 rounded-lg flex items-center justify-center text-center" style="background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534;">
                <div class="flex items-center justify-center gap-2 font-bold" style="font-size: 1.1rem;">
                    <i class="fas fa-map-marker-alt"></i>
                    <span id="selectedKebunName">-</span>
                </div>
            </div>

            <!-- Current Weather Section -->
            <div class="tp-current-card">
                <div class="tp-current-header">
                    <div class="font-bold text-base" style="color: #166534;">
                        <i class="fas fa-satellite-dish mr-2"></i>Current Weather
                        <span id="cwStationName" class="text-xs font-semibold text-gray-500 ml-2"></span>
                    </div>
                    <div class="text-xs text-gray-500" id="cwUpdatedAt">Hari pengamatan berjalan</div>
                </div>
                <div class="tp-current-grid">
                    <div class="tp-current-metrics">
                        <div class="tp-cw-tile">
                            <i class="fas fa-thermometer-half" style="color: #f97316;"></i>
                            <div class="tp-cw-val" id="cwTemp">- &deg;C</div>
                            <div class="tp-cw-lbl">Temperature</div>
                        </div>
                        <div class="tp-cw-tile">
                            <i class="fas fa-tint" style="color: #0d9488;"></i>
                            <div class="tp-cw-val" id="cwHum">- %</div>
                            <div class="tp-cw-lbl">Humidity</div>
                        </div>
                        <div class="tp-cw-tile">
                            <i class="fas fa-tachometer-alt" style="color: #166534;"></i>
                            <div class="tp-cw-val" id="cwPress">- hPa</div>
                            <div class="tp-cw-lbl">Pressure</div>
                        </div>
                        <div class="tp-cw-tile">
                            <i class="far fa-compass" style="color: #0d9488;"></i>
                            <div class="tp-cw-val" id="cwWindDir">-</div>
                            <div class="tp-cw-lbl">Wind Direction</div>
                        </div>
                        <div class="tp-cw-tile">
                            <i class="fas fa-wind" style="color: #166534;"></i>
                            <div class="tp-cw-val" id="cwWindSpeed">- m/s</div>
                            <div class="tp-cw-lbl">Wind Speed</div>
                        </div>
                        <div class="tp-cw-tile">
                            <i class="fas fa-battery-full" style="color: #166534;"></i>
                            <div class="tp-cw-val" id="cwBattery">- %</div>
                            <div class="tp-cw-lbl">Battery</div>
                        </div>
                    </div>
                    <div class="tp-cw-rain-box" id="cwRainBox">
                        <i class="fas fa-umbrella text-4xl mb-1" id="cwRainIcon" style="color: #0d9488;"></i>
                        <div class="text-lg font-extrabold text-slate-900">Rain</div>
                        <div class="text-sm font-semibold" id="cwRainStatus" style="color: #166534;">No Rainfall Detected</div>
                        <div class="text-xs text-gray-500 mt-1" id="cwRainVal">0,0 mm hari ini</div>
                    </div>
                </div>
            </div>

            <!-- Ringkasan Periode Terpilih (7 Card dengan urutan & tata letak konsisten, blok warna Teal) -->
            <div class="tp-period-card">
                <div class="tp-current-header">
                    <div class="font-bold text-base" style="color: #0f766e;">
                        <i class="fas fa-calendar-alt mr-2"></i>Ringkasan Periode Terpilih
                        <span class="text-xs font-normal text-gray-500 ml-2">(Rata-rata Harian &amp; Total Curah Hujan)</span>
                    </div>
                    <div class="text-xs font-semibold" style="color: #0f766e;" id="kpiPeriodRange">-</div>
                </div>
                <div class="tp-current-grid">
                    <div class="tp-current-metrics">
                        <div class="tp-cw-tile">
                            <i class="fas fa-thermometer-half" style="color: #f97316;"></i>
                            <div class="tp-cw-val" id="kpiTemp">0,00 &deg;C</div>
                            <div class="tp-cw-lbl">Avg Temperature</div>
                        </div>
                        <div class="tp-cw-tile">
                            <i class="fas fa-tint" style="color: #0d9488;"></i>
                            <div class="tp-cw-val" id="kpiHum">0,00%</div>
                            <div class="tp-cw-lbl">Avg Humidity</div>
                        </div>
                        <div class="tp-cw-tile">
                            <i class="fas fa-tachometer-alt" style="color: #166534;"></i>
                            <div class="tp-cw-val" id="kpiPress">0,0 hPa</div>
                            <div class="tp-cw-lbl">Avg Pressure</div>
                        </div>
                        <div class="tp-cw-tile">
                            <i class="far fa-compass" style="color: #0d9488;"></i>
                            <div class="tp-cw-val" id="kpiWindDir">-</div>
                            <div class="tp-cw-lbl">Dominant Wind Dir</div>
                        </div>
                        <div class="tp-cw-tile">
                            <i class="fas fa-wind" style="color: #166534;"></i>
                            <div class="tp-cw-val" id="kpiWindSpeed">0,00 m/s</div>
                            <div class="tp-cw-lbl">Avg Wind Speed</div>
                        </div>
                        <div class="tp-cw-tile">
                            <i class="fas fa-battery-three-quarters" style="color: #166534;"></i>
                            <div class="tp-cw-val" id="kpiBatt">0,0%</div>
                            <div class="tp-cw-lbl" id="kpiBattSub">Avg Battery (0,00 V)</div>
                        </div>
                    </div>
                    <div class="tp-cw-rain-box" style="background: #f0fdfa; border-color: #99f6e4;">
                        <i class="fas fa-cloud-rain text-4xl mb-1" style="color: #0d9488;"></i>
                        <div class="text-lg font-extrabold text-slate-900">Total Rain</div>
                        <div class="text-xl font-extrabold" id="kpiRain" style="color: #0f766e;">0,0 mm</div>
                        <div class="text-xs text-gray-600 mt-1" id="kpiRainSub">0 hari hujan tercatat</div>
                    </div>
                </div>
            </div>

            <!-- 3 Charts (Harian & Per Jam Hari Ini) -->
            <div class="tp-charts-grid">
                <div class="tp-chart-box">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="m-0"><i class="fas fa-clock" style="color: #166534;"></i> Rainfall (Hourly &mdash; Hari Ini)</h3>
                        <select id="hourlyChartType" class="tp-select text-xs py-1 px-2" onchange="renderHourlyChart()">
                            <option value="line">Line</option>
                            <option value="bar">Bar</option>
                        </select>
                    </div>
                    <div style="height: 270px; position: relative;">
                        <canvas id="chartHourlyRain"></canvas>
                    </div>
                </div>
                <div class="tp-chart-box">
                    <h3><i class="fas fa-cloud-showers-heavy" style="color: #0d9488;"></i> Curah Hujan Harian (mm)</h3>
                    <div style="height: 270px; position: relative;">
                        <canvas id="chartRainfall"></canvas>
                    </div>
                </div>
                <div class="tp-chart-box">
                    <h3><i class="fas fa-thermometer-half" style="color: #f97316;"></i> Tren Suhu (&deg;C) &amp; Kelembaban (%)</h3>
                    <div style="height: 270px; position: relative;">
                        <canvas id="chartTempHum"></canvas>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="tp-section-card">
                <div class="flex items-center justify-between flex-wrap gap-2 mb-3">
                    <div class="font-bold text-base" style="color: #166534;">
                        <i class="fas fa-table mr-2"></i>Tabel Data Cuaca Harian
                    </div>
                    <div class="flex items-center gap-3">
                        <div id="tableRowCount" class="text-xs font-semibold text-gray-500">0 baris data</div>
                        <button type="button" onclick="exportTaporaExcel()" class="tp-btn-primary" style="padding: 6px 14px; font-size: 0.78rem;">
                            <i class="fas fa-file-excel"></i>
                            <span>Export Excel</span>
                        </button>
                    </div>
                </div>
                <div class="tp-table-wrap">
                    <table class="tp-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Hari</th>
                                <th class="text-num">Curah Hujan (mm)</th>
                                <th>Kategori Hujan</th>
                                <th class="text-num">Suhu (&deg;C)</th>
                                <th class="text-num">Kelembaban (%)</th>
                                <th class="text-num">Tekanan (hPa)</th>
                                <th class="text-num">Kec. Angin (m/s)</th>
                                <th>Arah Angin</th>
                                <th class="text-num">Tegangan (Avg / Min V)</th>
                                <th class="text-num">SOC Baterai (Avg / Min %)</th>
                            </tr>
                        </thead>
                        <tbody id="weatherTableBody">
                            <tr><td colspan="12" class="text-center py-6 text-gray-400">Memuat data...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    @if ($canManageToken)
        <!-- Modal Pengaturan Token API -->
        <div id="tokenModalBackdrop" class="tp-modal-backdrop" onclick="if(event.target === this) closeTokenModal()">
            <div class="tp-modal">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-base font-bold m-0" style="color: #166534;">
                        <i class="fas fa-key mr-2"></i>Pengaturan Access Token Tapora API
                    </h3>
                    <button type="button" onclick="closeTokenModal()" class="text-gray-400 hover:text-red-500 bg-transparent border-0 cursor-pointer text-lg">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <p class="text-xs text-gray-600 mb-3 leading-relaxed">
                    Tempelkan <code>access_token</code> yang dibuat oleh admin Tapora melalui endpoint <code>POST /token</code>. Token akan disimpan di server (bukan di browser) dan otomatis diperbarui lewat <code>POST /refresh</code> saat kedaluwarsa.
                </p>
                <textarea id="tokenInput" rows="4" class="tp-input w-full font-mono text-xs mb-3" placeholder="eyJ0eXAiOiJKV1QiLCJhbGciOi..."></textarea>
                <div id="tokenError" class="text-xs text-red-600 mb-2" style="display: none;"></div>
                <div class="flex justify-end gap-2">
                    <button type="button" class="tp-btn-outline" onclick="closeTokenModal()">Batal</button>
                    <button type="button" class="tp-btn-primary" onclick="saveTaporaToken()">
                        <i class="fas fa-save"></i> Simpan Token
                    </button>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.bundle.js"></script>
    <script>
        let rainfallChart = null;
        let tempHumChart = null;
        let hourlyRainChart = null;
        let DEVICE_MAP = {};
        let HOURLY_ROWS = [];
        let CURRENT_DAILY_ROWS = [];

        function fmtNum(val, dec = 2) {
            if (val === null || val === undefined || isNaN(val)) return '-';
            return new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: dec,
                maximumFractionDigits: dec
            }).format(val);
        }

        function rainBadge(cat) {
            const c = String(cat || 'No data').toLowerCase();
            let cls = 'rain-dry';
            if (c.includes('light')) cls = 'rain-light';
            else if (c.includes('moderate')) cls = 'rain-moderate';
            else if (c.includes('heavy') || c.includes('extreme')) cls = 'rain-heavy';
            return `<span class="rain-badge ${cls}">${cat || 'No data'}</span>`;
        }

        function openTokenModal() {
            document.getElementById('tokenError').style.display = 'none';
            document.getElementById('tokenInput').value = '';
            document.getElementById('tokenModalBackdrop').classList.add('open');
        }

        function closeTokenModal() {
            document.getElementById('tokenModalBackdrop').classList.remove('open');
        }

        async function saveTaporaToken() {
            const token = document.getElementById('tokenInput').value.trim();
            const errEl = document.getElementById('tokenError');
            if (!token) {
                errEl.textContent = 'Access token tidak boleh kosong.';
                errEl.style.display = 'block';
                return;
            }

            try {
                const res = await fetch('{{ route("tapora.token.save") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ access_token: token })
                });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    errEl.textContent = json.message || 'Gagal menyimpan token.';
                    errEl.style.display = 'block';
                    return;
                }
                closeTokenModal();
                window.location.reload();
            } catch (e) {
                errEl.textContent = 'Terjadi kesalahan jaringan.';
                errEl.style.display = 'block';
            }
        }

        const KEBUN_NAME_MAP = {
            '1': 'Pancursari Kalibakar',
            '2': 'Wonosari'
        };

        function getKebunName(id, dev) {
            return KEBUN_NAME_MAP[String(id)] || dev?.name || dev?.device_name || ('Device #' + id);
        }

        function updateSelectedKebunBanner() {
            const deviceId = String(document.getElementById('deviceSelect').value || '1');
            const dev = DEVICE_MAP[deviceId] || {};
            const kebunName = getKebunName(deviceId, dev);
            document.getElementById('selectedKebunName').textContent = kebunName;
        }

        async function loadDevices() {
            const select = document.getElementById('deviceSelect');
            try {
                const res = await fetch('{{ route("tapora.devices") }}');
                const json = await res.json();
                if (json.success && Array.isArray(json.data) && json.data.length > 0) {
                    DEVICE_MAP = {};
                    select.innerHTML = json.data.map(d => {
                        DEVICE_MAP[String(d.id)] = d;
                        const kebun = getKebunName(d.id, d);
                        return `<option value="${d.id}">Device #${d.id} — ${kebun}</option>`;
                    }).join('');
                } else {
                    select.innerHTML = `
                        <option value="1">Device #1 — Pancursari Kalibakar</option>
                        <option value="2">Device #2 — Wonosari</option>
                    `;
                }
            } catch (e) {
                select.innerHTML = `
                    <option value="1">Device #1 — Pancursari Kalibakar</option>
                    <option value="2">Device #2 — Wonosari</option>
                `;
            }
            updateSelectedKebunBanner();
        }

        function updateCurrentWeatherFromDeviceAndRows(dailyRows) {
            const deviceId = String(document.getElementById('deviceSelect').value || '1');
            const dev = DEVICE_MAP[deviceId] || {};
            const cw = dev.current_weather || dev.today || dev.latest || null;
            const fallbackRow = (dailyRows && dailyRows.length > 0) ? dailyRows[0] : {};

            const temp = cw?.temperature ?? cw?.avg_temp ?? dev.avg_temp ?? fallbackRow.avg_temp;
            const hum = cw?.humidity ?? cw?.avg_humidity ?? dev.avg_humidity ?? fallbackRow.avg_humidity;
            const press = cw?.pressure ?? cw?.avg_pressure ?? dev.avg_pressure ?? fallbackRow.avg_pressure;
            const windDirDeg = cw?.wind_direction ?? cw?.avg_wind_direction ?? dev.avg_wind_direction ?? fallbackRow.avg_wind_direction;
            const windDirCode = cw?.wind_direction_code ?? dev.wind_direction_code ?? fallbackRow.wind_direction_code;
            const windSpeed = cw?.wind_speed ?? cw?.avg_wind_speed ?? dev.avg_wind_speed ?? fallbackRow.avg_wind_speed;
            const battSoc = cw?.battery_soc ?? cw?.avg_battery_soc ?? dev.avg_battery_soc ?? fallbackRow.avg_battery_soc;
            const rain = cw?.rainfall ?? cw?.total_rainfall ?? dev.total_rainfall ?? fallbackRow.total_rainfall ?? 0;
            const rainStatus = cw?.rain_status ?? (Number(rain) > 0 ? (fallbackRow.rain_category || 'Rainfall Detected') : 'No Rainfall Detected');

            document.getElementById('cwStationName').textContent = `— ${getKebunName(deviceId, dev)}`;
            document.getElementById('cwUpdatedAt').textContent = cw?.updated_at
                ? `Update: ${cw.updated_at}`
                : (fallbackRow.obs_date ? `Data terakhir: ${fallbackRow.obs_date}` : 'Hari pengamatan berjalan');

            document.getElementById('cwTemp').innerHTML = temp !== undefined && temp !== null ? `${fmtNum(temp, 1)}&deg;C` : '- &deg;C';
            document.getElementById('cwHum').textContent = hum !== undefined && hum !== null ? `${fmtNum(hum, 0)}%` : '- %';
            document.getElementById('cwPress').textContent = press !== undefined && press !== null ? `${fmtNum(press, 1)} hPa` : '- hPa';
            document.getElementById('cwWindDir').textContent = windDirDeg !== undefined && windDirDeg !== null
                ? `${windDirCode ? windDirCode + ' ' : ''}${fmtNum(windDirDeg, 1)}°`
                : '-';
            document.getElementById('cwWindSpeed').textContent = windSpeed !== undefined && windSpeed !== null ? `${fmtNum(windSpeed, 1)} m/s` : '- m/s';
            document.getElementById('cwBattery').textContent = battSoc !== undefined && battSoc !== null ? `${fmtNum(battSoc, 1)}%` : '- %';

            const isRaining = Number(rain) > 0;
            const rainBox = document.getElementById('cwRainBox');
            const rainIcon = document.getElementById('cwRainIcon');
            rainBox.style.background = isRaining ? '#fff7ed' : '#f0fdf4';
            rainBox.style.borderColor = isRaining ? '#fed7aa' : '#bbf7d0';
            rainIcon.className = isRaining ? 'fas fa-cloud-showers-heavy text-4xl mb-1' : 'fas fa-umbrella text-4xl mb-1';
            rainIcon.style.color = isRaining ? '#f97316' : '#0d9488';
            document.getElementById('cwRainStatus').textContent = rainStatus;
            document.getElementById('cwRainStatus').style.color = isRaining ? '#c2410c' : '#166534';
            document.getElementById('cwRainVal').textContent = `${fmtNum(rain, 1)} mm hari ini`;
        }

        async function loadHourlyWeather() {
            const deviceId = document.getElementById('deviceSelect').value || 1;
            const today = '{{ now()->format("Y-m-d") }}';
            try {
                const res = await fetch(`{{ route("tapora.weather.hourly") }}?device_id=${encodeURIComponent(deviceId)}&date=${today}`);
                const json = await res.json();
                HOURLY_ROWS = (json.success && Array.isArray(json.data)) ? json.data : [];
            } catch (e) {
                HOURLY_ROWS = [];
            }
            renderHourlyChart();
        }

        function renderHourlyChart() {
            const chartType = document.getElementById('hourlyChartType').value || 'line';
            const labels = HOURLY_ROWS.map(r => r.hour || r.obs_hour || '-');
            const values = HOURLY_ROWS.map(r => Number(r.total_rainfall ?? r.rainfall ?? 0));

            if (hourlyRainChart) hourlyRainChart.destroy();
            hourlyRainChart = new Chart(document.getElementById('chartHourlyRain'), {
                type: chartType,
                data: {
                    labels,
                    datasets: [{
                        label: 'Rainfall (mm)',
                        data: values,
                        borderColor: '#166534',
                        backgroundColor: chartType === 'bar' ? '#166534' : 'rgba(22, 101, 52, 0.15)',
                        fill: chartType === 'line',
                        tension: 0.3,
                        borderRadius: chartType === 'bar' ? 4 : 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }

        async function loadDailyWeather() {
            const deviceId = document.getElementById('deviceSelect').value || 1;
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            const search = document.getElementById('searchInput').value.trim();
            const loadIcon = document.getElementById('loadIcon');

            loadIcon.classList.add('fa-spin');

            try {
                const params = new URLSearchParams({
                    device_id: deviceId,
                    start_date: startDate,
                    end_date: endDate,
                    search: search
                });
                const res = await fetch('{{ route("tapora.weather.daily") }}?' + params.toString());
                const json = await res.json();

                if (!res.ok || !json.success) {
                    showErrorBanner(json.message || 'Gagal memuat data cuaca Tapora.');
                    renderWeatherData([]);
                    return;
                }

                renderWeatherData(json.data || []);
            } catch (e) {
                showErrorBanner('Gagal terhubung ke server.');
                renderWeatherData([]);
            } finally {
                loadIcon.classList.remove('fa-spin');
            }
        }

        function showErrorBanner(msg) {
            const banner = document.getElementById('statusBanner');
            banner.className = 'tp-status-banner error';
            banner.style.display = 'flex';
            document.getElementById('statusBannerText').innerHTML = `<strong>Perhatian:</strong> ${msg}`;
        }

        function renderWeatherData(rows) {
            CURRENT_DAILY_ROWS = rows || [];
            document.getElementById('tableRowCount').textContent = `${rows.length} baris data`;
            const tbody = document.getElementById('weatherTableBody');

            if (!rows.length) {
                tbody.innerHTML = '<tr><td colspan="12" class="text-center py-8 text-gray-400">Tidak ada data cuaca untuk filter yang dipilih.</td></tr>';
                updateKpis([]);
                updateCharts([]);
                return;
            }

            tbody.innerHTML = rows.map((r, i) => `
                <tr>
                    <td>${i + 1}</td>
                    <td class="font-semibold">${r.obs_date || '-'}</td>
                    <td>${r.day_name || '-'}</td>
                    <td class="text-num font-bold" style="color: #0d9488;">${fmtNum(r.total_rainfall, 1)}</td>
                    <td>${rainBadge(r.rain_category)}</td>
                    <td class="text-num">${fmtNum(r.avg_temp, 2)}</td>
                    <td class="text-num">${fmtNum(r.avg_humidity, 2)}</td>
                    <td class="text-num">${fmtNum(r.avg_pressure, 1)}</td>
                    <td class="text-num">${fmtNum(r.avg_wind_speed, 2)}</td>
                    <td>${r.wind_direction_code ? `${r.wind_direction_code} (${r.wind_direction_label || '-'})` : '-'}</td>
                    <td class="text-num">${fmtNum(r.avg_batt_voltage, 2)} / ${fmtNum(r.min_batt_voltage, 2)}</td>
                    <td class="text-num">${fmtNum(r.avg_battery_soc, 1)}% / ${fmtNum(r.min_battery_soc, 0)}%</td>
                </tr>
            `).join('');

            updateKpis(rows);
            updateCharts([...rows].reverse());
            updateCurrentWeatherFromDeviceAndRows(rows);
        }

        function exportTaporaExcel() {
            if (!CURRENT_DAILY_ROWS || !CURRENT_DAILY_ROWS.length) {
                alert('Tidak ada data cuaca untuk diexport.');
                return;
            }

            const deviceId = String(document.getElementById('deviceSelect').value || '1');
            const kebunName = getKebunName(deviceId, DEVICE_MAP[deviceId] || {});
            const startD = document.getElementById('startDate').value || '';
            const endD = document.getElementById('endDate').value || '';

            const data = CURRENT_DAILY_ROWS.map((r, i) => ({
                "NO": i + 1,
                "TANGGAL": r.obs_date || '-',
                "HARI": r.day_name || '-',
                "CURAH HUJAN (mm)": r.total_rainfall ?? 0,
                "KATEGORI HUJAN": r.rain_category || 'No data',
                "SUHU (°C)": r.avg_temp ?? null,
                "KELEMBABAN (%)": r.avg_humidity ?? null,
                "TEKANAN (hPa)": r.avg_pressure ?? null,
                "KEC. ANGIN (m/s)": r.avg_wind_speed ?? null,
                "ARAH ANGIN": r.wind_direction_code ? `${r.wind_direction_code} (${r.wind_direction_label || '-'})` : '-',
                "TEGANGAN AVG (V)": r.avg_batt_voltage ?? null,
                "TEGANGAN MIN (V)": r.min_batt_voltage ?? null,
                "SOC BATERAI AVG (%)": r.avg_battery_soc ?? null,
                "SOC BATERAI MIN (%)": r.min_battery_soc ?? null
            }));

            const ws = XLSX.utils.json_to_sheet(data);
            const headerStyle = {
                font: { bold: true, color: { rgb: "FFFFFFFF" } },
                fill: { fgColor: { rgb: "FF166534" } },
                alignment: { horizontal: "center", vertical: "center" }
            };
            const rowStyle = {
                font: { color: { rgb: "FF1E293B" } },
                border: { bottom: { style: "thin", color: { rgb: "FFE2E8F0" } } }
            };

            const range = XLSX.utils.decode_range(ws['!ref']);
            for (let C = range.s.c; C <= range.e.c; ++C) {
                const headAddr = XLSX.utils.encode_cell({ c: C, r: 0 });
                if (ws[headAddr]) ws[headAddr].s = headerStyle;
                for (let R = 1; R <= range.e.r; ++R) {
                    const cellAddr = XLSX.utils.encode_cell({ c: C, r: R });
                    if (ws[cellAddr]) ws[cellAddr].s = rowStyle;
                }
            }

            ws['!cols'] = [
                { wch: 5 }, { wch: 13 }, { wch: 12 }, { wch: 18 }, { wch: 16 },
                { wch: 12 }, { wch: 15 }, { wch: 15 }, { wch: 16 }, { wch: 24 },
                { wch: 16 }, { wch: 16 }, { wch: 18 }, { wch: 18 }
            ];

            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Cuaca Harian");
            const safeKebun = kebunName.replace(/[^a-zA-Z0-9_-]+/g, '_');
            XLSX.writeFile(wb, `Tapora_Cuaca_${safeKebun}_${startD}_sd_${endD}.xlsx`);
        }

        function updateKpis(rows) {
            const startD = document.getElementById('startDate').value;
            const endD = document.getElementById('endDate').value;
            document.getElementById('kpiPeriodRange').textContent = `${startD} s.d. ${endD} (${rows.length} hari)`;

            if (!rows.length) {
                document.getElementById('kpiTemp').innerHTML = '0,00 &deg;C';
                document.getElementById('kpiHum').textContent = '0,00%';
                document.getElementById('kpiPress').textContent = '0,0 hPa';
                document.getElementById('kpiWindDir').textContent = '-';
                document.getElementById('kpiWindSpeed').textContent = '0,00 m/s';
                document.getElementById('kpiBatt').textContent = '0,0%';
                document.getElementById('kpiBattSub').textContent = 'Avg Battery (0,00 V)';
                document.getElementById('kpiRain').textContent = '0,0 mm';
                document.getElementById('kpiRainSub').textContent = '0 hari hujan tercatat';
                return;
            }

            const n = rows.length;
            const totalRain = rows.reduce((s, r) => s + (Number(r.total_rainfall) || 0), 0);
            const rainyDays = rows.filter(r => (Number(r.total_rainfall) || 0) > 0).length;
            const avgTemp = rows.reduce((s, r) => s + (Number(r.avg_temp) || 0), 0) / n;
            const avgHum = rows.reduce((s, r) => s + (Number(r.avg_humidity) || 0), 0) / n;
            const avgWind = rows.reduce((s, r) => s + (Number(r.avg_wind_speed) || 0), 0) / n;
            const avgPress = rows.reduce((s, r) => s + (Number(r.avg_pressure) || 0), 0) / n;
            const avgSoc = rows.reduce((s, r) => s + (Number(r.avg_battery_soc) || 0), 0) / n;
            const avgVolt = rows.reduce((s, r) => s + (Number(r.avg_batt_voltage) || 0), 0) / n;
            const avgDeg = rows.reduce((s, r) => s + (Number(r.avg_wind_direction) || 0), 0) / n;

            // Hitung arah angin dominan berdasarkan wind_direction_code terbanyak
            const dirCounts = {};
            rows.forEach(r => {
                if (r.wind_direction_code) {
                    dirCounts[r.wind_direction_code] = (dirCounts[r.wind_direction_code] || 0) + 1;
                }
            });
            const dominantCode = Object.keys(dirCounts).sort((a, b) => dirCounts[b] - dirCounts[a])[0] || '';

            document.getElementById('kpiTemp').innerHTML = `${fmtNum(avgTemp, 2)} &deg;C`;
            document.getElementById('kpiHum').textContent = `${fmtNum(avgHum, 2)}%`;
            document.getElementById('kpiPress').textContent = `${fmtNum(avgPress, 1)} hPa`;
            document.getElementById('kpiWindDir').textContent = `${dominantCode ? dominantCode + ' ' : ''}${fmtNum(avgDeg, 1)}°`;
            document.getElementById('kpiWindSpeed').textContent = `${fmtNum(avgWind, 2)} m/s`;
            document.getElementById('kpiBatt').textContent = `${fmtNum(avgSoc, 1)}%`;
            document.getElementById('kpiBattSub').textContent = `Avg Battery (${fmtNum(avgVolt, 2)} V)`;
            document.getElementById('kpiRain').textContent = `${fmtNum(totalRain, 1)} mm`;
            document.getElementById('kpiRainSub').textContent = `${rainyDays} dari ${n} hari hujan`;
        }

        function updateCharts(chronologicalRows) {
            const labels = chronologicalRows.map(r => r.obs_date);

            if (rainfallChart) rainfallChart.destroy();
            rainfallChart = new Chart(document.getElementById('chartRainfall'), {
                type: 'bar',
                data: {
                    labels,
                    datasets: [{
                        label: 'Curah Hujan (mm)',
                        data: chronologicalRows.map(r => Number(r.total_rainfall) || 0),
                        backgroundColor: '#0d9488',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
                }
            });

            if (tempHumChart) tempHumChart.destroy();
            tempHumChart = new Chart(document.getElementById('chartTempHum'), {
                type: 'line',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Suhu Rata-rata (°C)',
                            data: chronologicalRows.map(r => Number(r.avg_temp) || 0),
                            borderColor: '#f97316',
                            backgroundColor: '#f97316',
                            tension: 0.3,
                            yAxisID: 'y'
                        },
                        {
                            label: 'Kelembaban (%)',
                            data: chronologicalRows.map(r => Number(r.avg_humidity) || 0),
                            borderColor: '#166534',
                            backgroundColor: '#166534',
                            tension: 0.3,
                            yAxisID: 'y1'
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } },
                    scales: {
                        y: { type: 'linear', position: 'left', title: { display: true, text: 'Suhu (°C)' } },
                        y1: { type: 'linear', position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'Kelembaban (%)' } }
                    }
                }
            });
        }

        document.addEventListener('DOMContentLoaded', async () => {
            await loadDevices();
            await Promise.all([loadDailyWeather(), loadHourlyWeather()]);

            document.getElementById('deviceSelect').addEventListener('change', () => {
                updateSelectedKebunBanner();
                loadDailyWeather();
                loadHourlyWeather();
            });
        });
    </script>
@endsection

