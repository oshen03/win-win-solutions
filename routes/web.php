<?php

use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Win Win Solutions Backend (Headless API & Filament ERP)
|--------------------------------------------------------------------------
|
| Public customer-facing pages are served by the Next.js frontend.
| Legacy public Blade pages and unlogged POST /inquiry have been retired.
|
*/

Route::redirect('/', '/admin')->name('home');

// Internal authenticated project PDF/Excel downloads only
Route::middleware('auth')->group(function (): void {
    Route::get('/projects/{project}/download-pdf', [PublicPortalController::class, 'downloadPdf'])->name('projects.download-pdf');
    Route::get('/projects/{project}/download-excel', [PublicPortalController::class, 'downloadExcel'])->name('projects.download-excel');
});
