<?php

use App\Http\Controllers\ContributorSubmissionController;
use App\Http\Controllers\FinanceAttachmentController;
use App\Http\Controllers\InformationPageController;
use App\Http\Controllers\OrganizationDocumentController;
use App\Http\Controllers\PublicSiteController;
use App\Http\Controllers\WeatherController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/rubrik/{slug}', [PublicSiteController::class, 'category'])->whereIn('slug', ['kampus', 'nusa-utara', 'suara', 'sosok', 'lensa'])->name('category');
Route::get('/rubrik/{slug}/{sectionSlug}', [PublicSiteController::class, 'categorySection'])->whereIn('slug', ['kampus', 'nusa-utara', 'suara', 'sosok', 'lensa'])->name('category.section');
Route::get('/artikel/{slug}', [PublicSiteController::class, 'article'])->name('article');
Route::get('/cari', [PublicSiteController::class, 'search'])->name('search');
Route::get('/dunia', [PublicSiteController::class, 'world'])->name('world');
Route::get('/api/cuaca-lokal', [WeatherController::class, 'local'])->name('weather.local');
Route::get('/sitemap.xml', [PublicSiteController::class, 'sitemap'])->name('sitemap');
Route::get('/edisi-khusus', [PublicSiteController::class, 'editions'])->name('editions');
Route::get('/edisi-khusus/{slug}', [PublicSiteController::class, 'edition'])->name('edition');
Route::get('/kirim-tulisan', [ContributorSubmissionController::class, 'create'])->name('submissions.create');
Route::post('/kirim-tulisan', [ContributorSubmissionController::class, 'store'])->middleware('throttle:5,60')->name('submissions.store');
Route::get('/admin/finance/transactions/{transaction}/attachments/{attachment}', [FinanceAttachmentController::class, 'download'])
    ->middleware('auth')
    ->name('finance.attachments.download');
Route::get('/admin/organization/documents/{document}/download', [OrganizationDocumentController::class, 'download'])
    ->middleware('auth')
    ->name('organization.documents.download');
Route::get('/informasi/{page}', InformationPageController::class)
    ->whereIn('page', ['tentang', 'redaksi', 'kontak', 'pedoman-media-siber', 'kode-etik-jurnalistik', 'hak-jawab-koreksi', 'kebijakan-privasi', 'syarat-ketentuan', 'disclaimer'])
    ->name('information');
