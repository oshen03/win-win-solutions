<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CustomerPortalController;
use App\Http\Controllers\Api\V1\HomeController;
use App\Http\Controllers\Api\V1\InquiryController;
use App\Http\Controllers\Api\V1\PageMetaController;
use App\Http\Controllers\Api\V1\ProjectController;
use App\Http\Controllers\Api\V1\PropertyAdController;
use App\Http\Controllers\Api\V1\PropertyController;
use App\Http\Controllers\Api\V1\PublicConfigController;
use App\Http\Controllers\Api\V1\SellerSubmissionController;
use App\Http\Controllers\Api\V1\ServiceController;
use App\Http\Controllers\Api\V1\ServiceQuoteController;
use App\Http\Middleware\EnsureCustomerPortalToken;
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
        Route::get('/public-config', PublicConfigController::class)->name('public-config');
        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/meta/{page}', [PageMetaController::class, 'show'])->name('meta.show');

        // Promotional Property Ads Showcase
        Route::get('/property-ads', [PropertyAdController::class, 'index'])->name('property-ads.index');

        // Real Estate Brokering Listings
        Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
        Route::get('/properties/{slug}', [PropertyController::class, 'show'])->name('properties.show');

        // Land Development Projects & Feasibility Reports (Internal / Authenticated Only)
        Route::middleware('auth:sanctum')->group(function (): void {
            Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
            Route::get('/projects/{code}', [ProjectController::class, 'show'])->name('projects.show');
            Route::get('/projects/{code}/reports/pdf', [ProjectController::class, 'downloadPdf'])->name('projects.reports.pdf');
            Route::get('/projects/{code}/reports/excel', [ProjectController::class, 'downloadExcel'])->name('projects.reports.excel');
        });

        // Lead / Seller / Quote Submissions (Rate Limited)
        Route::post('/inquiries', [InquiryController::class, 'store'])
            ->middleware('throttle:inquiries')
            ->name('inquiries.store');
        Route::post('/seller-submissions', [SellerSubmissionController::class, 'store'])
            ->middleware('throttle:inquiries')
            ->name('seller-submissions.store');
        Route::post('/service-quotes', [ServiceQuoteController::class, 'store'])
            ->middleware('throttle:inquiries')
            ->name('service-quotes.store');

        // Customer Self-Service Portal API (Sanctum with customer-portal ability)
        Route::prefix('portal')->name('portal.')->group(function (): void {
            Route::post('/login', [CustomerPortalController::class, 'login'])
                ->middleware('throttle:auth')
                ->name('login');

            Route::middleware(['auth:sanctum', EnsureCustomerPortalToken::class])->group(function (): void {
                Route::post('/logout', [CustomerPortalController::class, 'logout'])->name('logout');
                Route::get('/dashboard', [CustomerPortalController::class, 'dashboard'])->name('dashboard');
                Route::get('/reservations', [CustomerPortalController::class, 'reservations'])->name('reservations');
                Route::get('/receipts', [CustomerPortalController::class, 'receipts'])->name('receipts');
                Route::get('/receipts/{receiptNo}/pdf', [CustomerPortalController::class, 'receiptPdf'])->name('receipts.pdf');
                Route::get('/contracts', [CustomerPortalController::class, 'contracts'])->name('contracts');
                Route::get('/milestones/{milestone}/invoice-pdf', [CustomerPortalController::class, 'milestoneInvoicePdf'])->name('milestones.invoice-pdf');
            });
        });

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
