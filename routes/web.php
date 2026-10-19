<?php

use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Win Win Solutions Web Portal
|--------------------------------------------------------------------------
*/

Route::get('/', [PublicPortalController::class, 'index'])->name('home');
Route::get('/properties', [PublicPortalController::class, 'properties'])->name('properties.index');
Route::get('/properties/{slug}', [PublicPortalController::class, 'propertyDetail'])->name('properties.show');
Route::get('/projects', [PublicPortalController::class, 'projects'])->name('projects.index');
Route::get('/projects/{code}', [PublicPortalController::class, 'projectDetail'])->name('projects.show');
Route::post('/inquiry', [PublicPortalController::class, 'submitInquiry'])->name('inquiry.submit');

// Public / Demo Report Downloads
Route::get('/projects/{project}/download-pdf', [PublicPortalController::class, 'downloadPdf'])->name('projects.download-pdf');
Route::get('/projects/{project}/download-excel', [PublicPortalController::class, 'downloadExcel'])->name('projects.download-excel');
