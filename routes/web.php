<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\SeatController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;

// Rate limiters
RateLimiter::for('search',   fn($r) => Limit::perMinute(30)->by($r->user()?->id ?: $r->ip()));
RateLimiter::for('ticket',  fn($r) => Limit::perMinute(10)->by($r->user()?->id ?: $r->ip()));
RateLimiter::for('checkout', fn($r) => Limit::perMinute(5)->by($r->user()?->id  ?: $r->ip()));
RateLimiter::for('payment',  fn($r) => Limit::perMinute(5)->by($r->user()?->id  ?: $r->ip()));

// Public
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cari', [SearchController::class, 'index'])->name('search')->middleware('throttle:search');
Route::get('/bus/{origin}-ke-{destination}', [SearchController::class, 'seoRoute'])->name('search.seo');
Route::get('/jadwal/{schedule:slug}', [TicketController::class, 'show'])->name('ticket.show');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt',  [SitemapController::class, 'robots'])->name('robots');

// Authenticated ticket flow
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/jadwal/{schedule:slug}/kursi', [SeatController::class, 'show'])->name('seat.show');
    Route::post('/jadwal/{schedule:slug}/kursi', [SeatController::class, 'hold'])->name('seat.hold')->middleware('throttle:ticket');
    Route::get('/jadwal/{schedule:slug}/kursi/status', [SeatController::class, 'status'])->name('seat.status');
    Route::get('/checkout/baru', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout/submit', [CheckoutController::class, 'submit'])->name('checkout.submit')->middleware('throttle:checkout');

    Route::middleware(['ticket.owner', 'ticket.valid'])->group(function () {
        Route::get('/pembayaran/{ticket:code}', [PaymentController::class, 'show'])->name('payment.show');
        Route::post('/pembayaran/{ticket:code}/proses', [PaymentController::class, 'process'])->name('payment.process')->middleware('throttle:payment');
    });

    Route::get('/pembayaran/sukses/{ticket:code}', [PaymentController::class, 'success'])->name('payment.success')->middleware('ticket.owner');
    Route::get('/pembayaran/gagal/{ticket:code}',  [PaymentController::class, 'failed'])->name('payment.failed')->middleware('ticket.owner');
    Route::get('/pemesanan', [TicketController::class, 'index'])->name('ticket.index');
    Route::get('/pemesanan/{ticket:code}', [TicketController::class, 'show'])->name('ticket.show')->middleware('ticket.owner');
    Route::delete('/pemesanan/{ticket:code}', [TicketController::class, 'cancel'])->name('ticket.cancel')->middleware('ticket.owner');
    Route::get('/profil',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profil', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Payment webhooks - CSRF excluded, signature verified in controller
Route::prefix('webhook/payment')->middleware(['webhook.verify'])->group(function () {
    Route::post('/midtrans', [PaymentController::class, 'midtransWebhook'])->name('webhook.midtrans');
    Route::post('/xendit',   [PaymentController::class, 'xenditWebhook'])->name('webhook.xendit');
    Route::post('/doku',     [PaymentController::class, 'dokuWebhook'])->name('webhook.doku');
});

require __DIR__ . '/auth.php';

