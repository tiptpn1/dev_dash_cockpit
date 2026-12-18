@extends('layouts.app')

@section('title', 'Profil Kinerja Komoditi')

@section('styles')
<style>
    html, body {
        height: auto !important;
        min-height: 100vh;
        overflow-y: auto !important;
        background-color: #f8fafc !important;
        color: #1e293b;
        font-family: 'Google Sans', 'Inter', 'Roboto', sans-serif;
    }

    .pkk-container {
        width: 100%;
        max-width: 100%;
        margin: 0 auto;
        padding: 16px 16px 36px 16px;
    }

    .pkk-header-card {
        background: linear-gradient(135deg, #064e3b 0%, #166534 60%, #15803d 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 22px 26px;
        box-shadow: 0 10px 25px -5px rgba(22, 101, 52, 0.25);
        margin-bottom: 20px;
    }

    .pkk-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, 0.16);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #ecfdf5;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 9999px;
        letter-spacing: 0.03em;
    }

    .pkk-filter-bar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 14px 18px;
        margin-bottom: 20px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
    }

    .pkk-kom-pill {
        padding: 7px 15px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 700;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #334155;
        text-decoration: none;
        transition: all 0.15s ease;
    }

    .pkk-kom-pill:hover {
        background: #ecfdf5;
        border-color: #86efac;
        color: #166534;
    }

    .pkk-kom-pill.active {
        background: #166534;
        border-color: #166534;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(22, 101, 52, 0.22);
    }

    .pkk-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    @media (max-width: 1100px) {
        .pkk-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .pkk-kpi-grid {
            grid-template-columns: 1fr;
        }
    }

    .pkk-kpi-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .pkk-kpi-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
    }

    .pkk-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    .pkk-table-wrap {
        overflow-x: auto;
        max-height: 70vh;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }

    .pkk-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 12px;
        white-space: nowrap;
    }

    .pkk-table thead th {
        background: #14532d;
        color: #ffffff;
        font-weight: 700;
        padding: 8px 10px;
        border-right: 1px solid rgba(255, 255, 255, 0.14);
        border-bottom: 1px solid rgba(255, 255, 255, 0.18);
        text-align: center;
        position: sticky;
        z-index: 20;
    }

    .pkk-table thead tr:nth-child(1) th {
        top: 0;
    }

    .pkk-table thead tr:nth-child(2) th {
        top: 33px;
        background: #166534;
    }

    .pkk-table tbody td {
        padding: 7px 10px;
        border-bottom: 1px solid #e2e8f0;
        border-right: 1px solid #f1f5f9;
        color: #1e293b;
        background: #ffffff;
    }

    .pkk-table tbody tr.pkk-kebun-row:hover td {
        background: #f0fdf4;
    }

    .pkk-table tbody tr.pkk-subtotal-row td {
        background: #fef9c3;
        font-weight: 800;
        color: #1e293b;
        border-top: 1px solid #eab308;
        border-bottom: 2px solid #ca8a04;
    }

    .pkk-table tfoot td {
        background: #0f172a;
        color: #ffffff;
        font-weight: 800;
        padding: 9px 10px;
        border-right: 1px solid rgba(255, 255, 255, 0.12);
        position: sticky;
        bottom: 0;
        z-index: 20;
    }

    .text-num {
        text-align: right;
        font-variant-numeric: tabular-nums;
    }

    .col-sticky-reg {
        position: sticky;
        left: 0;
        z-index: 15;
        min-width: 48px;
        text-align: center;
    }

    .col-sticky-kebun {
        position: sticky;
        left: 48px;
        z-index: 15;
        min-width: 210px;
        box-shadow: 2px 0 6px -2px rgba(15, 23, 42, 0.12);
    }

    .pkk-table thead th.col-sticky-reg,
    .pkk-table thead th.col-sticky-kebun {
        z-index: 30;
    }

    .pkk-table tfoot td.col-sticky-reg,
    .pkk-table tfoot td.col-sticky-kebun {
        z-index: 30;
    }
</style>
@endsection

@section('content')
@php
    $fmtDec = fn($v) => ($v === null || (float)$v == 0.0) ? '-' : number_format((float)$v, 2, ',', '.');
    $fmtInt = fn($v) => ($v === null || (float)$v == 0.0) ? '-' : number_format((float)$v, 0, ',', '.');
    $fmtFlex = function ($v) {
        if ($v === null || (float)$v == 0.0) return '-';
        $isWhole = abs((float)$v - round((float)$v)) < 0.005;
        return number_format((float)$v, $isWhole ? 0 : 2, ',', '.');
    };
@endphp

<div class="pkk-container">
    <!-- Header -->
    <div class="pkk-header-card">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1.5">
                    <span class="pkk-badge">
                        <i class="fas fa-leaf"></i>
                        <span>KOMODITI: {{ strtoupper($komoditiSelected) }}</span>
                    </span>
                </div>
                <h1 class="text-2xl font-extrabold tracking-tight">Profil Kinerja Komoditi</h1>
                <p class="text-sm text-emerald-100 mt-0.5">
                    Ringkasan luas areal (Statement, TM, ATP, TBM, TU), populasi pohon, produksi per kategori tenaga (2026), LHP, dan tren produktivitas 2022–2026.
                </p>
            </div>
            <div class="text-right">
                <div class="text-xs text-emerald-100 uppercase font-semibold">Cakupan Data</div>
                <div class="text-lg font-extrabold">
                    {{ $regionalSelected === 'ALL' ? 'Seluruh Regional (2, 3, 5, 7, 8)' : 'Regional ' . $regionalSelected }}
                </div>
                <div class="text-xs text-emerald-200">{{ $totalKebunCount }} unit kebun tercatat</div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="pkk-filter-bar flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <span class="text-xs font-bold uppercase text-slate-500 mr-1">Komoditi:</span>
            @foreach ($komoditiList as $kom)
                <a href="{{ route('profil_kinerja_komoditi', ['komoditi' => $kom, 'regional' => $regionalSelected]) }}"
                   class="pkk-kom-pill {{ $komoditiSelected === $kom ? 'active' : '' }}">
                    {{ $kom }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('profil_kinerja_komoditi') }}" class="flex flex-wrap items-center gap-2">
            <input type="hidden" name="komoditi" value="{{ $komoditiSelected }}">
            <label for="regionalFilter" class="text-xs font-bold uppercase text-slate-500">Regional:</label>
            <select id="regionalFilter" name="regional" onchange="this.form.submit()"
                    class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-600">
                <option value="ALL" {{ $regionalSelected === 'ALL' ? 'selected' : '' }}>Semua Regional</option>
                @foreach ($regionalList as $reg)
                    <option value="{{ $reg }}" {{ $regionalSelected === $reg ? 'selected' : '' }}>Regional {{ $reg }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if ($komoditiSelected !== 'Karet' || empty($activeSummary))
        <div class="pkk-card text-center py-14">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-700 text-2xl mb-3">
                <i class="fas fa-database"></i>
            </div>
            <h2 class="text-lg font-bold text-slate-800">Data Komoditi {{ $komoditiSelected }} Belum Tersedia</h2>
            <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">
                Halaman ini masih menggunakan data konsep (hardcode) untuk komoditi <strong>Karet</strong>. Data <strong>{{ $komoditiSelected }}</strong> akan tampil setelah dihubungkan ke database.
            </p>
            <div class="mt-4">
                <a href="{{ route('profil_kinerja_komoditi', ['komoditi' => 'Karet', 'regional' => $regionalSelected]) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-emerald-700 text-white text-xs font-bold hover:bg-emerald-800">
                    <i class="fas fa-arrow-left"></i> Lihat Konsep Karet
                </a>
            </div>
        </div>
    @else
        <!-- Detail Table -->
        <div class="pkk-card">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                <div>
                    <h3 class="text-sm font-extrabold text-slate-800 uppercase tracking-wide">
                        Rincian Profil Kinerja Komoditi {{ $komoditiSelected }} per Kebun
                    </h3>
                    <p class="text-xs text-slate-500">Menampilkan {{ $totalKebunCount }} kebun beserta subtotal regional dan grand total</p>
                </div>
                <div class="relative">
                    <input type="text" id="searchKebunInput" placeholder="Cari nama kebun..."
                           oninput="filterKebunRows()"
                           class="pl-8 pr-3 py-1.5 rounded-lg border border-slate-300 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-600">
                    <i class="fas fa-search text-slate-400 text-xs absolute left-2.5 top-2.5"></i>
                </div>
            </div>

            <div class="pkk-table-wrap">
                <table class="pkk-table" id="pkkDetailTable">
                    <thead>
                        <tr>
                            <th rowspan="2" class="col-sticky-reg">Reg</th>
                            <th rowspan="2" class="col-sticky-kebun">Kebun</th>
                            <th colspan="5">Luas (Ha)</th>
                            <th rowspan="2">Jumlah Ph<br>TM Karet</th>
                            <th colspan="5">Produksi Karet (Kg) 2026</th>
                            <th rowspan="2">Prod LHP<br>2026 (Kg)</th>
                            <th colspan="5">Produktivitas 2022–2026 (Kg/Ha)</th>
                        </tr>
                        <tr>
                            <th>Statement</th>
                            <th>TM Karet</th>
                            <th>ATP</th>
                            <th>TBM</th>
                            <th>TU</th>
                            <th>Kary. Tetap</th>
                            <th>Prod PKWT</th>
                            <th>Prod Borong</th>
                            <th>Prod Vendor</th>
                            <th>Prod Total</th>
                            <th>2022</th>
                            <th>2023</th>
                            <th>2024</th>
                            <th>2025</th>
                            <th>2026</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($groupedRows as $regKode => $rows)
                            @foreach ($rows as $idx => $r)
                                <tr class="pkk-kebun-row" data-kebun="{{ strtolower($r['kebun']) }}">
                                    <td class="col-sticky-reg font-bold">{{ $idx === 0 ? $regKode : '' }}</td>
                                    <td class="col-sticky-kebun font-semibold">{{ $r['kebun'] }}</td>
                                    <td class="text-num" style="background: #fef3c7;">{{ $fmtDec($r['statement']) }}</td>
                                    <td class="text-num font-bold" style="background: #dcfce7;">{{ $fmtDec($r['tm']) }}</td>
                                    <td class="text-num" style="background: #fef9c3;">{{ $fmtDec($r['atp']) }}</td>
                                    <td class="text-num" style="background: #ecfccb;">{{ $fmtDec($r['tbm']) }}</td>
                                    <td class="text-num" style="background: #fee2e2;">{{ $fmtDec($r['tu']) }}</td>
                                    <td class="text-num">{{ $fmtInt($r['jml_ph']) }}</td>
                                    <td class="text-num">{{ $fmtInt($r['prod_tetap']) }}</td>
                                    <td class="text-num">{{ $fmtInt($r['prod_pkwt']) }}</td>
                                    <td class="text-num">{{ $fmtInt($r['prod_borong']) }}</td>
                                    <td class="text-num">{{ $fmtInt($r['prod_vendor']) }}</td>
                                    <td class="text-num font-bold">{{ $fmtInt($r['prod_total']) }}</td>
                                    <td class="text-num font-bold text-emerald-800">{{ $fmtInt($r['prod_lhp']) }}</td>
                                    <td class="text-num">{{ $fmtInt($r['protas_2022']) }}</td>
                                    <td class="text-num">{{ $fmtInt($r['protas_2023']) }}</td>
                                    <td class="text-num">{{ $fmtInt($r['protas_2024']) }}</td>
                                    <td class="text-num">{{ $fmtInt($r['protas_2025']) }}</td>
                                    <td class="text-num font-bold">{{ $fmtInt($r['protas_2026']) }}</td>
                                </tr>
                            @endforeach

                            @if (isset($subtotals[$regKode]))
                                @php $sub = $subtotals[$regKode]; @endphp
                                <tr class="pkk-subtotal-row">
                                    <td class="col-sticky-reg">{{ $regKode }}</td>
                                    <td class="col-sticky-kebun">SUBTOTAL REGIONAL {{ $regKode }}</td>
                                    <td class="text-num">{{ $fmtDec($sub['statement']) }}</td>
                                    <td class="text-num">{{ $fmtDec($sub['tm']) }}</td>
                                    <td class="text-num">{{ $fmtDec($sub['atp']) }}</td>
                                    <td class="text-num">{{ $fmtDec($sub['tbm']) }}</td>
                                    <td class="text-num">{{ $fmtDec($sub['tu']) }}</td>
                                    <td class="text-num">{{ $fmtFlex($sub['jml_ph']) }}</td>
                                    <td class="text-num">{{ $fmtFlex($sub['prod_tetap']) }}</td>
                                    <td class="text-num">{{ $fmtFlex($sub['prod_pkwt']) }}</td>
                                    <td class="text-num">{{ $fmtFlex($sub['prod_borong']) }}</td>
                                    <td class="text-num">{{ $fmtFlex($sub['prod_vendor']) }}</td>
                                    <td class="text-num">{{ $fmtFlex($sub['prod_total']) }}</td>
                                    <td class="text-num">{{ $fmtInt($sub['prod_lhp']) }}</td>
                                    <td class="text-num">{{ $fmtInt($sub['protas_2022']) }}</td>
                                    <td class="text-num">{{ $fmtInt($sub['protas_2023']) }}</td>
                                    <td class="text-num">{{ $fmtInt($sub['protas_2024']) }}</td>
                                    <td class="text-num">{{ $fmtInt($sub['protas_2025']) }}</td>
                                    <td class="text-num">{{ $fmtInt($sub['protas_2026']) }}</td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                    @if ($regionalSelected === 'ALL' && $grandTotal)
                        <tfoot>
                            <tr>
                                <td class="col-sticky-reg">ALL</td>
                                <td class="col-sticky-kebun">TOTAL</td>
                                <td class="text-num">{{ $fmtDec($grandTotal['statement']) }}</td>
                                <td class="text-num">{{ $fmtDec($grandTotal['tm']) }}</td>
                                <td class="text-num">{{ $fmtDec($grandTotal['atp']) }}</td>
                                <td class="text-num">{{ $fmtDec($grandTotal['tbm']) }}</td>
                                <td class="text-num">{{ $fmtDec($grandTotal['tu']) }}</td>
                                <td class="text-num">{{ $fmtFlex($grandTotal['jml_ph']) }}</td>
                                <td class="text-num">{{ $fmtFlex($grandTotal['prod_tetap']) }}</td>
                                <td class="text-num">{{ $fmtFlex($grandTotal['prod_pkwt']) }}</td>
                                <td class="text-num">{{ $fmtFlex($grandTotal['prod_borong']) }}</td>
                                <td class="text-num">{{ $fmtFlex($grandTotal['prod_vendor']) }}</td>
                                <td class="text-num">{{ $fmtFlex($grandTotal['prod_total']) }}</td>
                                <td class="text-num">{{ $fmtInt($grandTotal['prod_lhp']) }}</td>
                                <td class="text-num">{{ $fmtInt($grandTotal['protas_2022']) }}</td>
                                <td class="text-num">{{ $fmtInt($grandTotal['protas_2023']) }}</td>
                                <td class="text-num">{{ $fmtInt($grandTotal['protas_2024']) }}</td>
                                <td class="text-num">{{ $fmtInt($grandTotal['protas_2025']) }}</td>
                                <td class="text-num">{{ $fmtInt($grandTotal['protas_2026']) }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
@if ($komoditiSelected === 'Karet' && !empty($subtotals))
<script>
    function filterKebunRows() {
        const q = (document.getElementById('searchKebunInput')?.value || '').trim().toLowerCase();
        document.querySelectorAll('#pkkDetailTable tbody tr.pkk-kebun-row').forEach(tr => {
            const name = tr.getAttribute('data-kebun') || '';
            tr.style.display = (!q || name.includes(q)) ? '' : 'none';
        });
    }
</script>
@endif
@endsection

