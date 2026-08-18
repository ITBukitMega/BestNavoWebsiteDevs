<?php
 
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\DashboardDbController;
use App\Http\Controllers\DashboardSearatesAPI;
use App\Http\Controllers\DirectSuratJalanController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ExcelImportController;
use App\Http\Controllers\ImportManualOceanShipments;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OceanShipmentsController;
use App\Http\Controllers\OceanShipmentsManualController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\RoadExcelImportController;
use App\Http\Controllers\RoadShipmentsController;
use App\Http\Controllers\SearatesApiController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TestingBryanController;
use App\Http\Controllers\UserTestingController;
use App\Http\Middleware\AuthenticateUser;
use App\Http\Middleware\CheckModuleAccess;
use App\Http\Middleware\ForcePasswordChange;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'index'])->name('login_form');
Route::post('/', [LoginController::class, 'login'])->name('login.process');

// Logout route
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Settings Routes (wajib login, tapi di luar ForcePasswordChange biar tidak infinite redirect
// saat user memang harus ganti password default)
Route::middleware([AuthenticateUser::class])->group(function () {
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings/update', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/manual-refresh', [SettingsController::class, 'manualRefresh'])->name('settings.manual-refresh');
    Route::get('/settings/refresh-status', [SettingsController::class, 'getRefreshStatus'])->name('settings.refresh-status');
    Route::post('/settings/change-password', [SettingsController::class, 'changePassword'])->name('settings.change-password');
});
 
// Driver Routes
Route::get('/supir', [DriverController::class, 'index'])->name('driver.login_form');
Route::post('/supir', [DriverController::class, 'login'])->name('driver.login.process');
Route::post('/supir/logout', [DriverController::class, 'logout'])->name('driver.logout');
Route::get('/supir/dashboard', [DriverController::class, 'dashboard'])->name('driver.dashboard');
Route::get('/supir/surat-jalan', [DriverController::class, 'suratJalan'])->name('driver.surat-jalan');
Route::post('/supir/surat-jalan', [DriverController::class, 'suratJalanStore'])->name('driver.surat-jalan.store');
Route::get('/supir/foto/{id}', [DriverController::class, 'lihatFoto'])->name('driver.foto');
 
// Public token route - no auth needed
Route::get('/upload/{token}', [RoadShipmentsController::class, 'tokenUploadForm'])->name('road.token.form');
Route::post('/upload/{token}', [RoadShipmentsController::class, 'tokenUploadStore'])->name('road.token.store');
 
Route::get('/direct-upload/{token}', [DirectSuratJalanController::class, 'tokenUploadForm'])->name('direct.token.form');
Route::post('/direct-upload/{token}', [DirectSuratJalanController::class, 'tokenUploadStore'])->name('direct.token.store');
Route::middleware([AuthenticateUser::class, ForcePasswordChange::class, CheckModuleAccess::class])->group(function () {
 
Route::get('/road-shipments/surat-jalan/foto/{id}', [RoadShipmentsController::class, 'lihatFoto'])->name('road-shipments.foto');
// Road Shipments - Admin
Route::get('/road-shipments/surat-jalan', [RoadShipmentsController::class, 'suratJalanIndex'])->name('road-shipments.surat-jalan.index');
Route::get('/road-shipments/surat-jalan/export', [RoadShipmentsController::class, 'suratJalanExport'])->name('road-shipments.surat-jalan.export');
Route::post('/road-shipments/surat-jalan/store', [RoadShipmentsController::class, 'suratJalanStore'])->name('road-shipments.surat-jalan.store');
Route::get('/road-shipments/surat-jalan/{id}/qr', [RoadShipmentsController::class, 'showQr'])->name('road-shipments.surat-jalan.qr');
Route::delete('/road-shipments/surat-jalan/{id}', [RoadShipmentsController::class, 'suratJalanDelete'])->name('road-shipments.surat-jalan.delete');

// Road Shipments - Excel Import
// Road Shipments - Excel Import
Route::get('/road-shipments/import', [RoadExcelImportController::class, 'index'])->name('road-shipments.import-excel.index');
Route::post('/road-shipments/import', [RoadExcelImportController::class, 'store'])->name('road-shipments.import-excel.store');
Route::get('/road-shipments/import/template', [RoadExcelImportController::class, 'downloadTemplate'])->name('road-shipments.download-template');
 
    // Dashboard routes
    Route::get('/dashboard', [DashboardSearatesAPI::class, 'index'])->name('dashboard');
    Route::post('/api/search-tracking', [DashboardSearatesAPI::class, 'search'])->name('dashboard.search');
 
    // Testing Bryan
    Route::get('/testingBryan', [TestingBryanController::class, 'index']);
 
    // Dashboard Database Routes
    Route::get('/dashboard-db', [DashboardDbController::class, 'index'])->name('dashboard-db');
    Route::post('/api/search-tracking-db', [DashboardDbController::class, 'search'])->name('dashboard-db.search');
 
    // Calendar Routes
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
    Route::get('/calendar/events', [CalendarController::class, 'getEvents'])->name('calendar.events');
    Route::get('/calendar/event-details', [CalendarController::class, 'getEventDetails'])->name('calendar.event-details');
    Route::get('/calendar/container-details', [CalendarController::class, 'getContainerDetails'])->name('calendar.container-details');
    Route::get('/calendar/shipment-references', [CalendarController::class, 'getShipmentReferences'])->name('calendar.shipment-references');
    Route::get('/calendar/locations', [CalendarController::class, 'getLocations'])->name('calendar.locations');
 
    // Import Excel Routes
    Route::get('/import-excel', [ExcelImportController::class, 'index'])->name('excel-import');
    Route::post('/import-excel', [ExcelImportController::class, 'store'])->name('import.excel');
    Route::get('/download-template', [ExcelImportController::class, 'downloadTemplate'])->name('download.template');
    Route::get('/importing', [ExcelImportController::class, 'import']);
 
    // Reports Routes
    Route::get('/reports/iodp', [ReportsController::class, 'iodp'])->name('reports.iodp');
    Route::get('/reports/shipments', [ReportsController::class, 'shipments'])->name('reports.shipments');
 
    // Add Ocean Shipments Combined
    Route::get('/ocean-shipments-add', [ImportManualOceanShipments::class, 'index'])->name('ocean-shipments.combined');
 
    // Searates API routes (for development/testing)
    Route::get('/searates', [SearatesApiController::class, 'index']);
    Route::get('/insert-searates', function () {
        return view('searates');
    });
 
    Route::get('/import-manual', [ImportManualOceanShipments::class, 'index'])->name('import-manual');
    Route::post('import-manual-store', [ImportManualOceanShipments::class, 'store'])->name('import-manual.store');
 
    // Road Shipments Routes
    Route::get('/road-shipments', [RoadShipmentsController::class, 'index'])->name('road-shipments');
    Route::post('/road-shipments/mark-completed', [RoadShipmentsController::class, 'markAsCompleted'])->name('road-shipments.mark-completed');
    Route::post('/road-shipments/search', [RoadShipmentsController::class, 'search'])->name('road-shipments.search');
    Route::delete('/road-shipments/{bookingNumber}', [RoadShipmentsController::class, 'delete'])->name('road-shipments.delete');
 
    Route::get('/api/containers/{bookingNumber}', [RoadShipmentsController::class, 'getContainers'])->name('api.containers.by-booking');
    Route::get('/api/containers/{bookingNumber}/count', [RoadShipmentsController::class, 'getContainerCount'])->name('api.containers.count');
    Route::get('/api/container/{containerNumber}', [RoadShipmentsController::class, 'getContainerDetails'])->name('api.container.details');
    Route::get('/api/shipment/{bookingNumber}/with-containers', [RoadShipmentsController::class, 'getShipmentWithContainers'])->name('api.shipment.with-containers');
 
    //Direct Surat jalan BM
    Route::get('/dsj', [DirectSuratJalanController::class, 'index'])->name('dsj.index');
Route::get('/dsj/export', [DirectSuratJalanController::class, 'export'])->name('dsj.export');
Route::get('/dsj/{id}/qr', [DirectSuratJalanController::class, 'showQr'])->name('dsj.qr');
Route::post('/dsj/{id}/reset-token', [DirectSuratJalanController::class, 'resetToken'])->name('dsj.reset-token');
Route::get('/dsj/foto/{id}', [DirectSuratJalanController::class, 'lihatFoto'])->name('dsj.foto');
 
    // Ocean Shipments Routes
    Route::get('/ocean-shipments', [OceanShipmentsController::class, 'index'])->name('ocean-shipments');
    Route::post('/ocean-shipments/mark-completed', [OceanShipmentsController::class, 'markAsCompleted'])->name('ocean-shipments.mark-completed');
    Route::post('/ocean-shipments/search', [OceanShipmentsController::class, 'search'])->name('ocean-shipments.search');
    Route::put('/ocean-shipments/{bookingNumber}', [OceanShipmentsController::class, 'update'])->name('ocean-shipments.update');
    Route::delete('/ocean-shipments/{bookingNumber}', [OceanShipmentsController::class, 'delete'])->name('ocean-shipments.delete');
 
    Route::get('/api/containers/{bookingNumber}', [OceanShipmentsController::class, 'getContainers'])->name('api.containers.by-booking');
    Route::get('/api/containers/{bookingNumber}/count', [OceanShipmentsController::class, 'getContainerCount'])->name('api.containers.count');
    Route::get('/api/container/{containerNumber}', [OceanShipmentsController::class, 'getContainerDetails'])->name('api.container.details');
    Route::get('/api/shipment/{bookingNumber}/with-containers', [OceanShipmentsController::class, 'getShipmentWithContainers'])->name('api.shipment.with-containers');
 
    // Test refresh command (local only)
    Route::get('/test-refresh', function () {
        if (app()->environment('local')) {
            \Illuminate\Support\Facades\Artisan::call('shipments:refresh', ['--force' => true]);
            return 'Refresh command executed. Check logs for details.';
        }
        return 'Only available in local environment';
    });
});
 
Route::fallback(function () {
    return redirect()->route('login_form')->with('error', 'Page not found. Please login to access the system.');
});