<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LogsController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\WorkersController;
use Illuminate\Support\Facades\Route;

//Main Page
Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    //Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

//Menu Mesin
Route::get('/mesin', function () {
    return view('machines.index');
})->name('machines.index');
Route::resource('machines', MachineController::class);



Route::get('/pekerja', [WorkersController::class, 'index'])->name('workers.index');
Route::get('/pekerja/tersimpan', [WorkersController::class, 'pekerja'])->name('workers.pekerja');
Route::post('/pekerja/sync-log', [LogsController::class, 'syncToLog'])->name('workers.syncToLog');
Route::post('/pekerja/sync-pekerja', [WorkersController::class, 'syncToWorker'])->name('workers.syncToWorker');


Route::get('/logs', [LogsController::class, 'index'])->name('logs.index');

Route::post('/logs/send-to-db', [LogsController::class, 'sendToDB'])->name('logs.sendToDB');
Route::get('/logs/rekap', [LogsController::class, 'rekap'])->name('logs.rekap');
Route::get('/logs/rekap/pdf', [LogsController::class, 'rekapPdf'])->name('logs.rekap.pdf');

// Sinkron satu mesin (berdasarkan pilihan dropdown)
Route::post('/logs/sync-one', [LogsController::class, 'syncToLog'])->name('logs.syncOne');

// Sinkron semua mesin
Route::put('/logs/sync-all', [RekapController::class, 'syncAll'])->name('logs.syncAll');
Route::post('/run-sync', [RekapController::class, 'runSync'])->name('run.sync');


// Rekap (opsional jika dipakai)
Route::get('/rekap/cetak', [RekapController::class, 'cetakRekap'])->name('rekap.cetak');

// Logs dropdown
Route::prefix('logs')->group(function () {
    Route::get('/synced', function () {
        return view('logs.synced');
    })->name('logs.synced');

    Route::get('/tkbm', function () {
        return view('logs.tkbm');
    })->name('logs.tkbm');
});