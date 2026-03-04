<?php

use Illuminate\Support\Facades\Route;
use App\Models\PayrollResult;
use App\Models\Period;
use App\Models\Agent;
use App\Models\Account;
use App\Models\AgentAccountAssignment;
use App\Models\AgentPeriodSetting;
use App\Models\PayrollAccountCalculation;
use App\Models\AppSetting;
use App\Services\PayrollCalculationService;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (public)
|--------------------------------------------------------------------------
*/

Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

/*
|--------------------------------------------------------------------------
| MAIN DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $totalAgent     = Agent::count();
    $totalFreelance = Agent::where('status', 'freelance')->count();
    $totalAkun      = Account::count();
    $totalPeriod    = Period::count();
    $activePeriod   = Period::where('status', 'processed')->latest()->first();

    $totalAkunTakBertuan = Account::whereDoesntHave('assignments')->count();

    return view('main-dashboard', compact(
        'totalAgent', 'totalFreelance', 'totalAkun',
        'totalPeriod', 'activePeriod', 'totalAkunTakBertuan'
    ));
})->name('dashboard');

// Redirect /dashboard ke main dashboard
Route::get('/dashboard', fn () => redirect()->route('dashboard'));

/*
|--------------------------------------------------------------------------
| PERIOD MODULE
|--------------------------------------------------------------------------
*/

Route::controller(\App\Http\Controllers\PeriodController::class)->group(function () {
    Route::get('/period', 'index')->name('period.index');
});

// Pembagian Akun (global — tidak terikat periode)
Route::controller(\App\Http\Controllers\AccountAssignmentController::class)->group(function () {
    Route::get('/assignment', 'index')->name('assignment.index');
    Route::post('/assignment', 'store')->name('assignment.store')->middleware('admin');
    Route::delete('/assignment/{assignment}', 'destroy')->name('assignment.destroy')->middleware('admin');
});

Route::controller(\App\Http\Controllers\AgentPeriodSettingController::class)->group(function () {
    Route::get('/period/{period}/settings', 'index')->name('settings.index');
    Route::post('/period/{period}/settings', 'store')->name('settings.store');
});

Route::controller(\App\Http\Controllers\ThresholdSettingController::class)->group(function () {
    Route::get('/threshold', 'globalIndex')->name('threshold.global')->middleware('admin');
    Route::post('/threshold', 'globalStore')->name('threshold.global.store')->middleware('admin');
    Route::get('/period/{period}/threshold', 'index')->name('threshold.index');
    Route::post('/period/{period}/threshold', 'store')->name('threshold.store')->middleware('admin');
});

// Dashboard period tertentu
Route::get('/period/{id}/dashboard', function ($id) {

    $period = Period::findOrFail($id);
    $payrolls = PayrollResult::where('period_id', $id)->get();

    return view('dashboard', compact('period', 'payrolls'));

})->name('period.dashboard');



/*
|--------------------------------------------------------------------------
| PAYROLL MODULE
|--------------------------------------------------------------------------
*/

// List semua payroll result
Route::get('/payroll', function () {

    $payrolls = PayrollResult::with('agent', 'period')
        ->join('periods', 'payroll_results.period_id', '=', 'periods.id')
        ->orderBy('periods.year', 'desc')
        ->orderBy('periods.month', 'desc')
        ->orderBy('payroll_results.id', 'asc')
        ->select('payroll_results.*')
        ->get();

    return view('payroll.index', compact('payrolls'));

})->name('payroll.index');


// Generate Payroll (2-file upload flow)
Route::controller(\App\Http\Controllers\PayrollGenerateController::class)->group(function () {
    Route::get('/generate', 'showLanding')->name('generate.index')->middleware('admin');
    Route::post('/generate/select', 'selectPeriod')->name('generate.select')->middleware('admin');
    Route::get('/generate/template/{type}', 'downloadTemplate')->name('payroll.template')->middleware('admin')->where('type', 'agent|akun');
    Route::get('/period/{period}/generate', 'index')->name('payroll.upload')->middleware('admin');
    Route::post('/period/{period}/generate', 'upload')->name('payroll.upload.store')->middleware('admin');
    Route::get('/period/{period}/generate/preview', 'preview')->name('payroll.generate.preview')->middleware('admin');
    Route::post('/period/{period}/generate/confirm', 'generate')->name('payroll.generate.confirm')->middleware('admin');
    Route::post('/period/{period}/payroll/reset', 'resetPayroll')->name('payroll.reset')->middleware('admin');
});

// Slip PDF + Print + Export
Route::controller(\App\Http\Controllers\SlipController::class)->group(function () {
    Route::get('/payroll/{payroll}/slip', 'show')->name('payroll.slip');
    Route::get('/period/{period}/slips', 'downloadAll')->name('payroll.slips.download');
    Route::get('/period/{period}/slips/print', 'printAll')->name('payroll.slips.print');
    Route::get('/period/{period}/slips/export', 'exportExcel')->name('payroll.slips.export');
});

// Update lembur (manual koreksi setelah generate)
Route::post('/payroll/{id}/lembur', function ($id) {

    $payroll = PayrollResult::findOrFail($id);
    $amount  = max(0, (int) request('amount'));

    $payroll->lembur_total = $amount;
    $payroll->gaji_bersih  = $payroll->total_gaji_akun + $payroll->lembur_total - $payroll->potongan_total;
    $payroll->save();

    return redirect()->back()->with('success', 'Lembur berhasil diupdate');

})->name('payroll.lembur');

// Update denda (manual koreksi)
Route::post('/payroll/{id}/denda', function ($id) {

    $payroll  = PayrollResult::findOrFail($id);
    $settings = AgentPeriodSetting::where('agent_id', $payroll->agent_id)->where('period_id', $payroll->period_id)->first();
    $nomTlb   = PayrollAccountCalculation::where('agent_id', $payroll->agent_id)->where('period_id', $payroll->period_id)->sum('nominal_terlembur');

    $payroll->denda         = max(0, (int) request('amount'));
    $payroll->potongan_total = $nomTlb + ($settings?->koperasi ?? 0) + ($settings?->olahraga ?? 0) + $payroll->denda + $payroll->pinjaman;
    $payroll->gaji_bersih   = $payroll->total_gaji_akun + $payroll->lembur_total - $payroll->potongan_total;
    $payroll->save();

    return redirect()->back()->with('success', 'Denda berhasil diupdate');

})->name('payroll.denda');

// Update pinjaman (manual koreksi)
Route::post('/payroll/{id}/pinjaman', function ($id) {

    $payroll  = PayrollResult::findOrFail($id);
    $settings = AgentPeriodSetting::where('agent_id', $payroll->agent_id)->where('period_id', $payroll->period_id)->first();
    $nomTlb   = PayrollAccountCalculation::where('agent_id', $payroll->agent_id)->where('period_id', $payroll->period_id)->sum('nominal_terlembur');

    $payroll->pinjaman       = max(0, (int) request('amount'));
    $payroll->potongan_total = $nomTlb + ($settings?->koperasi ?? 0) + ($settings?->olahraga ?? 0) + $payroll->denda + $payroll->pinjaman;
    $payroll->gaji_bersih   = $payroll->total_gaji_akun + $payroll->lembur_total - $payroll->potongan_total;
    $payroll->save();

    return redirect()->back()->with('success', 'Pinjaman berhasil diupdate');

})->name('payroll.pinjaman');


/*
|--------------------------------------------------------------------------
| AGENT MODULE
|--------------------------------------------------------------------------
*/

Route::controller(\App\Http\Controllers\AgentController::class)->group(function () {
    Route::get('/agent', 'index')->name('agent.index');
    Route::get('/agent/create', 'create')->name('agent.create')->middleware('admin');
    Route::post('/agent', 'store')->name('agent.store')->middleware('admin');
    Route::get('/agent/{agent}/edit', 'edit')->name('agent.edit')->middleware('admin');
    Route::put('/agent/{agent}', 'update')->name('agent.update')->middleware('admin');
    Route::delete('/agent/{agent}', 'destroy')->name('agent.destroy')->middleware('admin');
});

/*
|--------------------------------------------------------------------------
| ACCOUNT MODULE
|--------------------------------------------------------------------------
*/

Route::controller(\App\Http\Controllers\AccountController::class)->group(function () {
    Route::get('/account', 'index')->name('account.index');
    Route::get('/account/create', 'create')->name('account.create')->middleware('admin');
    Route::post('/account', 'store')->name('account.store')->middleware('admin');
    Route::get('/account/{account}/edit', 'edit')->name('account.edit')->middleware('admin');
    Route::put('/account/{account}', 'update')->name('account.update')->middleware('admin');
    Route::delete('/account/{account}', 'destroy')->name('account.destroy')->middleware('admin');
});

/*
|--------------------------------------------------------------------------
| SETTINGS MODULE
|--------------------------------------------------------------------------
*/

Route::controller(\App\Http\Controllers\SettingsController::class)->group(function () {
    Route::get('/settings', 'index')->name('settings.app');
    Route::post('/settings/password', 'updatePassword')->name('settings.password');
    Route::post('/settings/theme', 'updateTheme')->name('settings.theme');
    Route::post('/settings/logo', 'updateLogo')->middleware('admin')->name('settings.logo');
    Route::post('/settings/company', 'updateCompany')->middleware('admin')->name('settings.company');
});

}); // end auth middleware group