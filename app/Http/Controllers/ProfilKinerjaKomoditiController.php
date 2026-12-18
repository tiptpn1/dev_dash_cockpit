<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilKinerjaKomoditiController extends Controller
{
    public function index(Request $request)
    {
        $komoditiList = ['Karet', 'Teh', 'Arabica', 'Robusta'];
        $komoditiSelected = $request->query('komoditi', 'Karet');
        if (!in_array($komoditiSelected, $komoditiList, true)) {
            $komoditiSelected = 'Karet';
        }

        $regionalList = ['2', '3', '5', '7', '8'];
        $regionalSelected = strtoupper(trim((string) $request->query('regional', 'ALL')));
        if ($regionalSelected !== 'ALL' && !in_array($regionalSelected, $regionalList, true)) {
            $regionalSelected = 'ALL';
        }

        $allRows = $komoditiSelected === 'Karet' ? $this->getHardcodedKaretRows() : [];
        $subtotals = $komoditiSelected === 'Karet' ? $this->getHardcodedKaretSubtotals() : [];
        $grandTotal = $komoditiSelected === 'Karet' ? $this->getHardcodedKaretGrandTotal() : null;

        $filteredRows = array_values(array_filter($allRows, function ($row) use ($regionalSelected) {
            return $regionalSelected === 'ALL' || $row['regional'] === $regionalSelected;
        }));

        // Group rows by regional for clean table rendering with regional subtotals
        $groupedRows = [];
        foreach ($filteredRows as $row) {
            $groupedRows[$row['regional']][] = $row;
        }

        // Active summary card metrics (regional subtotal when 1 regional selected, else grand total)
        $activeSummary = null;
        if ($komoditiSelected === 'Karet') {
            $activeSummary = ($regionalSelected !== 'ALL' && isset($subtotals[$regionalSelected]))
                ? $subtotals[$regionalSelected]
                : $grandTotal;
        }

        return view('pages.profil_kinerja_komoditi', [
            'komoditiList' => $komoditiList,
            'komoditiSelected' => $komoditiSelected,
            'regionalList' => $regionalList,
            'regionalSelected' => $regionalSelected,
            'groupedRows' => $groupedRows,
            'subtotals' => $subtotals,
            'grandTotal' => $grandTotal,
            'activeSummary' => $activeSummary,
            'totalKebunCount' => count($filteredRows),
        ]);
    }

    private function getHardcodedKaretRows(): array
    {
        return [
            // Regional 2 (9 Kebun)
            ['regional' => '2', 'kebun' => 'KEBUN CIBUNGUR', 'statement' => 4098.03, 'tm' => 570.82, 'atp' => 450.32, 'tbm' => 0.00, 'tu' => 300.00, 'jml_ph' => 177295, 'prod_tetap' => 68913, 'prod_pkwt' => 46242, 'prod_borong' => 0, 'prod_vendor' => 0, 'prod_total' => 115154, 'prod_lhp' => 347720, 'protas_2022' => 547, 'protas_2023' => 532, 'protas_2024' => 704, 'protas_2025' => 795, 'protas_2026' => 609],
            ['regional' => '2', 'kebun' => 'KEBUN PASIRBADAK', 'statement' => 4491.67, 'tm' => 410.24, 'atp' => 532.54, 'tbm' => 0.00, 'tu' => 300.00, 'jml_ph' => 170701, 'prod_tetap' => 11914, 'prod_pkwt' => 169547, 'prod_borong' => 0, 'prod_vendor' => 0, 'prod_total' => 181462, 'prod_lhp' => 394440, 'protas_2022' => 580, 'protas_2023' => 579, 'protas_2024' => 803, 'protas_2025' => 886, 'protas_2026' => 961],
            ['regional' => '2', 'kebun' => 'KEBUN MIRAMARE', 'statement' => 4057.08, 'tm' => 939.30, 'atp' => 1304.30, 'tbm' => 0.00, 'tu' => 200.00, 'jml_ph' => 438996, 'prod_tetap' => 53915, 'prod_pkwt' => 308443, 'prod_borong' => 0, 'prod_vendor' => 0, 'prod_total' => 362358, 'prod_lhp' => 774370, 'protas_2022' => 570, 'protas_2023' => 513, 'protas_2024' => 619, 'protas_2025' => 872, 'protas_2026' => 824],
            ['regional' => '2', 'kebun' => 'KEBUN BAGJANAGARA', 'statement' => 2689.22, 'tm' => 422.50, 'atp' => 482.35, 'tbm' => 0.00, 'tu' => 0.00, 'jml_ph' => 97399, 'prod_tetap' => 11439, 'prod_pkwt' => 33424, 'prod_borong' => 0, 'prod_vendor' => 0, 'prod_total' => 44863, 'prod_lhp' => 107590, 'protas_2022' => 406, 'protas_2023' => 489, 'protas_2024' => 438, 'protas_2025' => 313, 'protas_2026' => 255],
            ['regional' => '2', 'kebun' => 'KEBUN BATULAWANG', 'statement' => 5132.49, 'tm' => 883.92, 'atp' => 1991.57, 'tbm' => 0.00, 'tu' => 300.00, 'jml_ph' => 596715, 'prod_tetap' => 95191, 'prod_pkwt' => 303479, 'prod_borong' => 0, 'prod_vendor' => 0, 'prod_total' => 398670, 'prod_lhp' => 1054270, 'protas_2022' => 997, 'protas_2023' => 852, 'protas_2024' => 1135, 'protas_2025' => 1636, 'protas_2026' => 1193],
            ['regional' => '2', 'kebun' => 'KEBUN BUNISARILENDRA', 'statement' => 4019.68, 'tm' => 582.19, 'atp' => 899.73, 'tbm' => 0.00, 'tu' => 0.00, 'jml_ph' => 330048, 'prod_tetap' => 56654, 'prod_pkwt' => 252724, 'prod_borong' => 0, 'prod_vendor' => 0, 'prod_total' => 309378, 'prod_lhp' => 554260, 'protas_2022' => 428, 'protas_2023' => 614, 'protas_2024' => 647, 'protas_2025' => 687, 'protas_2026' => 952],
            ['regional' => '2', 'kebun' => 'KEBUN JALUPANG', 'statement' => 6127.16, 'tm' => 2105.57, 'atp' => 1580.67, 'tbm' => 200.00, 'tu' => 300.00, 'jml_ph' => 912253, 'prod_tetap' => 168438, 'prod_pkwt' => 751217, 'prod_borong' => 0, 'prod_vendor' => 0, 'prod_total' => 919656, 'prod_lhp' => 1721060, 'protas_2022' => 1291, 'protas_2023' => 1082, 'protas_2024' => 1147, 'protas_2025' => 1034, 'protas_2026' => 817],
            ['regional' => '2', 'kebun' => 'KEBUN CIKUMPAY', 'statement' => 5048.84, 'tm' => 929.50, 'atp' => 694.53, 'tbm' => 100.00, 'tu' => 300.00, 'jml_ph' => 396621, 'prod_tetap' => 30844, 'prod_pkwt' => 395979, 'prod_borong' => 0, 'prod_vendor' => 0, 'prod_total' => 426823, 'prod_lhp' => 1467490, 'protas_2022' => 1527, 'protas_2023' => 1228, 'protas_2024' => 1652, 'protas_2025' => 2093, 'protas_2026' => 1579],
            ['regional' => '2', 'kebun' => 'KEBUN CIKASO', 'statement' => 5024.31, 'tm' => 1050.66, 'atp' => 750.83, 'tbm' => 0.00, 'tu' => 395.00, 'jml_ph' => 495302, 'prod_tetap' => 105100, 'prod_pkwt' => 279865, 'prod_borong' => 0, 'prod_vendor' => 0, 'prod_total' => 384964, 'prod_lhp' => 731990, 'protas_2022' => 694, 'protas_2023' => 748, 'protas_2024' => 1052, 'protas_2025' => 873, 'protas_2026' => 697],

            // Regional 3 (11 Kebun)
            ['regional' => '3', 'kebun' => 'KEBUN KRUMPUT', 'statement' => 2094.82, 'tm' => 978.12, 'atp' => 55.35, 'tbm' => 501.20, 'tu' => 115.00, 'jml_ph' => 437025, 'prod_tetap' => 294916, 'prod_pkwt' => 3084, 'prod_borong' => 310878, 'prod_vendor' => 0, 'prod_total' => 608877, 'prod_lhp' => 576410, 'protas_2022' => 928, 'protas_2023' => 750, 'protas_2024' => 771, 'protas_2025' => 815, 'protas_2026' => 589],
            ['regional' => '3', 'kebun' => 'KEBUN KAWUNG', 'statement' => 2583.40, 'tm' => 1011.05, 'atp' => 62.50, 'tbm' => 660.30, 'tu' => 87.67, 'jml_ph' => 453193, 'prod_tetap' => 360916, 'prod_pkwt' => 64671, 'prod_borong' => 292585, 'prod_vendor' => 0, 'prod_total' => 718172, 'prod_lhp' => 691400, 'protas_2022' => 1202, 'protas_2023' => 839, 'protas_2024' => 786, 'protas_2025' => 934, 'protas_2026' => 684],
            ['regional' => '3', 'kebun' => 'KEBUN WARNASARI', 'statement' => 2539.60, 'tm' => 1070.58, 'atp' => 105.77, 'tbm' => 458.59, 'tu' => 0.00, 'jml_ph' => 495157, 'prod_tetap' => 214440, 'prod_pkwt' => 23132, 'prod_borong' => 281923, 'prod_vendor' => 0, 'prod_total' => 519495, 'prod_lhp' => 495630, 'protas_2022' => 695, 'protas_2023' => 510, 'protas_2024' => 516, 'protas_2025' => 544, 'protas_2026' => 463],
            ['regional' => '3', 'kebun' => 'KEBUN SILUWOK', 'statement' => 4356.39, 'tm' => 1189.57, 'atp' => 0.00, 'tbm' => 418.95, 'tu' => 0.00, 'jml_ph' => 481380, 'prod_tetap' => 578536, 'prod_pkwt' => 9450, 'prod_borong' => 652832, 'prod_vendor' => 0, 'prod_total' => 1240818, 'prod_lhp' => 1180990, 'protas_2022' => 1685, 'protas_2023' => 1193, 'protas_2024' => 1052, 'protas_2025' => 1495, 'protas_2026' => 993],
            ['regional' => '3', 'kebun' => 'KEBUN BLIMBING', 'statement' => 2608.33, 'tm' => 1697.86, 'atp' => 0.00, 'tbm' => 545.07, 'tu' => 78.33, 'jml_ph' => 807998, 'prod_tetap' => 702461, 'prod_pkwt' => 32683, 'prod_borong' => 581027, 'prod_vendor' => 0, 'prod_total' => 1316171, 'prod_lhp' => 1216060, 'protas_2022' => 1121, 'protas_2023' => 970, 'protas_2024' => 936, 'protas_2025' => 891, 'protas_2026' => 716],
            ['regional' => '3', 'kebun' => 'KEBUN NGOBO', 'statement' => 2247.35, 'tm' => 1067.91, 'atp' => 0.00, 'tbm' => 231.97, 'tu' => 76.61, 'jml_ph' => 572806, 'prod_tetap' => 211218, 'prod_pkwt' => 54032, 'prod_borong' => 928872, 'prod_vendor' => 0, 'prod_total' => 1194122, 'prod_lhp' => 1213700, 'protas_2022' => 1641, 'protas_2023' => 1578, 'protas_2024' => 1581, 'protas_2025' => 1443, 'protas_2026' => 1137],
            ['regional' => '3', 'kebun' => 'KEBUN GETAS', 'statement' => 2240.80, 'tm' => 953.77, 'atp' => 0.00, 'tbm' => 478.78, 'tu' => 45.66, 'jml_ph' => 543371, 'prod_tetap' => 364217, 'prod_pkwt' => 260329, 'prod_borong' => 400745, 'prod_vendor' => 0, 'prod_total' => 1025292, 'prod_lhp' => 1004940, 'protas_2022' => 1483, 'protas_2023' => 1251, 'protas_2024' => 1327, 'protas_2025' => 1291, 'protas_2026' => 1054],
            ['regional' => '3', 'kebun' => 'KEBUN BATUJAMUS', 'statement' => 3922.99, 'tm' => 1201.82, 'atp' => 750.36, 'tbm' => 807.25, 'tu' => 177.64, 'jml_ph' => 904405, 'prod_tetap' => 947028, 'prod_pkwt' => 130494, 'prod_borong' => 884218, 'prod_vendor' => 0, 'prod_total' => 1961740, 'prod_lhp' => 1918490, 'protas_2022' => 1280, 'protas_2023' => 1049, 'protas_2024' => 1075, 'protas_2025' => 2177, 'protas_2026' => 1596],
            ['regional' => '3', 'kebun' => 'KEBUN SUKAMANGLI', 'statement' => 2421.63, 'tm' => 961.69, 'atp' => 0.00, 'tbm' => 497.51, 'tu' => 99.31, 'jml_ph' => 468237, 'prod_tetap' => 352955, 'prod_pkwt' => 99237, 'prod_borong' => 513132, 'prod_vendor' => 0, 'prod_total' => 965324, 'prod_lhp' => 1008590, 'protas_2022' => 1415, 'protas_2023' => 1362, 'protas_2024' => 1264, 'protas_2025' => 1363, 'protas_2026' => 1049],
            ['regional' => '3', 'kebun' => 'KEBUN MERBUH', 'statement' => 3105.13, 'tm' => 1578.03, 'atp' => 0.00, 'tbm' => 501.40, 'tu' => 79.38, 'jml_ph' => 834890, 'prod_tetap' => 507018, 'prod_pkwt' => 20875, 'prod_borong' => 815566, 'prod_vendor' => 0, 'prod_total' => 1343459, 'prod_lhp' => 1303200, 'protas_2022' => 1008, 'protas_2023' => 830, 'protas_2024' => 941, 'protas_2025' => 902, 'protas_2026' => 826],
            ['regional' => '3', 'kebun' => 'KEBUN BALONG', 'statement' => 4727.41, 'tm' => 2135.90, 'atp' => 346.70, 'tbm' => 1011.85, 'tu' => 179.90, 'jml_ph' => 1188222, 'prod_tetap' => 677651, 'prod_pkwt' => 208237, 'prod_borong' => 1483128, 'prod_vendor' => 0, 'prod_total' => 2369017, 'prod_lhp' => 2550530, 'protas_2022' => 1348, 'protas_2023' => 1605, 'protas_2024' => 1057, 'protas_2025' => 1215, 'protas_2026' => 1194],

            // Regional 5 (15 Kebun)
            ['regional' => '5', 'kebun' => 'KEBUN PASEWARAN', 'statement' => 3236.50, 'tm' => 185.50, 'atp' => 29.60, 'tbm' => 0.00, 'tu' => 0.00, 'jml_ph' => 65528, 'prod_tetap' => 612, 'prod_pkwt' => 0, 'prod_borong' => 242623, 'prod_vendor' => 0, 'prod_total' => 243235, 'prod_lhp' => 248160, 'protas_2022' => 1025, 'protas_2023' => 1015, 'protas_2024' => 1112, 'protas_2025' => 1361, 'protas_2026' => 1338],
            ['regional' => '5', 'kebun' => 'KEBUN SUNGAILEMBU', 'statement' => 2852.77, 'tm' => 369.00, 'atp' => 47.00, 'tbm' => 0.00, 'tu' => 135.00, 'jml_ph' => 183594, 'prod_tetap' => 268, 'prod_pkwt' => 0, 'prod_borong' => 440858, 'prod_vendor' => 0, 'prod_total' => 441126, 'prod_lhp' => 388630, 'protas_2022' => 1260, 'protas_2023' => 985, 'protas_2024' => 1012, 'protas_2025' => 1203, 'protas_2026' => 1053],
            ['regional' => '5', 'kebun' => 'KEBUN SUMBERJAMBE', 'statement' => 5872.38, 'tm' => 439.45, 'atp' => 168.89, 'tbm' => 0.00, 'tu' => 0.00, 'jml_ph' => 240406, 'prod_tetap' => 0, 'prod_pkwt' => 0, 'prod_borong' => 330404, 'prod_vendor' => 0, 'prod_total' => 330404, 'prod_lhp' => 332390, 'protas_2022' => 851, 'protas_2023' => 589, 'protas_2024' => 665, 'protas_2025' => 792, 'protas_2026' => 756],
            ['regional' => '5', 'kebun' => 'KEBUN KALIKEMPIT', 'statement' => 5901.84, 'tm' => 356.15, 'atp' => 50.20, 'tbm' => 0.00, 'tu' => 0.00, 'jml_ph' => 193615, 'prod_tetap' => 0, 'prod_pkwt' => 0, 'prod_borong' => 347454, 'prod_vendor' => 0, 'prod_total' => 347454, 'prod_lhp' => 338570, 'protas_2022' => 981, 'protas_2023' => 998, 'protas_2024' => 964, 'protas_2025' => 1089, 'protas_2026' => 951],
            ['regional' => '5', 'kebun' => 'KEBUN KENDENG LEMBU', 'statement' => 6120.73, 'tm' => 696.42, 'atp' => 0.00, 'tbm' => 0.00, 'tu' => 67.49, 'jml_ph' => 308486, 'prod_tetap' => 0, 'prod_pkwt' => 0, 'prod_borong' => 1206172, 'prod_vendor' => 0, 'prod_total' => 1206172, 'prod_lhp' => 761660, 'protas_2022' => 1309, 'protas_2023' => 985, 'protas_2024' => 1111, 'protas_2025' => 1464, 'protas_2026' => 1094],
            ['regional' => '5', 'kebun' => 'KEBUN MALANGSARI', 'statement' => 2115.54, 'tm' => 46.00, 'atp' => 76.00, 'tbm' => 0.00, 'tu' => 0.00, 'jml_ph' => 22252, 'prod_tetap' => 0, 'prod_pkwt' => 0, 'prod_borong' => 101907, 'prod_vendor' => 0, 'prod_total' => 101907, 'prod_lhp' => 107200, 'protas_2022' => 2080, 'protas_2023' => 2274, 'protas_2024' => 2618, 'protas_2025' => 2622, 'protas_2026' => 2330],
            ['regional' => '5', 'kebun' => 'KEBUN SILOSANEN', 'statement' => 2393.63, 'tm' => 417.40, 'atp' => 0.00, 'tbm' => 0.00, 'tu' => 62.75, 'jml_ph' => 192838, 'prod_tetap' => 0, 'prod_pkwt' => 0, 'prod_borong' => 575061, 'prod_vendor' => 0, 'prod_total' => 575061, 'prod_lhp' => 562260, 'protas_2022' => 1295, 'protas_2023' => 1354, 'protas_2024' => 1464, 'protas_2025' => 1472, 'protas_2026' => 1347],
            ['regional' => '5', 'kebun' => 'KEBUN GLANTANGAN', 'statement' => 3181.62, 'tm' => 1645.39, 'atp' => 0.00, 'tbm' => 0.00, 'tu' => 0.00, 'jml_ph' => 826747, 'prod_tetap' => 3665, 'prod_pkwt' => 0, 'prod_borong' => 1921535, 'prod_vendor' => 0, 'prod_total' => 1925200, 'prod_lhp' => 2008940, 'protas_2022' => 1363, 'protas_2023' => 1261, 'protas_2024' => 1281, 'protas_2025' => 1308, 'protas_2026' => 1221],
            ['regional' => '5', 'kebun' => 'KEBUN KALISANEN', 'statement' => 5240.93, 'tm' => 1310.90, 'atp' => 107.60, 'tbm' => 50.30, 'tu' => 117.07, 'jml_ph' => 679185, 'prod_tetap' => 273, 'prod_pkwt' => 0, 'prod_borong' => 1629472, 'prod_vendor' => 0, 'prod_total' => 1629745, 'prod_lhp' => 1656320, 'protas_2022' => 1709, 'protas_2023' => 1572, 'protas_2024' => 1560, 'protas_2025' => 1632, 'protas_2026' => 1263],
            ['regional' => '5', 'kebun' => 'KEBUN BANJARSARI', 'statement' => 4343.33, 'tm' => 1040.04, 'atp' => 0.00, 'tbm' => 0.00, 'tu' => 0.00, 'jml_ph' => 521893, 'prod_tetap' => 0, 'prod_pkwt' => 0, 'prod_borong' => 879736, 'prod_vendor' => 0, 'prod_total' => 879736, 'prod_lhp' => 1007980, 'protas_2022' => 1385, 'protas_2023' => 1397, 'protas_2024' => 1280, 'protas_2025' => 1281, 'protas_2026' => 969],
            ['regional' => '5', 'kebun' => 'KEBUN ZEELANDIA', 'statement' => 2869.94, 'tm' => 1066.98, 'atp' => 79.50, 'tbm' => 302.40, 'tu' => 80.62, 'jml_ph' => 557943, 'prod_tetap' => 0, 'prod_pkwt' => 0, 'prod_borong' => 678529, 'prod_vendor' => 0, 'prod_total' => 678529, 'prod_lhp' => 778570, 'protas_2022' => 1197, 'protas_2023' => 1107, 'protas_2024' => 995, 'protas_2025' => 896, 'protas_2026' => 730],
            ['regional' => '5', 'kebun' => 'KEBUN GUNUNG GAMBIR', 'statement' => 2985.73, 'tm' => 496.23, 'atp' => 152.93, 'tbm' => 0.00, 'tu' => 137.65, 'jml_ph' => 238506, 'prod_tetap' => 0, 'prod_pkwt' => 0, 'prod_borong' => 625467, 'prod_vendor' => 0, 'prod_total' => 625467, 'prod_lhp' => 629990, 'protas_2022' => 1017, 'protas_2023' => 777, 'protas_2024' => 761, 'protas_2025' => 1085, 'protas_2026' => 1270],
            ['regional' => '5', 'kebun' => 'KEBUN PANCURSARI', 'statement' => 4920.20, 'tm' => 525.31, 'atp' => 0.00, 'tbm' => 0.00, 'tu' => 50.00, 'jml_ph' => 336153, 'prod_tetap' => 0, 'prod_pkwt' => 0, 'prod_borong' => 10135, 'prod_vendor' => 0, 'prod_total' => 10135, 'prod_lhp' => 638840, 'protas_2022' => 1062, 'protas_2023' => 1192, 'protas_2024' => 1090, 'protas_2025' => 1248, 'protas_2026' => 1216],
            ['regional' => '5', 'kebun' => 'KEBUN NGRANGKAH PAWON', 'statement' => 4016.80, 'tm' => 746.83, 'atp' => 0.00, 'tbm' => 362.68, 'tu' => 482.80, 'jml_ph' => 406927, 'prod_tetap' => 0, 'prod_pkwt' => 0, 'prod_borong' => 1364931, 'prod_vendor' => 0, 'prod_total' => 1364931, 'prod_lhp' => 1391750, 'protas_2022' => 1858, 'protas_2023' => 1952, 'protas_2024' => 1998, 'protas_2025' => 2295, 'protas_2026' => 1864],
            ['regional' => '5', 'kebun' => 'KEBUN TRETES', 'statement' => 932.44, 'tm' => 381.07, 'atp' => 0.00, 'tbm' => 163.50, 'tu' => 159.09, 'jml_ph' => 193681, 'prod_tetap' => 416, 'prod_pkwt' => 0, 'prod_borong' => 655072, 'prod_vendor' => 0, 'prod_total' => 655488, 'prod_lhp' => 468600, 'protas_2022' => 1521, 'protas_2023' => 1153, 'protas_2024' => 1224, 'protas_2025' => 1734, 'protas_2026' => 1230],

            // Regional 7 (11 Kebun)
            ['regional' => '7', 'kebun' => 'KEBUN WAY LIMA', 'statement' => 3888.75, 'tm' => 1037.00, 'atp' => 0.00, 'tbm' => 0.00, 'tu' => 0.00, 'jml_ph' => 1327583, 'prod_tetap' => 314491, 'prod_pkwt' => 113022, 'prod_borong' => 0, 'prod_vendor' => 1262030, 'prod_total' => 1689543, 'prod_lhp' => 2166000, 'protas_2022' => 2387, 'protas_2023' => 2237, 'protas_2024' => 2137, 'protas_2025' => 2056, 'protas_2026' => 2089],
            ['regional' => '7', 'kebun' => 'KEBUN WAY BERULU', 'statement' => 1854.15, 'tm' => 509.00, 'atp' => 0.00, 'tbm' => 0.00, 'tu' => 0.00, 'jml_ph' => 707349, 'prod_tetap' => 147085, 'prod_pkwt' => 66997, 'prod_borong' => 0, 'prod_vendor' => 755197, 'prod_total' => 969279, 'prod_lhp' => 1357670, 'protas_2022' => 1912, 'protas_2023' => 1789, 'protas_2024' => 2502, 'protas_2025' => 2505, 'protas_2026' => 2667],
            ['regional' => '7', 'kebun' => 'KEBUN KEDATON', 'statement' => 5126.36, 'tm' => 2557.62, 'atp' => 0.00, 'tbm' => 100.00, 'tu' => 0.00, 'jml_ph' => 1979593, 'prod_tetap' => 20768, 'prod_pkwt' => 281394, 'prod_borong' => 0, 'prod_vendor' => 1513506, 'prod_total' => 1815667, 'prod_lhp' => 2272310, 'protas_2022' => 1010, 'protas_2023' => 770, 'protas_2024' => 1131, 'protas_2025' => 1154, 'protas_2026' => 888],
            ['regional' => '7', 'kebun' => 'KEBUN BERGEN', 'statement' => 4594.77, 'tm' => 2150.00, 'atp' => 200.00, 'tbm' => 0.00, 'tu' => 218.00, 'jml_ph' => 1258015, 'prod_tetap' => 109568, 'prod_pkwt' => 458528, 'prod_borong' => 0, 'prod_vendor' => 1011181, 'prod_total' => 1579277, 'prod_lhp' => 1620610, 'protas_2022' => 917, 'protas_2023' => 776, 'protas_2024' => 990, 'protas_2025' => 935, 'protas_2026' => 754],
            ['regional' => '7', 'kebun' => 'KEBUN TULUNG BUYUT', 'statement' => 6774.04, 'tm' => 3394.47, 'atp' => 426.50, 'tbm' => 0.00, 'tu' => 256.00, 'jml_ph' => 2264280, 'prod_tetap' => 698343, 'prod_pkwt' => 0, 'prod_borong' => 0, 'prod_vendor' => 1276352, 'prod_total' => 1974695, 'prod_lhp' => 1988560, 'protas_2022' => 846, 'protas_2023' => 749, 'protas_2024' => 877, 'protas_2025' => 1018, 'protas_2026' => 586],
            ['regional' => '7', 'kebun' => 'KEBUN MUSILANDAS', 'statement' => 3055.71, 'tm' => 1538.50, 'atp' => 713.40, 'tbm' => 0.00, 'tu' => 336.00, 'jml_ph' => 1305082, 'prod_tetap' => 94592, 'prod_pkwt' => 142811, 'prod_borong' => 0, 'prod_vendor' => 1081877, 'prod_total' => 1319280, 'prod_lhp' => 1595960, 'protas_2022' => 1128, 'protas_2023' => 1110, 'protas_2024' => 1379, 'protas_2025' => 1714, 'protas_2026' => 1037],
            ['regional' => '7', 'kebun' => 'KEBUN TEBENAN', 'statement' => 2332.08, 'tm' => 854.00, 'atp' => 0.00, 'tbm' => 0.00, 'tu' => 430.00, 'jml_ph' => 945629, 'prod_tetap' => 82883, 'prod_pkwt' => 41059, 'prod_borong' => 0, 'prod_vendor' => 1154032, 'prod_total' => 1277973, 'prod_lhp' => 1282830, 'protas_2022' => 1155, 'protas_2023' => 915, 'protas_2024' => 996, 'protas_2025' => 1409, 'protas_2026' => 1502],
            ['regional' => '7', 'kebun' => 'KEBUN BERINGIN', 'statement' => 5304.11, 'tm' => 1093.00, 'atp' => 401.00, 'tbm' => 0.00, 'tu' => 0.00, 'jml_ph' => 733312, 'prod_tetap' => 190000, 'prod_pkwt' => 36164, 'prod_borong' => 0, 'prod_vendor' => 225581, 'prod_total' => 451745, 'prod_lhp' => 588190, 'protas_2022' => 794, 'protas_2023' => 564, 'protas_2024' => 704, 'protas_2025' => 780, 'protas_2026' => 538],
            ['regional' => '7', 'kebun' => 'KEBUN PADANG PELAWI', 'statement' => 5832.00, 'tm' => 3901.00, 'atp' => 222.00, 'tbm' => 0.00, 'tu' => 172.00, 'jml_ph' => 2099927, 'prod_tetap' => 364987, 'prod_pkwt' => 0, 'prod_borong' => 0, 'prod_vendor' => 3109211, 'prod_total' => 3474198, 'prod_lhp' => 3552450, 'protas_2022' => 1090, 'protas_2023' => 1047, 'protas_2024' => 1070, 'protas_2025' => 1088, 'protas_2026' => 911],
            ['regional' => '7', 'kebun' => 'KEBUN KETAHUN', 'statement' => 3400.18, 'tm' => 1987.00, 'atp' => 0.00, 'tbm' => 0.00, 'tu' => 0.00, 'jml_ph' => 1003305, 'prod_tetap' => 231656, 'prod_pkwt' => 0, 'prod_borong' => 0, 'prod_vendor' => 867431, 'prod_total' => 1099088, 'prod_lhp' => 1190130, 'protas_2022' => 1129, 'protas_2023' => 1381, 'protas_2024' => 1102, 'protas_2025' => 775, 'protas_2026' => 599],
            ['regional' => '7', 'kebun' => 'KEBUN SENABING', 'statement' => 2355.72, 'tm' => 981.00, 'atp' => 0.00, 'tbm' => 0.00, 'tu' => 0.00, 'jml_ph' => 157377, 'prod_tetap' => 6512, 'prod_pkwt' => 2, 'prod_borong' => 0, 'prod_vendor' => 0, 'prod_total' => 6514, 'prod_lhp' => 704380, 'protas_2022' => 1250, 'protas_2023' => 1009, 'protas_2024' => 1157, 'protas_2025' => 1095, 'protas_2026' => 718],

            // Regional 8 (2 Kebun)
            ['regional' => '8', 'kebun' => 'KEBUN AWAYA-TELPAPUTIH', 'statement' => 9380.40, 'tm' => 100.00, 'atp' => 1386.00, 'tbm' => 0.00, 'tu' => 0.00, 'jml_ph' => 227546, 'prod_tetap' => 139163, 'prod_pkwt' => 22439, 'prod_borong' => 142649, 'prod_vendor' => 0, 'prod_total' => 304251, 'prod_lhp' => 200110, 'protas_2022' => 221, 'protas_2023' => 279, 'protas_2024' => 219, 'protas_2025' => 1054, 'protas_2026' => 2001],
            ['regional' => '8', 'kebun' => 'KEBUN BETELEME', 'statement' => 2509.78, 'tm' => 351.00, 'atp' => 1375.00, 'tbm' => 0.00, 'tu' => 0.00, 'jml_ph' => 321211, 'prod_tetap' => 85034, 'prod_pkwt' => 462633, 'prod_borong' => 97, 'prod_vendor' => 0, 'prod_total' => 547764, 'prod_lhp' => 326770, 'protas_2022' => 634, 'protas_2023' => 611, 'protas_2024' => 572, 'protas_2025' => 1202, 'protas_2026' => 931],
        ];
    }

    private function getHardcodedKaretSubtotals(): array
    {
        return [
            '2' => ['statement' => 40688.48, 'tm' => 7894.70, 'atp' => 8686.84, 'tbm' => 300.00, 'tu' => 2095.00, 'jml_ph' => 3615329, 'prod_tetap' => 602408, 'prod_pkwt' => 2540920, 'prod_borong' => 0, 'prod_vendor' => 0, 'prod_total' => 3143328, 'prod_lhp' => 7153190, 'protas_2022' => 875, 'protas_2023' => 796, 'protas_2024' => 969, 'protas_2025' => 1057, 'protas_2026' => 906],
            '3' => ['statement' => 32847.85, 'tm' => 13846.30, 'atp' => 1320.68, 'tbm' => 6112.87, 'tu' => 939.50, 'jml_ph' => 7186684, 'prod_tetap' => 5211356, 'prod_pkwt' => 906225, 'prod_borong' => 7144906, 'prod_vendor' => 0, 'prod_total' => 13262486, 'prod_lhp' => 13159940, 'protas_2022' => 1254, 'protas_2023' => 1103, 'protas_2024' => 1057, 'protas_2025' => 1215, 'protas_2026' => 950],
            '5' => ['statement' => 56984.38, 'tm' => 9722.67, 'atp' => 711.72, 'tbm' => 878.88, 'tu' => 1292.47, 'jml_ph' => 4967754, 'prod_tetap' => 5234, 'prod_pkwt' => 0, 'prod_borong' => 11009356, 'prod_vendor' => 0, 'prod_total' => 11014590, 'prod_lhp' => 11319860, 'protas_2022' => 1329, 'protas_2023' => 1222, 'protas_2024' => 1224, 'protas_2025' => 1368, 'protas_2026' => 1164],
            '7' => ['statement' => 44517.87, 'tm' => 20002.59, 'atp' => 1962.90, 'tbm' => 100.00, 'tu' => 1412.00, 'jml_ph' => 13781451.41, 'prod_tetap' => 2260883.60, 'prod_pkwt' => 1139976.10, 'prod_borong' => 0, 'prod_vendor' => 12256398.62, 'prod_total' => 15657258.32, 'prod_lhp' => 18319090, 'protas_2022' => 1129, 'protas_2023' => 1028, 'protas_2024' => 1148, 'protas_2025' => 1203, 'protas_2026' => 916],
            '8' => ['statement' => 11890.18, 'tm' => 451.00, 'atp' => 2761.00, 'tbm' => 0.00, 'tu' => 0.00, 'jml_ph' => 548756.64, 'prod_tetap' => 224197.00, 'prod_pkwt' => 485071.50, 'prod_borong' => 142746.00, 'prod_vendor' => 0, 'prod_total' => 852014.50, 'prod_lhp' => 526880, 'protas_2022' => 389, 'protas_2023' => 434, 'protas_2024' => 384, 'protas_2025' => 1213, 'protas_2026' => 1168],
        ];
    }

    private function getHardcodedKaretGrandTotal(): array
    {
        return [
            'statement' => 186928.76,
            'tm' => 51917.26,
            'atp' => 15443.14,
            'tbm' => 7391.75,
            'tu' => 5738.97,
            'jml_ph' => 30099974.97,
            'prod_tetap' => 8304079.14,
            'prod_pkwt' => 5072191.72,
            'prod_borong' => 18297007.29,
            'prod_vendor' => 12256398.62,
            'prod_total' => 43929676.77,
            'prod_lhp' => 50478960,
            'protas_2022' => 1117,
            'protas_2023' => 1016,
            'protas_2024' => 1072,
            'protas_2025' => 1209,
            'protas_2026' => 972,
        ];
    }
}

