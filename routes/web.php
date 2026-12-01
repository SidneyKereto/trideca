<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Buyer\ParcelInteractionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Officer\ReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicParcelController;
use App\Http\Controllers\Seller\ParcelController as SellerParcel;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicParcelController::class, 'index'])->name('home');
Route::view('/how-it-works', 'how-it-works')->name('how-it-works');
Route::get('/parcels/{parcel}', [PublicParcelController::class, 'show'])->name('parcels.show');

Route::get('/dashboard', function () {
    return redirect()->route(match (auth()->user()->role->name) {
        'Seller' => 'seller.parcels.index',
        'Verification Officer' => 'officer.queue',
        'Super Admin' => 'admin.dashboard',
        default => 'home',
    });
})->middleware('auth')->name('dashboard');

Route::middleware(['auth', 'role:Seller', 'seller.verified'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('parcels', [SellerParcel::class, 'index'])->name('parcels.index');
    Route::get('parcels/create', [SellerParcel::class, 'create'])->name('parcels.create');
    Route::post('parcels', [SellerParcel::class, 'store'])->name('parcels.store');
    Route::get('parcels/{parcel}/edit', [SellerParcel::class, 'edit'])->name('parcels.edit');
    Route::put('parcels/{parcel}', [SellerParcel::class, 'update'])->name('parcels.update');
    Route::delete('parcels/{parcel}', [SellerParcel::class, 'destroy'])->name('parcels.destroy');
});

Route::middleware(['auth', 'role:Verification Officer'])->prefix('officer')->name('officer.')->group(function () {
    Route::get('queue', [ReviewController::class, 'index'])->name('queue');

    // Officer Seller KYC Endpoints
    Route::patch('sellers/{profile}/kyc', [ReviewController::class, 'decideSellerKyc'])->name('sellers.kyc');
    Route::get('sellers/{profile}/document/{type}', [ReviewController::class, 'streamSellerDoc'])->name('sellers.kyc.document');

    // Officer Parcel Audit Endpoints
    Route::get('review/{parcel}', [ReviewController::class, 'show'])->name('review');
    Route::get('document/{document}', [ReviewController::class, 'document'])->name('document');
    Route::post('review/{parcel}', [ReviewController::class, 'decide'])->name('decide');
});

Route::middleware(['auth', 'role:Buyer'])->group(function () {
    Route::post('parcels/{parcel}/save', [ParcelInteractionController::class, 'save'])->name('parcels.save');
    Route::get('saved', [ParcelInteractionController::class, 'saved'])->name('buyer.saved');
    Route::post('parcels/{parcel}/inquire', [ParcelInteractionController::class, 'inquire'])->name('parcels.inquire');
});

Route::middleware(['auth', 'role:Super Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('users', [AdminController::class, 'users'])->name('users');
    Route::patch('users/{user}/status', [AdminController::class, 'setStatus'])->name('users.status');
    Route::patch('users/{user}/terminate', [AdminController::class, 'terminateUser'])->name('users.terminate');
    Route::delete('users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::patch('sellers/{profile}/kyc', [AdminController::class, 'verifyKyc'])->name('sellers.kyc');
    Route::get('sellers/{profile}/document/{type}', [AdminController::class, 'streamKycDocument'])->name('sellers.kyc.document');
    Route::get('officers/create', [AdminController::class, 'createOfficer'])->name('officers.create');
    Route::post('officers', [AdminController::class, 'storeOfficer'])->name('officers.store');
    Route::delete('parcels/{parcel}', [AdminController::class, 'destroyParcel'])->name('parcels.destroy');

    // System Broadcast Announcement Routes
    Route::post('announcements', [AdminController::class, 'storeAnnouncement'])->name('announcements.store');
    Route::patch('announcements/{announcement}/dismiss', [AdminController::class, 'dismissAnnouncement'])->name('announcements.dismiss');
});

Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead'])->name('notifications.read');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
