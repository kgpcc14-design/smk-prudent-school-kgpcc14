<?php

use App\Http\Controllers\LibraryAdminController;
use App\Http\Controllers\LibraryAuthController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\PlantController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'plants' => config('plants', []),
    ]);
})->name('home');

Route::prefix('tanaman')->name('plants.')->group(function () {
    Route::get('/', [PlantController::class, 'index'])->name('index');
    Route::get('/{slug}', [PlantController::class, 'show'])->name('show');
});

Route::get('/tentang-perpustakaan', function () {
    return view('tentang-perpustakaan.index', [
        'settings' => \App\Models\LibrarySetting::allKeyed(),
    ]);
})->name('library.tentang-perpustakaan');

Route::prefix('perpustakaan')->name('library.')->group(function () {
    Route::get('/', [LibraryController::class, 'home'])->name('home');
    Route::get('/tentang-kami', [LibraryController::class, 'about'])->name('about');
    Route::get('/katalog', [LibraryController::class, 'catalog'])->name('catalog');
    Route::get('/katalog/{book}', [LibraryController::class, 'showBook'])->name('book');
    Route::get('/tata-tertib', [LibraryController::class, 'rules'])->name('rules');
    Route::get('/panduan', [LibraryController::class, 'guide'])->name('guide');
    Route::get('/layanan', [LibraryController::class, 'services'])->name('services');
    Route::get('/berita', [LibraryController::class, 'news'])->name('news');
    Route::get('/berita/{news}', [LibraryController::class, 'showNews'])->name('news.show');
    Route::get('/galeri', [LibraryController::class, 'gallery'])->name('gallery');
    Route::get('/faq', [LibraryController::class, 'faq'])->name('faq');
    Route::get('/kontak', [LibraryController::class, 'contact'])->name('contact');
    Route::post('/kunjungan', [LibraryController::class, 'storeVisit'])->name('visit.store');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/login', [LibraryAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [LibraryAuthController::class, 'login'])->name('login.submit');
        Route::post('/logout', [LibraryAuthController::class, 'logout'])->name('logout');

        Route::middleware(['auth', 'library.admin'])->group(function () {
            Route::get('/', [LibraryAdminController::class, 'dashboard'])->name('dashboard');

            Route::get('/buku', [LibraryAdminController::class, 'books'])->name('books');
            Route::post('/buku', [LibraryAdminController::class, 'storeBook'])->name('books.store');
            Route::put('/buku/{book}', [LibraryAdminController::class, 'updateBook'])->name('books.update');
            Route::delete('/buku/{book}', [LibraryAdminController::class, 'destroyBook'])->name('books.destroy');

            Route::get('/kategori', [LibraryAdminController::class, 'categories'])->name('categories');
            Route::post('/kategori', [LibraryAdminController::class, 'storeCategory'])->name('categories.store');
            Route::put('/kategori/{category}', [LibraryAdminController::class, 'updateCategory'])->name('categories.update');
            Route::delete('/kategori/{category}', [LibraryAdminController::class, 'destroyCategory'])->name('categories.destroy');

            Route::get('/berita', [LibraryAdminController::class, 'news'])->name('news');
            Route::post('/berita', [LibraryAdminController::class, 'storeNews'])->name('news.store');
            Route::put('/berita/{news}', [LibraryAdminController::class, 'updateNews'])->name('news.update');
            Route::delete('/berita/{news}', [LibraryAdminController::class, 'destroyNews'])->name('news.destroy');

            Route::get('/galeri', [LibraryAdminController::class, 'gallery'])->name('gallery');
            Route::post('/galeri', [LibraryAdminController::class, 'storeGallery'])->name('gallery.store');
            Route::delete('/galeri/{gallery}', [LibraryAdminController::class, 'destroyGallery'])->name('gallery.destroy');

            Route::get('/kunjungan', [LibraryAdminController::class, 'visits'])->name('visits');
            Route::delete('/kunjungan/{visit}', [LibraryAdminController::class, 'destroyVisit'])->name('visits.destroy');

            Route::get('/pengaturan', [LibraryAdminController::class, 'settings'])->name('settings');
            Route::put('/pengaturan', [LibraryAdminController::class, 'updateSettings'])->name('settings.update');
        });
    });
});
