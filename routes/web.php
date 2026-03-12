<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    DashboardController,
    RoomTypeController,
    RoomController,
    GuestController,
    BookingController,
    PaymentController,
    PettyCashController,
    ReportController,
    UserController
};

// ─────────────────────────────────────────
// Guest routes
// ─────────────────────────────────────────
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])
     ->name('login.post')
     ->middleware('throttle:5,1'); // 5 attempts per minute
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// Guest home page
Route::get('/', function () {
    $roomTypes      = \App\Models\RoomType::with('rooms')->orderBy('price_monthly')->get();
    $availableCount = \App\Models\Room::where('status', 'available')->count();
    return view('welcome', compact('roomTypes', 'availableCount'));
})->name('welcome');

// Guest 
Route::post('/enquiry', [App\Http\Controllers\EnquiryController::class, 'send'])->name('enquiry.send');

// ─────────────────────────────────────────
// Authenticated routes
// ─────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Dashboard — all roles
    Route::get('/admin', [DashboardController::class, 'index'])->name('dashboard');

    // Reports & payment history — all roles
    Route::get('/reports',  [ReportController::class,  'index'])->name('reports.index');
    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');

    // ─────────────────────────────────────
    // Petty Cash
    // Read (index + show) — all roles
    // ⚠️ 'create' (literal) MUST be registered BEFORE '{pettyCash}' (wildcard)
    // ─────────────────────────────────────
    Route::get('/petty-cash', [PettyCashController::class, 'index'])->name('petty-cash.index');
    
    // ─────────────────────────────────────
    // Super Admin — user management
    // ─────────────────────────────────────
    Route::middleware('role:super_admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    // ─────────────────────────────────────
    // Admin-only routes
    // ─────────────────────────────────────
    Route::middleware('role:admin')->group(function () {

        // Room Types
        Route::resource('room-types', RoomTypeController::class)->except(['show']);

        // Rooms
        Route::resource('rooms', RoomController::class);

        // Guests
        Route::resource('guests', GuestController::class);

        // Guest search API (for Select2 autocomplete) — admin only
        Route::get('/api/guests/search', [GuestController::class, 'search'])->name('guests.search');

        // Bookings — base resource (no edit/update/destroy, handled manually below)
        Route::resource('bookings', BookingController::class)->except(['edit', 'update', 'destroy']);

        // Booking actions
        Route::post('/bookings/{booking}/checkout', [BookingController::class, 'checkout'])->name('bookings.checkout');
        Route::post('/bookings/{booking}/cancel',   [BookingController::class, 'cancel'])->name('bookings.cancel');

        // Booking edit — date/duration correction
        Route::get('/bookings/{booking}/edit', [BookingController::class, 'edit'])->name('bookings.edit');
        Route::put('/bookings/{booking}',      [BookingController::class, 'update'])->name('bookings.update');

        // Payments
        Route::post('/bookings/{booking}/payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::delete('/payments/{payment}',        [PaymentController::class, 'destroy'])->name('payments.destroy');

        // Petty Cash
        Route::get('/petty-cash/create',         [PettyCashController::class, 'create'])->name('petty-cash.create');
        Route::post('/petty-cash',               [PettyCashController::class, 'store'])->name('petty-cash.store');
        Route::delete('/petty-cash/{pettyCash}', [PettyCashController::class, 'destroy'])->name('petty-cash.destroy');

        // Invoice PDF — admin only (outside resource group for clarity)
        Route::get('/bookings/{booking}/download-invoice', [BookingController::class, 'invoice_download'])->name('bookings.invoice_download');
        Route::get('/bookings/{booking}/invoice', [BookingController::class, 'invoice_preview'])->name('bookings.invoice_preview');
    });

    // Wildcard show — after literal 'create' route
    Route::get('/petty-cash/{pettyCash}', [PettyCashController::class, 'show'])->name('petty-cash.show');

    // Finance-only: approve & reject
    Route::middleware('role:finance')->group(function () {
        Route::post('/petty-cash/{pettyCash}/approve', [PettyCashController::class, 'approve'])->name('petty-cash.approve');
        Route::post('/petty-cash/{pettyCash}/reject',  [PettyCashController::class, 'reject'])->name('petty-cash.reject');
        Route::patch('/petty-cash/{pettyCash}/review', [PettyCashController::class, 'review'])->name('petty-cash.review');
    });

});