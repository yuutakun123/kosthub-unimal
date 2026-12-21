<?php

use App\Http\Controllers\KostController;
use App\Models\Facility;
use App\Models\Kost;
use App\Models\Room;
use App\Models\RoommatePost;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $kosts = Kost::where('is_verified', true)
        ->with(['rooms', 'facilities', 'reviews'])
        ->latest()
        ->get();
    $totalKosts = Kost::where('is_verified', true)->count();
    $totalRooms = Room::whereHas('kost', fn ($q) => $q->where('is_verified', true))->count();
    $totalKamarKosong = Room::where('status', 'tersedia')
        ->whereHas('kost', fn ($q) => $q->where('is_verified', true))
        ->count();
    $allFacilities = Facility::all();
    $roommates = RoommatePost::with('user')->latest()->take(4)->get();

    return view('welcome', compact('kosts', 'totalKosts', 'totalRooms', 'totalKamarKosong', 'allFacilities', 'roommates'));
})->name('home');

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Pemilik\PemilikDashboardController;
use App\Http\Controllers\Pencari\PencariDashboardController;
use App\Http\Controllers\PresentationController;

Route::get('/presentasi', PresentationController::class)->name('presentation');
Route::get('/katalog', [KostController::class, 'index'])->name('kost.katalog');
Route::get('/kost/{kost}', [KostController::class, 'show'])->name('kost.show');
Route::post('/kost/{kost}/review', [KostController::class, 'storeReview'])->middleware('auth')->name('kost.review.store');

// Central Dashboard Redirection Route based on User Role
Route::get('/dashboard', function () {
    $user = auth()->user();
    if (! $user) {
        return redirect()->route('login');
    }

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'pemilik' => redirect()->route('pemilik.dashboard'),
        default => redirect()->route('pencari.dashboard'),
    };
})->middleware(['auth'])->name('dashboard');

// 1. Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/kost/{kost}/toggle-verification', [AdminDashboardController::class, 'toggleVerification'])->name('kost.toggle');
    Route::get('/kost/{kost}/kyc/{type}', [AdminDashboardController::class, 'showKycDocument'])->name('kost.kyc');
});

// 2. Pemilik Kost Routes
Route::middleware(['auth', 'role:pemilik'])->prefix('pemilik')->name('pemilik.')->group(function () {
    Route::get('/dashboard', [PemilikDashboardController::class, 'index'])->name('dashboard');
    Route::post('/kosts', [PemilikDashboardController::class, 'storeKost'])->name('kosts.store');
    Route::post('/kosts/{kost}/foto', [PemilikDashboardController::class, 'updateKostFoto'])->name('kosts.foto');
    Route::post('/rooms', [PemilikDashboardController::class, 'storeRoom'])->name('rooms.store');
    Route::post('/rooms/{room}/status', [PemilikDashboardController::class, 'updateRoomStatus'])->name('rooms.status');
    Route::post('/billings', [PemilikDashboardController::class, 'storeBilling'])->name('billings.store');
    Route::post('/billings/{billing}/status', [PemilikDashboardController::class, 'updateBillingStatus'])->name('billings.status');
    Route::delete('/billings/{billing}', [PemilikDashboardController::class, 'destroyBilling'])->name('billings.destroy');
    Route::post('/billings/clear-paid', [PemilikDashboardController::class, 'clearPaidBillings'])->name('billings.clear-paid');
    Route::post('/applications/{application}/approve', [PemilikDashboardController::class, 'approveApplication'])->name('applications.approve');
    Route::post('/applications/{application}/reject', [PemilikDashboardController::class, 'rejectApplication'])->name('applications.reject');
    Route::post('/tickets/{ticket}/status', [PemilikDashboardController::class, 'updateTicketStatus'])->name('tickets.status');
    Route::put('/kosts/{kost}', [PemilikDashboardController::class, 'updateKost'])->name('kosts.update');
    Route::put('/rooms/{room}', [PemilikDashboardController::class, 'updateRoom'])->name('rooms.update');
    Route::delete('/rooms/{room}', [PemilikDashboardController::class, 'destroyRoom'])->name('rooms.destroy');
});

// 3. Pencari Kost Routes (Putra & Putri)
Route::middleware(['auth', 'role:pencari'])->prefix('pencari')->name('pencari.')->group(function () {
    Route::get('/dashboard', [PencariDashboardController::class, 'index'])->name('dashboard');
    Route::post('/tickets', [PencariDashboardController::class, 'storeTicket'])->name('tickets.store');
    Route::post('/billings/{billing}/pay', [PencariDashboardController::class, 'payBilling'])->name('billings.pay');
    Route::post('/roommates', [PencariDashboardController::class, 'storeRoommate'])->name('roommates.store');
    Route::put('/roommates/{roommatePost}', [PencariDashboardController::class, 'updateRoommate'])->name('roommates.update');
    Route::delete('/roommates/{roommatePost}', [PencariDashboardController::class, 'destroyRoommate'])->name('roommates.destroy');
    Route::post('/rent-room/{room}', [PencariDashboardController::class, 'rentRoom'])->name('rooms.rent');
    Route::post('/applications/{application}/cancel', [PencariDashboardController::class, 'cancelApplication'])->name('applications.cancel');
    Route::post('/checkout', [PencariDashboardController::class, 'checkout'])->name('checkout');
});

require __DIR__.'/settings.php';
