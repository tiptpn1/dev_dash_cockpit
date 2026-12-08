@extends('layouts.app')

@section('title', 'Kelola Data Profil Regional')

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

        .prt-container {
            width: 100%;
            min-height: 100vh;
            background: #f8fafc;
        }

        .prt-header {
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

        .prt-header-logo {
            width: 130px;
            height: 42px;
            display: flex;
            align-items: center;
        }

        .prt-header-logo img { width: 100%; height: 100%; object-fit: contain; }

        .prt-header-center {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 2px;
        }

        .prt-header-center h1 {
            font-size: 1.3rem;
            font-weight: 700;
            color: #166534;
            margin: 0;
            line-height: 1.2;
        }

        .prt-header-center p {
            font-size: 0.78rem;
            color: #64748b;
            margin: 0;
        }

        .prt-header-right img { height: 42px; width: auto; object-fit: contain; }

        .prt-content {
            max-width: 100%;
            padding: 20px 40px 48px;
        }

        @media (max-width: 1024px) {
            .prt-header { padding: 10px 16px 10px 64px; }
            .prt-content { padding: 16px; }
        }

        .prt-toolbar-card {
            background: #ffffff;
            border: 1px solid #d1fae5;
            border-left: 4px solid #166534;
            border-radius: 10px;
            padding: 16px 22px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(22, 101, 52, 0.06);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
        }

        .prt-input,
        .prt-select {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.85rem;
            color: #1e293b;
            background: #ffffff;
            outline: none;
        }

        .prt-input:focus,
        .prt-select:focus {
            border-color: #166534;
            box-shadow: 0 0 0 3px rgba(22, 101, 52, 0.12);
        }

        .prt-btn-primary {
            padding: 8px 16px;
            border-radius: 8px;
            background: #166534;
            color: #ffffff;
            font-size: 0.84rem;
            font-weight: 600;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
        }
        .prt-btn-primary:hover { background: #14532d; }

        .prt-btn-outline {
            padding: 8px 14px;
            border-radius: 8px;
            background: #ffffff;
            color: #166534;
            border: 1px solid #166534;
            font-size: 0.84rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            text-decoration: none;
        }
        .prt-btn-outline:hover { background: #f0fdf4; }

        .prt-table-card {
            background: #ffffff;
            border: 1px solid #d1fae5;
            border-left: 4px solid #166534;
            border-radius: 12px;
            padding: 18px 22px;
            box-shadow: 0 2px 6px rgba(22, 101, 52, 0.06);
        }

        .prt-table-wrap {
            overflow: auto;
            max-height: 70vh;
        }

        .prt-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.82rem;
        }

        .prt-table th {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 0.04em;
            padding: 10px 10px;
            border-bottom: 2px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            box-shadow: inset 0 -2px 0 #e2e8f0;
            white-space: nowrap;
        }

        .prt-table th:nth-child(even) { background: #f1f5f9; }
        .prt-table th:last-child { border-right: none; }

        .prt-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #f1f5f9;
            border-right: 1px solid #eef2f6;
            color: #1e293b;
            white-space: nowrap;
        }

        .prt-table tbody td:nth-child(even) { background-color: rgba(241, 245, 249, 0.55); }
        .prt-table td:last-child { border-right: none; }
        .prt-table tbody tr:hover td { background-color: #ecfdf5 !important; }

        .text-num { text-align: right; font-variant-numeric: tabular-nums; }
        .val-negative { color: #dc2626 !important; font-weight: 700; }

        .prt-modal-backdrop {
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
        .prt-modal-backdrop.open { display: flex; }
        .prt-modal {
            background: #ffffff;
            border-radius: 14px;
            width: 100%;
            max-width: 780px;
            max-height: 92vh;
            overflow-y: auto;
            padding: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
    </style>
@endsection

@section('content')
    <div class="prt-container">
        <header class="prt-header">
            <div class="prt-header-logo">
                <img src="{{ asset('danantara.png') }}" alt="Danantara">
            </div>
            <div class="prt-header-center">
                <h1>Kelola Data Profil Regional</h1>
                <p>Tambah, Ubah, atau Hapus Data Unit Kebun (Kolom Turunan Dihitung Otomatis)</p>
            </div>
            <div class="prt-header-right">
                <img src="{{ asset('ptpn1.png') }}" alt="PTPN 1">
            </div>
        </header>

        <main class="prt-content">
            <div class="prt-toolbar-card">
                <div class="flex flex-wrap items-center gap-3">
                    <select id="filterRegional" class="prt-select" onchange="renderTable()">
                        <option value="ALL">Semua Regional &amp; HO</option>
                        @foreach ($regionalMaster as $kode => $meta)
                            <option value="{{ $kode }}">{{ $meta['nama'] }}</option>
                        @endforeach
                    </select>
                    <input type="text" id="searchInput" class="prt-input" style="width: 260px;" placeholder="Cari Plant atau Unit Kebun..." oninput="renderTable()">
                    <span id="rowCountBadge" class="text-xs font-semibold text-gray-500">0 baris</span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" class="prt-btn-primary" onclick="openCreateModal()">
                        <i class="fas fa-plus"></i> Tambah Unit Kebun
                    </button>
                    <a href="{{ route('profil_regional.export') }}" class="prt-btn-outline">
                        <i class="fas fa-file-csv"></i> Export CSV
                    </a>
                    <a href="{{ route('profil_regional') }}" class="prt-btn-outline">
                        <i class="fas fa-chart-pie"></i> Lihat Dashboard
                    </a>
                </div>
            </div>

            <div class="prt-table-card">
                <div class="prt-table-wrap">
                    <table class="prt-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Regional</th>
                                <th>Plant</th>
                                <th>Unit Kebun</th>
                                <th class="text-num">Luas Awal (Ha)</th>
                                <th class="text-num">Mutasi PALM</th>
                                <th class="text-num">Mutasi SGN</th>
                                <th class="text-num">Pasca (Auto)</th>
                                <th class="text-num">SDM Tetap</th>
                                <th class="text-num">SDM Tidak Tetap</th>
                                <th class="text-num">Jml SDM (Auto)</th>
                                <th class="text-num">SGA P. Cost</th>
                                <th class="text-num">SGA Non P. Cost</th>
                                <th class="text-num">Jml SGA (Auto)</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="crudTableBody"></tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal Tambah / Edit -->
    <div id="crudModalBackdrop" class="prt-modal-backdrop" onclick="if(event.target === this) closeModal()">
        <div class="prt-modal">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-gray-200">
                <h3 id="modalTitle" class="text-base font-bold m-0" style="color: #166534;">Tambah Unit Kebun</h3>
                <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-red-500 bg-transparent border-0 cursor-pointer text-lg">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <form id="unitForm" onsubmit="submitUnitForm(event)">
                <input type="hidden" id="unitId">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Regional *</label>
                        <select id="fRegionalKode" class="prt-select w-full" required>
                            @foreach ($regionalMaster as $kode => $meta)
                                <option value="{{ $kode }}">{{ $meta['nama'] }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Kode Plant</label>
                        <input type="text" id="fPlant" class="prt-input w-full" placeholder="Opsional, misal: 4K10">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Nama Unit Kebun *</label>
                        <input type="text" id="fUnitKebun" class="prt-input w-full" required placeholder="Misal: KEBUN CIATER">
                    </div>
                </div>

                <!-- Luas Areal -->
                <div class="p-3 rounded-lg mb-3" style="background: #f0fdf4; border: 1px solid #bbf7d0; border-left: 4px solid #166534;">
                    <div class="text-xs font-bold mb-2 flex justify-between" style="color: #166534;">
                        <span><i class="fas fa-seedling mr-1"></i> Luas Areal (Ha)</span>
                        <span id="previewLuas" class="font-semibold">Total Mutasi: 0,00 | Pasca: 0,00</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Luas Awal</label>
                            <input type="number" step="0.0001" id="fLuasAwal" class="prt-input w-full" oninput="updateLivePreview()">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Mutasi PALM</label>
                            <input type="number" step="0.0001" id="fMutasiPalm" class="prt-input w-full" oninput="updateLivePreview()">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Mutasi SGN</label>
                            <input type="number" step="0.0001" id="fMutasiSgn" class="prt-input w-full" oninput="updateLivePreview()">
                        </div>
                    </div>
                </div>

                <!-- SDM -->
                <div class="p-3 rounded-lg mb-3" style="background: #f0fdfa; border: 1px solid #99f6e4; border-left: 4px solid #0d9488;">
                    <div class="text-xs font-bold mb-2 flex justify-between" style="color: #0f766e;">
                        <span><i class="fas fa-users mr-1"></i> SDM (Org)</span>
                        <span id="previewSdm" class="font-semibold">Jml SDM: 0</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Pegawai Tetap</label>
                            <input type="number" step="1" id="fSdmTetap" class="prt-input w-full" placeholder="Kosongkan jika tidak ada" oninput="updateLivePreview()">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Pegawai Tidak Tetap</label>
                            <input type="number" step="1" id="fSdmPkwt" class="prt-input w-full" placeholder="Kosongkan jika tidak ada" oninput="updateLivePreview()">
                        </div>
                    </div>
                </div>

                <!-- SGA -->
                <div class="p-3 rounded-lg mb-4" style="background: #fff7ed; border: 1px solid #fed7aa; border-left: 4px solid #f97316;">
                    <div class="text-xs font-bold mb-2 flex justify-between" style="color: #c2410c;">
                        <span><i class="fas fa-coins mr-1"></i> SGA (Rp)</span>
                        <span id="previewSga" class="font-semibold">Jml SGA: Rp 0,00</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">P. Cost</label>
                            <input type="number" step="0.01" id="fSgaPcost" class="prt-input w-full" placeholder="Kosongkan jika tidak ada" oninput="updateLivePreview()">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-600 mb-1">Non P. Cost</label>
                            <input type="number" step="0.01" id="fSgaNonPcost" class="prt-input w-full" placeholder="Kosongkan jika tidak ada" oninput="updateLivePreview()">
                        </div>
                    </div>
                </div>

                <div id="formError" class="text-xs text-red-600 mb-3" style="display: none;"></div>

                <div class="flex justify-end gap-2">
                    <button type="button" class="prt-btn-outline" onclick="closeModal()">Batal</button>
                    <button type="submit" class="prt-btn-primary">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        let UNITS = @json($units);
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;

        function fmtDec(val) {
            if (val === null || val === undefined || isNaN(val)) return '-';
            return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(val);
        }

        function fmtInt(val) {
            if (val === null || val === undefined || isNaN(val)) return '-';
            return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0, maximumFractionDigits: 0 }).format(val);
        }

        function renderTable() {
            const regFilter = document.getElementById('filterRegional').value;
            const query = document.getElementById('searchInput').value.trim().toLowerCase();

            const filtered = UNITS.filter(u => {
                if (regFilter !== 'ALL' && u.regional_kode !== regFilter) return false;
                if (query) {
                    const hay = `${u.plant || ''} ${u.unit_kebun || ''} ${u.regional_nama || ''}`.toLowerCase();
                    if (!hay.includes(query)) return false;
                }
                return true;
            });

            document.getElementById('rowCountBadge').textContent = `${filtered.length} baris`;
            const tbody = document.getElementById('crudTableBody');

            if (!filtered.length) {
                tbody.innerHTML = '<tr><td colspan="15" class="text-center py-8 text-gray-400">Data tidak ditemukan.</td></tr>';
                return;
            }

            tbody.innerHTML = filtered.map((u, idx) => `
                <tr>
                    <td>${idx + 1}</td>
                    <td class="font-semibold">${u.regional_nama}</td>
                    <td class="font-mono text-xs text-slate-600">${u.plant || '-'}</td>
                    <td class="font-semibold">${u.unit_kebun}</td>
                    <td class="text-num">${fmtDec(u.luas_awal)}</td>
                    <td class="text-num">${fmtDec(u.mutasi_palm)}</td>
                    <td class="text-num">${fmtDec(u.mutasi_sgn)}</td>
                    <td class="text-num font-bold ${u.luas_pasca < 0 ? 'val-negative' : ''}">${fmtDec(u.luas_pasca)}</td>
                    <td class="text-num">${fmtInt(u.sdm_tetap)}</td>
                    <td class="text-num">${fmtInt(u.sdm_pkwt)}</td>
                    <td class="text-num font-bold">${fmtInt(u.sdm_jml)}</td>
                    <td class="text-num">${fmtDec(u.sga_pcost)}</td>
                    <td class="text-num">${fmtDec(u.sga_non_pcost)}</td>
                    <td class="text-num font-bold">${fmtDec(u.sga_jml)}</td>
                    <td class="text-center">
                        <div style="display: inline-flex; align-items: center; justify-content: center; gap: 6px; white-space: nowrap;">
                            <button type="button" onclick="openEditModal(${u.id})" class="px-2.5 py-1 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 text-xs font-semibold hover:bg-emerald-100" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" onclick="deleteUnit(${u.id}, '${String(u.unit_kebun).replace(/'/g, "\\'")}')" class="px-2.5 py-1 rounded bg-red-50 text-red-700 border border-red-200 text-xs font-semibold hover:bg-red-100" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function updateLivePreview() {
            const awal = parseFloat(document.getElementById('fLuasAwal').value) || 0;
            const palm = parseFloat(document.getElementById('fMutasiPalm').value) || 0;
            const sgn = parseFloat(document.getElementById('fMutasiSgn').value) || 0;
            const mut = palm + sgn;
            const pasca = awal - mut;
            document.getElementById('previewLuas').textContent = `Total Mutasi: ${fmtDec(mut)} | Pasca: ${fmtDec(pasca)}`;

            const tetap = parseInt(document.getElementById('fSdmTetap').value) || 0;
            const pkwt = parseInt(document.getElementById('fSdmPkwt').value) || 0;
            document.getElementById('previewSdm').textContent = `Jml SDM: ${fmtInt(tetap + pkwt)}`;

            const pcost = parseFloat(document.getElementById('fSgaPcost').value) || 0;
            const non = parseFloat(document.getElementById('fSgaNonPcost').value) || 0;
            document.getElementById('previewSga').textContent = `Jml SGA: Rp ${fmtDec(pcost + non)}`;
        }

        function openCreateModal() {
            document.getElementById('modalTitle').textContent = 'Tambah Unit Kebun';
            document.getElementById('unitId').value = '';
            document.getElementById('unitForm').reset();
            const regFilter = document.getElementById('filterRegional').value;
            if (regFilter !== 'ALL') document.getElementById('fRegionalKode').value = regFilter;
            document.getElementById('formError').style.display = 'none';
            updateLivePreview();
            document.getElementById('crudModalBackdrop').classList.add('open');
        }

        function openEditModal(id) {
            const u = UNITS.find(x => x.id === id);
            if (!u) return;

            document.getElementById('modalTitle').textContent = `Edit Unit Kebun — ${u.unit_kebun}`;
            document.getElementById('unitId').value = u.id;
            document.getElementById('fRegionalKode').value = u.regional_kode;
            document.getElementById('fPlant').value = u.plant ?? '';
            document.getElementById('fUnitKebun').value = u.unit_kebun ?? '';
            document.getElementById('fLuasAwal').value = u.luas_awal ?? 0;
            document.getElementById('fMutasiPalm').value = u.mutasi_palm ?? 0;
            document.getElementById('fMutasiSgn').value = u.mutasi_sgn ?? 0;
            document.getElementById('fSdmTetap').value = u.sdm_tetap ?? '';
            document.getElementById('fSdmPkwt').value = u.sdm_pkwt ?? '';
            document.getElementById('fSgaPcost').value = u.sga_pcost ?? '';
            document.getElementById('fSgaNonPcost').value = u.sga_non_pcost ?? '';
            document.getElementById('formError').style.display = 'none';
            updateLivePreview();
            document.getElementById('crudModalBackdrop').classList.add('open');
        }

        function closeModal() {
            document.getElementById('crudModalBackdrop').classList.remove('open');
        }

        async function submitUnitForm(e) {
            e.preventDefault();
            const id = document.getElementById('unitId').value;
            const errEl = document.getElementById('formError');
            errEl.style.display = 'none';

            const numOrNull = (elId) => {
                const v = document.getElementById(elId).value;
                return v === '' ? null : Number(v);
            };

            const payload = {
                regional_kode: document.getElementById('fRegionalKode').value,
                plant: document.getElementById('fPlant').value.trim() || null,
                unit_kebun: document.getElementById('fUnitKebun').value.trim(),
                luas_awal: numOrNull('fLuasAwal') ?? 0,
                mutasi_palm: numOrNull('fMutasiPalm') ?? 0,
                mutasi_sgn: numOrNull('fMutasiSgn') ?? 0,
                sdm_tetap: numOrNull('fSdmTetap'),
                sdm_pkwt: numOrNull('fSdmPkwt'),
                sga_pcost: numOrNull('fSgaPcost'),
                sga_non_pcost: numOrNull('fSgaNonPcost'),
            };

            const url = id ? `{{ url('/profil-regional-table') }}/${id}` : `{{ route('profil_regional.store') }}`;
            const method = id ? 'PUT' : 'POST';

            try {
                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify(payload)
                });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    errEl.textContent = json.message || 'Gagal menyimpan data.';
                    errEl.style.display = 'block';
                    return;
                }

                if (id) {
                    const idx = UNITS.findIndex(x => x.id === Number(id));
                    if (idx !== -1) UNITS[idx] = json.data;
                } else {
                    UNITS.push(json.data);
                }

                closeModal();
                renderTable();
            } catch (err) {
                errEl.textContent = 'Terjadi kesalahan jaringan.';
                errEl.style.display = 'block';
            }
        }

        async function deleteUnit(id, name) {
            if (!confirm(`Hapus unit kebun "${name}"?`)) return;

            try {
                const res = await fetch(`{{ url('/profil-regional-table') }}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    }
                });
                const json = await res.json();
                if (res.ok && json.success) {
                    UNITS = UNITS.filter(x => x.id !== id);
                    renderTable();
                } else {
                    alert(json.message || 'Gagal menghapus data.');
                }
            } catch (err) {
                alert('Terjadi kesalahan jaringan.');
            }
        }

        document.addEventListener('DOMContentLoaded', renderTable);
    </script>
@endsection

