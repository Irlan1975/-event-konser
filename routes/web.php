<?php

use App\Http\Controllers\Admin\ArtistController;
use App\Http\Controllers\Admin\CheckinController;
use App\Http\Controllers\Admin\ConcertController as AdminConcertController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\TicketCategoryController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Admin\VoucherController as AdminVoucherController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ConcertController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\VoucherController;
use Illuminate\Support\Facades\Route;

Route::post('/pembayaran/midtrans/notifikasi', MidtransWebhookController::class)->name('midtrans.webhook');

Route::get('/', HomeController::class)->name('home');

Route::get('/konser', [ConcertController::class, 'index'])->name('concerts.index');
Route::get('/konser/{concert}', [ConcertController::class, 'show'])->name('concerts.show');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/konser/{concert}/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/konser/{concert}/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/pesanan/{order}/pembayaran/callback', [OrderController::class, 'paymentCallback'])->name('orders.payment.callback');
    Route::post('/pesanan/{order}/bukti', [OrderController::class, 'uploadProof'])->name('orders.proof');

    Route::get('/tiket', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tiket/{ticket}/pdf', [TicketController::class, 'pdf'])->name('tickets.pdf');

    Route::post('/voucher/validate', [VoucherController::class, 'validate'])->name('vouchers.validate');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function (): void {
        Route::get('/', AdminDashboardController::class)->name('dashboard');

        Route::resource('concerts', AdminConcertController::class)->except('show');

        Route::scopeBindings()->group(function (): void {
            Route::post('concerts/{concert}/artists', [ArtistController::class, 'store'])->name('concerts.artists.store');
            Route::patch('concerts/{concert}/artists/{artist}', [ArtistController::class, 'update'])->name('concerts.artists.update');
            Route::delete('concerts/{concert}/artists/{artist}', [ArtistController::class, 'destroy'])->name('concerts.artists.destroy');

            Route::post('concerts/{concert}/ticket-categories', [TicketCategoryController::class, 'store'])->name('concerts.ticket-categories.store');
            Route::patch('concerts/{concert}/ticket-categories/{ticketCategory}', [TicketCategoryController::class, 'update'])->name('concerts.ticket-categories.update');
            Route::delete('concerts/{concert}/ticket-categories/{ticketCategory}', [TicketCategoryController::class, 'destroy'])->name('concerts.ticket-categories.destroy');
        });

        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/approve', [AdminOrderController::class, 'approve'])->name('orders.approve');
        Route::post('orders/{order}/reject', [AdminOrderController::class, 'reject'])->name('orders.reject');

        Route::get('tickets', [AdminTicketController::class, 'index'])->name('tickets.index');

        Route::resource('vouchers', AdminVoucherController::class)->except('show');
        Route::post('vouchers/{voucher}/toggle', [AdminVoucherController::class, 'toggle'])->name('vouchers.toggle');

        Route::get('checkin', [CheckinController::class, 'index'])->name('checkin.index');
        Route::post('checkin', [CheckinController::class, 'store'])->name('checkin.store');

        Route::get('laporan/penjualan', [ExportController::class, 'sales'])->name('exports.sales');
        Route::get('laporan/pembeli', [ExportController::class, 'buyers'])->name('exports.buyers');
    });
