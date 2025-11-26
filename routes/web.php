<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\CategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Auth routes
Route::match(['get', 'post'], '/admin/login', [AuthController::class, 'login'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Public routes - Semua orang bisa akses
Route::get('/', [AuthController::class, 'dashboard'])->name('dashboard');
Route::get('/dashboard', [AuthController::class, 'dashboard']);

// Document public routes
Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
Route::get('/documents-export-excel', [DocumentController::class, 'exportExcel'])->name('documents.export-excel');

// Document create/store - Semua user bisa tambah (HARUS SEBELUM {document})
Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create');
Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');

// Document show/download (SETELAH /create)
Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
Route::get('/documents/{document}/export-pdf', [DocumentController::class, 'exportPdf'])->name('documents.export-pdf');

// Admin only routes - Edit & Hapus hanya untuk admin
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
    
    // Category routes
    Route::resource('categories', CategoryController::class);
});
