<?php

namespace App\Http\Controllers;

use App\Models\ProfilRegionalTarget;
use App\Models\ProfilRegionalUnit;
use App\Models\RefPlantGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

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

    /**
     * Kembalikan kode regional ('REG1'..'REG8') jika user adalah akun regional (Cockpit atau embed DFarm),
     * atau null jika user HO (akses penuh).
     */
    private function resolveAllowedRegionalKode(Request $request): ?string
    {
        if ($request->attributes->get('dfarm_embed') === true || $request->session()->get('dfarm_embed') === true) {
            $dfarmReg = $request->attributes->get('dfarm_embed') === true
                ? $request->attributes->get('dfarm_regional')
                : $request->session()->get('dfarm_regional');
            if (!empty($dfarmReg) && in_array((string) $dfarmReg, ['1', '2', '3', '4', '5', '6', '7', '8'], true)) {
                return 'REG' . (string) $dfarmReg;
            }
            return null;
        }

        $user = Auth::guard('custom')->user();
        $username = strtolower($user->username ?? '');
        $userRegId = null;

        if (preg_match('/^regional(\d+)$/i', $username, $matches)) {
            $userRegId = (string) $matches[1];
        } elseif (!empty($user->regional) && is_numeric($user->regional)) {
            $userRegId = (string) $user->regional;
        }

        if (!empty($userRegId) && in_array((string) $userRegId, ['1', '2', '3', '4', '5', '6', '7', '8'], true)) {
            return 'REG' . $userRegId;
        }

        return null;
    }

    public function index(Request $request)
    {
        $allowedRegKode = $this->resolveAllowedRegionalKode($request);

        return view('pages.profil_regional', $this->buildSummaryData($allowedRegKode));
    }

    public function exportSummaryExcel(Request $request)
    {
        $allowedRegKode = $this->resolveAllowedRegionalKode($request);
        $data = $this->buildSummaryData($allowedRegKode);
        $allGroups = $data['allGroups'];
        $grandTotals = $data['grandTotals'];

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Executive Summary');

        // Title
        $sheet->setCellValue('A1', 'REKAPITULASI PROFIL SELURUH REGIONAL & HEAD OFFICE');
        $sheet->mergeCells('A1:T1');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 13, 'color' => ['rgb' => '166534']],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(24);

        // Grouped Headers (Row 3 & Row 4)
        $sheet->setCellValue('A3', 'Entitas / Regional');
        $sheet->mergeCells('A3:A4');
        $sheet->setCellValue('B3', 'Unit');
        $sheet->mergeCells('B3:B4');

        $sheet->setCellValue('C3', 'Luas Areal (Ha)');
        $sheet->mergeCells('C3:E3');
        $sheet->setCellValue('F3', 'SDM (Org)');
        $sheet->mergeCells('F3:H3');
        $sheet->setCellValue('I3', 'SGA (Rp)');
        $sheet->mergeCells('I3:M3');
        $sheet->setCellValue('N3', 'Revenue (Rp)');
        $sheet->mergeCells('N3:O3');

        $sheet->setCellValue('P3', 'L/R');
        $sheet->mergeCells('P3:P4');

        $sheet->setCellValue('Q3', 'HPP');
        $sheet->mergeCells('Q3:T3');

        $subHeaders = [
            'C4' => 'Awal', 'D4' => 'Mutasi', 'E4' => 'Pasca',
            'F4' => 'Tetap', 'G4' => 'Tidak Tetap', 'H4' => 'Total',
            'I4' => 'P. Cost', 'J4' => 'Non P. Cost', 'K4' => 'Total', 'L4' => 'RKAP', 'M4' => '% vs RKAP',
            'N4' => 'Revenue', 'O4' => '% SGA vs Rev',
            'Q4' => 'KARET', 'R4' => 'TEH', 'S4' => 'ARABICA', 'T4' => 'ROBUSTA',
        ];
        foreach ($subHeaders as $cell => $label) {
            $sheet->setCellValue($cell, $label);
        }

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '166534']],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '14532D']],
            ],
        ];
        $sheet->getStyle('A3:T4')->applyFromArray($headerStyle);
        $sheet->getRowDimension(3)->setRowHeight(22);
        $sheet->getRowDimension(4)->setRowHeight(22);

        // Data rows
        $rowNum = 5;
        foreach ($allGroups as $grp) {
            $t = $grp['totals'];
            $pctRkap = $t['sga_rkap'] > 0 ? ($t['sga_jml'] / $t['sga_rkap']) : 0;
            $pctRev = $t['revenue'] > 0 ? ($t['sga_jml'] / $t['revenue']) : 0;

            $sheet->setCellValue("A{$rowNum}", $grp['nama']);
            $sheet->setCellValue("B{$rowNum}", $t['unit_count']);
            $sheet->setCellValue("C{$rowNum}", $t['luas_awal']);
            $sheet->setCellValue("D{$rowNum}", $t['mutasi_total']);
            $sheet->setCellValue("E{$rowNum}", $t['luas_pasca']);
            $sheet->setCellValue("F{$rowNum}", $t['sdm_tetap']);
            $sheet->setCellValue("G{$rowNum}", $t['sdm_pkwt']);
            $sheet->setCellValue("H{$rowNum}", $t['sdm_jml']);
            $sheet->setCellValue("I{$rowNum}", $t['sga_pcost']);
            $sheet->setCellValue("J{$rowNum}", $t['sga_non_pcost']);
            $sheet->setCellValue("K{$rowNum}", $t['sga_jml']);
            $sheet->setCellValue("L{$rowNum}", $t['sga_rkap']);
            $sheet->setCellValue("M{$rowNum}", $pctRkap);
            $sheet->setCellValue("N{$rowNum}", $t['revenue']);
            $sheet->setCellValue("O{$rowNum}", $pctRev);
            $sheet->setCellValue("P{$rowNum}", $t['laba_rugi']);
            $sheet->setCellValue("Q{$rowNum}", $t['hpp_karet'] !== null ? $t['hpp_karet'] : null);
            $sheet->setCellValue("R{$rowNum}", $t['hpp_teh'] !== null ? $t['hpp_teh'] : null);
            $sheet->setCellValue("S{$rowNum}", $t['hpp_arabica'] !== null ? $t['hpp_arabica'] : null);
            $sheet->setCellValue("T{$rowNum}", $t['hpp_robusta'] !== null ? $t['hpp_robusta'] : null);

            $rowNum++;
        }

        // Total row (HPP menggunakan nilai bawaan, bukan SUM)
        $gtPctRkap = $grandTotals['sga_rkap'] > 0 ? ($grandTotals['sga_jml'] / $grandTotals['sga_rkap']) : 0;
        $gtPctRev = $grandTotals['revenue'] > 0 ? ($grandTotals['sga_jml'] / $grandTotals['revenue']) : 0;

        $sheet->setCellValue("A{$rowNum}", 'TOTAL KESELURUHAN');
        $sheet->setCellValue("B{$rowNum}", $grandTotals['unit_count']);
        $sheet->setCellValue("C{$rowNum}", $grandTotals['luas_awal']);
        $sheet->setCellValue("D{$rowNum}", $grandTotals['mutasi_total']);
        $sheet->setCellValue("E{$rowNum}", $grandTotals['luas_pasca']);
        $sheet->setCellValue("F{$rowNum}", $grandTotals['sdm_tetap']);
        $sheet->setCellValue("G{$rowNum}", $grandTotals['sdm_pkwt']);
        $sheet->setCellValue("H{$rowNum}", $grandTotals['sdm_jml']);
        $sheet->setCellValue("I{$rowNum}", $grandTotals['sga_pcost']);
        $sheet->setCellValue("J{$rowNum}", $grandTotals['sga_non_pcost']);
        $sheet->setCellValue("K{$rowNum}", $grandTotals['sga_jml']);
        $sheet->setCellValue("L{$rowNum}", $grandTotals['sga_rkap']);
        $sheet->setCellValue("M{$rowNum}", $gtPctRkap);
        $sheet->setCellValue("N{$rowNum}", $grandTotals['revenue']);
        $sheet->setCellValue("O{$rowNum}", $gtPctRev);
        $sheet->setCellValue("P{$rowNum}", $grandTotals['laba_rugi']);
        $sheet->setCellValue("Q{$rowNum}", $grandTotals['hpp_karet'] !== null ? $grandTotals['hpp_karet'] : null);
        $sheet->setCellValue("R{$rowNum}", $grandTotals['hpp_teh'] !== null ? $grandTotals['hpp_teh'] : null);
        $sheet->setCellValue("S{$rowNum}", $grandTotals['hpp_arabica'] !== null ? $grandTotals['hpp_arabica'] : null);
        $sheet->setCellValue("T{$rowNum}", $grandTotals['hpp_robusta'] !== null ? $grandTotals['hpp_robusta'] : null);

        // Formatting
        $lastDataRow = $rowNum - 1;
        $sheet->getStyle("A5:T{$rowNum}")->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
            ],
            'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getStyle("A{$rowNum}:T{$rowNum}")->applyFromArray([
            'font' => ['bold' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F1F5F9']],
        ]);

        $sheet->getStyle("B5:B{$rowNum}")->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle("F5:H{$rowNum}")->getNumberFormat()->setFormatCode('#,##0');
        $sheet->getStyle("C5:E{$rowNum}")->getNumberFormat()->setFormatCode('#,##0.00');
        $sheet->getStyle("I5:L{$rowNum}")->getNumberFormat()->setFormatCode('#,##0.00');
        $sheet->getStyle("N5:N{$rowNum}")->getNumberFormat()->setFormatCode('#,##0.00');
        $sheet->getStyle("P5:T{$rowNum}")->getNumberFormat()->setFormatCode('#,##0.00');
        $sheet->getStyle("M5:M{$rowNum}")->getNumberFormat()->setFormatCode('0.00%');
        $sheet->getStyle("O5:O{$rowNum}")->getNumberFormat()->setFormatCode('0.00%');
        $sheet->getStyle("A5:A{$lastDataRow}")->getFont()->setBold(true);

        foreach (range('A', 'T') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        $sheet->freezePane('B5');

        // Sheet 2: Rincian Unit Kebun
        $unitSheet = $spreadsheet->createSheet();
        $unitSheet->setTitle('Rincian Unit Kebun');
        $unitHeaders = [
            'Regional', 'Kode Plant', 'Unit Kebun / Entitas',
            'Luas Awal (Ha)', 'Mutasi PALM (Ha)', 'Mutasi SGN (Ha)', 'Total Mutasi (Ha)', 'Luas Pasca (Ha)',
            'SDM Tetap', 'SDM Tidak Tetap', 'Jumlah SDM',
            'SGA P. Cost (Rp)', 'SGA Non P. Cost (Rp)', 'Jumlah SGA (Rp)',
        ];
        foreach ($unitHeaders as $i => $h) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1);
            $unitSheet->setCellValue("{$colLetter}1", $h);
        }
        $unitSheet->getStyle('A1:N1')->applyFromArray($headerStyle);
        $unitSheet->getRowDimension(1)->setRowHeight(22);

        $uRow = 2;
        foreach ($allGroups as $grp) {
            foreach ($grp['units'] as $u) {
                $unitSheet->setCellValue("A{$uRow}", $grp['nama']);
                $unitSheet->setCellValue("B{$uRow}", $u['plant'] ?: '-');
                $unitSheet->setCellValue("C{$uRow}", $u['unit_kebun']);
                $unitSheet->setCellValue("D{$uRow}", $u['luas_awal']);
                $unitSheet->setCellValue("E{$uRow}", $u['mutasi_palm']);
                $unitSheet->setCellValue("F{$uRow}", $u['mutasi_sgn']);
                $unitSheet->setCellValue("G{$uRow}", $u['mutasi_total']);
                $unitSheet->setCellValue("H{$uRow}", $u['luas_pasca']);
                $unitSheet->setCellValue("I{$uRow}", $u['sdm_tetap']);
                $unitSheet->setCellValue("J{$uRow}", $u['sdm_pkwt']);
                $unitSheet->setCellValue("K{$uRow}", $u['sdm_jml']);
                $unitSheet->setCellValue("L{$uRow}", $u['sga_pcost']);
                $unitSheet->setCellValue("M{$uRow}", $u['sga_non_pcost']);
                $unitSheet->setCellValue("N{$uRow}", $u['sga_jml']);
                $uRow++;
            }
        }
        if ($uRow > 2) {
            $lastU = $uRow - 1;
            $unitSheet->getStyle("A2:N{$lastU}")->applyFromArray([
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CBD5E1']],
                ],
            ]);
            $unitSheet->getStyle("D2:H{$lastU}")->getNumberFormat()->setFormatCode('#,##0.00');
            $unitSheet->getStyle("I2:K{$lastU}")->getNumberFormat()->setFormatCode('#,##0');
            $unitSheet->getStyle("L2:N{$lastU}")->getNumberFormat()->setFormatCode('#,##0.00');
        }
        foreach (range('A', 'N') as $col) {
            $unitSheet->getColumnDimension($col)->setAutoSize(true);
        }
        $unitSheet->freezePane('A2');

        $spreadsheet->setActiveSheetIndex(0);
        $filename = 'Profil_Regional_' . date('Ymd_His') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function buildSummaryData(?string $allowedRegKode = null): array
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

        $plantToRegional = [];
        foreach ($allUnits as $u) {
            $pk = $this->resolveUnitPlantKey($u);
            if ($pk !== '') {
                $plantToRegional[$pk] = $u->regional_kode;
            }
        }

        $hrisData = $this->getHrisSdmData($plantToRegional);
        $sdmByPlant = $hrisData['by_plant'];
        $jlByPlant = $hrisData['job_level_by_plant'];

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
                'hpp_karet' => $targetRow?->hpp_karet !== null ? (float) $targetRow->hpp_karet : null,
                'hpp_teh' => $targetRow?->hpp_teh !== null ? (float) $targetRow->hpp_teh : null,
                'hpp_arabica' => $targetRow?->hpp_arabica !== null ? (float) $targetRow->hpp_arabica : null,
                'hpp_robusta' => $targetRow?->hpp_robusta !== null ? (float) $targetRow->hpp_robusta : null,
                'unit_count' => $units->count(),
            ];

            $groupJobLevel = $this->emptyJobLevel();

            $unitList = [];
            foreach ($units as $u) {
                $mutasiTotal = $u->mutasi_total;
                $luasPasca = $u->luas_pasca;
                $plantKey = $this->resolveUnitPlantKey($u);
                $hrisSdm = $plantKey !== '' ? ($sdmByPlant[$plantKey] ?? null) : null;
                $sdmTetap = $hrisSdm !== null ? $hrisSdm['tetap'] : 0;
                $sdmPkwt = $hrisSdm !== null ? $hrisSdm['pkwt'] : 0;
                $sdmJml = $hrisSdm !== null ? $hrisSdm['jml'] : 0;
                $unitJl = ($plantKey !== '' && isset($jlByPlant[$plantKey]))
                    ? $jlByPlant[$plantKey]
                    : $this->emptyJobLevel();
                foreach ($unitJl as $jlKey => $jlVal) {
                    $groupJobLevel[$jlKey] += $jlVal;
                }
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
                    'job_level' => $unitJl,
                    'sga_pcost' => $u->sga_pcost,
                    'sga_non_pcost' => $u->sga_non_pcost,
                    'sga_jml' => $sgaJml,
                ];
            }

            foreach ($grandTotals as $key => $val) {
                $grandTotals[$key] += $groupTotals[$key];
            }

            $visibleUnits = ($allowedRegKode === null || $kode === $allowedRegKode) ? $unitList : [];

            $groupPayload = [
                'kode' => $kode,
                'nama' => $first->regional_nama,
                'urutan' => $first->urutan_regional,
                'totals' => $groupTotals,
                'job_level' => $groupJobLevel,
                'note' => self::REGIONAL_NOTES[$kode] ?? null,
                'units' => $visibleUnits,
            ];

            $allGroups[] = $groupPayload;

            // Head Office hanya masuk di Executive Summary; user regional hanya mendapat tab regionalnya sendiri
            if ($kode !== 'HO' && ($allowedRegKode === null || $kode === $allowedRegKode)) {
                $regionalTabs[] = $groupPayload;
            }
        }

        $totalTarget = $targets->get('TOTAL');
        $grandTotals['hpp_karet'] = $totalTarget?->hpp_karet !== null ? (float) $totalTarget->hpp_karet : null;
        $grandTotals['hpp_teh'] = $totalTarget?->hpp_teh !== null ? (float) $totalTarget->hpp_teh : null;
        $grandTotals['hpp_arabica'] = $totalTarget?->hpp_arabica !== null ? (float) $totalTarget->hpp_arabica : null;
        $grandTotals['hpp_robusta'] = $totalTarget?->hpp_robusta !== null ? (float) $totalTarget->hpp_robusta : null;

        $bodRegionals = array_map(fn($g) => [
            'kode' => $g['kode'],
            'nama' => $g['nama'],
        ], $allGroups);

        return [
            'grandTotals' => $grandTotals,
            'allGroups' => $allGroups,
            'regionalTabs' => $regionalTabs,
            'bodMatrix' => $hrisData['bod_matrix'],
            'bodRegionals' => $bodRegionals,
            'allowedRegKode' => $allowedRegKode,
        ];
    }

    public function manage()
    {
        $hrisData = $this->getHrisSdmData([]);
        $sdmByPlant = $hrisData['by_plant'];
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

    private function emptyJobLevel(): array
    {
        return [
            'karpim_bod1' => 0,
            'karpim_bod2' => 0,
            'karpim_bod3' => 0,
            'karpim_mbt' => 0,
            'karpel_bod4' => 0,
            'karpel_bod5' => 0,
            'karpel_bod6' => 0,
            'karpel_mbt' => 0,
            'tidak_tetap' => 0,
            'lainnya' => 0,
            'total' => 0,
        ];
    }

    private function buildPlantGroupMap(): array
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
        return $plantGroupMap;
    }

    private function baseHrisPegawaiQuery()
    {
        return DB::connection('hris')
            ->table('pegawai')
            ->whereRaw("LOWER(TRIM(status_pegawai)) IN ('aktif', 'mbt')")
            ->whereNotNull('regional_grup_kode')
            ->whereRaw("TRIM(regional_grup_kode) != ''")
            ->whereRaw("(penugasan_mutasi_ke IS NULL OR TRIM(penugasan_mutasi_ke) = '')")
            ->whereNotNull('area_kode')
            ->where('area_kode', '!=', '');
    }

    public function employees(Request $request)
    {
        $allowedRegKode = $this->resolveAllowedRegionalKode($request);

        $plantGroupMap = $this->buildPlantGroupMap();
        $allUnits = ProfilRegionalUnit::all();
        $plantToRegional = [];
        foreach ($allUnits as $u) {
            $pk = $this->resolveUnitPlantKey($u);
            if ($pk !== '') {
                $plantToRegional[$pk] = $u->regional_kode;
            }
        }

        $filterRegional = strtoupper(trim((string) $request->query('regional_kode', '')));
        $filterPlant = strtoupper(trim((string) $request->query('plant', '')));
        $filterSdmType = strtolower(trim((string) $request->query('sdm_type', 'all')));
        $filterJlBucket = strtolower(trim((string) $request->query('job_level_bucket', '')));
        $filterBodLevel = trim((string) $request->query('bod_level', ''));
        $filterJobGroup = trim((string) $request->query('job_group', ''));

        if ($allowedRegKode !== null) {
            if ($filterRegional !== '' && $filterRegional !== $allowedRegKode) {
                return response()->json(['error' => 'Akses ditolak untuk regional lain.', 'employees' => []], 403);
            }
            if ($filterPlant !== '' && $filterPlant !== '-') {
                $plantReg = strtoupper((string) ($plantToRegional[$filterPlant] ?? ''));
                if ($plantReg !== $allowedRegKode) {
                    return response()->json(['error' => 'Akses ditolak untuk unit kebun regional lain.', 'employees' => []], 403);
                }
            }
            if ($filterRegional === '' && ($filterPlant === '' || $filterPlant === '-')) {
                $filterRegional = $allowedRegKode;
            }
        }

        // Kumpulkan semua area_kode HRIS yang cocok dengan plant / regional target
        $reverseMap = [];
        foreach ($plantGroupMap as $areaKode => $targetPlant) {
            $reverseMap[$targetPlant][] = $areaKode;
        }

        $allowedTargetPlants = [];
        if ($filterPlant !== '' && $filterPlant !== '-') {
            $allowedTargetPlants = [$filterPlant];
        } elseif ($filterRegional !== '') {
            foreach ($plantToRegional as $pk => $rk) {
                if (strtoupper($rk) === $filterRegional) {
                    $allowedTargetPlants[] = $pk;
                }
            }
        } else {
            $allowedTargetPlants = array_keys($plantToRegional);
        }

        $allowedAreaKodes = [];
        foreach ($allowedTargetPlants as $tp) {
            $allowedAreaKodes[] = $tp;
            if (!empty($reverseMap[$tp])) {
                foreach ($reverseMap[$tp] as $ak) {
                    $allowedAreaKodes[] = $ak;
                }
            }
        }
        $allowedAreaKodes = array_values(array_unique($allowedAreaKodes));

        if (empty($allowedAreaKodes)) {
            return response()->json(['employees' => [], 'total' => 0]);
        }

        $query = $this->baseHrisPegawaiQuery()
            ->select([
                'nik',
                'nama',
                'jabatan',
                'kelompok_jabatan',
                'area',
                'area_kode',
                'kelompok_pegawai_kode',
                'kategori_jabatan_kode',
                'status_pegawai',
            ])
            ->whereIn(DB::raw('UPPER(TRIM(area_kode))'), $allowedAreaKodes);

        // Filter Tetap / Tidak Tetap
        if ($filterSdmType === 'tetap') {
            $query->whereIn('kelompok_pegawai_kode', ['1', '2', '6']);
        } elseif ($filterSdmType === 'tidak_tetap') {
            $query->whereRaw("UPPER(TRIM(kelompok_pegawai_kode)) IN ('3', '4', '8', 'H')");
        } else {
            $query->where(function ($q) {
                $q->whereIn('kelompok_pegawai_kode', ['1', '2', '6'])
                  ->orWhereRaw("UPPER(TRIM(kelompok_pegawai_kode)) IN ('3', '4', '8', 'H')");
            });
        }

        // Filter Job Level bucket (Tab 2)
        if ($filterJlBucket !== '' && $filterJlBucket !== 'total') {
            if (in_array($filterJlBucket, ['karpim_bod1', 'karpim_bod2', 'karpim_bod3', 'karpel_bod4', 'karpel_bod5', 'karpel_bod6'], true)) {
                $bodTarget = strtoupper(str_replace(['karpim_', 'karpel_'], '', $filterJlBucket));
                $bodTarget = str_replace('BOD', 'BOD-', $bodTarget);
                $query->whereIn('kelompok_pegawai_kode', ['1', '2', '6'])
                      ->whereRaw("LOWER(TRIM(status_pegawai)) != 'mbt'")
                      ->whereRaw("UPPER(TRIM(COALESCE(kategori_jabatan_kode, ''))) = ?", [$bodTarget]);
            } elseif ($filterJlBucket === 'karpim_mbt') {
                $query->whereIn('kelompok_pegawai_kode', ['2', '6'])
                      ->whereRaw("LOWER(TRIM(status_pegawai)) = 'mbt'");
            } elseif ($filterJlBucket === 'karpel_mbt') {
                $query->where('kelompok_pegawai_kode', '1')
                      ->whereRaw("LOWER(TRIM(status_pegawai)) = 'mbt'");
            } elseif ($filterJlBucket === 'tidak_tetap') {
                $query->whereRaw("UPPER(TRIM(kelompok_pegawai_kode)) IN ('3', '4', '8', 'H')");
            } elseif ($filterJlBucket === 'lainnya') {
                $query->whereIn('kelompok_pegawai_kode', ['1', '2', '6'])
                      ->whereRaw("LOWER(TRIM(status_pegawai)) != 'mbt'")
                      ->whereRaw("UPPER(TRIM(COALESCE(kategori_jabatan_kode, ''))) NOT IN ('BOD-1', 'BOD-2', 'BOD-3', 'BOD-4', 'BOD-5', 'BOD-6')");
            }
        }

        // Filter BOD Level & Job Group (Tab 3)
        $validBods = ['BOC', 'BOD', 'BOM', 'BOD-1', 'BOD-2', 'BOD-3', 'BOD-4', 'BOD-5', 'BOD-6'];
        if ($filterBodLevel !== '') {
            if (strcasecmp($filterBodLevel, 'Lainnya') === 0) {
                $query->whereRaw("UPPER(TRIM(COALESCE(kategori_jabatan_kode, ''))) NOT IN ('BOC', 'BOD', 'BOM', 'BOD-1', 'BOD-2', 'BOD-3', 'BOD-4', 'BOD-5', 'BOD-6')");
            } elseif (in_array(strtoupper($filterBodLevel), $validBods, true)) {
                $query->whereRaw("UPPER(TRIM(COALESCE(kategori_jabatan_kode, ''))) = ?", [strtoupper($filterBodLevel)]);
            }
        }

        if ($filterJobGroup !== '') {
            if ($filterJobGroup === '-') {
                $query->whereRaw("(kelompok_jabatan IS NULL OR TRIM(kelompok_jabatan) IN ('', '-'))");
            } else {
                $query->whereRaw("UPPER(TRIM(COALESCE(kelompok_jabatan, ''))) = ?", [strtoupper($filterJobGroup)]);
            }
        }

        $rows = $query->orderBy('nama')->get();

        $employees = $rows->map(function ($r) {
            $isTetap = in_array((string) $r->kelompok_pegawai_kode, ['1', '2', '6'], true);
            $jabatan = trim((string) ($r->jabatan ?? ''));
            if ($jabatan === '' || $jabatan === '-') {
                $jabatan = trim((string) ($r->kelompok_jabatan ?? '-'));
            }
            $unitKerja = trim((string) ($r->area ?? ''));
            if ($unitKerja === '') {
                $unitKerja = trim((string) ($r->area_kode ?? '-'));
            }

            return [
                'nik' => $r->nik ?: '-',
                'nama' => $r->nama ?: '-',
                'jabatan' => $jabatan ?: '-',
                'unit_kerja' => $unitKerja ?: '-',
                'area_kode' => $r->area_kode ?: '-',
                'status' => $isTetap ? 'Tetap' : 'Tidak Tetap',
            ];
        })->values();

        return response()->json([
            'employees' => $employees,
            'total' => $employees->count(),
        ]);
    }

    /**
     * Ambil agregasi SDM aktif & penugasan dari database HRIS (tabel pegawai),
     * dipetakan melalui tabel ref_plant_group (area_kode -> group_id),
     * sekaligus menyusun matriks sebaran BOD Level & Job Group per regional.
     */
    private function getHrisSdmData(array $plantToRegional = []): array
    {
        $plantGroupMap = $this->buildPlantGroupMap();

        $rows = $this->baseHrisPegawaiQuery()
            ->selectRaw("
                UPPER(TRIM(area_kode)) as area_kode,
                UPPER(TRIM(COALESCE(kategori_jabatan_kode, ''))) as bod_raw,
                UPPER(TRIM(COALESCE(kelompok_jabatan, ''))) as job_group_raw,
                MIN(COALESCE(kelompok_jabatan_kode, '99999999')) as job_sort_kode,
                SUM(CASE WHEN kelompok_pegawai_kode IN ('1', '2', '6') THEN 1 ELSE 0 END) as sdm_tetap,
                SUM(CASE WHEN UPPER(TRIM(kelompok_pegawai_kode)) IN ('3', '4', '8', 'H') THEN 1 ELSE 0 END) as sdm_pkwt,
                SUM(CASE WHEN kelompok_pegawai_kode IN ('1', '2', '6') AND LOWER(TRIM(status_pegawai)) != 'mbt' AND UPPER(TRIM(COALESCE(kategori_jabatan_kode, ''))) = 'BOD-1' THEN 1 ELSE 0 END) as jl_karpim_bod1,
                SUM(CASE WHEN kelompok_pegawai_kode IN ('1', '2', '6') AND LOWER(TRIM(status_pegawai)) != 'mbt' AND UPPER(TRIM(COALESCE(kategori_jabatan_kode, ''))) = 'BOD-2' THEN 1 ELSE 0 END) as jl_karpim_bod2,
                SUM(CASE WHEN kelompok_pegawai_kode IN ('1', '2', '6') AND LOWER(TRIM(status_pegawai)) != 'mbt' AND UPPER(TRIM(COALESCE(kategori_jabatan_kode, ''))) = 'BOD-3' THEN 1 ELSE 0 END) as jl_karpim_bod3,
                SUM(CASE WHEN kelompok_pegawai_kode IN ('2', '6') AND LOWER(TRIM(status_pegawai)) = 'mbt' THEN 1 ELSE 0 END) as jl_karpim_mbt,
                SUM(CASE WHEN kelompok_pegawai_kode IN ('1', '2', '6') AND LOWER(TRIM(status_pegawai)) != 'mbt' AND UPPER(TRIM(COALESCE(kategori_jabatan_kode, ''))) = 'BOD-4' THEN 1 ELSE 0 END) as jl_karpel_bod4,
                SUM(CASE WHEN kelompok_pegawai_kode IN ('1', '2', '6') AND LOWER(TRIM(status_pegawai)) != 'mbt' AND UPPER(TRIM(COALESCE(kategori_jabatan_kode, ''))) = 'BOD-5' THEN 1 ELSE 0 END) as jl_karpel_bod5,
                SUM(CASE WHEN kelompok_pegawai_kode IN ('1', '2', '6') AND LOWER(TRIM(status_pegawai)) != 'mbt' AND UPPER(TRIM(COALESCE(kategori_jabatan_kode, ''))) = 'BOD-6' THEN 1 ELSE 0 END) as jl_karpel_bod6,
                SUM(CASE WHEN kelompok_pegawai_kode = '1' AND LOWER(TRIM(status_pegawai)) = 'mbt' THEN 1 ELSE 0 END) as jl_karpel_mbt
            ")
            ->groupByRaw("
                UPPER(TRIM(area_kode)),
                UPPER(TRIM(COALESCE(kategori_jabatan_kode, ''))),
                UPPER(TRIM(COALESCE(kelompok_jabatan, '')))
            ")
            ->get();

        $validBods = ['BOC', 'BOD', 'BOM', 'BOD-1', 'BOD-2', 'BOD-3', 'BOD-4', 'BOD-5', 'BOD-6'];
        $bodOrder = [
            'BOC' => 1, 'BOD' => 2, 'BOM' => 3,
            'BOD-1' => 4, 'BOD-2' => 5, 'BOD-3' => 6,
            'BOD-4' => 7, 'BOD-5' => 8, 'BOD-6' => 9,
            'Lainnya' => 99,
        ];

        $sdmByPlant = [];
        $jobLevelByPlant = [];
        $bodAgg = [];

        foreach ($rows as $row) {
            $tetap = (int) $row->sdm_tetap;
            $pkwt = (int) $row->sdm_pkwt;
            if ($tetap === 0 && $pkwt === 0) {
                continue;
            }

            $areaKode = strtoupper(trim((string) $row->area_kode));
            $targetPlant = $plantGroupMap[$areaKode] ?? $areaKode;

            if (!isset($sdmByPlant[$targetPlant])) {
                $sdmByPlant[$targetPlant] = ['tetap' => 0, 'pkwt' => 0, 'jml' => 0];
            }
            $sdmByPlant[$targetPlant]['tetap'] += $tetap;
            $sdmByPlant[$targetPlant]['pkwt'] += $pkwt;
            $sdmByPlant[$targetPlant]['jml'] += $tetap + $pkwt;

            if (!isset($jobLevelByPlant[$targetPlant])) {
                $jobLevelByPlant[$targetPlant] = $this->emptyJobLevel();
            }
            $jlBuckets = [
                'karpim_bod1' => (int) $row->jl_karpim_bod1,
                'karpim_bod2' => (int) $row->jl_karpim_bod2,
                'karpim_bod3' => (int) $row->jl_karpim_bod3,
                'karpim_mbt'  => (int) $row->jl_karpim_mbt,
                'karpel_bod4' => (int) $row->jl_karpel_bod4,
                'karpel_bod5' => (int) $row->jl_karpel_bod5,
                'karpel_bod6' => (int) $row->jl_karpel_bod6,
                'karpel_mbt'  => (int) $row->jl_karpel_mbt,
            ];
            $knownTetap = array_sum($jlBuckets);
            $lainnya = max(0, $tetap - $knownTetap);
            foreach ($jlBuckets as $k => $v) {
                $jobLevelByPlant[$targetPlant][$k] += $v;
            }
            $jobLevelByPlant[$targetPlant]['tidak_tetap'] += $pkwt;
            $jobLevelByPlant[$targetPlant]['lainnya'] += $lainnya;
            $jobLevelByPlant[$targetPlant]['total'] += $tetap + $pkwt;

            $regKode = $plantToRegional[$targetPlant] ?? null;
            if ($regKode === null) {
                continue;
            }

            $bodLevel = in_array($row->bod_raw, $validBods, true) ? $row->bod_raw : 'Lainnya';
            $jobGroup = ($row->job_group_raw !== '' && $row->job_group_raw !== '-') ? $row->job_group_raw : '-';
            $key = $bodLevel . '||' . $jobGroup;

            if (!isset($bodAgg[$key])) {
                $bodAgg[$key] = [
                    'bod_level' => $bodLevel,
                    'job_group' => $jobGroup,
                    'bod_sort' => $bodOrder[$bodLevel] ?? 99,
                    'job_sort' => (string) $row->job_sort_kode,
                    'by_regional' => [],
                    'total_tetap' => 0,
                    'total_pkwt' => 0,
                    'total_jml' => 0,
                ];
            } elseif ((string) $row->job_sort_kode < $bodAgg[$key]['job_sort']) {
                $bodAgg[$key]['job_sort'] = (string) $row->job_sort_kode;
            }

            if (!isset($bodAgg[$key]['by_regional'][$regKode])) {
                $bodAgg[$key]['by_regional'][$regKode] = ['tetap' => 0, 'pkwt' => 0];
            }

            $bodAgg[$key]['by_regional'][$regKode]['tetap'] += $tetap;
            $bodAgg[$key]['by_regional'][$regKode]['pkwt'] += $pkwt;
            $bodAgg[$key]['total_tetap'] += $tetap;
            $bodAgg[$key]['total_pkwt'] += $pkwt;
            $bodAgg[$key]['total_jml'] += $tetap + $pkwt;
        }

        $bodMatrix = array_values($bodAgg);
        usort($bodMatrix, function ($a, $b) {
            if ($a['bod_sort'] !== $b['bod_sort']) {
                return $a['bod_sort'] <=> $b['bod_sort'];
            }
            if ($a['job_sort'] !== $b['job_sort']) {
                return strcmp($a['job_sort'], $b['job_sort']);
            }
            return $b['total_jml'] <=> $a['total_jml'];
        });

        $bodMatrix = array_map(fn($item) => [
            'bod_level' => $item['bod_level'],
            'job_group' => $item['job_group'],
            'by_regional' => $item['by_regional'],
            'total_tetap' => $item['total_tetap'],
            'total_pkwt' => $item['total_pkwt'],
            'total_jml' => $item['total_jml'],
        ], $bodMatrix);

        return [
            'by_plant' => $sdmByPlant,
            'job_level_by_plant' => $jobLevelByPlant,
            'bod_matrix' => $bodMatrix,
        ];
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

