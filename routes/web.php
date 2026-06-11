<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\UserController;

// Ana dizine geleni direkt login'e fırlat
Route::get('/', function () {
    return redirect('/login');
});

// Auth dosyalarını dahil et (Login, Register vb.)
require __DIR__.'/auth.php';

// KORUMA KALKANI: Giriş yapmış VE Admin onayı almış (is_active=1) kullanıcılar
Route::middleware(['auth', 'active_user'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [MedicineController::class, 'dashboard'])->name('dashboard');

    // Profil İşlemleri
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // İlaç Stok Yönetimi (CRUD: index, create, store, edit, update, destroy)
    Route::resource('medicines', MedicineController::class);

    // Satış İşlemleri
    Route::post('/sales/bulk', [MedicineController::class, 'bulkStore'])->name('sales.bulk');
    Route::get('/sales/all', [MedicineController::class, 'allSales'])->name('sales.index');

    // Kullanıcı Yönetimi (Sadece Admin yetkisi olanlar görebilecek şekilde kurgulandı)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');

    // Satış yazdırma ekranı
    Route::get('/sales/{id}/print', [\App\Http\Controllers\MedicineController::class, 'print'])->name('sales.print');
});