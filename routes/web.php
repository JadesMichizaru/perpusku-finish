<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AuthController;
use App\Models\Books;

Route::get('/', function () {
    $books = Books::latest()->get();
    return view('app', compact('books'));
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/perpusku', function () {
    return view('perpusku.index');
});

// Serve static assets from perpusku/assets folder
Route::get('/perpusku/assets/{path}', function ($path) {
    $filePath = resource_path('views/perpusku/assets/' . $path);
    
    if (!file_exists($filePath)) {
        abort(404);
    }
    
    $mimeType = mime_content_type($filePath);
    $fileContent = file_get_contents($filePath);
    
    return response($fileContent)
        ->header('Content-Type', $mimeType)
        ->header('Cache-Control', 'public, max-age=31536000'); // Cache for 1 year
})->where('path', '.*');

// Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
// Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
