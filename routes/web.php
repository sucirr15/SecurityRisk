web.php 
<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvidenceController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VulnerabilityController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuditChecklistController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/evidence/create/{vulnerability}', [EvidenceController::class,'create'])->name('evidence.create');
Route::post('/evidence/store', [EvidenceController::class,'store'])->name('evidence.store');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
    Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create');
    Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');

    Route::get('/vulnerabilities', [VulnerabilityController::class, 'index'])->name('vulnerabilities.index');
    Route::get('/vulnerabilities/create', [VulnerabilityController::class, 'create'])->name('vulnerabilities.create');
    Route::post('/vulnerabilities', [VulnerabilityController::class, 'store'])->name('vulnerabilities.store');
    Route::get('/vulnerabilities/{vulnerability}/edit', [VulnerabilityController::class, 'edit'])->name('vulnerabilities.edit');
    Route::put('/vulnerabilities/{vulnerability}', [VulnerabilityController::class, 'update'])->name('vulnerabilities.update');
    Route::delete('/vulnerabilities/{vulnerability}', [VulnerabilityController::class, 'destroy'])->name('vulnerabilities.destroy');
    Route::get('/vulnerabilities/export/pdf', [VulnerabilityController::class, 'exportPdf'])->name('vulnerabilities.export.pdf');
    Route::get('/vulnerabilities/export-excel', [VulnerabilityController::class, 'exportExcel'])->name('vulnerabilities.export.excel');
    Route::get('/vulnerabilities/{vulnerability}', [VulnerabilityController::class, 'show'])->name('vulnerabilities.show');
    Route::put('/audit-checklists/{auditChecklist}', [AuditChecklistController::class, 'update'])->name('audit-checklists.update');

    Route::get('/evidences', [EvidenceController::class, 'index'])->name('evidences.index');
    Route::get('/evidences/create', [EvidenceController::class, 'create'])->name('evidences.create');
    Route::post('/evidences', [EvidenceController::class, 'store'])->name('evidences.store');

    Route::middleware('role:admin')->group(function () {
        Route::get('/organizations', [OrganizationController::class, 'index'])->name('organizations.index');
        Route::get('/organizations/create', [OrganizationController::class, 'create'])->name('organizations.create');
        Route::post('/organizations', [OrganizationController::class, 'store'])->name('organizations.store');
        Route::get('/organizations/{organization}/edit', [OrganizationController::class, 'edit'])->name('organizations.edit');
        Route::put('/organizations/{organization}', [OrganizationController::class, 'update'])->name('organizations.update');
        Route::delete('/organizations/{organization}', [OrganizationController::class, 'destroy'])->name('organizations.destroy');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';