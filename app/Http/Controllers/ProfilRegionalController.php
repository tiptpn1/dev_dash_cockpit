<?php

namespace App\Http\Controllers;

use App\Models\ProfilRegionalTarget;
use App\Models\ProfilRegionalUnit;
use App\Models\RefPlantGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProfilRegionalController extends Controller
{
    private const REGIONAL_MASTER = [
        'HO'   => ['nama' => 'Head Office', 'urutan' => 0],
        'REG1' => ['nama' => 'Regional 1', 'urutan' => 1],
        'REG2' => ['nama' => 'Regional 2', 'urutan' => 2],
        'REG3' => ['nama' => 'Regional 3', 'urutan' => 3],
        'REG5' => ['nama' => 'Regional 5', 'urutan' => 5],
        'REG6' => ['nama' => 'Regional 6', 'urutan' => 6],
        'REG7' => ['nama' => 'Regional 7', 'urutan' => 7],
        'REG8' => ['nama' => 'Regional 8', 'urutan' => 8],
    ];

    private const REGIONAL_NOTES = [
        'REG1' => 'Beberapa Kebun di Regional 1 kosong dikarenakan data karyawan tersebut berada pada SAP milik Palmco dan SGN.',
        'REG2' => 'Beberapa Kebun di Regional 2 kosong dikarenakan data karyawan tersebut berada pada SAP milik Palmco.',
        'REG3' => 'Beberapa Kebun di Regional 3 kosong dikarenakan data karyawan tersebut berada pada SAP milik SGN.',
        'REG5' => 'Beberapa Kebun di Regional 5 kosong dikarenakan data karyawan tersebut berada pada SAP milik Palmco dan SGN.',
        'REG6' => 'Data SDM Region 6 kosong dikarenakan data karyawan Regional 6 berada pada SAP milik Palmco.',
        'REG7' => 'Beberapa Kebun di Regional 7 kosong dikarenakan data karyawan tersebut berada pada SAP milik Palmco dan SGN.',
        'REG8' => 'Beberapa Kebun di Regional 8 kosong dikarenakan data karyawan tersebut berada pada SAP milik Palmco dan SGN.',
    ];

    public function index(Request $request)
    {
        $allUnits = ProfilRegionalUnit::orderBy('urutan_regional')
            ->orderBy('id')
            ->get();

        $targets = ProfilRegionalTarget::all()->keyBy('regional_kode');

        $grouped = $allUnits->groupBy('regional_kode');

        $allGroups = [];
        $regionalTabs = [];

        $grandTotals = [
            'luas_awal' => 0.0,
            'mutasi_palm' => 0.0,
            'mutasi_sgn' => 0.0,
            'mutasi_total' => 0.0,
            'luas_pasca' => 0.0,
            'sdm_tetap' => 0,
            'sdm_pkwt' => 0,
            'sdm_jml' => 0,
            'sga_pcost' => 0.0,
            'sga_non_pcost' => 0.0,
            'sga_jml' => 0.0,
            'sga_rkap' => 0.0,
            'revenue' => 0.0,
            'laba_rugi' => 0.0,
            'unit_count' => 0,
        ];

        $sdmByPlant = $this->getHrisSdmMap();

        foreach ($grouped as $kode => $units) {
            $first = $units->first();
            $targetRow = $targets->get($kode);
            $groupTotals = [
                'luas_awal' => 0.0,
                'mutasi_palm' => 0.0,
                'mutasi_sgn' => 0.0,
                'mutasi_total' => 0.0,
                'luas_pasca' => 0.0,
                'sdm_tetap' => 0,
                'sdm_pkwt' => 0,
                'sdm_jml' => 0,
                'sga_pcost' => 0.0,
                'sga_non_pcost' => 0.0,
                'sga_jml' => 0.0,
                'sga_rkap' => (float) ($targetRow->sga_rkap ?? 0),
                'revenue' => (float) ($targetRow->revenue ?? 0),
                'laba_rugi' => (float) ($targetRow->laba_rugi ?? 0),
                'unit_count' => $units->count(),
            ];

            $unitList = [];
            foreach ($units as $u) {
                $mutasiTotal = $u->mutasi_total;
                $luasPasca = $u->luas_pasca;
                $plantKey = $this->resolveUnitPlantKey($u);
                $hrisSdm = $plantKey !== '' ? ($sdmByPlant[$plantKey] ?? null) : null;
                $sdmTetap = $hrisSdm !== null ? $hrisSdm['tetap'] : 0;
                $sdmPkwt = $hrisSdm !== null ? $hrisSdm['pkwt'] : 0;
                $sdmJml = $hrisSdm !== null ? $hrisSdm['jml'] : 0;
                $sgaJml = $u->sga_jml;

                $groupTotals['luas_awal'] += (float) $u->luas_awal;
                $groupTotals['mutasi_palm'] += (float) $u->mutasi_palm;
                $groupTotals['mutasi_sgn'] += (float) $u->mutasi_sgn;
                $groupTotals['mutasi_total'] += $mutasiTotal;
                $groupTotals['luas_pasca'] += $luasPasca;

                $groupTotals['sdm_tetap'] += $sdmTetap;
                $groupTotals['sdm_pkwt'] += $sdmPkwt;
                $groupTotals['sdm_jml'] += $sdmJml;

                $groupTotals['sga_pcost'] += (float) ($u->sga_pcost ?? 0);
                $groupTotals['sga_non_pcost'] += (float) ($u->sga_non_pcost ?? 0);
                $groupTotals['sga_jml'] += (float) ($sgaJml ?? 0);

                $unitList[] = [
                    'id' => $u->id,
                    'plant' => $u->plant,
                    'unit_kebun' => $u->unit_kebun,
                    'luas_awal' => (float) $u->luas_awal,
                    'mutasi_palm' => (float) $u->mutasi_palm,
                    'mutasi_sgn' => (float) $u->mutasi_sgn,
                    'mutasi_total' => $mutasiTotal,
                    'luas_pasca' => $luasPasca,
                    'sdm_tetap' => $sdmTetap,
                    'sdm_pkwt' => $sdmPkwt,
                    'sdm_jml' => $sdmJml,
                    'sga_pcost' => $u->sga_pcost,
                    'sga_non_pcost' => $u->sga_non_pcost,
                    'sga_jml' => $sgaJml,
                ];
            }

            foreach ($grandTotals as $key => $val) {
                $grandTotals[$key] += $groupTotals[$key];
            }

            $groupPayload = [
                'kode' => $kode,
                'nama' => $first->regional_nama,
                'urutan' => $first->urutan_regional,
                'totals' => $groupTotals,
                'note' => self::REGIONAL_NOTES[$kode] ?? null,
                'units' => $unitList,
            ];

            $allGroups[] = $groupPayload;

            // Head Office hanya masuk di Executive Summary, tidak dibuatkan tab khusus
            if ($kode !== 'HO') {
                $regionalTabs[] = $groupPayload;
            }
        }

        return view('pages.profil_regional', [
            'grandTotals' => $grandTotals,
            'allGroups' => $allGroups,
            'regionalTabs' => $regionalTabs,
        ]);
    }

    public function manage()
    {
        $sdmByPlant = $this->getHrisSdmMap();
        $units = ProfilRegionalUnit::orderBy('urutan_regional')
            ->orderBy('id')
            ->get()
            ->each(function ($u) use ($sdmByPlant) {
                $plantKey = $this->resolveUnitPlantKey($u);
                $hrisSdm = $plantKey !== '' ? ($sdmByPlant[$plantKey] ?? null) : null;
                $u->sdm_tetap = $hrisSdm !== null ? $hrisSdm['tetap'] : 0;
                $u->sdm_pkwt = $hrisSdm !== null ? $hrisSdm['pkwt'] : 0;
            });

        return view('pages.profil_regional_table', [
            'units' => $units,
            'regionalMaster' => self::REGIONAL_MASTER,
        ]);
    }

    private function resolveUnitPlantKey(ProfilRegionalUnit $unit): string
    {
        $plantKey = strtoupper(trim((string) ($unit->plant ?? '')));
        if ($plantKey !== '') {
            return $plantKey;
        }
        if (strtoupper(trim((string) ($unit->unit_kebun ?? ''))) === 'KANTOR PERWAKILAN') {
            return '7S0P';
        }
        return '';
    }

    /**
     * Ambil agregasi SDM aktif & penugasan dari database HRIS (tabel pegawai),
     * dipetakan melalui tabel ref_plant_group (area_kode -> group_id).
     */
    private function getHrisSdmMap(): array
    {
        $plantGroupMap = [
            '6S0A' => '6S00',
            '7S0A' => '7S0P',
            '7S0B' => '7S0P',
            '7S0C' => '7S0P',
        ];
        foreach (RefPlantGroup::select('plant', 'group_id')->get() as $row) {
            $plantKey = strtoupper(trim((string) $row->plant));
            $groupVal = strtoupper(trim((string) ($row->group_id ?? '')));
            if ($plantKey !== '' && $groupVal !== '' && !isset($plantGroupMap[$plantKey])) {
                $plantGroupMap[$plantKey] = $groupVal;
            }
        }

        $rows = DB::connection('hris')
            ->table('pegawai')
            ->selectRaw("
                UPPER(TRIM(area_kode)) as area_kode,
                SUM(CASE WHEN kelompok_pegawai_kode IN ('1', '2', '6') THEN 1 ELSE 0 END) as sdm_tetap,
                SUM(CASE WHEN UPPER(TRIM(kelompok_pegawai_kode)) IN ('3', '4', '8', 'H') THEN 1 ELSE 0 END) as sdm_pkwt
            ")
            ->whereRaw("LOWER(TRIM(status_pegawai)) IN ('aktif', 'penugasan')")
            ->whereNotNull('area_kode')
            ->where('area_kode', '!=', '')
            ->groupByRaw('UPPER(TRIM(area_kode))')
            ->get();

        $sdmByPlant = [];
        foreach ($rows as $row) {
            $areaKode = strtoupper(trim((string) $row->area_kode));
            $targetPlant = $plantGroupMap[$areaKode] ?? $areaKode;
            if (!isset($sdmByPlant[$targetPlant])) {
                $sdmByPlant[$targetPlant] = ['tetap' => 0, 'pkwt' => 0, 'jml' => 0];
            }
            $tetap = (int) $row->sdm_tetap;
            $pkwt = (int) $row->sdm_pkwt;
            $sdmByPlant[$targetPlant]['tetap'] += $tetap;
            $sdmByPlant[$targetPlant]['pkwt'] += $pkwt;
            $sdmByPlant[$targetPlant]['jml'] += $tetap + $pkwt;
        }

        return $sdmByPlant;
    }

    public function store(Request $request)
    {
        $data = $this->validateUnitRequest($request);
        $unit = ProfilRegionalUnit::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Unit kebun berhasil ditambahkan.',
            'data' => $unit->fresh(),
        ], 201);
    }

    public function show(ProfilRegionalUnit $unit)
    {
        return response()->json([
            'success' => true,
            'data' => $unit,
        ]);
    }

    public function update(Request $request, ProfilRegionalUnit $unit)
    {
        $data = $this->validateUnitRequest($request);
        $unit->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Data unit kebun berhasil diperbarui.',
            'data' => $unit->fresh(),
        ]);
    }

    public function destroy(ProfilRegionalUnit $unit)
    {
        $unit->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data unit kebun berhasil dihapus.',
        ]);
    }

    public function exportCsv()
    {
        $units = ProfilRegionalUnit::orderBy('urutan_regional')->orderBy('id')->get();
        $filename = 'profil_regional_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($units) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'Regional Kode', 'Regional Nama', 'Plant', 'Unit Kebun',
                'Luas Awal (Ha)', 'Mutasi PALM (Ha)', 'Mutasi SGN (Ha)', 'Total Mutasi (Ha)', 'Pasca (Ha)',
                'SDM Tetap', 'SDM PKWT', 'Jml SDM',
                'SGA P.Cost', 'SGA Non P.Cost', 'Jml SGA',
                'Laba Kotor', 'EBITDA', 'Laba Bersih',
            ]);

            foreach ($units as $u) {
                fputcsv($out, [
                    $u->regional_kode, $u->regional_nama, $u->plant, $u->unit_kebun,
                    $u->luas_awal, $u->mutasi_palm, $u->mutasi_sgn, $u->mutasi_total, $u->luas_pasca,
                    $u->sdm_tetap, $u->sdm_pkwt, $u->sdm_jml,
                    $u->sga_pcost, $u->sga_non_pcost, $u->sga_jml,
                    $u->laba_kotor, $u->ebitda, $u->laba_bersih,
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function validateUnitRequest(Request $request): array
    {
        $validated = $request->validate([
            'regional_kode' => 'required|string|in:' . implode(',', array_keys(self::REGIONAL_MASTER)),
            'plant' => 'nullable|string|max:20',
            'unit_kebun' => 'required|string|max:150',
            'luas_awal' => 'nullable|numeric',
            'mutasi_palm' => 'nullable|numeric',
            'mutasi_sgn' => 'nullable|numeric',
            'sdm_tetap' => 'nullable|integer',
            'sdm_pkwt' => 'nullable|integer',
            'sga_pcost' => 'nullable|numeric',
            'sga_non_pcost' => 'nullable|numeric',
            'laba_kotor' => 'nullable|numeric',
            'ebitda' => 'nullable|numeric',
            'laba_bersih' => 'nullable|numeric',
        ]);

        $meta = self::REGIONAL_MASTER[$validated['regional_kode']];

        return [
            'regional_kode' => $validated['regional_kode'],
            'regional_nama' => $meta['nama'],
            'urutan_regional' => $meta['urutan'],
            'plant' => $validated['plant'] ?: null,
            'unit_kebun' => $validated['unit_kebun'],
            'luas_awal' => $validated['luas_awal'] ?? 0,
            'mutasi_palm' => $validated['mutasi_palm'] ?? 0,
            'mutasi_sgn' => $validated['mutasi_sgn'] ?? 0,
            'sdm_tetap' => $validated['sdm_tetap'],
            'sdm_pkwt' => $validated['sdm_pkwt'],
            'sga_pcost' => $validated['sga_pcost'],
            'sga_non_pcost' => $validated['sga_non_pcost'],
            'laba_kotor' => $validated['laba_kotor'] ?? null,
            'ebitda' => $validated['ebitda'] ?? null,
            'laba_bersih' => $validated['laba_bersih'] ?? null,
        ];
    }
}

