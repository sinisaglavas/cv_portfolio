<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/cv', [PortfolioController::class, 'showCv'])->name('cv');
Route::get('/cv/pdf', [PortfolioController::class, 'previewCv'])->name('cv.preview');
Route::get('/cv/download', [PortfolioController::class, 'downloadCv'])->name('cv.download');

Route::get('/{locale?}', PortfolioController::class)
    ->whereIn('locale', ['sr', 'en'])
    ->name('portfolio');
