<?php

namespace App\Http\Controllers;

use App\Models\Bpa;
use Illuminate\Http\Request;

class BpaController extends Controller
{
    public function index(Request $request)
    {
        $rows = Bpa::orderBy('id')->get();

        $totalL4 = $rows->count();
        $l1Map = [];
        $l2Map = [];
        $l1Kebun = [];
        $l2Gap = [];
        $nonKebunGapL1 = [];
        $appDetail = [];
        $appFamily = [];

        $kebunTotal = 0;
        $kebunMonitoredHo = 0;
        $kebunSupported = 0;
        $kebunPotensial = 0;
        $nonKebunHoPotensial = 0;

        $bpaRows = [];

        foreach ($rows as $r) {
            $appRaw = trim((string) ($r->aplikasi_monitoring ?? ''));
            $hasApp = ($appRaw !== '' && strtoupper($appRaw) !== 'N/A');
            $isKebun = (bool) $r->aktivitas_kebun;
            $isHo = (bool) $r->kapabilitas_monitoring_ho;
            $family = $hasApp ? $this->resolveAppFamily($appRaw) : 'Potensial (N/A)';

            $l1Map[$r->kode_l1] = $r->nama_l1;
            $l2Map[$r->kode_l2] = [
                'kode_l2' => $r->kode_l2,
                'nama_l2' => $r->nama_l2,
                'kode_l1' => $r->kode_l1,
            ];

            if ($isKebun) {
                $kebunTotal++;
                if ($isHo) {
                    $kebunMonitoredHo++;
                }
                if ($hasApp) {
                    $kebunSupported++;
                } else {
                    $kebunPotensial++;
                }

                if (!isset($l1Kebun[$r->kode_l1])) {
                    $l1Kebun[$r->kode_l1] = [
                        'kode_l1' => $r->kode_l1,
                        'nama_l1' => $r->nama_l1,
                        'total' => 0,
                        'supported' => 0,
                        'potensial' => 0,
                    ];
                }
                $l1Kebun[$r->kode_l1]['total']++;
                if ($hasApp) {
                    $l1Kebun[$r->kode_l1]['supported']++;
                } else {
                    $l1Kebun[$r->kode_l1]['potensial']++;
                }

                if (!isset($l2Gap[$r->kode_l2])) {
                    $l2Gap[$r->kode_l2] = [
                        'kode_l2' => $r->kode_l2,
                        'nama_l2' => $r->nama_l2,
                        'kode_l1' => $r->kode_l1,
                        'nama_l1' => $r->nama_l1,
                        'total_kebun' => 0,
                        'supported' => 0,
                        'potensial' => 0,
                        'arahan' => $this->resolveArahanAplikasi((int) $r->kode_l1),
                    ];
                }
                $l2Gap[$r->kode_l2]['total_kebun']++;
                if ($hasApp) {
                    $l2Gap[$r->kode_l2]['supported']++;
                } else {
                    $l2Gap[$r->kode_l2]['potensial']++;
                }

                if ($hasApp) {
                    $appFamily[$family] = ($appFamily[$family] ?? 0) + 1;
                }
            } else {
                if ($isHo && !$hasApp) {
                    $nonKebunHoPotensial++;
                    if (!isset($nonKebunGapL1[$r->kode_l1])) {
                        $nonKebunGapL1[$r->kode_l1] = [
                            'kode_l1' => $r->kode_l1,
                            'nama_l1' => $r->nama_l1,
                            'count' => 0,
                        ];
                    }
                    $nonKebunGapL1[$r->kode_l1]['count']++;
                }
            }

            if ($hasApp) {
                if (!isset($appDetail[$appRaw])) {
                    $appDetail[$appRaw] = [
                        'name' => $appRaw,
                        'family' => $family,
                        'kebun' => 0,
                        'non_kebun' => 0,
                        'total' => 0,
                    ];
                }
                $appDetail[$appRaw]['total']++;
                if ($isKebun) {
                    $appDetail[$appRaw]['kebun']++;
                } else {
                    $appDetail[$appRaw]['non_kebun']++;
                }
            }

            $bpaRows[] = [
                'id' => $r->id,
                'k1' => $r->kode_l1,
                'n1' => $r->nama_l1,
                'k2' => $r->kode_l2,
                'n2' => $r->nama_l2,
                'k3' => $r->kode_l3,
                'n3' => $r->nama_l3,
                'k4' => $r->kode_l4,
                'n4' => $r->nama_l4,
                'o4' => $r->output_l4,
                'kb' => $isKebun ? 1 : 0,
                'ho' => $isHo ? 1 : 0,
                'app' => $hasApp ? $appRaw : 'N/A',
                'has_app' => $hasApp ? 1 : 0,
                'fam' => $family,
                'ket' => $r->keterangan,
            ];
        }

        ksort($l1Map);
        ksort($l1Kebun);

        $l2GapList = array_values(array_filter($l2Gap, fn ($item) => $item['potensial'] > 0));
        usort($l2GapList, fn ($a, $b) => $b['potensial'] <=> $a['potensial']);

        arsort($appFamily);
        $appFamilyList = [];
        foreach ($appFamily as $name => $cnt) {
            $appFamilyList[] = ['family' => $name, 'count' => $cnt];
        }

        $appDetailList = array_values($appDetail);
        usort($appDetailList, fn ($a, $b) => $b['total'] <=> $a['total']);

        $nonKebunGapList = array_values($nonKebunGapL1);
        usort($nonKebunGapList, fn ($a, $b) => $b['count'] <=> $a['count']);

        $onFarmTotal = $l1Kebun[2]['total'] ?? 0;
        $onFarmPotensial = $l1Kebun[2]['potensial'] ?? 0;
        $nonKomTotal = $l1Kebun[8]['total'] ?? 0;
        $nonKomPotensial = $l1Kebun[8]['potensial'] ?? 0;
        $hcKebunPotensial = $l1Kebun[11]['potensial'] ?? 0;

        $onFarmL2Count = count(array_filter($l2GapList, fn ($x) => (int) $x['kode_l1'] === 2));
        $nonKomL2Count = count(array_filter($l2GapList, fn ($x) => (int) $x['kode_l1'] === 8));

        $dfarmCount = $appFamily['DFARM'] ?? 0;
        $sapKebunCount = $appFamily['SAP'] ?? 0;

        $kpis = [
            'total_l4' => $totalL4,
            'total_l1' => count($l1Map),
            'kebun_total' => $kebunTotal,
            'kebun_pct' => $totalL4 > 0 ? round(($kebunTotal / $totalL4) * 100, 1) : 0,
            'kebun_monitored_ho' => $kebunMonitoredHo,
            'kebun_supported' => $kebunSupported,
            'kebun_supported_pct' => $kebunTotal > 0 ? round(($kebunSupported / $kebunTotal) * 100, 1) : 0,
            'kebun_potensial' => $kebunPotensial,
            'kebun_potensial_pct' => $kebunSupported > 0 ? round(($kebunPotensial / $kebunSupported) * 100, 1) : 0,
            'non_kebun_ho_potensial' => $nonKebunHoPotensial,
            'on_farm_total' => $onFarmTotal,
            'on_farm_potensial' => $onFarmPotensial,
            'on_farm_potensial_pct' => $onFarmTotal > 0 ? round(($onFarmPotensial / $onFarmTotal) * 100, 0) : 0,
            'on_farm_l2_count' => $onFarmL2Count,
            'non_kom_total' => $nonKomTotal,
            'non_kom_potensial' => $nonKomPotensial,
            'non_kom_l2_count' => $nonKomL2Count,
            'hc_kebun_potensial' => $hcKebunPotensial,
            'gap_concentrated_pct' => $kebunPotensial > 0 ? round((($onFarmPotensial + $nonKomPotensial) / $kebunPotensial) * 100, 0) : 0,
            'dfarm_count' => $dfarmCount,
            'dfarm_pct' => $kebunSupported > 0 ? round(($dfarmCount / $kebunSupported) * 100, 0) : 0,
            'sap_kebun_count' => $sapKebunCount,
        ];

        return view('pages.bpa', [
            'kpis' => $kpis,
            'l1KebunStats' => array_values($l1Kebun),
            'l2GapStats' => $l2GapList,
            'appFamilyStats' => $appFamilyList,
            'appDetailStats' => $appDetailList,
            'nonKebunGapStats' => $nonKebunGapList,
            'l1Options' => $l1Map,
            'l2Options' => array_values($l2Map),
            'bpaRows' => $bpaRows,
        ]);
    }

    private function resolveAppFamily(string $appName): string
    {
        $upper = strtoupper($appName);
        if (str_contains($upper, 'DFARM')) {
            return 'DFARM';
        }
        if (str_contains($upper, 'MANAJEMEN ASET')) {
            return 'Manajemen Aset Terpadu';
        }
        if (str_contains($upper, 'HRIS')) {
            return 'HRIS';
        }
        if (str_contains($upper, 'SONIA')) {
            return 'Sonia';
        }
        if (str_contains($upper, 'SIMPADU')) {
            return 'Simpadu';
        }
        if (str_contains($upper, 'SINUSA')) {
            return 'SINUSA';
        }
        if (str_contains($upper, 'SAP')) {
            return 'SAP';
        }
        if (str_contains($upper, 'FIKA')) {
            return 'FIKA';
        }
        if (str_contains($upper, 'GIS')) {
            return 'Aplikasi GIS';
        }
        if (str_contains($upper, 'IT SUPPORT')) {
            return 'Aplikasi IT Support';
        }

        return $appName;
    }

    private function resolveArahanAplikasi(int $kodeL1): string
    {
        return match ($kodeL1) {
            2 => 'DFARM',
            8 => 'App Bisnis Non-Komoditas',
            11 => 'HRIS',
            default => 'Pengembangan / Integrasi',
        };
    }
}

