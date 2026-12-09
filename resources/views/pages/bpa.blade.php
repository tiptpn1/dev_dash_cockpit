@extends('layouts.app')

@section('title', 'Dashboard BPA')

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

        .bpa-container {
            width: 100%;
            min-height: 100vh;
            background: #f8fafc;
        }

        /* Header senada dengan /evaluasi-konsol-presensi */
        .bpa-header {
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

        .bpa-header-logo { width: 130px; height: 42px; display: flex; align-items: center; }
        .bpa-header-logo img { width: 100%; height: 100%; object-fit: contain; }
        .bpa-header-center { display: flex; flex-direction: column; align-items: center; text-align: center; gap: 2px; }
        .bpa-header-center h1 { font-size: 1.35rem; font-weight: 700; color: #166534; margin: 0; line-height: 1.2; }
        .bpa-header-center p { font-size: 0.78rem; color: #64748b; margin: 0; }
        .bpa-header-right img { height: 42px; width: auto; object-fit: contain; }

        /* Tabs */
        .bpa-tabs-wrapper {
            background: #ffffff;
            border-bottom: 1px solid #d1fae5;
            padding: 0 40px 0 72px;
            overflow-x: auto;
        }

        .bpa-tabs {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: max-content;
            padding: 10px 0;
        }

        .bpa-tab-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 9999px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #166534;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .bpa-tab-btn:hover { background: #dcfce7; border-color: #86efac; }
        .bpa-tab-btn.active { background: #166534; border-color: #166534; color: #ffffff; box-shadow: 0 4px 12px rgba(22, 101, 52, 0.25); }

        .bpa-content { max-width: 100%; padding: 22px 40px 48px; }

        @media (max-width: 1024px) {
            .bpa-header, .bpa-tabs-wrapper { padding-left: 64px; padding-right: 16px; }
            .bpa-content { padding: 16px; }
        }

        /* KPI Grid */
        .bpa-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 22px;
        }

        @media (max-width: 1200px) { .bpa-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 640px) { .bpa-kpi-grid { grid-template-columns: 1fr; } }

        .bpa-kpi-card {
            background: #ffffff;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            padding: 20px 22px;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
        }

        .bpa-kpi-card:hover { transform: translateY(-2px); box-shadow: 0 10px 20px rgba(15, 23, 42, 0.08); border-color: #166534; }
        .bpa-kpi-top { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 12px; }
        .bpa-kpi-icon { width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0; }
        .bpa-kpi-label { font-size: 0.74rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #64748b; }
        .bpa-kpi-val { font-size: 1.85rem; font-weight: 800; color: #0f172a; line-height: 1.15; }
        .bpa-kpi-sub { font-size: 0.78rem; color: #64748b; margin-top: 6px; }

        /* Charts */
        .bpa-charts-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 22px;
        }
        @media (max-width: 1100px) { .bpa-charts-grid { grid-template-columns: 1fr; } }

        .bpa-chart-box {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #d1fae5;
            padding: 18px 20px;
            box-shadow: 0 2px 6px rgba(22, 101, 52, 0.05);
        }

        .bpa-chart-box h3 {
            font-size: 0.94rem;
            font-weight: 700;
            color: #166534;
            margin: 0 0 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        /* Section Card & Tables */
        .bpa-section-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #d1fae5;
            border-left: 4px solid #166534;
            padding: 20px 24px;
            box-shadow: 0 2px 6px rgba(22, 101, 52, 0.06);
            margin-bottom: 22px;
        }

        .bpa-table-wrap { overflow: auto; max-height: 540px; }

        .bpa-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.82rem;
        }

        .bpa-table thead { position: sticky; top: 0; z-index: 10; }

        .bpa-table th {
            background: #166534;
            color: #ffffff;
            font-weight: 700;
            text-transform: uppercase;
            text-align: center !important;
            font-size: 0.71rem;
            letter-spacing: 0.04em;
            padding: 10px 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.22);
            border-right: 1px solid rgba(255, 255, 255, 0.22);
            white-space: nowrap;
        }

        .bpa-table thead tr.group-row th { background: #14532d; padding: 8px 10px; font-size: 0.72rem; }
        .bpa-table thead tr:last-child th { border-bottom: 2px solid #14532d; }
        .bpa-table th:last-child { border-right: 1px solid #14532d; }

        .bpa-table td {
            padding: 9px 12px;
            border-bottom: 1px solid #f1f5f9;
            border-right: 1px solid #eef2f6;
            color: #1e293b;
            vertical-align: top;
        }

        .bpa-table tbody td:nth-child(even) { background-color: rgba(241, 245, 249, 0.55); }
        .bpa-table td:last-child { border-right: none; }
        .bpa-table tbody tr:hover td { background-color: #ecfdf5 !important; }
        .bpa-table tbody tr.clickable-row { cursor: pointer; }
        .bpa-table tfoot td { background: #f1f5f9; font-weight: 800; color: #0f172a; border-top: 2px solid #cbd5e1; padding: 10px 12px; }

        .text-num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }

        /* Badges */
        .bpa-badge { display: inline-block; padding: 3px 9px; border-radius: 9999px; font-size: 0.72rem; font-weight: 700; white-space: nowrap; }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-teal { background: #ccfbf1; color: #0f766e; }
        .badge-orange { background: #ffedd5; color: #c2410c; }
        .badge-gray { background: #f1f5f9; color: #475569; }

        /* Inputs & Buttons */
        .bpa-input, .bpa-select {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.84rem;
            color: #1e293b;
            background: #ffffff;
            outline: none;
        }
        .bpa-input:focus, .bpa-select:focus { border-color: #166534; box-shadow: 0 0 0 3px rgba(22, 101, 52, 0.12); }

        .bpa-btn-primary {
            padding: 8px 16px;
            border-radius: 8px;
            background: #166534;
            color: #ffffff;
            font-size: 0.83rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }
        .bpa-btn-primary:hover { background: #14532d; }

        .bpa-btn-outline {
            padding: 7px 14px;
            border-radius: 8px;
            background: #ffffff;
            color: #166534;
            border: 1px solid #166534;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .bpa-btn-outline:hover { background: #f0fdf4; }

        /* Modal */
        .bpa-modal-backdrop {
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
        .bpa-modal-backdrop.open { display: flex; }
        .bpa-modal {
            background: #ffffff;
            border-radius: 16px;
            width: 100%;
            max-width: 92vw;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
    </style>
@endsection

@section('content')
    <div class="bpa-container">
        <!-- Header -->
        <header class="bpa-header">
            <div class="bpa-header-logo">
                <img src="{{ asset('danantara.png') }}" alt="Danantara">
            </div>
            <div class="bpa-header-center">
                <h1>Dashboard Kapabilitas Monitoring Langsung HO atas Proses Bisnis Kebun (L1&ndash;L4)</h1>
                <p>Berdasarkan Data BPA (Business Process Architecture)</p>
            </div>
            <div class="bpa-header-right">
                <img src="{{ asset('ptpn1.png') }}" alt="PTPN 1">
            </div>
        </header>

        <!-- Tab Navigation -->
        <div class="bpa-tabs-wrapper">
            <div class="bpa-tabs">
                <button type="button" class="bpa-tab-btn active" data-tab="SUMMARY" onclick="switchBpaTab('SUMMARY')">
                    <i class="fas fa-chart-pie"></i>
                    <span>Executive Summary</span>
                </button>
                <button type="button" class="bpa-tab-btn" data-tab="EXPLORE" onclick="switchBpaTab('EXPLORE')">
                    <i class="fas fa-sitemap"></i>
                    <span>Eksplorasi Proses (L1&ndash;L4)</span>
                </button>
                <button type="button" class="bpa-tab-btn" data-tab="APPS" onclick="switchBpaTab('APPS')">
                    <i class="fas fa-laptop-code"></i>
                    <span>Peta Aplikasi Monitoring</span>
                </button>
            </div>
        </div>

        <main class="bpa-content">
            <!-- TAB 1: EXECUTIVE SUMMARY (Slide 1 - 5 Dinamis dari DB BPA) -->
            <section id="tab-panel-SUMMARY" class="bpa-tab-panel">
                <!-- SLIDE 1: RINGKASAN EKSEKUTIF -->
                <div class="mb-3 flex items-center justify-between flex-wrap gap-2">
                    <div>
                        <span class="bpa-badge badge-green mb-1">I &bull; RINGKASAN EKSEKUTIF</span>
                        <h2 class="text-lg font-extrabold text-slate-900 m-0">
                            Seluruh proses Kebun dapat dimonitor langsung oleh HO; {{ number_format($kpis['kebun_potensial'], 0, ',', '.') }} proses belum memiliki aplikasi pendukung
                        </h2>
                    </div>
                </div>

                <!-- 4 KPI Cards -->
                <div class="bpa-kpi-grid">
                    <div class="bpa-kpi-card" onclick="jumpToExplore('ALL', 'ALL')">
                        <div class="bpa-kpi-top">
                            <div class="bpa-kpi-icon" style="background: #dcfce7; color: #166534;"><i class="fas fa-layer-group"></i></div>
                            <span class="bpa-badge badge-green">{{ $kpis['total_l1'] }} L1</span>
                        </div>
                        <div class="bpa-kpi-label">Total Proses Bisnis L4</div>
                        <div class="bpa-kpi-val">{{ number_format($kpis['total_l4'], 0, ',', '.') }}</div>
                        <div class="bpa-kpi-sub">Seluruh kategori proses L1&ndash;L4</div>
                    </div>

                    <div class="bpa-kpi-card" onclick="jumpToExplore('1', 'ALL')">
                        <div class="bpa-kpi-top">
                            <div class="bpa-kpi-icon" style="background: #ccfbf1; color: #0d9488;"><i class="fas fa-seedling"></i></div>
                            <span class="bpa-badge badge-teal">{{ number_format($kpis['kebun_pct'], 1, ',', '.') }}% dari L4</span>
                        </div>
                        <div class="bpa-kpi-label">Proses Dikerjakan di Kebun</div>
                        <div class="bpa-kpi-val">{{ number_format($kpis['kebun_total'], 0, ',', '.') }}</div>
                        <div class="bpa-kpi-sub">100% dapat dimonitor langsung HO ({{ number_format($kpis['kebun_monitored_ho'], 0, ',', '.') }})</div>
                    </div>

                    <div class="bpa-kpi-card" onclick="jumpToExplore('1', 'HAS_APP')">
                        <div class="bpa-kpi-top">
                            <div class="bpa-kpi-icon" style="background: #dcfce7; color: #166534;"><i class="fas fa-check-circle"></i></div>
                            <span class="bpa-badge badge-green">{{ number_format($kpis['kebun_supported'], 0, ',', '.') }} Proses</span>
                        </div>
                        <div class="bpa-kpi-label">Proses Kebun dapat dimonitor Langsung HO</div>
                        <div class="bpa-kpi-val" style="color: #166534;">{{ number_format($kpis['kebun_supported_pct'], 1, ',', '.') }}%</div>
                        <div class="bpa-kpi-sub">{{ number_format($kpis['kebun_supported'], 0, ',', '.') }} dari {{ number_format($kpis['kebun_total'], 0, ',', '.') }} proses kebun</div>
                    </div>

                    <div class="bpa-kpi-card" onclick="jumpToExplore('1', 'POTENSIAL')">
                        <div class="bpa-kpi-top">
                            <div class="bpa-kpi-icon" style="background: #ffedd5; color: #f97316;"><i class="fas fa-exclamation-triangle"></i></div>
                            <span class="bpa-badge badge-orange">{{ number_format($kpis['kebun_potensial'], 0, ',', '.') }} Proses</span>
                        </div>
                        <div class="bpa-kpi-label">Potensial (Perlu Pengembangan App)</div>
                        <div class="bpa-kpi-val" style="color: #c2410c;">{{ number_format($kpis['kebun_potensial_pct'], 1, ',', '.') }}%</div>
                        <div class="bpa-kpi-sub">{{ number_format($kpis['kebun_potensial'], 0, ',', '.') }} dari {{ number_format($kpis['kebun_supported'], 0, ',', '.') }} proses kebun</div>
                    </div>
                </div>

                <!-- 3 Insight Cards (Slide 1) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="p-4 rounded-xl bg-white border border-gray-200 shadow-sm" style="border-top: 3px solid #166534;">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-6 h-6 rounded-full text-xs font-bold text-white flex items-center justify-center" style="background: #166534;">1</span>
                            <span class="font-bold text-sm text-slate-900">Kebun siap dimonitor terpusat</span>
                        </div>
                        <p class="text-xs text-gray-600 m-0 leading-relaxed">
                            <strong>{{ number_format($kpis['kebun_supported'], 0, ',', '.') }}</strong> proses Kebun (<strong>{{ number_format($kpis['kebun_supported_pct'], 1, ',', '.') }}%</strong>) sudah tercatat di aplikasi (dominan DFARM), sehingga HO dapat memantau tanpa perantara Regional.
                        </p>
                    </div>
                    <div class="p-4 rounded-xl bg-white border border-gray-200 shadow-sm" style="border-top: 3px solid #f97316;">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-6 h-6 rounded-full text-xs font-bold text-white flex items-center justify-center" style="background: #f97316;">2</span>
                            <span class="font-bold text-sm text-slate-900">Gap terkonsentrasi di dua area</span>
                        </div>
                        <p class="text-xs text-gray-600 m-0 leading-relaxed">
                            <strong>{{ $kpis['gap_concentrated_pct'] }}%</strong> dari {{ number_format($kpis['kebun_potensial'], 0, ',', '.') }} proses Potensial dapat di-cover dengan aplikasi <strong>On Farm ({{ $kpis['on_farm_potensial'] }} proses)</strong> dan <strong>Bisnis Non-Komoditas ({{ $kpis['non_kom_potensial'] }} proses)</strong>.
                        </p>
                    </div>
                    <div class="p-4 rounded-xl bg-white border border-gray-200 shadow-sm" style="border-top: 3px solid #0d9488;">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-6 h-6 rounded-full text-xs font-bold text-white flex items-center justify-center" style="background: #0d9488;">3</span>
                            <span class="font-bold text-sm text-slate-900">Penutupan gap bertumpu pada perluasan app</span>
                        </div>
                        <p class="text-xs text-gray-600 m-0 leading-relaxed">
                            Prioritas 1 memperluas DFARM, Aplikasi Manajemen Aset &amp; HRIS yang sudah ada; Prioritas 2 menyiapkan aplikasi Manajemen Bisnis Non-Komoditas.
                        </p>
                    </div>
                </div>

                <!-- SLIDE 2: PROSES KEBUN PER L1 + YANG PERLU DIPERHATIKAN -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
                    <div class="bpa-chart-box lg:col-span-2 mb-0">
                        <h3>
                            <span><i class="fas fa-chart-bar mr-1.5"></i> II. Proses Kebun per L1 &amp; Status Aplikasi</span>
                            <span class="text-xs font-normal text-gray-500">Klik bar untuk rincian L4</span>
                        </h3>
                        <div style="height: 320px; position: relative;">
                            <canvas id="chartL1Kebun"></canvas>
                        </div>
                    </div>
                    <div class="bpa-section-card mb-0 flex flex-col justify-between" style="border-left-color: #f97316; border-color: #fed7aa;">
                        <div>
                            <div class="font-bold text-base mb-3" style="color: #c2410c;">
                                <i class="fas fa-exclamation-circle mr-1.5"></i>Yang Perlu Diperhatikan
                            </div>
                            <div class="space-y-3">
                                <div class="p-3 rounded-lg cursor-pointer transition" style="background: #f0fdf4; border: 1px solid #bbf7d0;" onclick="openDrilldownByL1Kebun(2, 'On Farm')">
                                    <div class="font-bold text-xs" style="color: #166534;">On Farm (L1 2)</div>
                                    <div class="text-xs text-gray-700 mt-1">
                                        Proses Kebun terbesar (<strong>{{ number_format($kpis['on_farm_total'], 0, ',', '.') }}</strong>); <strong>{{ $kpis['on_farm_potensial_pct'] }}%</strong> ({{ $kpis['on_farm_potensial'] }} proses) masih Potensial.
                                    </div>
                                </div>
                                <div class="p-3 rounded-lg cursor-pointer transition" style="background: #fff7ed; border: 1px solid #fed7aa;" onclick="openDrilldownByL1Kebun(8, 'Bisnis Non-Komoditas')">
                                    <div class="font-bold text-xs" style="color: #c2410c;">Bisnis Non-Komoditas (L1 8)</div>
                                    <div class="text-xs text-gray-700 mt-1">
                                        Seluruhnya (<strong>{{ $kpis['non_kom_potensial'] }} proses</strong>) belum memiliki aplikasi monitoring.
                                    </div>
                                </div>
                                <div class="p-3 rounded-lg cursor-pointer transition" style="background: #f0fdfa; border: 1px solid #99f6e4;" onclick="openDrilldownByL1Kebun(11, 'Human Capital')">
                                    <div class="font-bold text-xs" style="color: #0f766e;">Human Capital (L1 11)</div>
                                    <div class="text-xs text-gray-700 mt-1">
                                        Hanya <strong>{{ $kpis['hc_kebun_potensial'] }} proses</strong> Potensial, pada L2 Kompensasi dan Benefit.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="text-xs text-gray-400 mt-3">* Klik kotak di atas untuk melihat rincian proses L4-nya.</div>
                    </div>
                </div>

                <!-- SLIDE 3: TABEL PROSES POTENSIAL PER L2 -->
                <div class="bpa-section-card">
                    <div class="flex items-center justify-between flex-wrap gap-2 mb-3">
                        <div>
                            <div class="font-bold text-base" style="color: #166534;">
                                <i class="fas fa-clipboard-list mr-2"></i>III. {{ number_format($kpis['kebun_potensial'], 0, ',', '.') }} Proses Potensial Tersebar di {{ count($l2GapStats) }} Proses L2
                            </div>
                            <div class="text-xs text-gray-500 mt-0.5">Klik baris L2 untuk melihat daftar proses L4 &amp; keterangannya</div>
                        </div>
                        <div class="flex gap-2 flex-wrap text-xs">
                            <span class="bpa-badge badge-green">On Farm ({{ $kpis['on_farm_potensial'] }})</span>
                            <span class="bpa-badge badge-orange">Non-Komoditas ({{ $kpis['non_kom_potensial'] }})</span>
                            <span class="bpa-badge badge-teal">Human Capital ({{ $kpis['hc_kebun_potensial'] }})</span>
                        </div>
                    </div>
                    <div class="bpa-table-wrap">
                        <table class="bpa-table">
                            <thead>
                                <tr class="group-row">
                                    <th rowspan="2" style="vertical-align: middle;">No</th>
                                    <th rowspan="2" style="vertical-align: middle;">Kode L2</th>
                                    <th rowspan="2" style="vertical-align: middle;">Nama Proses L2</th>
                                    <th colspan="3">Proses L4 Kebun</th>
                                    <th rowspan="2" style="vertical-align: middle;">Arahan Aplikasi</th>
                                </tr>
                                <tr>
                                    <th>Total Kebun</th>
                                    <th>Sudah Ada App</th>
                                    <th>Potensial (N/A)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $sumK = 0; $sumS = 0; $sumP = 0; @endphp
                                @foreach ($l2GapStats as $idx => $g)
                                    @php
                                        $sumK += $g['total_kebun'];
                                        $sumS += $g['supported'];
                                        $sumP += $g['potensial'];
                                        $badgeCls = $g['arahan'] === 'DFARM' ? 'badge-green' : ($g['arahan'] === 'HRIS' ? 'badge-teal' : 'badge-orange');
                                    @endphp
                                    <tr class="clickable-row" onclick="openDrilldownByL2('{{ $g['kode_l2'] }}', true)">
                                        <td class="text-center">{{ $idx + 1 }}</td>
                                        <td class="font-mono font-bold text-center">{{ $g['kode_l2'] }}</td>
                                        <td class="font-semibold">{{ $g['nama_l2'] }}</td>
                                        <td class="text-num">{{ number_format($g['total_kebun'], 0, ',', '.') }}</td>
                                        <td class="text-num">{{ number_format($g['supported'], 0, ',', '.') }}</td>
                                        <td class="text-num font-bold" style="color: #c2410c;">{{ number_format($g['potensial'], 0, ',', '.') }}</td>
                                        <td class="text-center"><span class="bpa-badge {{ $badgeCls }}">{{ $g['arahan'] }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3">TOTAL ({{ count($l2GapStats) }} Proses L2 Potensial)</td>
                                    <td class="text-num">{{ number_format($sumK, 0, ',', '.') }}</td>
                                    <td class="text-num">{{ number_format($sumS, 0, ',', '.') }}</td>
                                    <td class="text-num" style="color: #c2410c;">{{ number_format($sumP, 0, ',', '.') }}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- SLIDE 4: DFARM MENJADI TULANG PUNGGUNG MONITORING -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">
                    <div class="bpa-chart-box lg:col-span-2 mb-0">
                        <h3>
                            <span><i class="fas fa-laptop-code mr-1.5" style="color: #0d9488;"></i> IV. DFARM Menjadi Tulang Punggung Monitoring ({{ number_format($kpis['kebun_supported'], 0, ',', '.') }} Proses)</span>
                            <span class="text-xs font-normal text-gray-500">Klik bar untuk rincian L4</span>
                        </h3>
                        <div style="height: 310px; position: relative;">
                            <canvas id="chartAppFamily"></canvas>
                        </div>
                    </div>
                    <div class="bpa-section-card mb-0 flex flex-col justify-between" style="border-left-color: #0d9488; border-color: #99f6e4;">
                        <div class="space-y-3">
                            <div class="font-bold text-base" style="color: #0f766e;">
                                <i class="fas fa-server mr-1.5"></i>Ringkasan Keluarga Aplikasi
                            </div>
                            <div class="p-3 rounded-lg cursor-pointer" style="background: #f0fdf4; border: 1px solid #bbf7d0;" onclick="openDrilldownByAppFamily('DFARM')">
                                <div class="text-2xl font-extrabold" style="color: #166534;">{{ $kpis['dfarm_pct'] }}%</div>
                                <div class="text-xs text-gray-700 mt-0.5">
                                    Proses Kebun yang didukung aplikasi berjalan di <strong>DFARM</strong> (<strong>{{ number_format($kpis['dfarm_count'], 0, ',', '.') }}</strong> dari {{ number_format($kpis['kebun_supported'], 0, ',', '.') }}).
                                </div>
                            </div>
                            <div class="p-3 rounded-lg" style="background: #fff7ed; border: 1px solid #fed7aa;">
                                <div class="text-xl font-extrabold" style="color: #c2410c;">{{ $kpis['on_farm_potensial'] }} Proses</div>
                                <div class="text-xs text-gray-700 mt-0.5">
                                    On Farm Potensial dapat ditutup dengan memperluas modul DFARM yang sudah dipakai Kebun.
                                </div>
                            </div>
                            <div class="p-3 rounded-lg {{ $kpis['sap_kebun_count'] > 0 ? 'cursor-pointer' : '' }}" style="background: #f8fafc; border: 1px solid #e2e8f0;" @if($kpis['sap_kebun_count'] > 0) onclick="openDrilldownByAppFamily('SAP')" @endif>
                                <div class="font-bold text-xs text-slate-800">SAP{{ $kpis['sap_kebun_count'] > 0 ? ' (' . $kpis['sap_kebun_count'] . ' Proses Kebun)' : '' }}</div>
                                <div class="text-xs text-gray-600 mt-0.5">
                                    @if ($kpis['sap_kebun_count'] > 0)
                                        {{ $kpis['sap_kebun_count'] }} proses tercatat dimonitor di SAP (panen Tembakau &amp; Kayu yang belum terakomodir di DFARM).
                                    @endif
                                    Aplikasi SAP tetap menjadi core data.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SLIDE 5: REKOMENDASI & PRIORITAS + PELUANG LANJUTAN -->
                <div class="bpa-section-card">
                    <div class="font-bold text-base mb-3" style="color: #166534;">
                        <i class="fas fa-tasks mr-2"></i>V. Rekomendasi &amp; Prioritas Penutupan {{ number_format($kpis['kebun_potensial'], 0, ',', '.') }} Proses Potensial
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="p-4 rounded-xl cursor-pointer transition" style="background: #f0fdf4; border: 1px solid #bbf7d0;" onclick="openDrilldownByL1Kebun(2, 'On Farm')">
                            <span class="bpa-badge badge-green mb-2">P1 &bull; {{ $kpis['on_farm_potensial'] }} Proses &bull; {{ $kpis['on_farm_l2_count'] }} L2</span>
                            <div class="font-bold text-sm text-slate-900 mb-1">Perluas DFARM untuk On Farm</div>
                            <p class="text-xs text-gray-600 m-0">Tambah modul/fitur DFARM untuk Pembibitan, TTI/Konversi, Infrastruktur Kebun, dan Panen.</p>
                        </div>
                        <div class="p-4 rounded-xl cursor-pointer transition" style="background: #f0fdfa; border: 1px solid #99f6e4;" onclick="openDrilldownByL2('11.7', true)">
                            <span class="bpa-badge badge-teal mb-2">P1 &bull; {{ $kpis['hc_kebun_potensial'] }} Proses &bull; L2 11.7</span>
                            <div class="font-bold text-sm text-slate-900 mb-1">Lengkapi HRIS: Kompensasi &amp; Benefit</div>
                            <p class="text-xs text-gray-600 m-0">Aktifkan fungsi Kompensasi dan Benefit Kebun pada HRIS yang sudah berjalan (quick win SDM).</p>
                        </div>
                        <div class="p-4 rounded-xl cursor-pointer transition" style="background: #fff7ed; border: 1px solid #fed7aa;" onclick="openDrilldownByL1Kebun(8, 'Bisnis Non-Komoditas')">
                            <span class="bpa-badge badge-orange mb-2">P2 &bull; {{ $kpis['non_kom_potensial'] }} Proses &bull; {{ $kpis['non_kom_l2_count'] }} L2</span>
                            <div class="font-bold text-sm text-slate-900 mb-1">Aplikasi Bisnis Non-Komoditas</div>
                            <p class="text-xs text-gray-600 m-0">Susun kebutuhan &amp; pengadaan aplikasi untuk Akomodasi, Agrowisata, F&amp;B, Pemasaran, Kemitraan, dan Kinerja.</p>
                        </div>
                        <div class="p-4 rounded-xl" style="background: #f8fafc; border: 1px solid #cbd5e1;">
                            <span class="bpa-badge badge-gray mb-2">P3 &bull; Seluruh {{ number_format($kpis['kebun_total'], 0, ',', '.') }} Proses</span>
                            <div class="font-bold text-sm text-slate-900 mb-1">Tata Kelola Data Aplikasi</div>
                            <p class="text-xs text-gray-600 m-0">Bakukan nama aplikasi dan tetapkan pemilik data per L2 sebagai dasar dashboard monitoring HO.</p>
                        </div>
                    </div>
                </div>

                <!-- Peluang Lanjutan Non-Kebun & Langkah Berikutnya -->
                <div class="bpa-section-card" style="border-left-color: #0d9488; border-color: #99f6e4;">
                    <div class="font-bold text-base mb-1" style="color: #0f766e;">
                        <i class="fas fa-lightbulb mr-2"></i>Peluang Lanjutan (Non-Kebun): {{ number_format($kpis['non_kebun_ho_potensial'], 0, ',', '.') }} Proses Dapat Dimonitor HO (Aplikasi N/A)
                    </div>
                    <p class="text-xs text-gray-600 mb-3">Di luar proses kebun, proses berikut juga memiliki kapabilitas monitoring langsung oleh HO namun aplikasinya masih N/A (klik untuk melihat rincian L4):</p>
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach ($nonKebunGapStats as $nk)
                            <button type="button" onclick="openDrilldownNonKebunGap('{{ $nk['kode_l1'] }}')"
                                class="px-3 py-1.5 rounded-lg text-xs font-semibold border transition cursor-pointer"
                                style="background: #f0fdfa; border-color: #99f6e4; color: #0f766e;">
                                {{ $nk['kode_l1'] }}. {{ $nk['nama_l1'] }}: <strong>{{ $nk['count'] }}</strong>
                            </button>
                        @endforeach
                    </div>
                    <div class="pt-3 border-t border-teal-100 grid grid-cols-1 md:grid-cols-4 gap-3 text-xs text-gray-700">
                        <div><strong>1.</strong> Tetapkan PIC &amp; target penutupan gap P1 (DFARM &amp; HRIS).</div>
                        <div><strong>2.</strong> Mulai kajian kebutuhan &amp; pengadaan aplikasi Non-Komoditas (P2).</div>
                        <div><strong>3.</strong> Pantau cakupan aplikasi per L2 secara berkala di dashboard HO ini.</div>
                        <div><strong>4.</strong> Lanjutkan pemetaan {{ number_format($kpis['non_kebun_ho_potensial'], 0, ',', '.') }} proses non-Kebun (HC &amp; TI).</div>
                    </div>
                </div>
            </section>

            <!-- TAB 2: EKSPLORASI PROSES L1-L4 -->
            <section id="tab-panel-EXPLORE" class="bpa-tab-panel" style="display: none;">
                <div class="bpa-section-card" style="margin-bottom: 18px;">
                    <div class="flex flex-wrap items-end gap-3">
                        <div class="flex flex-col" style="min-width: 220px;">
                            <label class="text-xs font-bold text-gray-600 mb-1">Kategori L1</label>
                            <select id="expL1" class="bpa-select" onchange="onExploreL1Change()">
                                <option value="ALL">Semua L1 ({{ $kpis['total_l1'] }})</option>
                                @foreach ($l1Options as $k1 => $n1)
                                    <option value="{{ $k1 }}">{{ $k1 }}. {{ $n1 }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex flex-col" style="min-width: 240px;">
                            <label class="text-xs font-bold text-gray-600 mb-1">Proses L2</label>
                            <select id="expL2" class="bpa-select" onchange="applyExploreFilters(true)">
                                <option value="ALL">Semua L2</option>
                            </select>
                        </div>
                        <div class="flex flex-col" style="min-width: 150px;">
                            <label class="text-xs font-bold text-gray-600 mb-1">Aktivitas Kebun</label>
                            <select id="expKebun" class="bpa-select" onchange="applyExploreFilters(true)">
                                <option value="ALL">Semua</option>
                                <option value="1">Ya (Kebun)</option>
                                <option value="0">Non-Kebun</option>
                            </select>
                        </div>
                        <div class="flex flex-col" style="min-width: 180px;">
                            <label class="text-xs font-bold text-gray-600 mb-1">Status Aplikasi</label>
                            <select id="expStatus" class="bpa-select" onchange="applyExploreFilters(true)">
                                <option value="ALL">Semua Status</option>
                                <option value="HAS_APP">Sudah Ada Aplikasi</option>
                                <option value="POTENSIAL">Potensial (N/A)</option>
                            </select>
                        </div>
                        <div class="flex flex-col flex-1" style="min-width: 220px;">
                            <label class="text-xs font-bold text-gray-600 mb-1">Pencarian</label>
                            <input type="text" id="expSearch" class="bpa-input" placeholder="Cari kode L4, nama proses, aplikasi..." oninput="applyExploreFilters(true)">
                        </div>
                        <div class="flex gap-2">
                            <button type="button" class="bpa-btn-outline" onclick="resetExploreFilters()">
                                <i class="fas fa-undo"></i> Reset
                            </button>
                            <button type="button" class="bpa-btn-primary" onclick="exportExploreExcel()">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </button>
                        </div>
                    </div>
                </div>

                <div class="bpa-section-card">
                    <div class="flex items-center justify-between flex-wrap gap-2 mb-3">
                        <div id="exploreCountLabel" class="text-xs font-bold text-gray-600">0 proses</div>
                        <div class="flex items-center gap-2 text-xs">
                            <button type="button" id="expPrevBtn" class="bpa-btn-outline" style="padding: 4px 10px;" onclick="changeExplorePage(-1)">Prev</button>
                            <span id="expPageInfo" class="font-semibold text-gray-600">Hal 1</span>
                            <button type="button" id="expNextBtn" class="bpa-btn-outline" style="padding: 4px 10px;" onclick="changeExplorePage(1)">Next</button>
                        </div>
                    </div>
                    <div class="bpa-table-wrap">
                        <table class="bpa-table">
                            <thead>
                                <tr class="group-row">
                                    <th rowspan="2" style="vertical-align: middle;">No</th>
                                    <th colspan="4">Hierarki Proses Bisnis</th>
                                    <th colspan="4">Kapabilitas Monitoring &amp; Aplikasi</th>
                                </tr>
                                <tr>
                                    <th>L1</th>
                                    <th>L2</th>
                                    <th>Kode L4</th>
                                    <th>Nama Proses L4</th>
                                    <th>Aktivitas Kebun</th>
                                    <th>Monitor HO</th>
                                    <th>Aplikasi Monitoring</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody id="exploreTableBody"></tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- TAB 3: PETA APLIKASI MONITORING -->
            <section id="tab-panel-APPS" class="bpa-tab-panel" style="display: none;">
                <div class="bpa-section-card">
                    <div class="flex items-center justify-between flex-wrap gap-2 mb-3">
                        <div>
                            <div class="font-bold text-base" style="color: #166534;">
                                <i class="fas fa-laptop-code mr-2"></i>Daftar Aplikasi Monitoring ({{ count($appDetailStats) }} Aplikasi)
                            </div>
                            <div class="text-xs text-gray-500 mt-0.5">Klik baris aplikasi untuk melihat seluruh proses L4 yang didukung</div>
                        </div>
                    </div>
                    <div class="bpa-table-wrap">
                        <table class="bpa-table">
                            <thead>
                                <tr class="group-row">
                                    <th rowspan="2" style="vertical-align: middle;">No</th>
                                    <th rowspan="2" style="vertical-align: middle;">Aplikasi Monitoring</th>
                                    <th rowspan="2" style="vertical-align: middle;">Keluarga Aplikasi</th>
                                    <th colspan="3">Jumlah Proses L4</th>
                                </tr>
                                <tr>
                                    <th>Kebun</th>
                                    <th>Non-Kebun</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($appDetailStats as $idx => $app)
                                    <tr class="clickable-row" onclick="openDrilldownByApp('{{ addslashes($app['name']) }}')">
                                        <td class="text-center">{{ $idx + 1 }}</td>
                                        <td class="font-bold">{{ $app['name'] }}</td>
                                        <td><span class="bpa-badge badge-teal">{{ $app['family'] }}</span></td>
                                        <td class="text-num font-bold" style="color: #166534;">{{ number_format($app['kebun'], 0, ',', '.') }}</td>
                                        <td class="text-num">{{ number_format($app['non_kebun'], 0, ',', '.') }}</td>
                                        <td class="text-num font-bold">{{ number_format($app['total'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Modal Drill-Down Proses L4 -->
    <div id="bpaModalBackdrop" class="bpa-modal-backdrop" onclick="if(event.target === this) closeBpaModal()">
        <div class="bpa-modal">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 bg-gray-50">
                <div>
                    <h3 id="bpaModalTitle" class="text-base font-extrabold m-0" style="color: #166534;">Rincian Proses L4</h3>
                    <p id="bpaModalSub" class="text-xs text-gray-500 mt-0.5 mb-0"></p>
                </div>
                <button type="button" onclick="closeBpaModal()" class="text-gray-400 hover:text-red-500 bg-transparent border-0 cursor-pointer text-lg">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="px-6 py-3 border-b border-gray-100 flex items-center justify-between flex-wrap gap-3">
                <input type="text" id="bpaModalSearch" class="bpa-input" style="width: 280px;" placeholder="Cari kode / nama L4 / aplikasi..." oninput="renderBpaModalTable()">
                <div class="flex items-center gap-3">
                    <span id="bpaModalCount" class="text-xs font-semibold text-gray-500">0 proses</span>
                    <button type="button" class="bpa-btn-primary" style="padding: 6px 12px; font-size: 0.78rem;" onclick="exportModalExcel()">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </button>
                </div>
            </div>
            <div class="bpa-table-wrap px-6 pb-5" style="flex: 1;">
                <table class="bpa-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>L2</th>
                            <th>Kode L4</th>
                            <th>Nama Proses L4</th>
                            <th>Kebun</th>
                            <th>Aplikasi</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody id="bpaModalBody"></tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx-js-style@1.2.0/dist/xlsx.bundle.js"></script>
    <script>
        const BPA_ROWS = @json($bpaRows);
        const L1_KEBUN_STATS = @json($l1KebunStats);
        const APP_FAMILY_STATS = @json($appFamilyStats);
        const L2_OPTIONS = @json($l2Options);

        let exploreFiltered = [];
        let explorePage = 1;
        const EXPLORE_PER_PAGE = 50;

        let modalBaseRows = [];
        let modalFilteredRows = [];

        function switchBpaTab(tabName) {
            document.querySelectorAll('.bpa-tab-btn').forEach(b => b.classList.toggle('active', b.dataset.tab === tabName));
            document.querySelectorAll('.bpa-tab-panel').forEach(p => {
                p.style.display = (p.id === 'tab-panel-' + tabName) ? 'block' : 'none';
            });
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function jumpToExplore(kebunVal, statusVal) {
            document.getElementById('expL1').value = 'ALL';
            onExploreL1Change(false);
            document.getElementById('expKebun').value = kebunVal;
            document.getElementById('expStatus').value = statusVal;
            document.getElementById('expSearch').value = '';
            applyExploreFilters(true);
            switchBpaTab('EXPLORE');
        }

        function onExploreL1Change(triggerFilter = true) {
            const l1Val = document.getElementById('expL1').value;
            const l2Select = document.getElementById('expL2');
            const matchingL2 = (l1Val === 'ALL')
                ? L2_OPTIONS
                : L2_OPTIONS.filter(x => String(x.kode_l1) === String(l1Val));

            l2Select.innerHTML = '<option value="ALL">Semua L2</option>' +
                matchingL2.map(x => `<option value="${x.kode_l2}">${x.kode_l2} - ${x.nama_l2}</option>`).join('');

            if (triggerFilter) applyExploreFilters(true);
        }

        function resetExploreFilters() {
            document.getElementById('expL1').value = 'ALL';
            onExploreL1Change(false);
            document.getElementById('expKebun').value = 'ALL';
            document.getElementById('expStatus').value = 'ALL';
            document.getElementById('expSearch').value = '';
            applyExploreFilters(true);
        }

        function applyExploreFilters(resetPage = false) {
            if (resetPage) explorePage = 1;

            const l1 = document.getElementById('expL1').value;
            const l2 = document.getElementById('expL2').value;
            const kb = document.getElementById('expKebun').value;
            const st = document.getElementById('expStatus').value;
            const q = document.getElementById('expSearch').value.trim().toLowerCase();

            exploreFiltered = BPA_ROWS.filter(r => {
                if (l1 !== 'ALL' && String(r.k1) !== String(l1)) return false;
                if (l2 !== 'ALL' && String(r.k2) !== String(l2)) return false;
                if (kb !== 'ALL' && String(r.kb) !== String(kb)) return false;
                if (st === 'HAS_APP' && r.has_app !== 1) return false;
                if (st === 'POTENSIAL' && r.has_app !== 0) return false;
                if (q) {
                    const hay = `${r.k4} ${r.n4 || ''} ${r.app || ''} ${r.ket || ''} ${r.n2 || ''}`.toLowerCase();
                    if (!hay.includes(q)) return false;
                }
                return true;
            });

            renderExploreTable();
        }

        function renderExploreTable() {
            const total = exploreFiltered.length;
            const totalPages = Math.max(1, Math.ceil(total / EXPLORE_PER_PAGE));
            if (explorePage > totalPages) explorePage = totalPages;

            const start = (explorePage - 1) * EXPLORE_PER_PAGE;
            const slice = exploreFiltered.slice(start, start + EXPLORE_PER_PAGE);

            document.getElementById('exploreCountLabel').textContent = `Menampilkan ${total === 0 ? 0 : start + 1}–${Math.min(start + EXPLORE_PER_PAGE, total)} dari ${total.toLocaleString('id-ID')} proses`;
            document.getElementById('expPageInfo').textContent = `Hal ${explorePage} / ${totalPages}`;
            document.getElementById('expPrevBtn').disabled = explorePage <= 1;
            document.getElementById('expNextBtn').disabled = explorePage >= totalPages;

            const tbody = document.getElementById('exploreTableBody');
            if (!slice.length) {
                tbody.innerHTML = '<tr><td colspan="9" class="text-center py-8 text-gray-400">Tidak ada proses yang cocok dengan filter.</td></tr>';
                return;
            }

            tbody.innerHTML = slice.map((r, i) => `
                <tr>
                    <td class="text-center">${start + i + 1}</td>
                    <td>${r.k1}. ${r.n1}</td>
                    <td>${r.k2} ${r.n2}</td>
                    <td class="font-mono font-semibold">${r.k4}</td>
                    <td>${r.n4 || '-'}</td>
                    <td class="text-center">${r.kb ? '<span class="bpa-badge badge-green">Ya</span>' : '<span class="bpa-badge badge-gray">Tidak</span>'}</td>
                    <td class="text-center">${r.ho ? '<span class="bpa-badge badge-teal">Ya</span>' : '<span class="bpa-badge badge-gray">-</span>'}</td>
                    <td>${r.has_app ? `<span class="bpa-badge badge-green">${r.app}</span>` : '<span class="bpa-badge badge-orange">N/A (Potensial)</span>'}</td>
                    <td class="text-xs text-gray-600" style="min-width: 240px; white-space: normal;">${r.ket || '-'}</td>
                </tr>
            `).join('');
        }

        function changeExplorePage(delta) {
            explorePage += delta;
            renderExploreTable();
        }

        // Modal Drilldown Functions
        function openBpaModal(title, subtitle, rows) {
            modalBaseRows = rows;
            document.getElementById('bpaModalTitle').textContent = title;
            document.getElementById('bpaModalSub').textContent = subtitle;
            document.getElementById('bpaModalSearch').value = '';
            renderBpaModalTable();
            document.getElementById('bpaModalBackdrop').classList.add('open');
        }

        function closeBpaModal() {
            document.getElementById('bpaModalBackdrop').classList.remove('open');
        }

        function openDrilldownByL1Kebun(kodeL1, namaL1) {
            const rows = BPA_ROWS.filter(r => r.kb === 1 && String(r.k1) === String(kodeL1));
            openBpaModal(`Proses Kebun L1 ${kodeL1} — ${namaL1}`, `${rows.length} proses L4 dengan aktivitas kebun`, rows);
        }

        function openDrilldownByL2(kodeL2, onlyPotensial = false) {
            const rows = BPA_ROWS.filter(r => r.kb === 1 && r.k2 === kodeL2 && (!onlyPotensial || r.has_app === 0));
            const namaL2 = rows[0]?.n2 || '';
            openBpaModal(`Proses Potensial L2 ${kodeL2} — ${namaL2}`, `${rows.length} proses L4 kebun (Aplikasi N/A)`, rows);
        }

        function openDrilldownByAppFamily(family) {
            const rows = BPA_ROWS.filter(r => r.kb === 1 && r.fam === family);
            openBpaModal(`Keluarga Aplikasi: ${family}`, `${rows.length} proses L4 kebun`, rows);
        }

        function openDrilldownByApp(appName) {
            const rows = BPA_ROWS.filter(r => r.app === appName);
            openBpaModal(`Aplikasi: ${appName}`, `${rows.length} proses L4 (Kebun & Non-Kebun)`, rows);
        }

        function openDrilldownNonKebunGap(kodeL1) {
            const rows = BPA_ROWS.filter(r => r.kb === 0 && r.ho === 1 && r.has_app === 0 && String(r.k1) === String(kodeL1));
            const namaL1 = rows[0]?.n1 || '';
            openBpaModal(`Peluang Non-Kebun L1 ${kodeL1} — ${namaL1}`, `${rows.length} proses dapat dimonitor HO namun aplikasi masih N/A`, rows);
        }

        function renderBpaModalTable() {
            const q = document.getElementById('bpaModalSearch').value.trim().toLowerCase();
            modalFilteredRows = modalBaseRows.filter(r => {
                if (!q) return true;
                return `${r.k4} ${r.n4 || ''} ${r.app || ''} ${r.ket || ''}`.toLowerCase().includes(q);
            });

            document.getElementById('bpaModalCount').textContent = `${modalFilteredRows.length} proses`;
            const tbody = document.getElementById('bpaModalBody');

            if (!modalFilteredRows.length) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center py-6 text-gray-400">Tidak ada data.</td></tr>';
                return;
            }

            tbody.innerHTML = modalFilteredRows.slice(0, 500).map((r, i) => `
                <tr>
                    <td class="text-center">${i + 1}</td>
                    <td class="font-mono text-xs">${r.k2}</td>
                    <td class="font-mono font-semibold">${r.k4}</td>
                    <td style="min-width: 240px; white-space: normal;">${r.n4 || '-'}</td>
                    <td class="text-center">${r.kb ? '<span class="bpa-badge badge-green">Ya</span>' : '<span class="bpa-badge badge-gray">Tidak</span>'}</td>
                    <td>${r.has_app ? `<span class="bpa-badge badge-green">${r.app}</span>` : '<span class="bpa-badge badge-orange">N/A</span>'}</td>
                    <td class="text-xs text-gray-600" style="min-width: 240px; white-space: normal;">${r.ket || '-'}</td>
                </tr>
            `).join('');
        }

        function exportRowsToExcel(rows, filename) {
            if (!rows || !rows.length) {
                alert('Tidak ada data untuk diexport.');
                return;
            }
            const data = rows.map((r, i) => ({
                "NO": i + 1,
                "KODE L1": r.k1,
                "NAMA L1": r.n1,
                "KODE L2": r.k2,
                "NAMA L2": r.n2,
                "KODE L3": r.k3,
                "NAMA L3": r.n3,
                "KODE L4": r.k4,
                "NAMA L4": r.n4 || '-',
                "AKTIVITAS KEBUN": r.kb ? 'Ya' : 'Tidak',
                "MONITOR HO": r.ho ? 'Ya' : 'Tidak',
                "APLIKASI MONITORING": r.app,
                "KETERANGAN": r.ket || '-'
            }));
            const ws = XLSX.utils.json_to_sheet(data);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "BPA");
            XLSX.writeFile(wb, filename);
        }

        function exportExploreExcel() { exportRowsToExcel(exploreFiltered, 'BPA_Proses_Bisnis.xlsx'); }
        function exportModalExcel() { exportRowsToExcel(modalFilteredRows, 'BPA_Detail_Proses.xlsx'); }

        // Render Charts
        document.addEventListener('DOMContentLoaded', () => {
            onExploreL1Change(true);

            const barTotalPlugin = {
                id: 'bpaBarTotal',
                afterDatasetsDraw(chart) {
                    const { ctx } = chart;
                    const totals = {};
                    chart.data.datasets.forEach((ds, dsIdx) => {
                        const meta = chart.getDatasetMeta(dsIdx);
                        if (meta.hidden) return;
                        meta.data.forEach((el, idx) => {
                            if (!totals[idx]) totals[idx] = { sum: 0, x: el.x, minY: el.y };
                            totals[idx].sum += Number(ds.data[idx]) || 0;
                            totals[idx].x = el.x;
                            if (el.y < totals[idx].minY) totals[idx].minY = el.y;
                        });
                    });
                    ctx.save();
                    ctx.font = 'bold 10px "Google Sans", Inter, sans-serif';
                    ctx.fillStyle = '#1e293b';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'bottom';
                    Object.values(totals).forEach(t => {
                        if (t.sum > 0) ctx.fillText(t.sum.toLocaleString('id-ID'), t.x, t.minY - 3);
                    });
                    ctx.restore();
                }
            };

            new Chart(document.getElementById('chartL1Kebun'), {
                type: 'bar',
                plugins: [barTotalPlugin],
                data: {
                    labels: L1_KEBUN_STATS.map(x => `${x.kode_l1}. ${x.nama_l1.substring(0, 18)}${x.nama_l1.length > 18 ? '…' : ''}`),
                    datasets: [
                        {
                            label: 'Sudah Ada Aplikasi',
                            data: L1_KEBUN_STATS.map(x => x.supported),
                            backgroundColor: '#166534',
                            borderRadius: 4
                        },
                        {
                            label: 'Potensial (N/A)',
                            data: L1_KEBUN_STATS.map(x => x.potensial),
                            backgroundColor: '#f97316',
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { top: 20 } },
                    interaction: { mode: 'index', intersect: false },
                    onHover: (e, els) => { e.native.target.style.cursor = els.length ? 'pointer' : 'default'; },
                    onClick: (e, els, chart) => {
                        const pts = chart.getElementsAtEventForMode(e, 'index', { intersect: false }, true);
                        if (pts.length) {
                            const item = L1_KEBUN_STATS[pts[0].index];
                            if (item) openDrilldownByL1Kebun(item.kode_l1, item.nama_l1);
                        }
                    },
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                title: (items) => {
                                    const item = L1_KEBUN_STATS[items[0].dataIndex];
                                    return `${item.kode_l1}. ${item.nama_l1}`;
                                },
                                afterBody: (items) => {
                                    const item = L1_KEBUN_STATS[items[0].dataIndex];
                                    return ['', `Total Proses Kebun: ${item.total}`];
                                }
                            }
                        }
                    },
                    scales: { x: { stacked: true }, y: { stacked: true } }
                }
            });

            new Chart(document.getElementById('chartAppFamily'), {
                type: 'bar',
                plugins: [barTotalPlugin],
                data: {
                    labels: APP_FAMILY_STATS.map(x => x.family),
                    datasets: [{
                        label: 'Jumlah Proses L4 Kebun',
                        data: APP_FAMILY_STATS.map(x => x.count),
                        backgroundColor: '#0d9488',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { top: 20 } },
                    onHover: (e, els) => { e.native.target.style.cursor = els.length ? 'pointer' : 'default'; },
                    onClick: (e, els, chart) => {
                        const pts = chart.getElementsAtEventForMode(e, 'index', { intersect: false }, true);
                        if (pts.length) {
                            const item = APP_FAMILY_STATS[pts[0].index];
                            if (item) openDrilldownByAppFamily(item.family);
                        }
                    },
                    plugins: { legend: { position: 'bottom' } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        });
    </script>
@endsection

