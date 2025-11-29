<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/categories/{category:slug}', [PublicController::class, 'category'])->name('categories.show');
Route::get('/documents/{document}', [PublicController::class, 'document'])->name('documents.show');
Route::get('/documents/{document}/pdf', [PublicController::class, 'serveDocumentPdf'])->name('documents.pdf');
