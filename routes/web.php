<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ResourceCrudController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Health check untuk Vercel / container
Route::get('/health', fn () => response()->json([
    'status' => 'ok',
    'app' => config('app.name'),
]))->name('health');

// Rute Publik
Route::get('/', [PublicController::class, 'home'])->name('home');

Route::get('/berita', [PublicController::class, 'newsIndex'])->name('news.index');
Route::get('/berita/{slug}', [PublicController::class, 'newsShow'])->name('news.show');

Route::get('/pengumuman', [PublicController::class, 'announcementsIndex'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PublicController::class, 'announcementsShow'])->name('announcements.show');

Route::get('/program-studi', [PublicController::class, 'studyPrograms'])->name('study-programs.index');
Route::get('/fasilitas', [PublicController::class, 'facilities'])->name('facilities.index');
Route::get('/layanan-bantuan-hukum', [PublicController::class, 'legalServices'])->name('legal-services.index');

Route::get('/artikel-hukum', [PublicController::class, 'articlesIndex'])->name('articles.index');
Route::get('/artikel-hukum/{slug}', [PublicController::class, 'articlesShow'])->name('articles.show');

// Rute Autentikasi & Panel Admin
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::whereIn('module', [
            'berita',
            'pengumuman',
            'program-studi',
            'fasilitas',
            'layanan-bantuan-hukum',
            'artikel-hukum',
        ])->group(function (): void {
            Route::get('/{module}', [ResourceCrudController::class, 'index'])->name('crud.index');
            Route::get('/{module}/create', [ResourceCrudController::class, 'create'])->name('crud.create');
            Route::post('/{module}', [ResourceCrudController::class, 'store'])->name('crud.store');
            Route::get('/{module}/{id}/edit', [ResourceCrudController::class, 'edit'])->whereNumber('id')->name('crud.edit');
            Route::put('/{module}/{id}', [ResourceCrudController::class, 'update'])->whereNumber('id')->name('crud.update');
            Route::delete('/{module}/{id}', [ResourceCrudController::class, 'destroy'])->whereNumber('id')->name('crud.destroy');
        });
    });
});
