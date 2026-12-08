<?php

namespace Database\Seeders;

use App\Models\ProfilRegionalUnit;
use Illuminate\Database\Seeder;

class ProfilRegionalUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProfilRegionalUnit::truncate();

        $now = now();
        $rows = [
            // ================= HEAD OFFICE =================
            ['HO', 'Head Office', 0, 'HA00', 'Head Office', 0, 0, 0, 263, 88, 148744940769, 85327315485],

            // ================= REGIONAL 1 =================
            ['REG1', 'Regional 1', 1, '2S00', 'RO REGIONAL 1', 0, 0, 0, 204, 33, 65050693499, 76869825676],
            ['REG1', 'Regional 1', 1, '2W01', 'DISTRIK RAYON SELATAN', 0, 0, 0, null, null, 0, 3938487],
            ['REG1', 'Regional 1', 1, '2K05', 'ARSO', 0, 0, 0, 124, null, null, null],
            ['REG1', 'Regional 1', 1, '2M02', 'BKP', 0, 0, 0, 1, null, null, null],
            ['REG1', 'Regional 1', 1, '2W02', 'DISTRIK RAYON UTARA', 0, 0, 0, null, null, 0, 1],
            ['REG1', 'Regional 1', 1, '2W03', 'DISTRIK TANAMAN SEMUSIM', 0, 0, 0, null, null, 0, 8700295],
            ['REG1', 'Regional 1', 1, '2K18', 'KEBUN & RISET TEMBAKAU DELI', 0, 0, 0, 13, 7, 765186312, 588650690],

            // ================= REGIONAL 2 =================
            ['REG2', 'Regional 2', 2, '4S00', 'REGIONAL 2', 0.4567, 0, 0, 198, 33, 118512799010, 18843765828],
            ['REG2', 'Regional 2', 2, '4A44', 'AGROWISATA', 1623.18, 0, 0, 162, 75, 387443724, 1058407096],
            ['REG2', 'Regional 2', 2, '4K28', 'KEBUN BAGJANAGARA', 2689.22, 0, 0, 65, 35, 82900000, 140476335],
            ['REG2', 'Regional 2', 2, '4K29', 'KEBUN BATULAWANG', 5132.4885, 0, 0, 141, 290, 479674343, 240247326],
            ['REG2', 'Regional 2', 2, '4K30', 'KEBUN BUNISARILENDRA', 4019.679, 0, 0, 119, 117, 15470000, 61341496],
            ['REG2', 'Regional 2', 2, '4K10', 'KEBUN CIATER', 8128.535, 0, 0, 398, 66, 104530105, 296671352],
            ['REG2', 'Regional 2', 2, '4K25', 'KEBUN CIBUNGUR', 4098.03, 0, 0, 92, 69, 126862710, 260595957],
            ['REG2', 'Regional 2', 2, '4K36', 'KEBUN CIKASO', 5024.3141, 0, 0, 160, 180, 55355475, 144186774],
            ['REG2', 'Regional 2', 2, '4K34', 'KEBUN CIKUMPAY', 5048.84, 0, 0, 106, 248, 145632456, 452819475],
            ['REG2', 'Regional 2', 2, '4K08', 'KEBUN CISARUNI', 4813.0162, 0, 0, 392, 33, 199882077, 317439565],
            ['REG2', 'Regional 2', 2, '4K21', 'KEBUN GEDEH', 4898.01, 0, 0, 255, 32, 86872387, 144720420],
            ['REG2', 'Regional 2', 2, '4W01', 'GM ASET MANAGEMENT', 0, 0, 0, null, null, 27526682, 0],
            ['REG2', 'Regional 2', 2, '4W04', 'GM KARET I', 0, 0, 0, null, null, 821459032, 383927946],
            ['REG2', 'Regional 2', 2, '4S0B', 'GM TEH OFF FARM', 0, 0, 0, 1, null, 1136462995, 563073370],
            ['REG2', 'Regional 2', 2, '4S0A', 'GM TEH ON FARM', 0, 0, 0, 1, null, 1431908928, 453612307],
            ['REG2', 'Regional 2', 2, '4H43', 'INDUSTRI HILIR TEH', 0.7767, 0, 0, 33, 55, 22491635, 150584021],
            ['REG2', 'Regional 2', 2, '4K33', 'KEBUN JALUPANG', 6127.159, 0, 0, 241, 418, 207832700, 224846903],
            ['REG2', 'Regional 2', 2, '4K03', 'KEBUN MALABAR', 6339.3136, 0, 0, 284, 270, 13370000, 565921957],
            ['REG2', 'Regional 2', 2, '4K27', 'KEBUN MIRAMARE', 4057.08, 0, 0, 111, 236, 113949944, 158348976],
            ['REG2', 'Regional 2', 2, '4K17', 'KEBUN MONTAYA', 6244.72, 0, 0, 317, 16, 156733898, 148597454],
            ['REG2', 'Regional 2', 2, '4K26', 'KEBUN PASIRBADAK', 4491.6684, 0, 0, 48, 102, 31960000, 126995322],
            ['REG2', 'Regional 2', 2, '4K14', 'KEBUN RANCABALI', 7383.6543, 0, 0, 475, 117, 355172265, 331992492],
            ['REG2', 'Regional 2', 2, '4K06', 'KEBUN SEDEP', 6428.7005, 0, 0, 290, 233, 152081075, 382461382],
            ['REG2', 'Regional 2', 2, '4K24', 'KEBUN PARAKANSALAK', 0, 0, 0, null, null, 0, 450],
            ['REG2', 'Regional 2', 2, null, 'KEBUN BOJONG DATAR', 3239.8772, 3239.8772, 0, null, null, null, null],
            ['REG2', 'Regional 2', 2, null, 'KEBUN CIKASUNGKA', 3903.527, 3903.527, 0, null, null, null, null],
            ['REG2', 'Regional 2', 2, null, 'KEBUN CISALAK BARU', 5323.09, 5323.09, 0, null, null, null, null],
            ['REG2', 'Regional 2', 2, null, 'KEBUN KERTAJAYA', 3174.9275, 3174.9275, 0, null, null, null, null],
            ['REG2', 'Regional 2', 2, null, 'KEBUN PANGLEJAR', 3426.8305, 3426.8305, 0, null, null, null, null],
            ['REG2', 'Regional 2', 2, null, 'KEBUN PARAKANSALAK-CIBUNGUR', 4914.8686, 4914.8686, 0, null, null, null, null],
            ['REG2', 'Regional 2', 2, null, 'KEBUN SUKAMAJU', 4169.8629, 4169.8629, 0, null, null, null, null],

            // ================= REGIONAL 3 =================
            ['REG3', 'Regional 3', 3, '5S00', 'REGIONAL 3', 0.801, 0, 0, 127, 3, 96959052182, 14702135538],
            ['REG3', 'Regional 3', 3, '5K16', 'KEBUN BALONG', 4727.407, 0, 759.57, 608, 205, 2208597508, 1205774856],
            ['REG3', 'Regional 3', 3, '5K12', 'KEBUN BATUJAMUS', 3922.993, 0, 0, 663, 113, 1848894595, 1041609502],
            ['REG3', 'Regional 3', 3, '5K06', 'KEBUN BLIMBING', 2608.332, 0, 506.701, 456, 32, 1607869447, 566997268],
            ['REG3', 'Regional 3', 3, '5K11', 'KEBUN GETAS', 2240.8001, 0, 0, 321, 193, 1420700533, 1071818533],
            ['REG3', 'Regional 3', 3, '5K14', 'KEBUN JOLLONG', 505.942, 0, 0, 78, 39, 737365164, 647126203],
            ['REG3', 'Regional 3', 3, '5K07', 'KEBUN JOLOTIGO', 680.857, 0, 0, 137, 20, 602823549, 709732744],
            ['REG3', 'Regional 3', 3, '5K04', 'KEBUN KALIGUA', 1898.938, 0, 0, 216, 14, 719792399, 782090836],
            ['REG3', 'Regional 3', 3, '5K02', 'KEBUN KAWUNG', 2583.403, 0, 0, 337, 58, 1309282366, 879807801],
            ['REG3', 'Regional 3', 3, '5K01', 'KEBUN KRUMPUT', 2094.817, 0, 0, 256, 26, 1409408380, 303111340],
            ['REG3', 'Regional 3', 3, '5K15', 'KEBUN MERBUH', 3105.13, 0, 308.98, 376, 48, 1488697558, 989086776],
            ['REG3', 'Regional 3', 3, '5K10', 'KEBUN NGOBO', 2247.354, 0, 0, 206, 47, 1298826005, 1037540512],
            ['REG3', 'Regional 3', 3, '5K08', 'KEBUN SEMUGIH', 0, 0, 0, 184, 16, 955162165, 660591027],
            ['REG3', 'Regional 3', 3, '5K05', 'KEBUN SILUWOK', 4356.387, 0, 0, 393, 13, 1391677074, 1592126989],
            ['REG3', 'Regional 3', 3, '5K13', 'KEBUN SUKAMANGLI', 2421.633, 0, 0, 268, 89, 1360229745, 880793145],
            ['REG3', 'Regional 3', 3, '5M17', 'UNIT KAKOBA', 0, 0, 0, 75, 81, 925272094, 1047444175],
            ['REG3', 'Regional 3', 3, '5M19', 'UNIT NAWAKARYA', 0, 0, 0, 5, 3, 49040710, 108807860],
            ['REG3', 'Regional 3', 3, '5K09', 'UNIT ON FARM TS', 0, 0, 0, 28, null, 586504423, 2075725264],
            ['REG3', 'Regional 3', 3, '5H18', 'UNIT PRODUK HILIR', 0, 0, 0, 16, 7, 1133144317, 590919043],
            ['REG3', 'Regional 3', 3, '5K03', 'KEBUN WARNASARI', 2539.599, 0, 0, 258, 48, 1319808265, 605574288],
            ['REG3', 'Regional 3', 3, null, 'PABRIK RSS KALITELO', 0, 0, 0, 8, null, null, null],
            ['REG3', 'Regional 3', 3, null, 'PABRIK RSS KERJOARUM', 0, 0, 0, 105, 24, null, null],
            ['REG3', 'Regional 3', 3, null, 'PABRIK RSS BUAWARAN', 0, 0, 0, 2, null, null, null],
            ['REG3', 'Regional 3', 3, null, 'PG BANJARATMA', 37.2995, 0, 37.2995, null, null, null, null],
            ['REG3', 'Regional 3', 3, null, 'PG CEPER BARU', 25.6954, 0, 25.6954, null, null, null, null],
            ['REG3', 'Regional 3', 3, null, 'PG COLOMADU', 19.736, 0, 19.736, null, null, null, null],
            ['REG3', 'Regional 3', 3, null, 'PG COMAL BARU', 54.679, 0, 54.679, null, null, null, null],
            ['REG3', 'Regional 3', 3, null, 'PG GONDANG BARU', 15.064, 0, 15.064, null, null, null, null],
            ['REG3', 'Regional 3', 3, null, 'PG JATIBARANG', 158.6, 0, 158.6, null, null, null, null],
            ['REG3', 'Regional 3', 3, null, 'PG SRAGI', 124.95, 0, 124.95, null, null, null, null],
            ['REG3', 'Regional 3', 3, null, 'PG SUMBERHARJO', 28.395, 0, 28.395, null, null, null, null],
            ['REG3', 'Regional 3', 3, null, 'PG TASIKMADU', 0.809, 0, 0.809, null, null, null, null],
            ['REG3', 'Regional 3', 3, null, 'HGU TENGKOLO', 211.3, 0, 211.3, null, null, null, null],

            // ================= REGIONAL 5 (Gabungan Ex Reg 4 & Reg 5) =================
            ['REG5', 'Regional 5', 5, '6S00', 'REGIONAL 4 (Ex 4)', 0, 0, 0, 99, 44, 64171018604, 30558928514],
            ['REG5', 'Regional 5', 5, '6K09', 'KEBUN AJONG GAYASAN (Ex 4)', 0, 0, 0, 44, 107, 1009213791, 3437138258],
            ['REG5', 'Regional 5', 5, '6K11', 'KEBUN CLUSTER DELTA (Ex 4)', 0, 0, 0, null, null, 0, 0],
            ['REG5', 'Regional 5', 5, '6K08', 'KEBUN KERTOSARI (Ex 4)', 0, 0, 0, 29, 21, 731871865, 1685812233],
            ['REG5', 'Regional 5', 5, '6K10', 'KEBUN KLATEN (Ex 4)', 50.8127, 0, 0, 18, null, 342879725, 833457246],
            ['REG5', 'Regional 5', 5, '6P17', 'PABRIK ROSELLA (Ex 4)', 317.8279, 0, 313.634, 9, 67, 0, 38180043],
            ['REG5', 'Regional 5', 5, null, 'KEBUN LUMAJANG (Ex 4)', 0, 0, 0, 7, null, null, null],
            ['REG5', 'Regional 5', 5, '6M01', 'UNIT USAHA STRATEGIS (Ex 4)', 29.8788, 0, 0, 14, 1, 188331282, 447100353],
            ['REG5', 'Regional 5', 5, '7S00', 'REGIONAL 5', 12.2669, 0, 0, 157, 15, 75741965071, 24959238395],
            ['REG5', 'Regional 5', 5, '7S0P', 'KANTOR PERWAKILAN', 0, 0, 0, 32, 2, null, null],
            ['REG5', 'Regional 5', 5, '7K32', 'KEBUN BANTARAN', 2198.4, 0, 269.327, 65, null, 26232746, 106223066],
            ['REG5', 'Regional 5', 5, '7K24', 'KEBUN BANJARSARI', 4343.33, 0, 3416.469, 64, null, 1077749, 151448844],
            ['REG5', 'Regional 5', 5, '7K15', 'KEBUN BLAWAN', 4751.45, 0, 0, 13, null, 17730827, 948802712],
            ['REG5', 'Regional 5', 5, '7K16', 'KEBUN KALISAT JAMPIT', 3105.41, 0, 0, 79, null, 66714399, 141292575],
            ['REG5', 'Regional 5', 5, '7K19', 'KEBUN GLANTANGAN', 3181.62, 0, 0, 57, null, 45944081, 439926389],
            ['REG5', 'Regional 5', 5, '7K26', 'KEBUN GUNUNG GAMBIR', 2985.7284, 0, 0, 31, null, 1059833, 38359412],
            ['REG5', 'Regional 5', 5, '7K12', 'KEBUN GUNUNG GUMITIR', 1168.9407, 0, 0, 29, null, 17277247, 165536530],
            ['REG5', 'Regional 5', 5, '7K05', 'KEBUN KALIKEMPIT', 5901.84, 0, 4914.3135, 54, null, 37968496, 482917186],
            ['REG5', 'Regional 5', 5, '7K20', 'KEBUN KALISANEN', 5240.93, 0, 0, 71, null, 16894500, 351758432],
            ['REG5', 'Regional 5', 5, '7K07', 'KEBUN KALITELEPAK', 1819.5095, 0, 1819.5095, null, null, 0, 39390584],
            ['REG5', 'Regional 5', 5, '7K14', 'KEBUN PANCUR ANGKREK', 2516.652, 0, 0, 71, null, 9685774, 276668680],
            ['REG5', 'Regional 5', 5, '7K09', 'KEBUN KENDENG LEMBU', 6120.73, 0, 3037.131, 50, null, 6158586, 374772548],
            ['REG5', 'Regional 5', 5, '7K27', 'KEBUN KERTOWONO', 2243.6047, 0, 0, 32, null, 74674916, 228193733],
            ['REG5', 'Regional 5', 5, '7K11', 'KEBUN MALANGSARI', 2115.5419, 0, 0, 44, null, 15751291, 117226964],
            ['REG5', 'Regional 5', 5, '7K22', 'KEBUN MUMBUL', 3694.25, 0, 2484.1168, null, null, 0, 107237036],
            ['REG5', 'Regional 5', 5, '7K33', 'KEBUN NGRANGKAH PAWON', 4016.8, 0, 0, 48, null, 31250788, 171144275],
            ['REG5', 'Regional 5', 5, '7K30', 'KEBUN PANCURSARI', 4920.2, 0, 0, 36, null, 151329443, 372797133],
            ['REG5', 'Regional 5', 5, '7K01', 'KEBUN PASEWARAN', 3236.5, 0, 23.6583, 56, null, 55441176, 274618548],
            ['REG5', 'Regional 5', 5, '7K17', 'KEBUN SILOSANEN', 2393.63, 0, 0, 54, null, 8698025, 255352377],
            ['REG5', 'Regional 5', 5, '7K04', 'KEBUN SUMBERJAMBE', 5872.3767, 0, 0, 36, null, 27993418, 103174565],
            ['REG5', 'Regional 5', 5, '7K03', 'KEBUN SUNGAILEMBU', 2852.77, 0, 0, 30, null, 4199500, 147185609],
            ['REG5', 'Regional 5', 5, '7K34', 'KEBUN TRETES', 932.4446, 0, 0, 40, null, 0, 56272066],
            ['REG5', 'Regional 5', 5, '7K28', 'KEBUN WONOSARI', 1156.7605, 0, 0, 37, null, 5202726, 370229909],
            ['REG5', 'Regional 5', 5, '7K25', 'KEBUN ZEELANDIA', 2869.943, 0, 0, 37, null, 18634612, 158025211],

            // ================= REGIONAL 6 =================
            ['REG6', 'Regional 6', 6, '1S00', 'REGIONAL 6', 13.533, 13.533, 0, null, null, 15033487489, 10391894449],
            ['REG6', 'Regional 6', 6, '1K03', 'KEBUN BARU', 4822.948, 4822.948, 0, null, null, 0, 433333],
            ['REG6', 'Regional 6', 6, '1K06', 'KEBUN COT GIREK', 7506.36, 7506.36, 0, null, null, 0, 520000],
            ['REG6', 'Regional 6', 6, '1P06', 'PABRIK COT GIREK', 0, 0, 0, null, null, 0, 109935001],
            ['REG6', 'Regional 6', 6, '1W00', 'DISTRIK ACEH TIMUR', 0, 0, 0, null, null, 0, 24852902],
            ['REG6', 'Regional 6', 6, '1K05', 'KEBUN JULOK RAYEUK UTARA', 6171.3, 6171.3, 0, null, null, 0, 8365000],
            ['REG6', 'Regional 6', 6, '1K02', 'KEBUN LAMA', 4766.7, 4766.7, 0, null, null, 0, 887500],
            ['REG6', 'Regional 6', 6, '1P02', 'PABRIK TANJUNG SEUMANTOH', 0, 0, 0, null, null, 0, 88000000],
            ['REG6', 'Regional 6', 6, '1K01', 'KEBUN PULAU TIGA', 5526.99, 5526.99, 0, null, null, 0, 520000],
            ['REG6', 'Regional 6', 6, '1P01', 'PABRIK PULAU TIGA', 0, 0, 0, null, null, 0, 109633333],
            ['REG6', 'Regional 6', 6, '1K04', 'KEBUN TUALANG SAWIT', 6189.24, 6189.24, 0, null, null, 0, 520000],
            ['REG6', 'Regional 6', 6, null, 'KEBUN JULOK RAYEUK SELATAN', 2053.35, 2053.35, 0, null, null, null, null],
            ['REG6', 'Regional 6', 6, null, 'KEBUN KARANG INONG', 4632.6, 4632.6, 0, null, null, null, null],

            // ================= REGIONAL 7 =================
            ['REG7', 'Regional 7', 7, '3S00', 'REGIONAL 7', 8.8478, 0, 0, 148, 51, 142778767490, 38369897163],
            ['REG7', 'Regional 7', 7, '3K02', 'KEBUN BEKRI', 4324.66, 4324.66, 0, null, null, 3000000, 64601555],
            ['REG7', 'Regional 7', 7, '3K11', 'KEBUN BENTAYAN', 8634.62, 8634.62, 0, null, null, 0, 6006354],
            ['REG7', 'Regional 7', 7, '3K06', 'KEBUN BERGEN', 4594.77, 0, 0, 124, 208, 94088458, 129515607],
            ['REG7', 'Regional 7', 7, '3K15', 'KEBUN BERINGIN', 5304.111, 3479.021, 0, 133, 27, 68690629, 139703326],
            ['REG7', 'Regional 7', 7, '3K10', 'KEBUN BETUNG', 3398.8358, 3398.8358, 0, null, null, 0, 3648184],
            ['REG7', 'Regional 7', 7, '3K09', 'KEBUN BETUNG KRAWO', 9715.7315, 9715.7315, 0, null, null, 0, 493040],
            ['REG7', 'Regional 7', 7, '3W01', 'KANTOR PERWAKILAN BENGKULU', 1.162, 0, 0, null, null, 20757723, 205220114],
            ['REG7', 'Regional 7', 7, '3W02', 'KANTOR PERWAKILAN SUMSEL', 5.1254, 5.1254, 0, null, null, 232947220, 534734356],
            ['REG7', 'Regional 7', 7, '3K05', 'KEBUN KEDATON', 5126.36, 0, 0, 147, 131, 279441882, 239322570],
            ['REG7', 'Regional 7', 7, '3K18', 'KEBUN KETAHUN', 3400.178, 0, 0, 163, 9, 89032952, 264485754],
            ['REG7', 'Regional 7', 7, '3K13', 'KEBUN MUSILANDAS', 3055.7096, 0, 0, 120, 111, 17920320, 207503842],
            ['REG7', 'Regional 7', 7, '3P13', 'PABRIK BATURAJA', 301.669, 0, 0, 25, 7, 84029950, 150976179],
            ['REG7', 'Regional 7', 7, '3P04', 'PABRIK PEMATANG KIWAH', 12.305, 0, 0, 51, 32, 43045191, 115464062],
            ['REG7', 'Regional 7', 7, '3P09', 'PABRIK SUNGAI NIRU', 64.684, 64.684, 0, 16, 35, 140835232, 572342741],
            ['REG7', 'Regional 7', 7, '3P07', 'PABRIK TALANG SAWIT', 46.234, 46.234, 0, null, null, 0, 4389769],
            ['REG7', 'Regional 7', 7, '3K17', 'KEBUN PADANG PELAWI', 5831.9966, 0, 0, 328, 5, 118910102, 156990607],
            ['REG7', 'Regional 7', 7, '3K08', 'KEBUN PADANG RATU', 2705.22, 2705.22, 0, null, null, 1286000, 4389769],
            ['REG7', 'Regional 7', 7, '3K21', 'KEBUN PAGAR ALAM', 1975.25, 0, 0, 146, 70, 42457050, 111534292],
            ['REG7', 'Regional 7', 7, '3K01', 'KEBUN REJOSARI', 4984.41, 4984.41, 0, null, null, 0, 0],
            ['REG7', 'Regional 7', 7, '3K19', 'KEBUN SENABING', 2355.72, 1275.72, 0, 63, 3, 80466850, 102862180],
            ['REG7', 'Regional 7', 7, '3K12', 'KEBUN SUNGAI LENGI', 7968.601, 7968.601, 0, null, null, 0, 4389769],
            ['REG7', 'Regional 7', 7, '3K16', 'KEBUN TALOPINO', 1079.1, 1079.1, 0, 10, 3, 752873410, 548276031],
            ['REG7', 'Regional 7', 7, '3K14', 'KEBUN TEBENAN', 2332.08, 0, 0, 97, 28, 307871728, 325387337],
            ['REG7', 'Regional 7', 7, '3K07', 'KEBUN TULUNG BUYUT', 6774.04, 0, 0, 462, 8, 0, 264605437],
            ['REG7', 'Regional 7', 7, '3K04', 'KEBUN WAY BERULU', 1854.153, 0, 0, 170, 63, 112488560, 166106076],
            ['REG7', 'Regional 7', 7, '3K03', 'KEBUN WAY LIMA', 3888.75, 0, 0, 179, 48, 54029867, 256703877],
            ['REG7', 'Regional 7', 7, null, 'BUNGAMAYANG', 22512.6732, 0, 22570.5542, null, null, null, null],
            ['REG7', 'Regional 7', 7, null, 'CINTAMANIS', 20130.882, 0, 20130.882, null, null, null, null],
            ['REG7', 'Regional 7', 7, null, 'EKS KANTOR BCN', 0, 0, 0.6405, null, null, null, null],

            // ================= REGIONAL 8 =================
            ['REG8', 'Regional 8', 8, '8S00', 'REGIONAL 8', 1627.29, 1515.88, 0, 54, 32, 25042549146, 18030740595],
            ['REG8', 'Regional 8', 8, '6K13', 'KEBUN AWAYA-TELPAPUTIH', 9380.4, 0, 0, 115, 49, 396685894, 1114893459],
            ['REG8', 'Regional 8', 8, '6K14', 'KEBUN BETELEME', 2509.78, 0, 0, 86, 171, 61736264, 2138533106],
            ['REG8', 'Regional 8', 8, '6K15', 'KEBUN MIRA', 3440.01, 0, 0, 4, 15, 2280000, 144591178],
            ['REG8', 'Regional 8', 8, '6M03', 'TERNAK KABARU', 7972, 0, 0, 8, 9, 8290031, 32447246],
            ['REG8', 'Regional 8', 8, '8K04', 'KEBUN ASERA TINANGGEA', 12808.33, 0, 10766.74, null, null, 13136886, 415000],
            ['REG8', 'Regional 8', 8, '6K16', 'KEBUN BONE', 7771.54, 0, 7771.54, null, null, 0, 511562],
            ['REG8', 'Regional 8', 8, '6K17', 'KEBUN CAMMING', 9837.04, 0, 9837.04, null, null, 0, 46977057],
            ['REG8', 'Regional 8', 8, null, 'KEBUN TAKALAR', 10657.19, 0, 10657.19, null, null, null, null],
            ['REG8', 'Regional 8', 8, null, 'KEBUN KEEMAR', 28082.01, 28082.01, 0, null, null, null, null],
            ['REG8', 'Regional 8', 8, '8K01', 'KEBUN LUWU I', 6404, 6404, 0, null, null, 0, 339737],
            ['REG8', 'Regional 8', 8, '8K02', 'KEBUN LUWU II', 5063, 5063, 0, null, null, 0, 500000],
            ['REG8', 'Regional 8', 8, '8P01', 'PKS LUWU', 0, 0, 0, null, null, 0, 76798],
        ];

        $insertData = array_map(function ($r) use ($now) {
            return [
                'regional_kode' => $r[0],
                'regional_nama' => $r[1],
                'urutan_regional' => $r[2],
                'plant' => $r[3],
                'unit_kebun' => $r[4],
                'luas_awal' => $r[5],
                'mutasi_palm' => $r[6],
                'mutasi_sgn' => $r[7],
                'sdm_tetap' => $r[8],
                'sdm_pkwt' => $r[9],
                'sga_pcost' => $r[10],
                'sga_non_pcost' => $r[11],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }, $rows);

        foreach (array_chunk($insertData, 50) as $chunk) {
            ProfilRegionalUnit::insert($chunk);
        }
    }
}

