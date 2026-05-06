<?php
 
use App\Http\Controllers\LinkController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;
 
// ── Public routes ────────────────────────────────────────────
 
// Homepage with the shortening form
Route::get('/', [LinkController::class, 'index'])->name('home');
 
// Create a short link (works for guests AND logged-in users)
Route::post('/shorten', [LinkController::class, 'store'])->name('links.store');
 
// The actual redirect  — must be last to avoid catching /dashboard etc.
Route::get('/{code}', [LinkController::class, 'redirect'])
     ->where('code', '[a-zA-Z0-9_-]+')
     ->name('links.redirect');
 
// ── Authenticated routes ──────────────────────────────────────
 
Route::middleware('auth')->group(function () {
 
    // Dashboard: all user's links
    Route::get('/dashboard', [DashboardController::class, 'index'])
         ->name('dashboard');
 
    // Analytics for a single link
    Route::get('/links/{link}/stats', [LinkController::class, 'stats'])
         ->name('links.stats');
 
    // QR code SVG endpoint
    Route::get('/links/{link}/qr', [LinkController::class, 'qr'])
         ->name('links.qr');
 
    // Delete a link
    Route::delete('/links/{link}', [LinkController::class, 'destroy'])
         ->name('links.destroy');
});
 
// Breeze auth routes (register, login, etc.)
require __DIR__.'/auth.php';