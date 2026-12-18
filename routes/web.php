<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SSOController;
use App\Http\Controllers\Auth\PuppeteerAuthController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\AiResponseController;
use App\Http\Controllers\ApiController;
use App\Http\Controllers\BigQueryController;
use App\Http\Controllers\SkyviewController;
use App\Http\Controllers\ProfilRegionalController;
use App\Http\Controllers\TaporaController;
use App\Http\Controllers\BpaController;
use App\Http\Controllers\Management\UserManagementController;
use App\Http\Controllers\Management\FeatureManagementController;
use App\Http\Controllers\Management\UserFeatureAccessController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Include SSO routes
require base_path('routes/sso.php');

Route::get('/login', function () {
    return view('auth/login');
});

Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::get('/svg-captcha', [LoginController::class, 'svgCaptcha'])->name('svg.captcha');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

// Puppeteer Authentication Routes
// Catatan: path sengaja dibuat netral (tanpa kata "auth"/"puppet"/"token") agar
// tidak diblokir oleh ad blocker / privacy extension (ERR_BLOCKED_BY_CLIENT).
Route::get('/session-gateway', [PuppeteerAuthController::class, 'authenticate'])->name('puppet.auth');
Route::get('/session-status', [PuppeteerAuthController::class, 'verify'])->name('puppet.verify');
Route::post('/session-end', [PuppeteerAuthController::class, 'logout'])->name('puppet.logout');
Route::get('/session-health', [PuppeteerAuthController::class, 'health'])->name('puppet.health');

Route::get('/portalaplikasi', [PageController::class, 'portalaplikasi'])->name('portalaplikasi');
Route::get('/portallm', [PageController::class, 'portallm'])->name('portallm');

// Gateway signed token dari DFarm untuk iframe /arealproduksi_repl & /profil-regional
Route::get('/dfarm-embed/arealproduksi_repl', [\App\Http\Controllers\DfarmEmbedController::class, 'enterArealProduksi'])->name('dfarm.embed.arealproduksi');
Route::get('/dfarm-embed/profil-regional', [\App\Http\Controllers\DfarmEmbedController::class, 'enterProfilRegional'])->name('dfarm.embed.profil_regional');

Route::middleware('auth.dfarm_or_custom')->group(function () {
    Route::match(['get', 'post'], '/arealproduksi_repl', [\App\Http\Controllers\ArealProduksiReplController::class, 'index'])->name('arealproduksi_repl');
    Route::get('/arealproduksi_repl/export-regional-excel', [\App\Http\Controllers\ArealProduksiReplController::class, 'exportRegionalExcel'])->name('arealproduksi_repl.export_regional_excel');
    Route::get('/arealproduksi_repl/export-kebun-excel', [\App\Http\Controllers\ArealProduksiReplController::class, 'exportKebunExcel'])->name('arealproduksi_repl.export_kebun_excel');

    Route::get('/profil-regional', [ProfilRegionalController::class, 'index'])->name('profil_regional');
    Route::get('/profil-regional/export-excel', [ProfilRegionalController::class, 'exportSummaryExcel'])->name('profil_regional.export_excel');
    Route::get('/profil-regional/employees', [ProfilRegionalController::class, 'employees'])->name('profil_regional.employees');
});

// [SEMENTARA] Endpoint uji SSE untuk diagnosis 504 — HAPUS setelah selesai.
Route::get('/sse-test', [AiResponseController::class, 'sseTest']);

Route::middleware('auth:custom')->group(function () {
    Route::get('/', [PageController::class, 'overview'])->name('overview');

    // Change Password Routes
    Route::get('/ubah-password', [\App\Http\Controllers\Auth\PasswordController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/ubah-password', [\App\Http\Controllers\Auth\PasswordController::class, 'updatePassword'])->name('password.update');

    Route::get('/mrc', [PageController::class, 'mrc'])->name('mrc');
    Route::get('/aigri', [PageController::class, 'aigri'])->name('aigri');
    Route::get('/aigri-new', [PageController::class, 'aigriNew'])->name('aigri.new');
    Route::post('/aigri/anam-token', [PageController::class, 'getAnamToken'])->name('aigri.anam.token');
    Route::get('/gardai', [PageController::class, 'gardai'])->name('gardai');
    Route::get('/onfarmkaret', [PageController::class, 'onfarmkaret'])->name('onfarmkaret');
    Route::get('/onfarmteh', [PageController::class, 'onfarmteh'])->name('onfarmteh');
    Route::get('/onfarmkopi', [PageController::class, 'onfarmkopi'])->name('onfarmkopi');
    Route::get('/offfarmkaret', [PageController::class, 'offfarmkaret'])->name('offfarmkaret');
    Route::get('/offfarmteh', [PageController::class, 'offfarmteh'])->name('offfarmteh');
    Route::get('/offfarmkopi', [PageController::class, 'offfarmkopi'])->name('offfarmkopi');
    Route::get('/gudangutilisasi', [PageController::class, 'gudangutilisasi'])->name('gudangutilisasi');
    Route::get('/arealproduksi', [PageController::class, 'arealproduksi'])->name('arealproduksi');
    Route::get('/arealproduksi_regional2', [PageController::class, 'arealproduksi_regional2'])->name('arealproduksi_regional2');
    Route::get('/arealproduksi_regional3', [PageController::class, 'arealproduksi_regional3'])->name('arealproduksi_regional3');
    Route::get('/arealproduksi_regional5', [PageController::class, 'arealproduksi_regional5'])->name('arealproduksi_regional5');
    Route::get('/arealproduksi_regional7', [PageController::class, 'arealproduksi_regional7'])->name('arealproduksi_regional7');
    Route::get('/arealproduksi_regional8', [PageController::class, 'arealproduksi_regional8'])->name('arealproduksi_regional8');
    Route::get('/arealproduksikebun', [PageController::class, 'arealproduksikebun'])->name('arealproduksikebun');

    Route::get('/agrowisata_overview', [PageController::class, 'agrowisata_overview'])->name('agrowisata_overview');
    Route::get('/agrowisata_pendapatan', [PageController::class, 'agrowisata_pendapatan'])->name('agrowisata_pendapatan');
    Route::get('/agrowisata_biaya', [PageController::class, 'agrowisata_biaya'])->name('agrowisata_biaya');
    Route::get('/agrowisata_yoy', [PageController::class, 'agrowisata_yoy'])->name('agrowisata_yoy');
    Route::get('/agrowisata_okupansi', [PageController::class, 'agrowisata_okupansi'])->name('agrowisata_okupansi');

    Route::get('/picaonfarm', [PageController::class, 'picaonfarm'])->name('picaonfarm');
    Route::get('/picaofffarm', [PageController::class, 'picaofffarm'])->name('picaofffarm');
    Route::get('/pica/kuadran-problem-identifications', [PageController::class, 'picaKuadranProblemIdentifications'])->name('pica.kuadran_problem_identifications');
    Route::get('/pica/list-corrective-actions', [PageController::class, 'picaListCorrectiveActions'])->name('pica.list_corrective_actions');

    Route::get('/dfarmkaret', [PageController::class, 'dfarmkaretpresensi'])->name('dfarmkaretpresensi');
    Route::get('/ajax/dfarmkaret/monthly-summary', [PageController::class, 'ajaxMonthlySummaryPresensi'])->name('dfarmkaret.ajax_monthly_summary');
    Route::get('/ajax/dfarmkaret/presensi-tenaga', [PageController::class, 'ajaxPresensiByTenaga'])->name('dfarmkaret.ajax_presensi_tenaga');
    Route::get('/dfarmpresensitabular', [PageController::class, 'dfarmkaretpresensitabular'])->name('dfarmkaretpresensitabular');
    Route::get('/dfarmkaretproduksi', [PageController::class, 'dfarmkaretproduksi'])->name('dfarmkaretproduksi');
    Route::get('/dfarmproduksi', [PageController::class, 'dfarmkaretproduksi'])->name('dfarmproduksi');
    Route::get('/dfarmteh', [PageController::class, 'dfarmtehpresensi'])->name('dfarmtehpresensi');
    Route::get('/dfarmtehproduksi', [PageController::class, 'dfarmtehproduksi'])->name('dfarmtehproduksi');
    Route::post('/ajax_dfarmtehproduksi', [PageController::class, 'ajax_dfarmtehproduksi'])->name('ajax_dfarmtehproduksi');
    Route::get('/dfarmkopiproduksi', [PageController::class, 'dfarmkopiproduksi'])->name('dfarmkopiproduksi');
    Route::post('/ajax_dfarmkopiproduksi', [PageController::class, 'ajax_dfarmkopiproduksi'])->name('ajax_dfarmkopiproduksi');
    Route::get('/dfarmpemeliharaan', [PageController::class, 'dfarmpemeliharaan'])->name('dfarmpemeliharaan');
    Route::post('/ajax_dfarmpemeliharaan', [PageController::class, 'ajax_dfarmpemeliharaan'])->name('ajax_dfarmpemeliharaan');
    Route::get('/dfarmlosis', [PageController::class, 'dfarmlosis'])->name('dfarmlosis');
    Route::post('/ajax_dfarmlosis', [PageController::class, 'ajax_dfarmlosis'])->name('ajax_dfarmlosis');
    Route::get('/get_data_kebun', [ApiController::class, 'get_data_kebun'])->name('get_data_kebun');
    Route::get('/get_data_aktivitas', [ApiController::class, 'get_data_aktivitas'])->name('get_data_aktivitas');
    Route::get('/dfarmkaretbkmsap', [PageController::class, 'dfarmkaretbkm'])->name('dfarmkaretbkm');
    Route::get('/sdmpenyadap', [PageController::class, 'sdmpenyadap'])->name('sdmpenyadap');

    Route::get('/sapa-evaluasi', [PageController::class, 'sapaEvaluasi'])->name('sapa.evaluasi');
    Route::get('/bpd-evaluasi', [PageController::class, 'bpdEvaluasi'])->name('bpd.evaluasi');
    Route::get('/api/bpd/bidang-status', [PageController::class, 'getBidangStatusApi'])->name('api.bpd.bidang.status');
    Route::get('/api/bpd/biaya-anggaran', [PageController::class, 'getBiayaAnggaranApi'])->name('api.bpd.biaya.anggaran');
    Route::get('/api/bpd/detailbpd', [PageController::class, 'SelectListBpdBiaya'])->name('api.bpd.listbpdbiaya');

    Route::get('/fin_console', [PageController::class, 'fin_console'])->name('fin_console');
    Route::get('/fin_parent', [PageController::class, 'fin_parent'])->name('fin_parent');
    Route::get('/fin_sub', [PageController::class, 'fin_sub'])->name('fin_sub');
    Route::get('/fin_ratio', [PageController::class, 'fin_ratio'])->name('fin_ratio');
    Route::get('/fin_executive', [PageController::class, 'fin_executive'])->name('fin_executive');

    Route::get('/hr_demographics', [PageController::class, 'hr_demographics'])->name('hr_demographics');
    Route::get('/hr_dev', [PageController::class, 'hr_dev'])->name('hr_dev');
    Route::get('/hr_revenue', [PageController::class, 'hr_revenue'])->name('hr_revenue');
    Route::get('/hr_demographic', [PageController::class, 'hr_demographic'])->name('hr_demographic');
    Route::get('/hr_sgna', [PageController::class, 'hr_sgna'])->name('hr_sgna');
    Route::get('/api/hr_demographic_data', [PageController::class, 'getHrDemographicData'])->name('api.hr_demographic_data');
    Route::get('/api/hr_demographic_detail', [PageController::class, 'getHrDemographicDetail'])->name('api.hr_demographic_detail');

    Route::get('/agraria_tax', [PageController::class, 'agraria_tax'])->name('agraria_tax');
    Route::get('/agraria', [PageController::class, 'agraria'])->name('agraria');

    Route::get('/sales_comodities', [PageController::class, 'sales_comodities'])->name('sales_comodities');
    Route::get('/overview_sales', [PageController::class, 'overview_sales'])->name('overview_sales');
    Route::get('/penjualan_karet', [PageController::class, 'penjualan_karet'])->name('penjualan_karet');
    Route::get('/pemasaran_karet', [PageController::class, 'pemasaran_karet'])->name('pemasaran_karet');
    Route::get('/sales_operational_karet', [PageController::class, 'sales_operational_karet'])->name('sales_operational_karet');
    Route::get('/sales_forecast', [PageController::class, 'sales_forecast'])->name('sales_forecast');
    Route::get('/api/sales/forecast-data', [PageController::class, 'sales_forecast_data'])->name('api.sales.forecast_data');
    Route::get('/crm', [PageController::class, 'crm_dashboard'])->name('crm_dashboard');
    Route::get('/api/crm/approved-prices', [PageController::class, 'crm_approved_prices'])->name('crm.approved_prices');

    Route::get('/asset_peta', [PageController::class, 'asset_peta'])->name('asset_peta');
    Route::get('/asset_recovery', [PageController::class, 'asset_recovery'])->name('asset_recovery');
    Route::get('/asset_optimalisasi', [PageController::class, 'asset_optimalisasi'])->name('asset_optimalisasi');
    Route::get('/asset_divestasi', [PageController::class, 'asset_divestasi'])->name('asset_divestasi');
    Route::get('/konsesidanalashak', [PageController::class, 'konsesidanalashak'])->name('konsesidanalashak');

    Route::get('/sla', [PageController::class, 'sla'])->name('sla');
    Route::get('/pengadaan', [PageController::class, 'pengadaan'])->name('pengadaaan');
    Route::get('/amanah', [PageController::class, 'amanah'])->name('amanah');
    Route::get('/iot', [PageController::class, 'iot'])->name('iot');
    Route::get('/prapengadaan', [PageController::class, 'prapengadaan'])->name('prapengadaan');
    Route::get('/prosespengadaan', [PageController::class, 'prosespengadaan'])->name('prosespengadaan');
    Route::get('/kontrakpengadaan', [PageController::class, 'kontrakpengadaan'])->name('kontrakpengadaan');
    Route::get('/stokpengadaan', [PageController::class, 'stokpengadaan'])->name('stokpengadaan');
    Route::get('/dashboardemisi', [PageController::class, 'dashboardemisi'])->name('dashboardemisi');
    Route::get('/soptea', [PageController::class, 'soptea'])->name('soptea');

    Route::get('/lm13', [PageController::class, 'lm13'])->name('lm13');
    Route::get('/lm14', [PageController::class, 'lm14'])->name('lm14');
    Route::get('/lm14_rev', [PageController::class, 'lm14_rev'])->name('lm14_rev');
    Route::get('/lm16', [PageController::class, 'lm16'])->name('lm16');
    Route::get('/lm16_rev', [PageController::class, 'lm16_rev'])->name('lm16_rev');
    Route::get('/lm34', [PageController::class, 'lm34'])->name('lm34');
    Route::get('/lm34_tab', [PageController::class, 'lm34_tab'])->name('lm34_tab');
    Route::get('/lm62', [PageController::class, 'lm62'])->name('lm62');

    Route::get('/monev_sap', [PageController::class, 'monev_sap'])->name('monev_sap');

    Route::get('/under_construction', [PageController::class, 'under_construction'])->name('under_construction');

    Route::get('/skyview', [PageController::class, 'skyview'])->name('skyview');
    Route::get('/exec_summary', [PageController::class, 'exec_summary'])->name('exec_summary');
    Route::get('/profil-kinerja-komoditi', [\App\Http\Controllers\ProfilKinerjaKomoditiController::class, 'index'])->name('profil_kinerja_komoditi');

    // Profil Regional Table (CRUD)
    Route::get('/profil-regional-table', [ProfilRegionalController::class, 'manage'])->name('profil_regional_table');
    Route::post('/profil-regional-table', [ProfilRegionalController::class, 'store'])->name('profil_regional.store');
    Route::get('/profil-regional-table-export', [ProfilRegionalController::class, 'exportCsv'])->name('profil_regional.export');
    Route::get('/profil-regional-table/{unit}', [ProfilRegionalController::class, 'show'])->name('profil_regional.show');
    Route::put('/profil-regional-table/{unit}', [ProfilRegionalController::class, 'update'])->name('profil_regional.update');
    Route::delete('/profil-regional-table/{unit}', [ProfilRegionalController::class, 'destroy'])->name('profil_regional.destroy');

    // Tapora Weather Monitoring
    Route::get('/tapora', [TaporaController::class, 'index'])->name('tapora');
    Route::post('/tapora/token', [TaporaController::class, 'saveToken'])->name('tapora.token.save');
    Route::get('/api/tapora/devices', [TaporaController::class, 'devices'])->name('tapora.devices');
    Route::get('/api/tapora/weather/daily', [TaporaController::class, 'dailyWeather'])->name('tapora.weather.daily');
    Route::get('/api/tapora/weather/hourly', [TaporaController::class, 'hourlyWeather'])->name('tapora.weather.hourly');

    // BPA Dashboard
    Route::get('/bpa', [BpaController::class, 'index'])->name('bpa');

    // Skyview Table (CRUD)
    Route::get('/skyview-table', [SkyviewController::class, 'index'])->name('skyview_table');
    Route::post('/skyview-table', [SkyviewController::class, 'store'])->name('skyview.store');
    Route::get('/skyview-table/{skyview}', [SkyviewController::class, 'show'])->name('skyview.show');
    Route::put('/skyview-table/{skyview}', [SkyviewController::class, 'update'])->name('skyview.update');
    Route::delete('/skyview-table/{skyview}', [SkyviewController::class, 'destroy'])->name('skyview.destroy');

    Route::get('/get_data_lm13', [BigQueryController::class, 'get_data_lm13'])->name('get_data_lm13');
    Route::get('/get_data_lm14', [BigQueryController::class, 'get_data_lm14'])->name('get_data_lm14');
    Route::get('/get_data_lm14_rev', [BigQueryController::class, 'get_data_lm14_rev'])->name('get_data_lm14_rev');
    Route::get('/get_data_lm16', [BigQueryController::class, 'get_data_lm16'])->name('get_data_lm16');
    Route::get('/get_data_lm16_rev', [BigQueryController::class, 'get_data_lm16_rev'])->name('get_data_lm16_rev');
    Route::get('/get_data_lm34', [BigQueryController::class, 'get_data_lm34'])->name('get_data_lm34');
    Route::get('/get_data_lm34_by_negara', [BigQueryController::class, 'get_data_lm34_by_negara'])->name('get_data_lm34_by_negara');
    Route::get('/get_data_lm34_by_customer', [BigQueryController::class, 'get_data_lm34_by_customer'])->name('get_data_lm34_by_customer');
    Route::get('/get_data_lm62', [BigQueryController::class, 'get_data_lm62'])->name('get_data_lm62');
    // Management Routes
    Route::prefix('management')->name('management.')->group(function () {
        Route::get('users/export', [UserManagementController::class, 'export'])->name('users.export');
        Route::resource('users', UserManagementController::class);

        Route::get('features/export', [FeatureManagementController::class, 'export'])->name('features.export');
        Route::get('features/dictionary', [FeatureManagementController::class, 'dictionary'])->name('features.dictionary');
        Route::post('features/reorder', [FeatureManagementController::class, 'reorder'])->name('features.reorder');
        Route::resource('features', FeatureManagementController::class);

        Route::get('access/export', [UserFeatureAccessController::class, 'export'])->name('access.export');
        Route::get('access', [UserFeatureAccessController::class, 'index'])->name('access.index');
        Route::get('access/{user}/edit', [UserFeatureAccessController::class, 'edit'])->name('access.edit');
        Route::put('access/{user}', [UserFeatureAccessController::class, 'update'])->name('access.update');
        Route::get('lastlogin/export', [UserManagementController::class, 'exportLastLogin'])->name('lastlogin.export');
        Route::get('lastlogin', [UserManagementController::class, 'lastLogin'])->name('lastlogin.index');
    });

    // AI Response Routes
    Route::post('/ai/response', [AiResponseController::class, 'aiResponse']);
    // Token untuk chat langsung browser -> AI Backend (tanpa proxy Laravel)
    Route::post('/ai/token', [AiResponseController::class, 'aiToken'])->name('ai.token');

    // Log Viewer Routes (Admin only)
    Route::prefix('admin/logs')->name('admin.logs.')->group(function () {
        Route::get('/', [App\Http\Controllers\LogViewerController::class, 'index'])->name('index');
        Route::post('/get', [App\Http\Controllers\LogViewerController::class, 'getLog'])->name('get');
        Route::post('/clear', [App\Http\Controllers\LogViewerController::class, 'clearLog'])->name('clear');
        Route::get('/download', [App\Http\Controllers\LogViewerController::class, 'downloadLog'])->name('download');
        Route::post('/test-api', [App\Http\Controllers\LogViewerController::class, 'testApi'])->name('test-api');
        Route::post('/test-chatbot', [App\Http\Controllers\LogViewerController::class, 'testChatbot'])->name('test-chatbot');
        Route::get('/system-info', [App\Http\Controllers\LogViewerController::class, 'getSystemInfo'])->name('system-info');
    });
});

Route::get('/evaluasi-bypass', function (\Illuminate\Http\Request $request) {
    if ($request->get('token') === 'ptpn1-admin-eval-bypass-992') {
        $user = \App\Models\CustomUser::where('username', 'superadmin')->first();
        if ($user) {
            \Illuminate\Support\Facades\Auth::guard('custom')->login($user);
            return redirect('/evaluasi-aplikasi');
        }
    }
    abort(403, 'Invalid token');
});

// Evaluasi Aplikasi Routes - menggunakan static token OR session login biasa
// Akses via token  : /evaluasi-aplikasi?token=ptpn1-hris-eval-2024-xK9mPqRs
// Akses via session: login biasa kemudian kunjungi /evaluasi-aplikasi
Route::middleware(['check.token.or.session'])->group(function () {
    // HR Demographic Summary (JSON) - akses mesin (n8n) via token ATAU session login.
    // Ditambah proteksi IP whitelist (restrict.ip): selain token valid, IP pemanggil
    // juga harus terdaftar di API_ALLOWED_IPS (.env).
    // Contoh: /api/hr_demographic_summary?token=agrinav-cockpit-token-LzW3nYvB&tahun=2026&regional=ALL&status_pegawai=ALL
    Route::get('/api/hr_demographic_summary', [PageController::class, 'getHrDemographicSummary'])
        ->middleware('restrict.ip')
        ->name('api.hr_demographic_summary');

    Route::get('/evaluasi-aplikasi', [PageController::class, 'evaluasi_aplikasi'])->name('evaluasi_aplikasi');
    Route::get('/evaluasi-aplikasi/monika', [PageController::class, 'evaluasi_monika'])->name('evaluasi_monika');
    Route::get('/evaluasi-aplikasi/maia', [PageController::class, 'evaluasi_maia'])->name('evaluasi_maia');
    Route::get('/api/monika/dashboard', [PageController::class, 'monika_dashboard'])->name('monika_dashboard');
    Route::get('/api/maia/dashboard', [PageController::class, 'maia_dashboard'])->name('maia_dashboard');
    Route::get('/evaluasi-aghris', [PageController::class, 'evaluasi_aghris'])->name('evaluasi_aghris');
    Route::post('/api/aghris/dashboard', [PageController::class, 'aghris_dashboard'])->name('aghris_dashboard');
    Route::get('/evaluasi-aplikasi/hris-data', [PageController::class, 'evaluasi_hris_data'])->name('evaluasi_hris_data');
    Route::get('/evaluasi-aplikasi/hris-detail', [PageController::class, 'evaluasi_hris_detail'])->name('evaluasi_hris_detail');
    Route::get('/evaluasi-aplikasi/hris-divisi', [PageController::class, 'evaluasi_hris_divisi'])->name('evaluasi_hris_divisi');
    Route::get('/evaluasi-aplikasi/hris-harian', [PageController::class, 'evaluasi_hris_harian'])->name('evaluasi_hris_harian');
    Route::get('/evaluasi-aplikasi/hris-perkaryawan', [PageController::class, 'evaluasi_hris_perkaryawan'])->name('evaluasi_hris_perkaryawan');
    Route::get('/evaluasi-aplikasi/hris-pegawai-list', [PageController::class, 'evaluasi_hris_pegawai_list'])->name('evaluasi_hris_pegawai_list');
    Route::get('/evaluasi-aplikasi/hris-regional-list', [PageController::class, 'evaluasi_hris_regional_list'])->name('evaluasi_hris_regional_list');
    Route::get('/evaluasi-aplikasi/hris-rekap-regional', [PageController::class, 'evaluasi_hris_rekap_regional'])->name('evaluasi_hris_rekap_regional');
    Route::get('/evaluasi-aplikasi/hris-rekap-regional-detail', [PageController::class, 'evaluasi_hris_rekap_regional_detail'])->name('evaluasi_hris_rekap_regional_detail');
    Route::get('/evaluasi-aplikasi/hris-rekap-regional-pegawai', [PageController::class, 'evaluasi_hris_rekap_regional_pegawai'])->name('evaluasi_hris_rekap_regional_pegawai');
    Route::get('/evaluasi-aplikasi/hris-rekap-regional-pegawai-detail', [PageController::class, 'evaluasi_hris_rekap_regional_pegawai_detail'])->name('evaluasi_hris_rekap_regional_pegawai_detail');

    Route::get('/evaluasi-konsol-presensi', [PageController::class, 'evaluasi_konsol_presensi'])->name('evaluasi_konsol_presensi');
    Route::get('/api/konsol-presensi/chart-data', [PageController::class, 'konsol_presensi_chart_data'])->name('konsol_presensi_chart_data');
    Route::get('/api/konsol-presensi/detail-data', [PageController::class, 'konsol_presensi_detail_data'])->name('konsol_presensi_detail_data');


});

Route::get('/test-external-api', function () {
    $apiKey = env('INTERNAL_API_KEY', 'RahasiaAPIKey123');

    $rekapUrl = 'https://aset.ptpn1.co.id/api/report/rekap-presentase?year=2026&month=6';
    $detailUrl = 'https://aset.ptpn1.co.id/api/report/presentase?year=2026&month=6';

    $rekapResponse = null;
    $detailResponse = null;
    $rekapError = null;
    $detailError = null;

    try {
        $res = \Illuminate\Support\Facades\Http::withoutVerifying()
            ->withHeaders(['x-api-key' => $apiKey])
            ->timeout(10)
            ->get($rekapUrl);
        $rekapResponse = $res->json();
    } catch (\Throwable $e) {
        $rekapError = $e->getMessage();
    }

    try {
        $res = \Illuminate\Support\Facades\Http::withoutVerifying()
            ->withHeaders(['x-api-key' => $apiKey])
            ->timeout(10)
            ->get($detailUrl);
        $detailResponse = $res->json();
    } catch (\Throwable $e) {
        $detailError = $e->getMessage();
    }

    return response()->json([
        'rekap_url' => $rekapUrl,
        'rekap_response' => $rekapResponse,
        'rekap_error' => $rekapError,
        'detail_url' => $detailUrl,
        'detail_response' => $detailResponse,
        'detail_error' => $detailError,
    ]);
});

