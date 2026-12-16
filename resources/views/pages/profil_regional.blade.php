@extends((request()->attributes->get('dfarm_embed') || session('dfarm_embed')) ? 'layouts.embed' : 'layouts.app')

@section('title', 'Profil Regional')

@php
    // Sementara dinonaktifkan sampai ada approval atasan (ubah ke true untuk mengaktifkan kembali peta batas kebun)
    $showRegionalMap = false;
@endphp

@section('styles')
    @if ($showRegionalMap)
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    @endif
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

        .profil-container {
            padding: 0;
            margin: 0;
            width: 100%;
            min-height: 100vh;
            background: #f8fafc;
            box-sizing: border-box;
        }

        /* Header dengan padding kiri agar tidak bertindih dengan tombol menu sidebar */
        .pr-header {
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

        .pr-header-logo {
            width: 130px;
            height: 42px;
            display: flex;
            align-items: center;
        }

        .pr-header-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .pr-header-center {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 2px;
        }

        .pr-header-center h1 {
            font-size: 1.35rem;
            font-weight: 700;
            color: #166534;
            margin: 0;
            line-height: 1.2;
            letter-spacing: -0.3px;
        }

        .pr-header-center p {
            font-size: 0.78rem;
            color: #64748b;
            margin: 0;
        }

        .pr-header-right {
            display: flex;
            align-items: center;
        }

        .pr-header-right img {
            height: 42px;
            width: auto;
            object-fit: contain;
        }

        /* Tab Bar — tema hijau senada */
        .pr-tabs-wrapper {
            background: #ffffff;
            border-bottom: 1px solid #d1fae5;
            padding: 0 40px 0 72px;
            overflow-x: auto;
            scrollbar-width: thin;
        }

        .pr-tabs {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: max-content;
            padding: 10px 0;
        }

        .pr-tab-btn {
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

        .pr-tab-btn:hover {
            background: #dcfce7;
            border-color: #86efac;
            color: #14532d;
        }

        .pr-tab-btn.active {
            background: #166534;
            border-color: #166534;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(22, 101, 52, 0.25);
        }

        /* Main Content — hampir full screen */
        .pr-content {
            max-width: 100%;
            margin: 0;
            padding: 22px 40px 48px;
        }

        /* Cards Grid */
        .pr-cards-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .pr-cards-grid-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
        }

        @media (max-width: 1280px) {
            .pr-cards-grid-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 1024px) {
            .pr-cards-grid,
            .pr-cards-grid-4 {
                grid-template-columns: 1fr;
            }
            .pr-header,
            .pr-tabs-wrapper {
                padding-left: 64px;
                padding-right: 16px;
            }
            .pr-content {
                padding: 16px;
            }
        }

        .pr-metric-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 22px 24px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .pr-metric-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.09);
        }

        .pr-metric-card.card-luas:hover { border-color: #166534; }
        .pr-metric-card.card-sdm:hover { border-color: #0d9488; }
        .pr-metric-card.card-sga:hover { border-color: #f97316; }
        .pr-metric-card.card-revenue:hover { border-color: #15803d; }

        .pr-card-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .pr-card-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .card-luas .pr-card-icon { background: #dcfce7; color: #166534; }
        .card-sdm .pr-card-icon { background: #ccfbf1; color: #0d9488; }
        .card-sga .pr-card-icon { background: #ffedd5; color: #f97316; }
        .card-revenue .pr-card-icon { background: #dcfce7; color: #15803d; }

        .pr-card-label {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }

        .pr-card-hint {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 9999px;
            background: #f1f5f9;
            color: #475569;
            transition: background 0.2s, color 0.2s;
        }

        .pr-metric-card:hover .pr-card-hint {
            background: #166534;
            color: #ffffff;
        }

        .pr-main-value {
            font-size: 1.85rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.15;
            margin-bottom: 4px;
            word-break: break-word;
        }

        .pr-main-sub {
            font-size: 0.8rem;
            color: #64748b;
            margin-bottom: 16px;
        }

        .pr-breakdown-list {
            border-top: 1px dashed #e2e8f0;
            padding-top: 12px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .pr-breakdown-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.84rem;
        }

        .pr-breakdown-row span:first-child {
            color: #64748b;
        }

        .pr-breakdown-row span:last-child {
            font-weight: 700;
            color: #1e293b;
        }

        /* Note Banner */
        .pr-note-banner {
            margin-top: 20px;
            padding: 12px 16px;
            border-radius: 12px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #92400e;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Charts & Summary Table */
        .pr-section-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #d1fae5;
            border-left: 4px solid #166534;
            padding: 20px 24px;
            box-shadow: 0 2px 6px rgba(22, 101, 52, 0.06);
            margin-top: 22px;
        }

        .pr-section-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .pr-charts-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-top: 22px;
        }

        @media (max-width: 1100px) {
            .pr-charts-grid {
                grid-template-columns: 1fr;
            }
        }

        .pr-chart-box {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 18px 20px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }

        .pr-chart-box h3 {
            font-size: 0.9rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 12px;
        }

        .pr-table-wrap {
            overflow-x: auto;
        }

        .pr-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.83rem;
        }

        .pr-table thead {
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .pr-table th {
            background: #166534;
            color: #ffffff;
            font-weight: 700;
            text-transform: uppercase;
            text-align: center !important;
            font-size: 0.72rem;
            letter-spacing: 0.04em;
            padding: 10px 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.22);
            border-right: 1px solid rgba(255, 255, 255, 0.22);
            white-space: nowrap;
        }

        .pr-table thead tr.group-row th {
            background: #14532d;
            text-align: center;
            padding: 8px 10px;
            font-size: 0.73rem;
        }

        .pr-table thead tr:last-child th {
            border-bottom: 2px solid #14532d;
        }

        .pr-table th:nth-child(even) {
            background: #166534;
        }

        .pr-table th.sortable-th:hover {
            background: #14532d;
            color: #dcfce7;
        }

        .pr-table th:last-child {
            border-right: 1px solid #14532d;
        }

        .pr-table td {
            padding: 10px 12px;
            border-bottom: 1px solid #f1f5f9;
            border-right: 1px solid #eef2f6;
            color: #1e293b;
            white-space: nowrap;
        }

        .pr-table tbody td:nth-child(even) {
            background-color: rgba(241, 245, 249, 0.55);
        }

        .pr-table td:last-child {
            border-right: none;
        }

        .pr-table tbody tr:hover td {
            background-color: #ecfdf5 !important;
        }

        .pr-table tbody tr.clickable-row {
            cursor: pointer;
            transition: background 0.15s;
        }

        .pr-table tfoot td {
            background: #f1f5f9;
            font-weight: 800;
            color: #0f172a;
            border-top: 2px solid #cbd5e1;
            border-right: 1px solid #e2e8f0;
            padding: 11px 12px;
        }

        .pr-table tfoot td:last-child {
            border-right: none;
        }

        .text-num {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        .val-negative {
            color: #dc2626 !important;
            font-weight: 700;
        }

        /* Modal Drill-Down */
        .pr-modal-backdrop {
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

        .pr-modal-backdrop.open {
            display: flex;
        }

        .pr-modal {
            background: #ffffff;
            border-radius: 16px;
            width: 100%;
            max-width: 92vw;
            max-height: 90vh;
            display: flex;
            flex-direction: column;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            animation: modalFadeIn 0.2s ease-out;
        }

        @keyframes modalFadeIn {
            from { opacity: 0; transform: scale(0.97) translateY(8px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        .pr-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 24px;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .pr-modal-title {
            font-size: 1.05rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }

        .pr-modal-subtitle {
            font-size: 0.78rem;
            color: #64748b;
            margin: 2px 0 0;
        }

        .pr-modal-close {
            width: 34px;
            height: 34px;
            border-radius: 9999px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            transition: all 0.15s;
        }

        .pr-modal-close:hover {
            background: #ef4444;
            color: #ffffff;
            border-color: #ef4444;
        }

        .pr-modal-toolbar {
            padding: 12px 24px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .pr-search-input {
            padding: 8px 14px 8px 36px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.85rem;
            width: 280px;
            max-width: 100%;
            outline: none;
            transition: border-color 0.2s;
        }

        .pr-search-input:focus {
            border-color: #166534;
            box-shadow: 0 0 0 3px rgba(22, 101, 52, 0.12);
        }

        .pr-modal-body {
            overflow: auto;
            overscroll-behavior: contain;
            padding: 0 24px 20px;
            flex: 1;
        }

        .sortable-th {
            cursor: pointer;
            user-select: none;
        }

        .sortable-th:hover {
            color: #1d4ed8;
        }

        .pr-modal-tabs {
            display: none;
            gap: 8px;
            padding: 10px 24px 0;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .pr-modal-tabs.show {
            display: flex;
        }

        .pr-modal-tab {
            padding: 9px 16px;
            font-size: 0.82rem;
            font-weight: 700;
            color: #64748b;
            background: transparent;
            border: none;
            border-bottom: 2.5px solid transparent;
            cursor: pointer;
            transition: all 0.15s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .pr-modal-tab:hover {
            color: #166534;
        }

        .pr-modal-tab.active {
            color: #166534;
            border-bottom-color: #166534;
            background: #ffffff;
            border-radius: 8px 8px 0 0;
        }

        .pr-bod-select {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.85rem;
            color: #334155;
            background: #ffffff;
            outline: none;
        }

        .pr-bod-select:focus {
            border-color: #166534;
            box-shadow: 0 0 0 3px rgba(22, 101, 52, 0.12);
        }

        .pr-bod-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            white-space: nowrap;
        }

        .pr-bod-BOC { background: #e0f2fe; color: #0369a1; }
        .pr-bod-BOD { background: #dcfce7; color: #15803d; }
        .pr-bod-BOM { background: #fef3c7; color: #b45309; }
        .pr-bod-BOD-1 { background: #f3e8ff; color: #7e22ce; }
        .pr-bod-BOD-2 { background: #ffe4e6; color: #be123c; }
        .pr-bod-BOD-3 { background: #e0e7ff; color: #4338ca; }
        .pr-bod-BOD-4 { background: #cffafe; color: #0e7490; }
        .pr-bod-BOD-5 { background: #ccfbf1; color: #0f766e; }
        .pr-bod-BOD-6 { background: #f1f5f9; color: #475569; }
        .pr-bod-Lainnya { background: #f3f4f6; color: #6b7280; }

        .pr-table.pr-matrix-table {
            border-collapse: separate;
            border-spacing: 0;
        }

        .pr-table.pr-matrix-table th,
        .pr-table.pr-matrix-table td {
            border-right: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .pr-table.pr-matrix-table thead tr:first-child th {
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .pr-sticky-1 {
            position: sticky;
            left: 0;
            z-index: 3;
            min-width: 44px;
            width: 44px;
        }

        .pr-sticky-2 {
            position: sticky;
            left: 44px;
            z-index: 3;
            min-width: 96px;
            width: 96px;
        }

        .pr-sticky-3 {
            position: sticky;
            left: 140px;
            z-index: 3;
            min-width: 220px;
            box-shadow: 2px 0 6px -2px rgba(15, 23, 42, 0.12);
        }

        .pr-matrix-table thead .pr-sticky-1,
        .pr-matrix-table thead .pr-sticky-2,
        .pr-matrix-table thead .pr-sticky-3 {
            z-index: 5;
            background: #14532d;
        }

        .pr-matrix-table tbody .pr-sticky-1,
        .pr-matrix-table tbody .pr-sticky-2,
        .pr-matrix-table tbody .pr-sticky-3 {
            background: #ffffff;
        }

        .pr-matrix-table tbody tr:hover .pr-sticky-1,
        .pr-matrix-table tbody tr:hover .pr-sticky-2,
        .pr-matrix-table tbody tr:hover .pr-sticky-3 {
            background: #f0fdf4;
        }

        .pr-matrix-table tfoot .pr-sticky-1 {
            background: #f1f5f9;
            z-index: 4;
        }

        .pr-jl-parent-row {
            cursor: pointer;
        }

        .pr-jl-parent-row td,
        .pr-matrix-table tbody .pr-jl-parent-row .pr-sticky-1,
        .pr-matrix-table tbody .pr-jl-parent-row .pr-sticky-2 {
            background: #e2f5ea !important;
            border-top: 1px solid #bbf7d0;
            border-bottom: 1px solid #bbf7d0;
            font-weight: 700;
            color: #0f172a;
            transition: background 0.15s ease;
        }

        .pr-jl-parent-row:hover td,
        .pr-matrix-table tbody .pr-jl-parent-row:hover .pr-sticky-1,
        .pr-matrix-table tbody .pr-jl-parent-row:hover .pr-sticky-2 {
            background: #d1fae5 !important;
        }

        .pr-jl-child-row td,
        .pr-matrix-table tbody .pr-jl-child-row .pr-sticky-1,
        .pr-matrix-table tbody .pr-jl-child-row .pr-sticky-2 {
            background: #ffffff !important;
            font-size: 0.8rem;
            color: #334155;
        }

        .pr-jl-child-row:hover td,
        .pr-matrix-table tbody .pr-jl-child-row:hover .pr-sticky-1,
        .pr-matrix-table tbody .pr-jl-child-row:hover .pr-sticky-2 {
            background: #f8fafc !important;
        }

        .pr-jl-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            height: 20px;
            border-radius: 6px;
            background: #e2e8f0;
            color: #334155;
            font-size: 0.65rem;
            margin-right: 6px;
            transition: transform 0.15s ease, background 0.15s ease;
        }

        .pr-jl-parent-row.expanded .pr-jl-toggle {
            background: #dcfce7;
            color: #166534;
        }

        .pr-jl-btn {
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #334155;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .pr-jl-btn:hover {
            border-color: #166534;
            color: #166534;
            background: #f0fdf4;
        }

        .pr-emp-link {
            display: block;
            width: 100%;
            background: transparent;
            border: none;
            padding: 0;
            margin: 0;
            font: inherit;
            text-align: right;
            color: #0f766e;
            cursor: pointer;
            text-decoration: underline;
            text-decoration-color: rgba(15, 118, 110, 0.35);
            text-underline-offset: 2px;
            transition: color 0.15s ease;
        }

        .pr-emp-link:hover {
            color: #115e59;
            text-decoration-color: #115e59;
        }

        .pr-emp-badge-tetap {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 700;
            background: #dcfce7;
            color: #166534;
        }

        .pr-emp-badge-tt {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 700;
            background: #fef3c7;
            color: #92400e;
        }
    </style>
@endsection

@section('content')
    <div class="profil-container">
        <!-- Header -->
        <header class="pr-header">
            <div class="pr-header-logo">
                <img src="{{ asset('danantara.png') }}" alt="Danantara">
            </div>
            <div class="pr-header-center">
                <h1>Profil Regional</h1>
                <p>Ringkasan Luas Areal, SDM, &amp; SGA per Regional dan Rincian Unit Kebun</p>
            </div>
            <div class="pr-header-right">
                <img src="{{ asset('ptpn1.png') }}" alt="PTPN 1">
            </div>
        </header>

        <!-- Tab Navigation -->
        <div class="pr-tabs-wrapper">
            <div class="pr-tabs" id="regionalTabsNav">
                <button type="button" class="pr-tab-btn active" data-tab="SUMMARY">
                    <i class="fas fa-chart-pie"></i>
                    <span>Executive Summary</span>
                </button>
                @foreach ($regionalTabs as $tab)
                    <button type="button" class="pr-tab-btn" data-tab="{{ $tab['kode'] }}">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>{{ $tab['nama'] }}</span>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Main Content -->
        <main class="pr-content">
            <!-- TAB 1: EXECUTIVE SUMMARY -->
            <section id="tab-panel-SUMMARY" class="pr-tab-panel">
                <!-- Sub-tab Switcher: Data Tabular vs Visualisasi Chart -->
                <div class="flex items-center justify-between flex-wrap gap-3 mb-5">
                    <div class="inline-flex rounded-xl p-1 gap-1" style="background: #dcfce7; border: 1px solid #bbf7d0;">
                        <button type="button" id="btnExecTabular" onclick="switchExecSubTab('tabular')"
                            class="px-4 py-2 rounded-lg text-xs font-bold transition flex items-center gap-2"
                            style="background: #166534; color: #ffffff; border: none; cursor: pointer;">
                            <i class="fas fa-table"></i>
                            <span>Data Tabular</span>
                        </button>
                        <button type="button" id="btnExecChart" onclick="switchExecSubTab('chart')"
                            class="px-4 py-2 rounded-lg text-xs font-bold transition flex items-center gap-2"
                            style="background: transparent; color: #166534; border: none; cursor: pointer;">
                            <i class="fas fa-chart-bar"></i>
                            <span>Visualisasi Chart</span>
                        </button>
                    </div>
                </div>

                <!-- SUB-HALAMAN 1: DATA TABULAR (4 Cards + Tabel Rekap per Regional) -->
                <div id="execSubTabular">
                    <!-- 4 Summary Cards -->
                    <div class="pr-cards-grid-4">
                    <!-- Card Luas Areal -->
                    <div class="pr-metric-card card-luas" onclick="openSummaryModal('luas')">
                        <div>
                            <div class="pr-card-top">
                                <div class="flex items-center gap-3">
                                    <div class="pr-card-icon"><i class="fas fa-seedling"></i></div>
                                    <div>
                                        <div class="pr-card-label">Total Luas Areal</div>
                                        <div class="text-xs text-gray-400">Seluruh Regional</div>
                                    </div>
                                </div>
                                <span class="pr-card-hint"><i class="fas fa-table"></i> Rincian</span>
                            </div>
                            <div class="pr-main-value">
                                {{ number_format($grandTotals['luas_pasca'], 2, ',', '.') }} <span class="text-sm font-semibold text-gray-500">Ha</span>
                            </div>
                            <div class="pr-main-sub">Luas Pasca Mutasi</div>
                        </div>
                        <div class="pr-breakdown-list">
                            <div class="pr-breakdown-row">
                                <span>Luas Awal</span>
                                <span>{{ number_format($grandTotals['luas_awal'], 2, ',', '.') }} Ha</span>
                            </div>
                            <div class="pr-breakdown-row">
                                <span>Mutasi PALM</span>
                                <span>{{ number_format($grandTotals['mutasi_palm'], 2, ',', '.') }} Ha</span>
                            </div>
                            <div class="pr-breakdown-row">
                                <span>Mutasi SGN</span>
                                <span>{{ number_format($grandTotals['mutasi_sgn'], 2, ',', '.') }} Ha</span>
                            </div>
                            <div class="pr-breakdown-row">
                                <span>Total Mutasi</span>
                                <span>{{ number_format($grandTotals['mutasi_total'], 2, ',', '.') }} Ha</span>
                            </div>
                            <div class="pr-breakdown-row">
                                <span>% Mutasi</span>
                                <span>{{ $grandTotals['luas_awal'] > 0 ? number_format(($grandTotals['mutasi_total'] / $grandTotals['luas_awal']) * 100, 2, ',', '.') : '0,00' }}%</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card SDM -->
                    <div class="pr-metric-card card-sdm" onclick="openSummaryModal('sdm')">
                        <div>
                            <div class="pr-card-top">
                                <div class="flex items-center gap-3">
                                    <div class="pr-card-icon"><i class="fas fa-users"></i></div>
                                    <div>
                                        <div class="pr-card-label">Total SDM</div>
                                        <div class="text-xs text-gray-400">Regional &amp; Head Office</div>
                                    </div>
                                </div>
                                <span class="pr-card-hint"><i class="fas fa-table"></i> Rincian</span>
                            </div>
                            <div class="pr-main-value">
                                {{ number_format($grandTotals['sdm_jml'], 0, ',', '.') }} <span class="text-sm font-semibold text-gray-500">Org</span>
                            </div>
                            <div class="pr-main-sub">Total Karyawan Tercatat</div>
                        </div>
                        <div class="pr-breakdown-list">
                            <div class="pr-breakdown-row">
                                <span>Pegawai Tetap</span>
                                <span>{{ number_format($grandTotals['sdm_tetap'], 0, ',', '.') }} Org</span>
                            </div>
                            <div class="pr-breakdown-row">
                                <span>Pegawai Tidak Tetap</span>
                                <span>{{ number_format($grandTotals['sdm_pkwt'], 0, ',', '.') }} Org</span>
                            </div>
                            <div class="pr-breakdown-row">
                                <span>Rasio Tetap</span>
                                <span>
                                    {{ $grandTotals['sdm_jml'] > 0 ? number_format(($grandTotals['sdm_tetap'] / $grandTotals['sdm_jml']) * 100, 2, ',', '.') : '0,00' }}%
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Card SGA -->
                    <div class="pr-metric-card card-sga" onclick="openSummaryModal('sga')">
                        <div>
                            <div class="pr-card-top">
                                <div class="flex items-center gap-3">
                                    <div class="pr-card-icon"><i class="fas fa-coins"></i></div>
                                    <div>
                                        <div class="pr-card-label">Total SGA</div>
                                        <div class="text-xs text-gray-400">Regional &amp; Head Office</div>
                                    </div>
                                </div>
                                <span class="pr-card-hint"><i class="fas fa-table"></i> Rincian</span>
                            </div>
                            <div class="pr-main-value">
                                Rp {{ number_format($grandTotals['sga_jml'] / 1000000000, 2, ',', '.') }} <span class="text-sm font-semibold text-gray-500">M</span>
                            </div>
                            <div class="pr-main-sub">Rp {{ number_format($grandTotals['sga_jml'], 2, ',', '.') }}</div>
                        </div>
                        <div class="pr-breakdown-list">
                            <div class="pr-breakdown-row">
                                <span>P. Cost</span>
                                <span>Rp {{ number_format($grandTotals['sga_pcost'] / 1000000000, 2, ',', '.') }} M</span>
                            </div>
                            <div class="pr-breakdown-row">
                                <span>Non P. Cost</span>
                                <span>Rp {{ number_format($grandTotals['sga_non_pcost'] / 1000000000, 2, ',', '.') }} M</span>
                            </div>
                            <div class="pr-breakdown-row">
                                <span>SGA RKAP</span>
                                <span>Rp {{ number_format($grandTotals['sga_rkap'] / 1000000000, 2, ',', '.') }} M</span>
                            </div>
                            <div class="pr-breakdown-row">
                                <span>% Realisasi vs RKAP</span>
                                <span>{{ $grandTotals['sga_rkap'] > 0 ? number_format(($grandTotals['sga_jml'] / $grandTotals['sga_rkap']) * 100, 2, ',', '.') : '0,00' }}%</span>
                            </div>
                        </div>
                    </div>

                    <!-- Card Revenue -->
                    <div class="pr-metric-card card-revenue" onclick="openSummaryModal('revenue')">
                        <div>
                            <div class="pr-card-top">
                                <div class="flex items-center gap-3">
                                    <div class="pr-card-icon"><i class="fas fa-chart-line"></i></div>
                                    <div>
                                        <div class="pr-card-label">Total Revenue</div>
                                        <div class="text-xs text-gray-400">Regional &amp; Head Office</div>
                                    </div>
                                </div>
                                <span class="pr-card-hint"><i class="fas fa-table"></i> Rincian</span>
                            </div>
                            <div class="pr-main-value">
                                Rp {{ number_format($grandTotals['revenue'] / 1000000000, 2, ',', '.') }} <span class="text-sm font-semibold text-gray-500">M</span>
                            </div>
                            <div class="pr-main-sub">Rp {{ number_format($grandTotals['revenue'], 2, ',', '.') }}</div>
                        </div>
                        <div class="pr-breakdown-list">
                            @php
                                $hoRev = collect($allGroups)->firstWhere('kode', 'HO')['totals']['revenue'] ?? 0;
                                $regRev = $grandTotals['revenue'] - $hoRev;
                            @endphp
                            <div class="pr-breakdown-row">
                                <span>Regional (1&ndash;8)</span>
                                <span>Rp {{ number_format($regRev / 1000000000, 2, ',', '.') }} M</span>
                            </div>
                            <div class="pr-breakdown-row">
                                <span>Head Office (HO)</span>
                                <span>Rp {{ number_format($hoRev / 1000000000, 2, ',', '.') }} M</span>
                            </div>
                            <div class="pr-breakdown-row">
                                <span>Total Unit / Entitas</span>
                                <span>{{ number_format($grandTotals['unit_count'], 0, ',', '.') }} Unit</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END SUB-HALAMAN 1: DATA TABULAR (lanjut tabel rekap di bawah) -->

                <!-- Summary Table -->
                <div class="pr-section-card">
                    <div class="pr-section-title">
                        <span style="color: #166534;"><i class="fas fa-table mr-2"></i>Rekapitulasi Profil Seluruh Regional &amp; Head Office</span>
                        <div class="flex items-center gap-3 flex-wrap">
                            <span class="text-xs font-normal text-gray-500">Klik baris regional untuk melihat rincian per kebun (kolom lengkap)</span>
                            <a href="{{ route('profil_regional.export_excel') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold text-white shadow-sm transition hover:opacity-90" style="background: #166534; text-decoration: none;">
                                <i class="fas fa-file-excel"></i> Export Excel
                            </a>
                        </div>
                    </div>
                    <div class="pr-table-wrap">
                        <table class="pr-table">
                            <thead>
                                <tr class="group-row">
                                    <th rowspan="2" style="vertical-align: middle;">Entitas / Regional</th>
                                    <th rowspan="2" class="text-num" style="vertical-align: middle;">Unit</th>
                                    <th colspan="3">Luas Areal (Ha)</th>
                                    <th colspan="3">SDM (Org)</th>
                                    <th colspan="5">SGA (Rp)</th>
                                    <th colspan="2">Revenue (Rp)</th>
                                    <th rowspan="2" class="text-num" style="vertical-align: middle;">L/R</th>
                                    <th colspan="4">HPP</th>
                                </tr>
                                <tr>
                                    <th class="text-num">Awal</th>
                                    <th class="text-num">Mutasi</th>
                                    <th class="text-num">Pasca</th>
                                    <th class="text-num">Tetap</th>
                                    <th class="text-num">Tidak Tetap</th>
                                    <th class="text-num">Total</th>
                                    <th class="text-num">P. Cost</th>
                                    <th class="text-num">Non P. Cost</th>
                                    <th class="text-num">Total</th>
                                    <th class="text-num">RKAP</th>
                                    <th class="text-num">% vs RKAP</th>
                                    <th class="text-num">Revenue</th>
                                    <th class="text-num">% SGA vs Rev</th>
                                    <th class="text-num">KARET</th>
                                    <th class="text-num">TEH</th>
                                    <th class="text-num">ARABICA</th>
                                    <th class="text-num">ROBUSTA</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($allGroups as $grp)
                                    @php
                                        $t = $grp['totals'];
                                        $pctRkap = $t['sga_rkap'] > 0 ? ($t['sga_jml'] / $t['sga_rkap']) * 100 : 0;
                                        $pctRev = $t['revenue'] > 0 ? ($t['sga_jml'] / $t['revenue']) * 100 : 0;
                                        $canOpenRow = empty($allowedRegKode) || $grp['kode'] === $allowedRegKode;
                                    @endphp
                                    <tr class="{{ $canOpenRow ? 'clickable-row' : '' }}" @if($canOpenRow) onclick="openRegionalModal('{{ $grp['kode'] }}', 'all')" @else style="cursor: default;" title="Rincian kebun hanya tersedia untuk regional Anda" @endif>
                                        <td class="font-bold">
                                            {{ $grp['nama'] }}
                                            @if ($grp['kode'] === 'HO')
                                                <span class="ml-1 text-xs px-2 py-0.5 rounded bg-gray-100 text-gray-600 font-semibold">HO</span>
                                            @endif
                                        </td>
                                        <td class="text-num">{{ number_format($t['unit_count'], 0, ',', '.') }}</td>
                                        <td class="text-num">{{ number_format($t['luas_awal'], 2, ',', '.') }}</td>
                                        <td class="text-num">{{ number_format($t['mutasi_total'], 2, ',', '.') }}</td>
                                        <td class="text-num font-bold {{ $t['luas_pasca'] < 0 ? 'val-negative' : '' }}">
                                            {{ number_format($t['luas_pasca'], 2, ',', '.') }}
                                        </td>
                                        <td class="text-num">{{ number_format($t['sdm_tetap'], 0, ',', '.') }}</td>
                                        <td class="text-num">{{ number_format($t['sdm_pkwt'], 0, ',', '.') }}</td>
                                        <td class="text-num font-bold">{{ number_format($t['sdm_jml'], 0, ',', '.') }}</td>
                                        <td class="text-num">{{ number_format($t['sga_pcost'], 2, ',', '.') }}</td>
                                        <td class="text-num">{{ number_format($t['sga_non_pcost'], 2, ',', '.') }}</td>
                                        <td class="text-num font-bold">{{ number_format($t['sga_jml'], 2, ',', '.') }}</td>
                                        <td class="text-num">{{ number_format($t['sga_rkap'], 2, ',', '.') }}</td>
                                        <td class="text-num font-bold">{{ number_format($pctRkap, 2, ',', '.') }}%</td>
                                        <td class="text-num font-bold" style="color: #166534;">{{ number_format($t['revenue'], 2, ',', '.') }}</td>
                                        <td class="text-num font-bold">{{ number_format($pctRev, 2, ',', '.') }}%</td>
                                        <td class="text-num font-bold" style="color: #166534;">
                                            {{ number_format($t['laba_rugi'], 2, ',', '.') }}
                                        </td>
                                        <td class="text-num">{{ $t['hpp_karet'] !== null ? number_format($t['hpp_karet'], 2, ',', '.') : '-' }}</td>
                                        <td class="text-num">{{ $t['hpp_teh'] !== null ? number_format($t['hpp_teh'], 2, ',', '.') : '-' }}</td>
                                        <td class="text-num">{{ $t['hpp_arabica'] !== null ? number_format($t['hpp_arabica'], 2, ',', '.') : '-' }}</td>
                                        <td class="text-num">{{ $t['hpp_robusta'] !== null ? number_format($t['hpp_robusta'], 2, ',', '.') : '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                @php
                                    $gtPctRkap = $grandTotals['sga_rkap'] > 0 ? ($grandTotals['sga_jml'] / $grandTotals['sga_rkap']) * 100 : 0;
                                    $gtPctRev = $grandTotals['revenue'] > 0 ? ($grandTotals['sga_jml'] / $grandTotals['revenue']) * 100 : 0;
                                @endphp
                                <tr>
                                    <td>TOTAL KESELURUHAN</td>
                                    <td class="text-num">{{ number_format($grandTotals['unit_count'], 0, ',', '.') }}</td>
                                    <td class="text-num">{{ number_format($grandTotals['luas_awal'], 2, ',', '.') }}</td>
                                    <td class="text-num">{{ number_format($grandTotals['mutasi_total'], 2, ',', '.') }}</td>
                                    <td class="text-num">{{ number_format($grandTotals['luas_pasca'], 2, ',', '.') }}</td>
                                    <td class="text-num">{{ number_format($grandTotals['sdm_tetap'], 0, ',', '.') }}</td>
                                    <td class="text-num">{{ number_format($grandTotals['sdm_pkwt'], 0, ',', '.') }}</td>
                                    <td class="text-num">{{ number_format($grandTotals['sdm_jml'], 0, ',', '.') }}</td>
                                    <td class="text-num">{{ number_format($grandTotals['sga_pcost'], 2, ',', '.') }}</td>
                                    <td class="text-num">{{ number_format($grandTotals['sga_non_pcost'], 2, ',', '.') }}</td>
                                    <td class="text-num">{{ number_format($grandTotals['sga_jml'], 2, ',', '.') }}</td>
                                    <td class="text-num">{{ number_format($grandTotals['sga_rkap'], 2, ',', '.') }}</td>
                                    <td class="text-num">{{ number_format($gtPctRkap, 2, ',', '.') }}%</td>
                                    <td class="text-num">{{ number_format($grandTotals['revenue'], 2, ',', '.') }}</td>
                                    <td class="text-num">{{ number_format($gtPctRev, 2, ',', '.') }}%</td>
                                    <td class="text-num" style="color: #166534;">
                                        {{ number_format($grandTotals['laba_rugi'], 2, ',', '.') }}
                                    </td>
                                    <td class="text-num">{{ $grandTotals['hpp_karet'] !== null ? number_format($grandTotals['hpp_karet'], 2, ',', '.') : '-' }}</td>
                                    <td class="text-num">{{ $grandTotals['hpp_teh'] !== null ? number_format($grandTotals['hpp_teh'], 2, ',', '.') : '-' }}</td>
                                    <td class="text-num">{{ $grandTotals['hpp_arabica'] !== null ? number_format($grandTotals['hpp_arabica'], 2, ',', '.') : '-' }}</td>
                                    <td class="text-num">{{ $grandTotals['hpp_robusta'] !== null ? number_format($grandTotals['hpp_robusta'], 2, ',', '.') : '-' }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                </div>
                <!-- END SUB-HALAMAN 1: DATA TABULAR -->

                <!-- SUB-HALAMAN 2: VISUALISASI CHART -->
                <div id="execSubChart" style="display: none;">
                    <!-- 4 Charts (2x2 Grid) -->
                    <div class="pr-charts-grid" style="margin-top: 0;">
                    <div class="pr-chart-box">
                        <h3><i class="fas fa-seedling mr-1.5" style="color: #166534;"></i> Luas Areal per Entitas (Ha)</h3>
                        <div style="height: 260px; position: relative;">
                            <canvas id="chartSummaryLuas"></canvas>
                        </div>
                    </div>
                    <div class="pr-chart-box">
                        <h3><i class="fas fa-users mr-1.5" style="color: #0d9488;"></i> Komposisi SDM per Entitas (Org)</h3>
                        <div style="height: 260px; position: relative;">
                            <canvas id="chartSummarySdm"></canvas>
                        </div>
                    </div>
                    <div class="pr-chart-box">
                        <h3><i class="fas fa-coins mr-1.5" style="color: #f97316;"></i> SGA Realisasi vs RKAP per Entitas (Miliar Rp)</h3>
                        <div style="height: 260px; position: relative;">
                            <canvas id="chartSummarySga"></canvas>
                        </div>
                    </div>
                    <div class="pr-chart-box">
                        <h3><i class="fas fa-chart-line mr-1.5" style="color: #166534;"></i> Revenue per Entitas (Miliar Rp)</h3>
                        <div style="height: 260px; position: relative;">
                            <canvas id="chartSummaryRevenue"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Panel Rincian Dinamis Level Kebun/Unit saat Bar Chart diklik -->
                <div id="chartDrilldownPanel" class="pr-section-card" style="display: none;">
                    <div class="pr-section-title" style="margin-bottom: 12px;">
                        <div>
                            <span id="drilldownTitle" class="text-base font-extrabold text-slate-900">Rincian Unit Kebun</span>
                            <p id="drilldownSubtitle" class="text-xs font-normal text-slate-500 mt-0.5 mb-0"></p>
                        </div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <div class="inline-flex rounded-lg bg-slate-100 p-1 gap-1" id="drilldownMetricTabs">
                                <button type="button" class="px-3 py-1 rounded-md text-xs font-semibold transition" data-dd-metric="luas" onclick="switchDrilldownMetric('luas')">Luas Areal</button>
                                <button type="button" class="px-3 py-1 rounded-md text-xs font-semibold transition" data-dd-metric="sdm" onclick="switchDrilldownMetric('sdm')">SDM</button>
                                <button type="button" class="px-3 py-1 rounded-md text-xs font-semibold transition" data-dd-metric="sga" onclick="switchDrilldownMetric('sga')">SGA</button>
                            </div>
                            <button type="button" class="pr-modal-close" onclick="closeDrilldownPanel()" title="Tutup Rincian">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between gap-3 flex-wrap mb-3">
                        <div class="relative">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs"></i>
                            <input type="text" id="drilldownSearchInput" class="pr-search-input" placeholder="Cari Plant atau Unit Kebun..." oninput="renderDrilldownTable()">
                        </div>
                        <div id="drilldownRowCount" class="text-xs font-semibold text-gray-500"></div>
                    </div>
                    <div class="pr-table-wrap" style="max-height: 440px; overflow-y: auto;">
                        <table class="pr-table">
                            <thead id="drilldownTableHead"></thead>
                            <tbody id="drilldownTableBody"></tbody>
                            <tfoot id="drilldownTableFoot"></tfoot>
                        </table>
                    </div>
                    <div id="drilldownNote" class="pr-note-banner" style="display: none;">
                        <i class="fas fa-info-circle text-amber-600 text-base"></i>
                        <span id="drilldownNoteText"></span>
                    </div>
                </div>
                </div>
                <!-- END SUB-HALAMAN 2: VISUALISASI CHART -->
            </section>

            <!-- TAB REGIONAL 1..8 -->
            @foreach ($regionalTabs as $tab)
                @php $t = $tab['totals']; @endphp
                <section id="tab-panel-{{ $tab['kode'] }}" class="pr-tab-panel" style="display: none;">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                        <div>
                            <h2 class="text-xl font-extrabold text-slate-900 m-0">{{ $tab['nama'] }}</h2>
                            <p class="text-xs text-slate-500 mt-1">
                                Klik pada masing-masing card di bawah untuk melihat rincian per unit kebun ({{ $t['unit_count'] }} unit tercatat).
                            </p>
                        </div>
                        @if ($showRegionalMap)
                            <button type="button" id="btnToggleRegCards-{{ $tab['kode'] }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 shadow-sm transition"
                                    onclick="toggleRegionalCards('{{ $tab['kode'] }}')">
                                <i class="fas fa-chevron-up" id="iconToggleRegCards-{{ $tab['kode'] }}"></i>
                                <span id="textToggleRegCards-{{ $tab['kode'] }}">Sembunyikan Card</span>
                            </button>
                        @endif
                    </div>

                    <!-- 3 Card Utama -->
                    <div id="regCardsGrid-{{ $tab['kode'] }}" class="pr-cards-grid">
                        <!-- Card Luas Areal -->
                        <div class="pr-metric-card card-luas" onclick="openRegionalModal('{{ $tab['kode'] }}', 'luas')">
                            <div>
                                <div class="pr-card-top">
                                    <div class="flex items-center gap-3">
                                        <div class="pr-card-icon"><i class="fas fa-seedling"></i></div>
                                        <div>
                                            <div class="pr-card-label">Luas Areal</div>
                                            <div class="text-xs text-gray-400">Hektar (Ha)</div>
                                        </div>
                                    </div>
                                    <span class="pr-card-hint"><i class="fas fa-search-plus"></i> Rincian Kebun</span>
                                </div>
                                <div class="pr-main-value {{ $t['luas_pasca'] < 0 ? 'val-negative' : '' }}">
                                    {{ number_format($t['luas_pasca'], 2, ',', '.') }} <span class="text-sm font-semibold text-gray-500">Ha</span>
                                </div>
                                <div class="pr-main-sub">Luas Pasca Mutasi</div>
                            </div>
                            <div class="pr-breakdown-list">
                                <div class="pr-breakdown-row">
                                    <span>Luas Awal</span>
                                    <span>{{ number_format($t['luas_awal'], 2, ',', '.') }} Ha</span>
                                </div>
                                <div class="pr-breakdown-row">
                                    <span>Mutasi PALM</span>
                                    <span>{{ number_format($t['mutasi_palm'], 2, ',', '.') }} Ha</span>
                                </div>
                                <div class="pr-breakdown-row">
                                    <span>Mutasi SGN</span>
                                    <span>{{ number_format($t['mutasi_sgn'], 2, ',', '.') }} Ha</span>
                                </div>
                                <div class="pr-breakdown-row">
                                    <span>Total Mutasi</span>
                                    <span>{{ number_format($t['mutasi_total'], 2, ',', '.') }} Ha</span>
                                </div>
                                <div class="pr-breakdown-row">
                                    <span>% Mutasi</span>
                                    <span>{{ $t['luas_awal'] > 0 ? number_format(($t['mutasi_total'] / $t['luas_awal']) * 100, 2, ',', '.') : '0,00' }}%</span>
                                </div>
                            </div>
                        </div>

                        <!-- Card SDM -->
                        <div class="pr-metric-card card-sdm" onclick="openRegionalModal('{{ $tab['kode'] }}', 'sdm')">
                            <div>
                                <div class="pr-card-top">
                                    <div class="flex items-center gap-3">
                                        <div class="pr-card-icon"><i class="fas fa-users"></i></div>
                                        <div>
                                            <div class="pr-card-label">SDM</div>
                                            <div class="text-xs text-gray-400">Orang (Org)</div>
                                        </div>
                                    </div>
                                    <span class="pr-card-hint"><i class="fas fa-search-plus"></i> Rincian Kebun</span>
                                </div>
                                <div class="pr-main-value">
                                    {{ number_format($t['sdm_jml'], 0, ',', '.') }} <span class="text-sm font-semibold text-gray-500">Org</span>
                                </div>
                                <div class="pr-main-sub">Jumlah Karyawan</div>
                            </div>
                            <div class="pr-breakdown-list">
                                <div class="pr-breakdown-row">
                                    <span>Pegawai Tetap</span>
                                    <span>{{ number_format($t['sdm_tetap'], 0, ',', '.') }} Org</span>
                                </div>
                                <div class="pr-breakdown-row">
                                    <span>Pegawai Tidak Tetap</span>
                                    <span>{{ number_format($t['sdm_pkwt'], 0, ',', '.') }} Org</span>
                                </div>
                                <div class="pr-breakdown-row">
                                    <span>Rasio Tetap</span>
                                    <span>
                                        {{ $t['sdm_jml'] > 0 ? number_format(($t['sdm_tetap'] / $t['sdm_jml']) * 100, 2, ',', '.') : '0,00' }}%
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Card SGA -->
                        <div class="pr-metric-card card-sga" onclick="openRegionalModal('{{ $tab['kode'] }}', 'sga')">
                            <div>
                                <div class="pr-card-top">
                                    <div class="flex items-center gap-3">
                                        <div class="pr-card-icon"><i class="fas fa-coins"></i></div>
                                        <div>
                                            <div class="pr-card-label">SGA</div>
                                            <div class="text-xs text-gray-400">Rupiah (Rp)</div>
                                        </div>
                                    </div>
                                    <span class="pr-card-hint"><i class="fas fa-search-plus"></i> Rincian Kebun</span>
                                </div>
                                <div class="pr-main-value">
                                    Rp {{ number_format($t['sga_jml'] / 1000000000, 2, ',', '.') }} <span class="text-sm font-semibold text-gray-500">M</span>
                                </div>
                                <div class="pr-main-sub">Rp {{ number_format($t['sga_jml'], 2, ',', '.') }}</div>
                            </div>
                            <div class="pr-breakdown-list">
                                <div class="pr-breakdown-row">
                                    <span>P. Cost</span>
                                    <span>Rp {{ number_format($t['sga_pcost'], 2, ',', '.') }}</span>
                                </div>
                                <div class="pr-breakdown-row">
                                    <span>Non P. Cost</span>
                                    <span>Rp {{ number_format($t['sga_non_pcost'], 2, ',', '.') }}</span>
                                </div>
                                <div class="pr-breakdown-row">
                                    <span>SGA RKAP</span>
                                    <span>Rp {{ number_format($t['sga_rkap'], 2, ',', '.') }}</span>
                                </div>
                                <div class="pr-breakdown-row">
                                    <span>% Realisasi vs RKAP</span>
                                    <span>
                                        {{ $t['sga_rkap'] > 0 ? number_format(($t['sga_jml'] / $t['sga_rkap']) * 100, 2, ',', '.') : '0,00' }}%
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($showRegionalMap)
                        <!-- Peta Batas Kebun Regional (GeoJSON dari KML) -->
                        <div class="pr-section-card" style="margin-top: 20px;">
                            <div class="pr-section-title" style="margin-bottom: 12px;">
                                <div class="flex items-center gap-2.5">
                                    <span style="color: #166534;"><i class="fas fa-map-marked-alt mr-1.5"></i>Peta Batas Kebun — {{ $tab['nama'] }}</span>
                                    <span id="regMapBadge-{{ $tab['kode'] }}" class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200">Memuat...</span>
                                </div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    @if ($tab['kode'] === 'REG5')
                                        <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-slate-600 mr-2">
                                            <span class="inline-block w-3 h-3 rounded-sm" style="background:#0284c7;"></span> Ex Reg 4
                                            <span class="inline-block w-3 h-3 rounded-sm ml-2" style="background:#16a34a;"></span> Reg 5
                                        </span>
                                    @endif
                                    <button type="button" class="px-2.5 py-1 rounded-lg text-xs font-semibold border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 transition" onclick="resetRegionalMapZoom('{{ $tab['kode'] }}')">
                                        <i class="fas fa-compress-arrows-alt mr-1"></i> Reset Zoom
                                    </button>
                                    <button type="button" class="px-2.5 py-1 rounded-lg text-xs font-semibold border border-emerald-700 bg-emerald-50 text-emerald-800 hover:bg-emerald-100 transition" onclick="toggleRegionalMapCard('{{ $tab['kode'] }}')">
                                        <i class="fas fa-chevron-up mr-1" id="iconToggleRegMap-{{ $tab['kode'] }}"></i>
                                        <span id="textToggleRegMap-{{ $tab['kode'] }}">Sembunyikan Peta</span>
                                    </button>
                                </div>
                            </div>
                            <div id="regMapBody-{{ $tab['kode'] }}" class="relative">
                                <div id="regMap-{{ $tab['kode'] }}" style="height: 460px; width: 100%; border-radius: 12px; border: 1px solid #cbd5e1; z-index: 1;"></div>
                                <div id="regMapLoader-{{ $tab['kode'] }}" class="absolute inset-0 flex items-center justify-center bg-slate-50/85 rounded-xl z-[2]">
                                    <div class="text-sm font-semibold text-emerald-800">
                                        <i class="fas fa-spinner fa-spin mr-2"></i>Memuat peta batas kebun {{ $tab['nama'] }}...
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </section>
            @endforeach
        </main>
    </div>

    <!-- Modal Rincian Per Kebun -->
    <div id="detailModalBackdrop" class="pr-modal-backdrop" onclick="if(event.target === this) closeDetailModal()">
        <div class="pr-modal">
            <div class="pr-modal-header">
                <div>
                    <h3 id="modalTitle" class="pr-modal-title">Rincian Per Kebun</h3>
                    <p id="modalSubtitle" class="pr-modal-subtitle">Detail unit kebun</p>
                </div>
                <button type="button" class="pr-modal-close" onclick="closeDetailModal()" aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="modalTabsBar" class="pr-modal-tabs">
                <button type="button" id="modalTabEntity" class="pr-modal-tab active" onclick="switchModalTab('entity')">
                    <i class="fas fa-building"></i> <span id="modalTabEntityLabel">Rekapitulasi per Entitas</span>
                </button>
                <button type="button" id="modalTabJobLevel" class="pr-modal-tab" onclick="switchModalTab('job_level')">
                    <i class="fas fa-layer-group"></i> <span>Job Level</span>
                </button>
                <button type="button" id="modalTabBod" class="pr-modal-tab" onclick="switchModalTab('bod')">
                    <i class="fas fa-sitemap"></i> <span>Sebaran BOD Level &amp; Job Group</span>
                </button>
            </div>
            <div class="pr-modal-toolbar">
                <div class="flex items-center gap-2 flex-wrap">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs"></i>
                        <input type="text" id="modalSearchInput" class="pr-search-input" placeholder="Cari Plant atau Unit Kebun..." oninput="renderModalTable()">
                    </div>
                    <select id="modalBodFilter" class="pr-bod-select" style="display: none;" onchange="renderModalTable()">
                        <option value="">Semua BOD Level</option>
                        <option value="BOC">BOC</option>
                        <option value="BOD">BOD</option>
                        <option value="BOM">BOM</option>
                        <option value="BOD-1">BOD-1</option>
                        <option value="BOD-2">BOD-2</option>
                        <option value="BOD-3">BOD-3</option>
                        <option value="BOD-4">BOD-4</option>
                        <option value="BOD-5">BOD-5</option>
                        <option value="BOD-6">BOD-6</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                    <div id="modalJobLevelActions" class="flex items-center gap-1.5" style="display: none;">
                        <button type="button" class="pr-jl-btn" onclick="expandAllJobLevel()">
                            <i class="fas fa-plus-square mr-1"></i> Expand Semua
                        </button>
                        <button type="button" class="pr-jl-btn" onclick="collapseAllJobLevel()">
                            <i class="fas fa-minus-square mr-1"></i> Collapse Semua
                        </button>
                    </div>
                </div>
                <div id="modalRowCount" class="text-xs font-semibold text-gray-500"></div>
            </div>
            <div class="pr-modal-body">
                <table class="pr-table" id="modalDetailTable">
                    <thead id="modalTableHead"></thead>
                    <tbody id="modalTableBody"></tbody>
                    <tfoot id="modalTableFoot"></tfoot>
                </table>
            </div>
            <div id="modalNote" class="pr-note-banner" style="display: none; margin: 0 24px 18px;">
                <i class="fas fa-info-circle text-amber-600 text-base"></i>
                <span id="modalNoteText"></span>
            </div>
        </div>
    </div>

    <!-- Modal Daftar Karyawan -->
    <div id="employeeModalBackdrop" class="pr-modal-backdrop" style="z-index: 100050;" onclick="if(event.target === this) closeEmployeeModal()">
        <div class="pr-modal" style="max-width: 1280px; width: 95vw;">
            <div class="pr-modal-header">
                <div>
                    <h3 id="empModalTitle" class="pr-modal-title">Daftar Karyawan</h3>
                    <p id="empModalSubtitle" class="pr-modal-subtitle">Rincian NIK, Nama Karyawan, Jabatan, dan Unit Kerja</p>
                </div>
                <button type="button" class="pr-modal-close" onclick="closeEmployeeModal()" aria-label="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="pr-modal-toolbar">
                <div class="relative">
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-xs"></i>
                    <input type="text" id="empSearchInput" class="pr-search-input" placeholder="Cari NIK, Nama, Jabatan, atau Unit Kerja..." oninput="renderEmployeeTable()">
                </div>
                <div id="empRowCount" class="text-xs font-semibold text-gray-500"></div>
            </div>
            <div class="pr-modal-body">
                <table class="pr-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIK</th>
                            <th>Nama Karyawan</th>
                            <th>Jabatan</th>
                            <th>Unit Kerja</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="empTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @if ($showRegionalMap)
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @endif
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const ALL_GROUPS = @json($allGroups);
        const ALLOWED_REG_KODE = @json($allowedRegKode ?? null);
        const BOD_MATRIX = @json($bodMatrix ?? []);
        const BOD_REGIONALS = @json($bodRegionals ?? []);
        const GROUP_MAP = {};
        ALL_GROUPS.forEach(g => { GROUP_MAP[g.kode] = g; });

        // Format angka standar Indonesia (seragam 2 digit di belakang koma untuk desimal/Rp)
        function fmtDec(val) {
            if (val === null || val === undefined || isNaN(val)) return '-';
            return new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }).format(val);
        }

        function fmtInt(val) {
            if (val === null || val === undefined || isNaN(val)) return '-';
            return new Intl.NumberFormat('id-ID', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }).format(val);
        }

        // Tab Switching
        function switchTab(tabKode) {
            document.querySelectorAll('.pr-tab-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.tab === tabKode);
            });
            document.querySelectorAll('.pr-tab-panel').forEach(panel => {
                panel.style.display = (panel.id === 'tab-panel-' + tabKode) ? 'block' : 'none';
            });
            window.scrollTo({ top: 0, behavior: 'smooth' });
            if (tabKode !== 'SUMMARY' && typeof loadRegionalMap === 'function') {
                loadRegionalMap(tabKode);
            }
        }

        document.querySelectorAll('.pr-tab-btn').forEach(btn => {
            btn.addEventListener('click', () => switchTab(btn.dataset.tab));
        });

        // Sub-Tab Switching di dalam Executive Summary (Data Tabular vs Visualisasi Chart)
        function switchExecSubTab(mode) {
            const isTabular = mode === 'tabular';
            document.getElementById('execSubTabular').style.display = isTabular ? 'block' : 'none';
            document.getElementById('execSubChart').style.display = isTabular ? 'none' : 'block';

            const btnTab = document.getElementById('btnExecTabular');
            const btnChart = document.getElementById('btnExecChart');
            btnTab.style.background = isTabular ? '#166534' : 'transparent';
            btnTab.style.color = isTabular ? '#ffffff' : '#166534';
            btnChart.style.background = isTabular ? 'transparent' : '#166534';
            btnChart.style.color = isTabular ? '#166534' : '#ffffff';

            if (!isTabular && window.Chart && Chart.instances) {
                Object.values(Chart.instances).forEach(ch => ch.resize());
            }
        }

        // Modal State
        let currentModalRows = [];
        let currentMetric = 'luas';
        let currentModalScope = 'summary';
        let currentRegionalKode = null;
        let currentSdmTab = 'entity';
        let expandedJobLevelRegions = new Set();
        let sortState = { key: null, dir: 'asc' };

        function setupModalTabs(metric, scope) {
            const tabsBar = document.getElementById('modalTabsBar');
            const entityLabel = document.getElementById('modalTabEntityLabel');
            expandedJobLevelRegions = new Set();
            if (scope === 'regional' && currentRegionalKode) {
                expandedJobLevelRegions.add(currentRegionalKode);
            }
            if (metric === 'sdm') {
                tabsBar.classList.add('show');
                entityLabel.textContent = scope === 'summary' ? 'Rekapitulasi per Entitas' : 'Rincian per Unit Kebun';
                switchModalTab('entity', false);
            } else {
                tabsBar.classList.remove('show');
                currentSdmTab = 'entity';
                document.getElementById('modalBodFilter').style.display = 'none';
                document.getElementById('modalJobLevelActions').style.display = 'none';
                document.getElementById('modalSearchInput').placeholder = 'Cari Plant atau Unit Kebun...';
            }
        }

        function switchModalTab(tab, shouldRender = true) {
            currentSdmTab = tab;
            document.getElementById('modalTabEntity').classList.toggle('active', tab === 'entity');
            document.getElementById('modalTabJobLevel').classList.toggle('active', tab === 'job_level');
            document.getElementById('modalTabBod').classList.toggle('active', tab === 'bod');
            const isBod = currentMetric === 'sdm' && tab === 'bod';
            const isJl = currentMetric === 'sdm' && tab === 'job_level';
            document.getElementById('modalBodFilter').style.display = isBod ? 'inline-block' : 'none';
            document.getElementById('modalJobLevelActions').style.display = (isJl && currentModalScope === 'summary') ? 'flex' : 'none';
            if (isBod) {
                document.getElementById('modalSearchInput').placeholder = 'Cari BOD Level atau Job Group...';
            } else if (isJl) {
                document.getElementById('modalSearchInput').placeholder = 'Cari Regional, Plant, atau Kebun...';
            } else {
                document.getElementById('modalSearchInput').placeholder = 'Cari Plant atau Unit Kebun...';
            }
            if (shouldRender) {
                document.getElementById('modalSearchInput').value = '';
                document.getElementById('modalBodFilter').value = '';
                renderModalTable();
            }
        }

        function toggleJobLevelRegion(kode) {
            if (ALLOWED_REG_KODE && kode !== ALLOWED_REG_KODE) return;
            if (expandedJobLevelRegions.has(kode)) {
                expandedJobLevelRegions.delete(kode);
            } else {
                expandedJobLevelRegions.add(kode);
            }
            renderModalTable();
        }

        function expandAllJobLevel() {
            ALL_GROUPS.forEach(g => {
                if (!ALLOWED_REG_KODE || g.kode === ALLOWED_REG_KODE) {
                    expandedJobLevelRegions.add(g.kode);
                }
            });
            renderModalTable();
        }

        function collapseAllJobLevel() {
            expandedJobLevelRegions.clear();
            renderModalTable();
        }

        function openRegionalModal(kode, metric) {
            if (ALLOWED_REG_KODE && kode !== ALLOWED_REG_KODE) return;
            const group = GROUP_MAP[kode];
            if (!group) return;

            currentMetric = metric;
            currentModalScope = 'regional';
            currentRegionalKode = kode;
            currentModalRows = group.units.map(u => ({
                label_kode: u.plant || '-',
                label_nama: u.unit_kebun,
                luas_awal: u.luas_awal,
                mutasi_palm: u.mutasi_palm,
                mutasi_sgn: u.mutasi_sgn,
                mutasi_total: u.mutasi_total,
                luas_pasca: u.luas_pasca,
                sdm_tetap: u.sdm_tetap,
                sdm_pkwt: u.sdm_pkwt,
                sdm_jml: u.sdm_jml,
                sga_pcost: u.sga_pcost,
                sga_non_pcost: u.sga_non_pcost,
                sga_jml: u.sga_jml,
            }));

            const metricTitles = {
                luas: 'Rincian Luas Areal (Ha)',
                sdm: 'Rincian SDM (Org)',
                sga: 'Rincian SGA (Rp)',
                all: 'Rincian Lengkap Unit Kebun (Luas, SDM, SGA)'
            };

            document.getElementById('modalTitle').textContent = `${metricTitles[metric]} — ${group.nama}`;
            document.getElementById('modalSubtitle').textContent = `Daftar unit kebun / entitas di ${group.nama}`;
            document.getElementById('modalSearchInput').value = '';
            document.getElementById('modalBodFilter').value = '';
            sortState = { key: null, dir: 'asc' };

            const modalNoteEl = document.getElementById('modalNote');
            if (group.note) {
                document.getElementById('modalNoteText').innerHTML = `<strong>Catatan:</strong> ${group.note}`;
                modalNoteEl.style.display = 'flex';
            } else {
                modalNoteEl.style.display = 'none';
            }

            setupModalTabs(metric, 'regional');
            renderModalTable();
            document.getElementById('detailModalBackdrop').classList.add('open');
            syncModalScrollLock();
        }

        function openSummaryModal(metric) {
            currentMetric = metric;
            currentModalScope = 'summary';
            currentRegionalKode = null;
            currentModalRows = ALL_GROUPS.map(g => ({
                label_kode: g.kode,
                label_nama: g.nama,
                luas_awal: g.totals.luas_awal,
                mutasi_palm: g.totals.mutasi_palm,
                mutasi_sgn: g.totals.mutasi_sgn,
                mutasi_total: g.totals.mutasi_total,
                luas_pasca: g.totals.luas_pasca,
                sdm_tetap: g.totals.sdm_tetap,
                sdm_pkwt: g.totals.sdm_pkwt,
                sdm_jml: g.totals.sdm_jml,
                sga_pcost: g.totals.sga_pcost,
                sga_non_pcost: g.totals.sga_non_pcost,
                sga_jml: g.totals.sga_jml,
                sga_rkap: g.totals.sga_rkap,
                sga_pct: g.totals.sga_rkap > 0 ? (g.totals.sga_jml / g.totals.sga_rkap) * 100 : 0,
                revenue: g.totals.revenue,
            }));

            const metricTitles = {
                luas: 'Rekapitulasi Luas Areal per Regional (Ha)',
                sdm: 'Rekapitulasi SDM per Entitas (Org)',
                sga: 'Rekapitulasi SGA per Entitas (Rp)',
                revenue: 'Rekapitulasi Revenue per Entitas (Rp)'
            };

            document.getElementById('modalTitle').textContent = metricTitles[metric];
            document.getElementById('modalSubtitle').textContent = 'Ringkasan seluruh Regional & Head Office';
            document.getElementById('modalSearchInput').value = '';
            document.getElementById('modalBodFilter').value = '';
            sortState = { key: null, dir: 'asc' };
            document.getElementById('modalNote').style.display = 'none';

            setupModalTabs(metric, 'summary');
            renderModalTable();
            document.getElementById('detailModalBackdrop').classList.add('open');
            syncModalScrollLock();
        }

        function syncModalScrollLock() {
            const detailOpen = document.getElementById('detailModalBackdrop').classList.contains('open');
            const empOpen = document.getElementById('employeeModalBackdrop').classList.contains('open');
            document.body.style.overflow = (detailOpen || empOpen) ? 'hidden' : '';
            const detailBody = document.querySelector('#detailModalBackdrop .pr-modal-body');
            if (detailBody) {
                detailBody.style.overflow = empOpen ? 'hidden' : 'auto';
            }
        }

        function closeDetailModal() {
            document.getElementById('detailModalBackdrop').classList.remove('open');
            syncModalScrollLock();
        }

        function closeEmployeeModal() {
            document.getElementById('employeeModalBackdrop').classList.remove('open');
            syncModalScrollLock();
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                if (document.getElementById('employeeModalBackdrop').classList.contains('open')) {
                    closeEmployeeModal();
                } else {
                    closeDetailModal();
                }
            }
        });

        const EMPLOYEES_ENDPOINT = @json(route('profil_regional.employees'));
        let currentEmpRows = [];

        function empCell(val, params, label, extraClass = '') {
            if (!val || val <= 0) {
                return `<span class="text-slate-300">-</span>`;
            }
            const payload = encodeURIComponent(JSON.stringify({ params, label }));
            return `<button type="button" class="pr-emp-link ${extraClass}" onclick="event.stopPropagation(); openEmployeeModal('${payload}')">${fmtInt(val)}</button>`;
        }

        async function openEmployeeModal(encodedPayload) {
            const { params, label } = JSON.parse(decodeURIComponent(encodedPayload));
            document.getElementById('empModalTitle').textContent = `Daftar Karyawan — ${label}`;
            document.getElementById('empModalSubtitle').textContent = 'Memuat data dari HRIS...';
            document.getElementById('empSearchInput').value = '';
            document.getElementById('empRowCount').textContent = '';
            document.getElementById('empTableBody').innerHTML = `
                <tr><td colspan="6" class="text-center py-8 text-slate-400">
                    <i class="fas fa-spinner fa-spin mr-2"></i>Mengambil data karyawan...
                </td></tr>
            `;
            document.getElementById('employeeModalBackdrop').classList.add('open');
            syncModalScrollLock();

            try {
                const qs = new URLSearchParams(params).toString();
                const res = await fetch(`${EMPLOYEES_ENDPOINT}?${qs}`);
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const json = await res.json();
                currentEmpRows = json.employees || [];
                document.getElementById('empModalSubtitle').textContent = `Total ${fmtInt(currentEmpRows.length)} karyawan`;
                renderEmployeeTable();
            } catch (err) {
                document.getElementById('empModalSubtitle').textContent = 'Gagal memuat data karyawan';
                document.getElementById('empTableBody').innerHTML = `
                    <tr><td colspan="6" class="text-center py-8 text-red-500">Terjadi kesalahan saat mengambil data (${err.message}).</td></tr>
                `;
            }
        }

        function renderEmployeeTable() {
            const q = document.getElementById('empSearchInput').value.trim().toLowerCase();
            const rows = currentEmpRows.filter(r => {
                if (!q) return true;
                return (r.nik && r.nik.toLowerCase().includes(q)) ||
                       (r.nama && r.nama.toLowerCase().includes(q)) ||
                       (r.jabatan && r.jabatan.toLowerCase().includes(q)) ||
                       (r.unit_kerja && r.unit_kerja.toLowerCase().includes(q)) ||
                       (r.status && r.status.toLowerCase().includes(q));
            });

            document.getElementById('empRowCount').textContent = `Menampilkan ${fmtInt(rows.length)} dari ${fmtInt(currentEmpRows.length)} karyawan`;

            if (rows.length === 0) {
                document.getElementById('empTableBody').innerHTML = `
                    <tr><td colspan="6" class="text-center py-8 text-slate-400">Tidak ada data karyawan yang sesuai.</td></tr>
                `;
                return;
            }

            document.getElementById('empTableBody').innerHTML = rows.map((r, idx) => {
                const badge = r.status === 'Tetap'
                    ? `<span class="pr-emp-badge-tetap">Tetap</span>`
                    : `<span class="pr-emp-badge-tt">Tidak Tetap</span>`;
                return `
                    <tr>
                        <td>${idx + 1}</td>
                        <td class="font-mono text-xs text-slate-700">${r.nik}</td>
                        <td class="font-semibold text-slate-800">${r.nama}</td>
                        <td class="text-slate-700">${r.jabatan}</td>
                        <td class="text-slate-600">${r.unit_kerja}</td>
                        <td>${badge}</td>
                    </tr>
                `;
            }).join('');
        }

        function toggleSort(key) {
            if (sortState.key === key) {
                sortState.dir = sortState.dir === 'asc' ? 'desc' : 'asc';
            } else {
                sortState.key = key;
                sortState.dir = 'desc';
            }
            renderModalTable();
        }

        function filterAndSortRows(baseRows, query, sortObj) {
            let rows = baseRows.filter(r => {
                if (!query) return true;
                return (r.label_kode && r.label_kode.toLowerCase().includes(query)) ||
                       (r.label_nama && r.label_nama.toLowerCase().includes(query));
            });

            if (sortObj.key) {
                const k = sortObj.key;
                const dir = sortObj.dir === 'asc' ? 1 : -1;
                rows = [...rows].sort((a, b) => {
                    const va = a[k] ?? -Infinity;
                    const vb = b[k] ?? -Infinity;
                    if (typeof va === 'string' || typeof vb === 'string') {
                        return String(va).localeCompare(String(vb)) * dir;
                    }
                    return (va - vb) * dir;
                });
            }
            return rows;
        }

        function renderModalTable() {
            const tableEl = document.getElementById('modalDetailTable');
            if (currentMetric === 'sdm' && currentSdmTab === 'bod') {
                tableEl.classList.add('pr-matrix-table');
                renderBodMatrixTable();
                return;
            }
            if (currentMetric === 'sdm' && currentSdmTab === 'job_level') {
                tableEl.classList.add('pr-matrix-table');
                renderJobLevelTable();
                return;
            }
            tableEl.classList.remove('pr-matrix-table');

            const query = document.getElementById('modalSearchInput').value.trim().toLowerCase();
            const rows = filterAndSortRows(currentModalRows, query, sortState);

            document.getElementById('modalRowCount').textContent = `Menampilkan ${rows.length} baris`;

            renderMetricTable(
                rows,
                currentMetric,
                document.getElementById('modalTableHead'),
                document.getElementById('modalTableBody'),
                document.getElementById('modalTableFoot'),
                'toggleSort'
            );
        }

        function renderBodMatrixTable() {
            const query = document.getElementById('modalSearchInput').value.trim().toLowerCase();
            const bodFilter = document.getElementById('modalBodFilter').value;
            const thead = document.getElementById('modalTableHead');
            const tbody = document.getElementById('modalTableBody');
            const tfoot = document.getElementById('modalTableFoot');

            const isRegional = currentModalScope === 'regional' && currentRegionalKode;
            const rows = BOD_MATRIX.filter(r => {
                if (bodFilter && r.bod_level !== bodFilter) return false;
                if (query) {
                    const matchBod = (r.bod_level || '').toLowerCase().includes(query);
                    const matchJob = (r.job_group || '').toLowerCase().includes(query);
                    if (!matchBod && !matchJob) return false;
                }
                if (isRegional) {
                    const cell = (r.by_regional && r.by_regional[currentRegionalKode]) || { tetap: 0, pkwt: 0 };
                    return (cell.tetap + cell.pkwt) > 0;
                }
                return true;
            });

            document.getElementById('modalRowCount').textContent = `Menampilkan ${rows.length} baris`;

            const bodBadge = (lvl) => {
                const safe = (lvl || 'Lainnya').replace(/[^A-Za-z0-9-]/g, '');
                return `<span class="pr-bod-badge pr-bod-${safe}">${lvl}</span>`;
            };

            const fmtCell = (val) => val > 0
                ? `<span class="font-semibold text-slate-800">${fmtInt(val)}</span>`
                : `<span class="text-slate-300">-</span>`;

            if (isRegional) {
                thead.innerHTML = `
                    <tr>
                        <th>No</th>
                        <th>BOD Level</th>
                        <th>Job Group</th>
                        <th class="text-num">Tetap (Org)</th>
                        <th class="text-num">Tidak Tetap (Org)</th>
                        <th class="text-num">Jumlah (Org)</th>
                    </tr>
                `;

                let sumTetap = 0, sumPkwt = 0, sumJml = 0;
                tbody.innerHTML = rows.map((r, idx) => {
                    const cell = (r.by_regional && r.by_regional[currentRegionalKode]) || { tetap: 0, pkwt: 0 };
                    const jml = cell.tetap + cell.pkwt;
                    sumTetap += cell.tetap;
                    sumPkwt += cell.pkwt;
                    sumJml += jml;
                    const regName = (GROUP_MAP[currentRegionalKode] && GROUP_MAP[currentRegionalKode].nama) || currentRegionalKode;

                    return `
                        <tr>
                            <td>${idx + 1}</td>
                            <td>${bodBadge(r.bod_level)}</td>
                            <td class="font-semibold text-slate-800">${r.job_group}</td>
                            <td class="text-num">${empCell(cell.tetap, { regional_kode: currentRegionalKode, bod_level: r.bod_level, job_group: r.job_group, sdm_type: 'tetap' }, `${regName} • ${r.bod_level} • ${r.job_group} (Tetap)`)}</td>
                            <td class="text-num">${empCell(cell.pkwt, { regional_kode: currentRegionalKode, bod_level: r.bod_level, job_group: r.job_group, sdm_type: 'tidak_tetap' }, `${regName} • ${r.bod_level} • ${r.job_group} (Tidak Tetap)`)}</td>
                            <td class="text-num font-bold">${empCell(jml, { regional_kode: currentRegionalKode, bod_level: r.bod_level, job_group: r.job_group, sdm_type: 'all' }, `${regName} • ${r.bod_level} • ${r.job_group}`)}</td>
                        </tr>
                    `;
                }).join('');

                tfoot.innerHTML = `
                    <tr>
                        <td colspan="3">TOTAL</td>
                        <td class="text-num">${fmtInt(sumTetap)}</td>
                        <td class="text-num">${fmtInt(sumPkwt)}</td>
                        <td class="text-num">${fmtInt(sumJml)}</td>
                    </tr>
                `;
                return;
            }

            // Matrix lintas seluruh regional
            const regHeadersTop = BOD_REGIONALS.map(reg =>
                `<th colspan="2" class="text-center">${reg.nama.toUpperCase()}</th>`
            ).join('');
            const regHeadersSub = BOD_REGIONALS.map(() =>
                `<th class="text-num">Tetap</th><th class="text-num">Tidak Tetap</th>`
            ).join('');

            thead.innerHTML = `
                <tr>
                    <th rowspan="2" class="pr-sticky-1">No</th>
                    <th rowspan="2" class="pr-sticky-2">BOD Level</th>
                    <th rowspan="2" class="pr-sticky-3">Job Group</th>
                    ${regHeadersTop}
                    <th colspan="3" class="text-center">TOTAL</th>
                </tr>
                <tr>
                    ${regHeadersSub}
                    <th class="text-num">Tetap</th>
                    <th class="text-num">Tidak Tetap</th>
                    <th class="text-num">Jumlah</th>
                </tr>
            `;

            const regTotals = {};
            BOD_REGIONALS.forEach(reg => { regTotals[reg.kode] = { tetap: 0, pkwt: 0 }; });
            let grandTetap = 0, grandPkwt = 0, grandJml = 0;

            tbody.innerHTML = rows.map((r, idx) => {
                grandTetap += r.total_tetap || 0;
                grandPkwt += r.total_pkwt || 0;
                grandJml += r.total_jml || 0;

                const regCells = BOD_REGIONALS.map(reg => {
                    const cell = (r.by_regional && r.by_regional[reg.kode]) || { tetap: 0, pkwt: 0 };
                    regTotals[reg.kode].tetap += cell.tetap;
                    regTotals[reg.kode].pkwt += cell.pkwt;
                    const tCell = empCell(cell.tetap, { regional_kode: reg.kode, bod_level: r.bod_level, job_group: r.job_group, sdm_type: 'tetap' }, `${reg.nama} • ${r.bod_level} • ${r.job_group} (Tetap)`);
                    const pCell = empCell(cell.pkwt, { regional_kode: reg.kode, bod_level: r.bod_level, job_group: r.job_group, sdm_type: 'tidak_tetap' }, `${reg.nama} • ${r.bod_level} • ${r.job_group} (Tidak Tetap)`);
                    return `<td class="text-num">${tCell}</td><td class="text-num">${pCell}</td>`;
                }).join('');

                return `
                    <tr>
                        <td class="pr-sticky-1">${idx + 1}</td>
                        <td class="pr-sticky-2">${bodBadge(r.bod_level)}</td>
                        <td class="pr-sticky-3 font-semibold text-slate-800">${r.job_group}</td>
                        ${regCells}
                        <td class="text-num font-semibold">${empCell(r.total_tetap, { bod_level: r.bod_level, job_group: r.job_group, sdm_type: 'tetap' }, `Semua Regional • ${r.bod_level} • ${r.job_group} (Tetap)`)}</td>
                        <td class="text-num font-semibold">${empCell(r.total_pkwt, { bod_level: r.bod_level, job_group: r.job_group, sdm_type: 'tidak_tetap' }, `Semua Regional • ${r.bod_level} • ${r.job_group} (Tidak Tetap)`)}</td>
                        <td class="text-num font-bold text-emerald-800">${empCell(r.total_jml, { bod_level: r.bod_level, job_group: r.job_group, sdm_type: 'all' }, `Semua Regional • ${r.bod_level} • ${r.job_group}`)}</td>
                    </tr>
                `;
            }).join('');

            const regFootCells = BOD_REGIONALS.map(reg =>
                `<td class="text-num">${fmtInt(regTotals[reg.kode].tetap)}</td><td class="text-num">${fmtInt(regTotals[reg.kode].pkwt)}</td>`
            ).join('');

            tfoot.innerHTML = `
                <tr>
                    <td colspan="3" class="pr-sticky-1">TOTAL</td>
                    ${regFootCells}
                    <td class="text-num">${fmtInt(grandTetap)}</td>
                    <td class="text-num">${fmtInt(grandPkwt)}</td>
                    <td class="text-num">${fmtInt(grandJml)}</td>
                </tr>
            `;
        }

        function renderJobLevelTable() {
            const query = document.getElementById('modalSearchInput').value.trim().toLowerCase();
            const thead = document.getElementById('modalTableHead');
            const tbody = document.getElementById('modalTableBody');
            const tfoot = document.getElementById('modalTableFoot');

            thead.innerHTML = `
                <tr>
                    <th rowspan="2" class="pr-sticky-1">No</th>
                    <th rowspan="2" class="pr-sticky-2" style="left: 44px; min-width: 260px; box-shadow: 2px 0 6px -2px rgba(15, 23, 42, 0.12);">Organizational Unit</th>
                    <th colspan="4" class="text-center">KARPIM</th>
                    <th colspan="4" class="text-center">KARPEL</th>
                    <th rowspan="2" class="text-num">Tidak Tetap</th>
                    <th rowspan="2" class="text-num">Lainnya</th>
                    <th rowspan="2" class="text-num">Total</th>
                </tr>
                <tr>
                    <th class="text-num">BOD-1</th>
                    <th class="text-num">BOD-2</th>
                    <th class="text-num">BOD-3</th>
                    <th class="text-num">MBT</th>
                    <th class="text-num">BOD-4</th>
                    <th class="text-num">BOD-5</th>
                    <th class="text-num">BOD-6</th>
                    <th class="text-num">MBT</th>
                </tr>
            `;

            const jlCols = [
                'karpim_bod1', 'karpim_bod2', 'karpim_bod3', 'karpim_mbt',
                'karpel_bod4', 'karpel_bod5', 'karpel_bod6', 'karpel_mbt',
                'tidak_tetap', 'lainnya'
            ];

            const fmtCell = (val) => val > 0
                ? `<span>${fmtInt(val)}</span>`
                : `<span class="text-slate-300">-</span>`;

            const emptyJl = () => ({
                karpim_bod1: 0, karpim_bod2: 0, karpim_bod3: 0, karpim_mbt: 0,
                karpel_bod4: 0, karpel_bod5: 0, karpel_bod6: 0, karpel_mbt: 0,
                tidak_tetap: 0, lainnya: 0, total: 0
            });

            const jlLabels = {
                karpim_bod1: 'KARPIM BOD-1', karpim_bod2: 'KARPIM BOD-2', karpim_bod3: 'KARPIM BOD-3', karpim_mbt: 'KARPIM MBT',
                karpel_bod4: 'KARPEL BOD-4', karpel_bod5: 'KARPEL BOD-5', karpel_bod6: 'KARPEL BOD-6', karpel_mbt: 'KARPEL MBT',
                tidak_tetap: 'Tidak Tetap', lainnya: 'Lainnya'
            };

            const baseGroups = (currentModalScope === 'regional' && currentRegionalKode)
                ? ALL_GROUPS.filter(g => g.kode === currentRegionalKode)
                : ALL_GROUPS;

            const grand = emptyJl();
            let visibleRegionalCount = 0;
            let visibleUnitCount = 0;
            let htmlRows = '';

            baseGroups.forEach((g) => {
                const regMatch = !query ||
                    g.kode.toLowerCase().includes(query) ||
                    g.nama.toLowerCase().includes(query);

                const matchingUnits = (g.units || []).filter(u => {
                    if (!query || regMatch) return true;
                    return (u.plant && u.plant.toLowerCase().includes(query)) ||
                           (u.unit_kebun && u.unit_kebun.toLowerCase().includes(query));
                });

                if (query && !regMatch && matchingUnits.length === 0) {
                    return;
                }

                visibleRegionalCount++;
                const regJl = g.job_level || emptyJl();
                jlCols.forEach(k => { grand[k] += regJl[k] || 0; });
                grand.total += regJl.total || 0;

                const canExpand = !ALLOWED_REG_KODE || g.kode === ALLOWED_REG_KODE;
                const isExpanded = canExpand && (expandedJobLevelRegions.has(g.kode) || (query && matchingUnits.length > 0 && !regMatch));
                const regCells = jlCols.map(k => `<td class="text-num">${fmtCell(regJl[k] || 0)}</td>`).join('');

                htmlRows += `
                    <tr class="pr-jl-parent-row ${isExpanded ? 'expanded' : ''}" ${canExpand ? `onclick="toggleJobLevelRegion('${g.kode}')"` : 'style="cursor: default;"'}>
                        <td class="pr-sticky-1">${visibleRegionalCount}</td>
                        <td class="pr-sticky-2" style="left: 44px; min-width: 260px; box-shadow: 2px 0 6px -2px rgba(15, 23, 42, 0.12);">
                            ${canExpand ? `<span class="pr-jl-toggle"><i class="fas fa-chevron-${isExpanded ? 'down' : 'right'}"></i></span>` : `<span class="pr-jl-toggle" style="opacity:0.35;"><i class="fas fa-lock text-xs"></i></span>`}
                            <i class="fas fa-folder${isExpanded ? '-open' : ''} text-amber-500 mr-1.5"></i>
                            <span>${g.nama}</span>
                            ${canExpand ? `<span class="ml-1.5 text-[11px] font-normal text-slate-400">(${(g.units || []).length} unit)</span>` : ''}
                        </td>
                        ${regCells}
                        <td class="text-num font-bold text-emerald-800">${fmtInt(regJl.total || 0)}</td>
                    </tr>
                `;

                if (isExpanded) {
                    matchingUnits.forEach((u, uIdx) => {
                        visibleUnitCount++;
                        const uJl = u.job_level || emptyJl();
                        const unitPlant = u.plant || (u.unit_kebun === 'KANTOR PERWAKILAN' ? '7S0P' : '');
                        const uCells = jlCols.map(k => `<td class="text-num">${empCell(uJl[k] || 0, { plant: unitPlant, job_level_bucket: k }, `${u.unit_kebun} • ${jlLabels[k]}`)}</td>`).join('');
                        const plantBadge = u.plant
                            ? `<span class="inline-block w-[46px] text-center font-mono text-[11px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 mr-1.5">${u.plant}</span>`
                            : `<span class="inline-block w-[46px] text-center font-mono text-[11px] px-1.5 py-0.5 text-slate-300 mr-1.5">-</span>`;

                        htmlRows += `
                            <tr class="pr-jl-child-row">
                                <td class="pr-sticky-1 text-xs text-slate-400">${visibleRegionalCount}.${uIdx + 1}</td>
                                <td class="pr-sticky-2" style="left: 44px; min-width: 260px; padding-left: 30px; box-shadow: 2px 0 6px -2px rgba(15, 23, 42, 0.12);">
                                    ${plantBadge}<span>${u.unit_kebun}</span>
                                </td>
                                ${uCells}
                                <td class="text-num font-semibold text-slate-700">${empCell(uJl.total || 0, { plant: unitPlant, job_level_bucket: 'total' }, `${u.unit_kebun} • Total SDM`, 'font-semibold text-slate-700')}</td>
                            </tr>
                        `;
                    });
                }
            });

            tbody.innerHTML = htmlRows;

            const grandCells = jlCols.map(k => `<td class="text-num">${fmtInt(grand[k])}</td>`).join('');
            const totalLabel = currentModalScope === 'summary' ? 'TOTAL (PT SUPPCO)' : 'TOTAL';
            tfoot.innerHTML = `
                <tr>
                    <td colspan="2" class="pr-sticky-1">${totalLabel}</td>
                    ${grandCells}
                    <td class="text-num">${fmtInt(grand.total)}</td>
                </tr>
            `;

            document.getElementById('modalRowCount').textContent =
                `Menampilkan ${visibleRegionalCount} regional` + (visibleUnitCount > 0 ? ` • ${visibleUnitCount} unit kebun` : '');
        }

        function renderMetricTable(rows, metric, thead, tbody, tfoot, sortFnName) {

            if (metric === 'luas') {
                thead.innerHTML = `
                    <tr>
                        <th>No</th>
                        <th class="sortable-th" onclick="${sortFnName}('label_kode')">Plant / Kode</th>
                        <th class="sortable-th" onclick="${sortFnName}('label_nama')">Unit Kebun / Entitas</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('luas_awal')">Awal (Ha)</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('mutasi_palm')">Mutasi PALM</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('mutasi_sgn')">Mutasi SGN</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('mutasi_total')">Total Mutasi</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('luas_pasca')">Pasca (Ha)</th>
                    </tr>
                `;

                let sumAwal = 0, sumPalm = 0, sumSgn = 0, sumMut = 0, sumPasca = 0;
                tbody.innerHTML = rows.map((r, idx) => {
                    sumAwal += r.luas_awal || 0;
                    sumPalm += r.mutasi_palm || 0;
                    sumSgn += r.mutasi_sgn || 0;
                    sumMut += r.mutasi_total || 0;
                    sumPasca += r.luas_pasca || 0;

                    return `
                        <tr>
                            <td>${idx + 1}</td>
                            <td class="font-mono text-xs text-slate-600">${r.label_kode}</td>
                            <td class="font-semibold">${r.label_nama}</td>
                            <td class="text-num">${fmtDec(r.luas_awal)}</td>
                            <td class="text-num">${fmtDec(r.mutasi_palm)}</td>
                            <td class="text-num">${fmtDec(r.mutasi_sgn)}</td>
                            <td class="text-num">${fmtDec(r.mutasi_total)}</td>
                            <td class="text-num font-bold ${r.luas_pasca < 0 ? 'val-negative' : ''}">${fmtDec(r.luas_pasca)}</td>
                        </tr>
                    `;
                }).join('');

                tfoot.innerHTML = `
                    <tr>
                        <td colspan="3">TOTAL</td>
                        <td class="text-num">${fmtDec(sumAwal)}</td>
                        <td class="text-num">${fmtDec(sumPalm)}</td>
                        <td class="text-num">${fmtDec(sumSgn)}</td>
                        <td class="text-num">${fmtDec(sumMut)}</td>
                        <td class="text-num ${sumPasca < 0 ? 'val-negative' : ''}">${fmtDec(sumPasca)}</td>
                    </tr>
                `;
            } else if (metric === 'sdm') {
                thead.innerHTML = `
                    <tr>
                        <th>No</th>
                        <th class="sortable-th" onclick="${sortFnName}('label_kode')">Plant / Kode</th>
                        <th class="sortable-th" onclick="${sortFnName}('label_nama')">Unit Kebun / Entitas</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('sdm_tetap')">Tetap (Org)</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('sdm_pkwt')">Tidak Tetap (Org)</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('sdm_jml')">Jumlah (Org)</th>
                    </tr>
                `;

                let sumTetap = 0, sumPkwt = 0, sumJml = 0;
                tbody.innerHTML = rows.map((r, idx) => {
                    sumTetap += r.sdm_tetap || 0;
                    sumPkwt += r.sdm_pkwt || 0;
                    sumJml += r.sdm_jml || 0;

                    return `
                        <tr>
                            <td>${idx + 1}</td>
                            <td class="font-mono text-xs text-slate-600">${r.label_kode}</td>
                            <td class="font-semibold">${r.label_nama}</td>
                            <td class="text-num">${fmtInt(r.sdm_tetap)}</td>
                            <td class="text-num">${fmtInt(r.sdm_pkwt)}</td>
                            <td class="text-num font-bold">${fmtInt(r.sdm_jml)}</td>
                        </tr>
                    `;
                }).join('');

                tfoot.innerHTML = `
                    <tr>
                        <td colspan="3">TOTAL</td>
                        <td class="text-num">${fmtInt(sumTetap)}</td>
                        <td class="text-num">${fmtInt(sumPkwt)}</td>
                        <td class="text-num">${fmtInt(sumJml)}</td>
                    </tr>
                `;
            } else if (metric === 'sga') {
                const hasRkap = rows.some(r => r.sga_rkap !== undefined);
                thead.innerHTML = `
                    <tr>
                        <th>No</th>
                        <th class="sortable-th" onclick="${sortFnName}('label_kode')">Plant / Kode</th>
                        <th class="sortable-th" onclick="${sortFnName}('label_nama')">Unit Kebun / Entitas</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('sga_pcost')">P. Cost (Rp)</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('sga_non_pcost')">Non P. Cost (Rp)</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('sga_jml')">Jumlah SGA (Rp)</th>
                        ${hasRkap ? `
                            <th class="text-num sortable-th" onclick="${sortFnName}('sga_rkap')">SGA RKAP (Rp)</th>
                            <th class="text-num sortable-th" onclick="${sortFnName}('sga_pct')">% vs RKAP</th>
                        ` : ''}
                    </tr>
                `;

                let sumPcost = 0, sumNon = 0, sumJml = 0, sumRkap = 0;
                tbody.innerHTML = rows.map((r, idx) => {
                    sumPcost += r.sga_pcost || 0;
                    sumNon += r.sga_non_pcost || 0;
                    sumJml += r.sga_jml || 0;
                    sumRkap += r.sga_rkap || 0;
                    const pct = (r.sga_rkap > 0) ? ((r.sga_jml || 0) / r.sga_rkap) * 100 : 0;

                    return `
                        <tr>
                            <td>${idx + 1}</td>
                            <td class="font-mono text-xs text-slate-600">${r.label_kode}</td>
                            <td class="font-semibold">${r.label_nama}</td>
                            <td class="text-num">${fmtDec(r.sga_pcost)}</td>
                            <td class="text-num">${fmtDec(r.sga_non_pcost)}</td>
                            <td class="text-num font-bold">${fmtDec(r.sga_jml)}</td>
                            ${hasRkap ? `
                                <td class="text-num">${fmtDec(r.sga_rkap)}</td>
                                <td class="text-num font-bold">${fmtDec(pct)}%</td>
                            ` : ''}
                        </tr>
                    `;
                }).join('');

                const totalPct = (sumRkap > 0) ? (sumJml / sumRkap) * 100 : 0;
                tfoot.innerHTML = `
                    <tr>
                        <td colspan="3">TOTAL</td>
                        <td class="text-num">${fmtDec(sumPcost)}</td>
                        <td class="text-num">${fmtDec(sumNon)}</td>
                        <td class="text-num">${fmtDec(sumJml)}</td>
                        ${hasRkap ? `
                            <td class="text-num">${fmtDec(sumRkap)}</td>
                            <td class="text-num">${fmtDec(totalPct)}%</td>
                        ` : ''}
                    </tr>
                `;
            } else if (metric === 'revenue') {
                thead.innerHTML = `
                    <tr>
                        <th>No</th>
                        <th class="sortable-th" onclick="${sortFnName}('label_kode')">Kode</th>
                        <th class="sortable-th" onclick="${sortFnName}('label_nama')">Entitas / Regional</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('revenue')">Revenue (Rp)</th>
                    </tr>
                `;

                let sumRev = 0;
                tbody.innerHTML = rows.map((r, idx) => {
                    sumRev += r.revenue || 0;
                    return `
                        <tr>
                            <td>${idx + 1}</td>
                            <td class="font-mono text-xs text-slate-600">${r.label_kode}</td>
                            <td class="font-semibold">${r.label_nama}</td>
                            <td class="text-num font-bold" style="color: #166534;">${fmtDec(r.revenue)}</td>
                        </tr>
                    `;
                }).join('');

                tfoot.innerHTML = `
                    <tr>
                        <td colspan="3">TOTAL</td>
                        <td class="text-num">${fmtDec(sumRev)}</td>
                    </tr>
                `;
            } else if (metric === 'all') {
                thead.innerHTML = `
                    <tr class="group-row">
                        <th rowspan="2" style="vertical-align: middle;">No</th>
                        <th rowspan="2" class="sortable-th" style="vertical-align: middle;" onclick="${sortFnName}('label_kode')">Plant / Kode</th>
                        <th rowspan="2" class="sortable-th" style="vertical-align: middle;" onclick="${sortFnName}('label_nama')">Unit Kebun / Entitas</th>
                        <th colspan="5">Luas Areal (Ha)</th>
                        <th colspan="3">SDM (Org)</th>
                        <th colspan="3">SGA (Rp)</th>
                    </tr>
                    <tr>
                        <th class="text-num sortable-th" onclick="${sortFnName}('luas_awal')">Awal</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('mutasi_palm')">Mutasi PALM</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('mutasi_sgn')">Mutasi SGN</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('mutasi_total')">Total Mutasi</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('luas_pasca')">Pasca</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('sdm_tetap')">Tetap</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('sdm_pkwt')">Tidak Tetap</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('sdm_jml')">Jumlah</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('sga_pcost')">P. Cost</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('sga_non_pcost')">Non P. Cost</th>
                        <th class="text-num sortable-th" onclick="${sortFnName}('sga_jml')">Jumlah</th>
                    </tr>
                `;

                let sAwal = 0, sPalm = 0, sSgn = 0, sMut = 0, sPasca = 0;
                let sTetap = 0, sPkwt = 0, sSdm = 0, sPcost = 0, sNon = 0, sSga = 0;

                tbody.innerHTML = rows.map((r, idx) => {
                    sAwal += r.luas_awal || 0;
                    sPalm += r.mutasi_palm || 0;
                    sSgn += r.mutasi_sgn || 0;
                    sMut += r.mutasi_total || 0;
                    sPasca += r.luas_pasca || 0;
                    sTetap += r.sdm_tetap || 0;
                    sPkwt += r.sdm_pkwt || 0;
                    sSdm += r.sdm_jml || 0;
                    sPcost += r.sga_pcost || 0;
                    sNon += r.sga_non_pcost || 0;
                    sSga += r.sga_jml || 0;

                    return `
                        <tr>
                            <td>${idx + 1}</td>
                            <td class="font-mono text-xs text-slate-600">${r.label_kode}</td>
                            <td class="font-semibold">${r.label_nama}</td>
                            <td class="text-num">${fmtDec(r.luas_awal)}</td>
                            <td class="text-num">${fmtDec(r.mutasi_palm)}</td>
                            <td class="text-num">${fmtDec(r.mutasi_sgn)}</td>
                            <td class="text-num">${fmtDec(r.mutasi_total)}</td>
                            <td class="text-num font-bold ${r.luas_pasca < 0 ? 'val-negative' : ''}">${fmtDec(r.luas_pasca)}</td>
                            <td class="text-num">${fmtInt(r.sdm_tetap)}</td>
                            <td class="text-num">${fmtInt(r.sdm_pkwt)}</td>
                            <td class="text-num font-bold">${fmtInt(r.sdm_jml)}</td>
                            <td class="text-num">${fmtDec(r.sga_pcost)}</td>
                            <td class="text-num">${fmtDec(r.sga_non_pcost)}</td>
                            <td class="text-num font-bold">${fmtDec(r.sga_jml)}</td>
                        </tr>
                    `;
                }).join('');

                tfoot.innerHTML = `
                    <tr>
                        <td colspan="3">TOTAL</td>
                        <td class="text-num">${fmtDec(sAwal)}</td>
                        <td class="text-num">${fmtDec(sPalm)}</td>
                        <td class="text-num">${fmtDec(sSgn)}</td>
                        <td class="text-num">${fmtDec(sMut)}</td>
                        <td class="text-num ${sPasca < 0 ? 'val-negative' : ''}">${fmtDec(sPasca)}</td>
                        <td class="text-num">${fmtInt(sTetap)}</td>
                        <td class="text-num">${fmtInt(sPkwt)}</td>
                        <td class="text-num">${fmtInt(sSdm)}</td>
                        <td class="text-num">${fmtDec(sPcost)}</td>
                        <td class="text-num">${fmtDec(sNon)}</td>
                        <td class="text-num">${fmtDec(sSga)}</td>
                    </tr>
                `;
            }
        }

        // Inline Chart Drill-Down Panel (Level Kebun/Unit)
        let drilldownState = {
            kode: null,
            metric: 'luas',
            rows: [],
            sort: { key: null, dir: 'asc' }
        };

        function openChartDrilldown(kode, metric) {
            const group = GROUP_MAP[kode];
            if (!group) return;

            drilldownState.kode = kode;
            drilldownState.metric = metric;
            drilldownState.sort = { key: null, dir: 'asc' };
            drilldownState.rows = group.units.map(u => ({
                label_kode: u.plant || '-',
                label_nama: u.unit_kebun,
                luas_awal: u.luas_awal,
                mutasi_palm: u.mutasi_palm,
                mutasi_sgn: u.mutasi_sgn,
                mutasi_total: u.mutasi_total,
                luas_pasca: u.luas_pasca,
                sdm_tetap: u.sdm_tetap,
                sdm_pkwt: u.sdm_pkwt,
                sdm_jml: u.sdm_jml,
                sga_pcost: u.sga_pcost,
                sga_non_pcost: u.sga_non_pcost,
                sga_jml: u.sga_jml,
            }));

            document.getElementById('drilldownSearchInput').value = '';
            updateDrilldownHeader();
            renderDrilldownTable();

            const panel = document.getElementById('chartDrilldownPanel');
            panel.style.display = 'block';
            panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function updateDrilldownHeader() {
            const group = GROUP_MAP[drilldownState.kode];
            if (!group) return;

            const metricTitles = {
                luas: 'Rincian Luas Areal (Ha)',
                sdm: 'Rincian SDM (Org)',
                sga: 'Rincian SGA (Rp)',
                all: 'Rincian Lengkap Unit Kebun (Luas, SDM, SGA)'
            };

            document.getElementById('drilldownTitle').innerHTML =
                `<i class="fas fa-sitemap mr-2" style="color:#166534"></i>${metricTitles[drilldownState.metric]} — ${group.nama}`;
            document.getElementById('drilldownSubtitle').textContent =
                `Rincian level kebun / unit pada ${group.nama} (${group.units.length} unit)`;

            document.querySelectorAll('#drilldownMetricTabs button').forEach(btn => {
                const active = btn.dataset.ddMetric === drilldownState.metric;
                btn.className = active
                    ? 'px-3 py-1 rounded-md text-xs font-bold text-white shadow-sm transition'
                    : 'px-3 py-1 rounded-md text-xs font-semibold text-slate-600 hover:bg-slate-200 transition';
                btn.style.backgroundColor = active ? '#166534' : '';
            });

            const noteEl = document.getElementById('drilldownNote');
            if (group.note) {
                document.getElementById('drilldownNoteText').innerHTML = `<strong>Catatan:</strong> ${group.note}`;
                noteEl.style.display = 'flex';
            } else {
                noteEl.style.display = 'none';
            }
        }

        function switchDrilldownMetric(metric) {
            drilldownState.metric = metric;
            drilldownState.sort = { key: null, dir: 'asc' };
            updateDrilldownHeader();
            renderDrilldownTable();
        }

        function closeDrilldownPanel() {
            document.getElementById('chartDrilldownPanel').style.display = 'none';
        }

        function toggleDrilldownSort(key) {
            if (drilldownState.sort.key === key) {
                drilldownState.sort.dir = drilldownState.sort.dir === 'asc' ? 'desc' : 'asc';
            } else {
                drilldownState.sort.key = key;
                drilldownState.sort.dir = 'desc';
            }
            renderDrilldownTable();
        }

        function renderDrilldownTable() {
            const query = document.getElementById('drilldownSearchInput').value.trim().toLowerCase();
            const rows = filterAndSortRows(drilldownState.rows, query, drilldownState.sort);

            document.getElementById('drilldownRowCount').textContent = `Menampilkan ${rows.length} baris`;

            renderMetricTable(
                rows,
                drilldownState.metric,
                document.getElementById('drilldownTableHead'),
                document.getElementById('drilldownTableBody'),
                document.getElementById('drilldownTableFoot'),
                'toggleDrilldownSort'
            );
        }

        // Render Executive Summary Charts
        document.addEventListener('DOMContentLoaded', () => {
            const allLabels = ALL_GROUPS.map(g => g.nama.replace('Regional ', 'Reg '));

            // Plugin untuk menampilkan label total di atas setiap bar/stack
            const barTotalLabelPlugin = {
                id: 'barTotalLabel',
                afterDatasetsDraw(chart, args, pluginOptions) {
                    const { ctx } = chart;
                    const formatter = pluginOptions?.formatter || ((v) => fmtDec(v));
                    const stacks = {};

                    chart.data.datasets.forEach((ds, dsIndex) => {
                        const meta = chart.getDatasetMeta(dsIndex);
                        if (meta.hidden) return;
                        const stackKey = ds.stack || '_default';

                        meta.data.forEach((el, dataIndex) => {
                            const key = `${stackKey}__${dataIndex}`;
                            if (!stacks[key]) {
                                stacks[key] = { sum: 0, x: el.x, minY: el.y };
                            }
                            const val = Number(ds.data[dataIndex]) || 0;
                            stacks[key].sum += val;
                            stacks[key].x = el.x;
                            if (el.y < stacks[key].minY) {
                                stacks[key].minY = el.y;
                            }
                        });
                    });

                    ctx.save();
                    ctx.font = 'bold 10px "Google Sans", Inter, sans-serif';
                    ctx.fillStyle = '#1e293b';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'bottom';

                    Object.values(stacks).forEach(st => {
                        if (st.sum <= 0) return;
                        ctx.fillText(formatter(st.sum), st.x, st.minY - 4);
                    });
                    ctx.restore();
                }
            };

            const buildChartOptions = (sourceGroups, metric, tooltipAfterBody, labelFormatter) => ({
                responsive: true,
                maintainAspectRatio: false,
                layout: { padding: { top: 24 } },
                interaction: { mode: 'index', intersect: false },
                onHover: (event, elements) => {
                    event.native.target.style.cursor = elements.length ? 'pointer' : 'default';
                },
                onClick: (event, elements, chart) => {
                    const pts = chart.getElementsAtEventForMode(event, 'index', { intersect: false }, true);
                    if (pts.length > 0) {
                        const idx = pts[0].index;
                        const grp = sourceGroups[idx];
                        if (grp) openChartDrilldown(grp.kode, metric);
                    }
                },
                plugins: {
                    legend: { position: 'bottom' },
                    barTotalLabel: { formatter: labelFormatter },
                    tooltip: {
                        callbacks: {
                            afterBody: tooltipAfterBody
                        }
                    }
                },
                scales: { x: { stacked: true }, y: { stacked: true } }
            });

            new Chart(document.getElementById('chartSummaryLuas'), {
                type: 'bar',
                plugins: [barTotalLabelPlugin],
                data: {
                    labels: allLabels,
                    datasets: [
                        {
                            label: 'Pasca (Ha)',
                            data: ALL_GROUPS.map(g => Number(g.totals.luas_pasca.toFixed(2))),
                            backgroundColor: '#166534',
                            borderRadius: 4
                        },
                        {
                            label: 'Mutasi (Ha)',
                            data: ALL_GROUPS.map(g => Number(g.totals.mutasi_total.toFixed(2))),
                            backgroundColor: '#f97316',
                            borderRadius: 4
                        }
                    ]
                },
                options: buildChartOptions(
                    ALL_GROUPS,
                    'luas',
                    (items) => {
                        const total = items.reduce((s, it) => s + (Number(it.parsed.y) || 0), 0);
                        return ['', `Total Luas Awal: ${fmtDec(total)} Ha`];
                    },
                    (v) => v >= 1000 ? `${fmtDec(v / 1000)}k` : fmtDec(v)
                )
            });

            new Chart(document.getElementById('chartSummarySdm'), {
                type: 'bar',
                plugins: [barTotalLabelPlugin],
                data: {
                    labels: allLabels,
                    datasets: [
                        {
                            label: 'Tetap',
                            data: ALL_GROUPS.map(g => g.totals.sdm_tetap),
                            backgroundColor: '#0d9488',
                            borderRadius: 4
                        },
                        {
                            label: 'Tidak Tetap',
                            data: ALL_GROUPS.map(g => g.totals.sdm_pkwt),
                            backgroundColor: '#5eead4',
                            borderRadius: 4
                        }
                    ]
                },
                options: buildChartOptions(
                    ALL_GROUPS,
                    'sdm',
                    (items) => {
                        const total = items.reduce((s, it) => s + (Number(it.parsed.y) || 0), 0);
                        return ['', `Total SDM: ${fmtInt(total)} Org`];
                    },
                    (v) => fmtInt(v)
                )
            });

            new Chart(document.getElementById('chartSummarySga'), {
                type: 'bar',
                plugins: [barTotalLabelPlugin],
                data: {
                    labels: allLabels,
                    datasets: [
                        {
                            label: 'P. Cost (Miliar)',
                            data: ALL_GROUPS.map(g => Number((g.totals.sga_pcost / 1e9).toFixed(2))),
                            backgroundColor: '#f97316',
                            borderRadius: 4,
                            stack: 'realisasi'
                        },
                        {
                            label: 'Non P. Cost (Miliar)',
                            data: ALL_GROUPS.map(g => Number((g.totals.sga_non_pcost / 1e9).toFixed(2))),
                            backgroundColor: '#fdba74',
                            borderRadius: 4,
                            stack: 'realisasi'
                        },
                        {
                            label: 'SGA RKAP (Miliar)',
                            data: ALL_GROUPS.map(g => Number((g.totals.sga_rkap / 1e9).toFixed(2))),
                            backgroundColor: '#0d9488',
                            borderRadius: 4,
                            stack: 'rkap'
                        }
                    ]
                },
                options: buildChartOptions(
                    ALL_GROUPS,
                    'sga',
                    (items) => {
                        const realisasi = items
                            .filter(it => it.dataset.stack === 'realisasi')
                            .reduce((s, it) => s + (Number(it.parsed.y) || 0), 0);
                        const rkapItem = items.find(it => it.dataset.stack === 'rkap');
                        const rkap = rkapItem ? (Number(rkapItem.parsed.y) || 0) : 0;
                        const pct = rkap > 0 ? (realisasi / rkap) * 100 : 0;
                        return [
                            '',
                            `Total Realisasi SGA: ${fmtDec(realisasi)} M`,
                            `% Realisasi vs RKAP: ${fmtDec(pct)}%`
                        ];
                    },
                    (v) => `${Math.round(v)}M`
                )
            });

            new Chart(document.getElementById('chartSummaryRevenue'), {
                type: 'bar',
                plugins: [barTotalLabelPlugin],
                data: {
                    labels: allLabels,
                    datasets: [
                        {
                            label: 'Revenue (Miliar Rp)',
                            data: ALL_GROUPS.map(g => Number((g.totals.revenue / 1e9).toFixed(2))),
                            backgroundColor: '#166534',
                            borderRadius: 4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { top: 24 } },
                    interaction: { mode: 'index', intersect: false },
                    onHover: (event, elements) => {
                        event.native.target.style.cursor = elements.length ? 'pointer' : 'default';
                    },
                    onClick: () => openSummaryModal('revenue'),
                    plugins: {
                        legend: { position: 'bottom' },
                        barTotalLabel: { formatter: (v) => `${fmtDec(v)}M` },
                        tooltip: {
                            callbacks: {
                                afterBody: (items) => {
                                    const idx = items[0]?.dataIndex;
                                    const grp = idx !== undefined ? ALL_GROUPS[idx] : null;
                                    return grp ? ['', `Total Revenue: Rp ${fmtDec(grp.totals.revenue)}`] : [];
                                }
                            }
                        }
                    },
                    scales: { y: { beginAtZero: true } }
                }
            });
        });

        @if ($showRegionalMap)
        // Peta Batas Kebun per Regional (Leaflet + GeoJSON)
        const regionalMaps = {};
        const regionalGeoLayers = {};

        async function loadRegionalMap(kode) {
            const container = document.getElementById(`regMap-${kode}`);
            if (!container) return;

            if (regionalMaps[kode]) {
                setTimeout(() => {
                    regionalMaps[kode].invalidateSize();
                    if (regionalGeoLayers[kode]) {
                        const bounds = regionalGeoLayers[kode].getBounds();
                        if (bounds.isValid()) regionalMaps[kode].fitBounds(bounds, { padding: [20, 20] });
                    }
                }, 80);
                return;
            }

            const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; OpenStreetMap'
            });
            const satLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 18,
                attribution: '&copy; Esri'
            });

            const map = L.map(container, {
                center: [-2.5, 117.0],
                zoom: 5,
                layers: [satLayer]
            });
            L.control.layers({ 'Satelit': satLayer, 'Peta Jalan': osmLayer }, null, { position: 'topright' }).addTo(map);
            regionalMaps[kode] = map;

            const loader = document.getElementById(`regMapLoader-${kode}`);
            const badge = document.getElementById(`regMapBadge-${kode}`);

            try {
                const url = `{{ asset('geojson/profil_regional') }}/${kode}.geojson`;
                const res = await fetch(url);
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const geojson = await res.json();

                const KEBUN_PALETTE = [
                    '#16a34a', '#2563eb', '#d97706', '#dc2626', '#9333ea',
                    '#0891b2', '#db2777', '#65a30d', '#ea580c', '#4f46e5',
                    '#0d9488', '#ca8a04', '#e11d48', '#0284c7', '#7c3aed',
                    '#059669', '#f59e0b', '#be123c', '#0369a1', '#15803d'
                ];
                const kebunColorMap = {};
                let kebunColorIdx = 0;
                (geojson.features || []).forEach(f => {
                    const key = (f?.properties?.NMKBN || '-').trim().toUpperCase();
                    if (!kebunColorMap[key]) {
                        kebunColorMap[key] = KEBUN_PALETTE[kebunColorIdx % KEBUN_PALETTE.length];
                        kebunColorIdx++;
                    }
                });

                const kebunBoundsMap = {};
                let selectedKebun = null;

                const layer = L.geoJSON(geojson, {
                    style: (feature) => {
                        const key = (feature?.properties?.NMKBN || '-').trim().toUpperCase();
                        const fill = kebunColorMap[key] || '#16a34a';
                        const isSelected = selectedKebun && key === selectedKebun;
                        const isDimmed = selectedKebun && key !== selectedKebun;
                        return {
                            color: isSelected ? '#fde047' : '#ffffff',
                            weight: isSelected ? 3 : 1.8,
                            opacity: isDimmed ? 0.5 : 0.95,
                            fillColor: fill,
                            fillOpacity: isSelected ? 0.65 : (isDimmed ? 0.18 : 0.45)
                        };
                    },
                    onEachFeature: (feature, lyr) => {
                        const p = feature.properties || {};
                        const namaKebun = p.NMKBN || '-';
                        const key = namaKebun.trim().toUpperCase();
                        const namaReg = p.source_reg || p.NMREG || kode;
                        const luasHa = p.LUAS_HA !== undefined ? `${fmtDec(p.LUAS_HA)} Ha` : '-';
                        const tgl = p.TGL_SURV || '-';

                        if (lyr.getBounds && lyr.getBounds().isValid()) {
                            if (!kebunBoundsMap[key]) {
                                kebunBoundsMap[key] = L.latLngBounds(lyr.getBounds());
                            } else {
                                kebunBoundsMap[key].extend(lyr.getBounds());
                            }
                        }

                        lyr.bindTooltip(`<strong>${namaKebun}</strong>`, {
                            sticky: true
                        });
                        lyr.bindPopup(`
                            <div style="min-width: 170px; font-family: inherit;">
                                <div style="font-weight: 800; font-size: 13px; color: #14532d;">${namaKebun}</div>
                                <div style="font-size: 11px; color: #64748b; margin-top: 2px;">${namaReg}</div>
                            </div>
                        `);

                        lyr.on('mouseover', function () {
                            if (selectedKebun !== key) {
                                this.setStyle({ fillOpacity: 0.62, weight: 3 });
                            }
                        });
                        lyr.on('mouseout', function () {
                            layer.resetStyle(this);
                        });
                        lyr.on('click', function () {
                            selectedKebun = key;
                            layer.setStyle(layer.options.style);
                            const targetBounds = kebunBoundsMap[key] || (this.getBounds ? this.getBounds() : null);
                            if (targetBounds && targetBounds.isValid()) {
                                map.fitBounds(targetBounds, { padding: [36, 36], maxZoom: 15, animate: true });
                            }
                        });
                    }
                }).addTo(map);
                layer._resetKebunFocus = () => {
                    selectedKebun = null;
                    layer.setStyle(layer.options.style);
                    map.closePopup();
                };

                regionalGeoLayers[kode] = layer;
                const count = (geojson.features || []).length;
                if (badge) badge.textContent = `${count} Poligon Kebun`;

                const bounds = layer.getBounds();
                if (bounds.isValid()) {
                    setTimeout(() => {
                        map.invalidateSize();
                        map.fitBounds(bounds, { padding: [20, 20] });
                    }, 80);
                }
                if (loader) loader.style.display = 'none';
            } catch (err) {
                if (badge) badge.textContent = 'Gagal memuat';
                if (loader) {
                    loader.innerHTML = `<div class="text-sm font-semibold text-red-600">Gagal memuat peta (${err.message}).</div>`;
                }
            }
        }

        function resetRegionalMapZoom(kode) {
            const map = regionalMaps[kode];
            const layer = regionalGeoLayers[kode];
            if (map && layer) {
                if (typeof layer._resetKebunFocus === 'function') {
                    layer._resetKebunFocus();
                }
                const bounds = layer.getBounds();
                if (bounds.isValid()) map.fitBounds(bounds, { padding: [20, 20], animate: true });
            }
        }

        function toggleRegionalCards(kode) {
            const grid = document.getElementById(`regCardsGrid-${kode}`);
            const icon = document.getElementById(`iconToggleRegCards-${kode}`);
            const text = document.getElementById(`textToggleRegCards-${kode}`);
            const mapEl = document.getElementById(`regMap-${kode}`);
            if (!grid) return;

            const isHidden = grid.style.display === 'none';
            grid.style.display = isHidden ? 'grid' : 'none';
            if (icon) icon.className = isHidden ? 'fas fa-chevron-up' : 'fas fa-chevron-down';
            if (text) text.textContent = isHidden ? 'Sembunyikan Card' : 'Tampilkan Card';
            if (mapEl) mapEl.style.height = isHidden ? '460px' : '580px';

            if (regionalMaps[kode]) {
                setTimeout(() => regionalMaps[kode].invalidateSize(), 100);
            }
        }

        function toggleRegionalMapCard(kode) {
            const body = document.getElementById(`regMapBody-${kode}`);
            const icon = document.getElementById(`iconToggleRegMap-${kode}`);
            const text = document.getElementById(`textToggleRegMap-${kode}`);
            if (!body) return;

            const isHidden = body.style.display === 'none';
            body.style.display = isHidden ? 'block' : 'none';
            if (icon) icon.className = isHidden ? 'fas fa-chevron-up mr-1' : 'fas fa-chevron-down mr-1';
            if (text) text.textContent = isHidden ? 'Sembunyikan Peta' : 'Tampilkan Peta';

            if (isHidden && regionalMaps[kode]) {
                setTimeout(() => regionalMaps[kode].invalidateSize(), 100);
            }
        }
        @endif
    </script>
@endsection

