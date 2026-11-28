<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\HomeController;
use App\Http\Controllers\Api\V1\InquiryController;
use App\Http\Controllers\Api\V1\PageMetaController;
use App\Http\Controllers\Api\V1\ProjectController;
use App\Http\Controllers\Api\V1\PropertyAdController;
use App\Http\Controllers\Api\V1\PropertyController;
use App\Http\Controllers\Api\V1\ServiceController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Headless REST API Routes (v1) - Win Win Solutions
|--------------------------------------------------------------------------
*/

Route::prefix('v1')
    ->name('api.v1.')
    ->middleware('throttle:api')
    ->group(function (): void {
        // Public Portal Aggregation & Content
        Route::get('/home', HomeController::class)->name('home');
        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/meta/{page}', [PageMetaController::class, 'show'])->name('meta.show');

        // Promotional Property Ads Showcase
        Route::get('/property-ads', [PropertyAdController::class, 'index'])->name('property-ads.index');

        // Real Estate Brokering Listings
        Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
        Route::get('/properties/{slug}', [PropertyController::class, 'show'])->name('properties.show');

        // Land Development Projects & Feasibility Reports
        Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/{code}', [ProjectController::class, 'show'])->name('projects.show');
        Route::get('/projects/{code}/reports/pdf', [ProjectController::class, 'downloadPdf'])->name('projects.reports.pdf');
        Route::get('/projects/{code}/reports/excel', [ProjectController::class, 'downloadExcel'])->name('projects.reports.excel');

        // Lead / Site Inspection Inquiries (Rate Limited)
        Route::post('/inquiries', [InquiryController::class, 'store'])
            ->middleware('throttle:inquiries')
            ->name('inquiries.store');

        // Sanctum Authentication Endpoints
        Route::prefix('auth')->name('auth.')->group(function (): void {
            Route::post('/token', [AuthController::class, 'issueToken'])
                ->middleware('throttle:auth')
                ->name('token');

            Route::middleware('auth:sanctum')->group(function (): void {
                Route::get('/me', [AuthController::class, 'me'])->name('me');
                Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
            });
        });
    });
