<?php

use App\Http\Controllers\Mobile\AdminController;
use App\Http\Controllers\Mobile\AuthController;
use App\Http\Controllers\Mobile\ContentController;
use App\Http\Controllers\Mobile\DashboardController;
use App\Http\Controllers\Mobile\DonationController;
use App\Http\Controllers\Mobile\StaffController;
use App\Livewire\Mobile\Login;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Mobile (NativePHP) routes
|--------------------------------------------------------------------------
|
| These power the bundled native app. NATIVEPHP_START_URL=/m opens the app
| here. Tenant context is resolved from the authenticated user's mosque via
| the mobile.tenant middleware (no subdomain in a native runtime).
|
*/

Route::prefix('m')->name('mobile.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', Login::class)->name('login');
    });

    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'mobile.tenant'])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('home');

        // Shared / member-facing content
        Route::get('prayer-times', [ContentController::class, 'prayerTimes'])->name('prayer-times');
        Route::get('events', [ContentController::class, 'events'])->name('events');
        Route::get('announcements', [ContentController::class, 'announcements'])->name('announcements');
        Route::get('me', [ContentController::class, 'profile'])->name('me');

        // Donations (members give; staff with permission also land here)
        Route::get('donate', [DonationController::class, 'create'])->name('donate');
        Route::post('donate', [DonationController::class, 'store'])->name('donate.store');

        // Staff management (gated per spatie permission inside the controller)
        Route::get('manage', [StaffController::class, 'index'])->name('staff');
        Route::get('manage/announcement', [StaffController::class, 'createAnnouncement'])->name('staff.announcement');
        Route::post('manage/announcement', [StaffController::class, 'storeAnnouncement'])->name('staff.announcement.store');
        Route::get('manage/members', [StaffController::class, 'members'])->name('staff.members');
        Route::get('manage/fees', [StaffController::class, 'fees'])->name('staff.fees');
        Route::post('manage/fees/{fee}/paid', [StaffController::class, 'markFeePaid'])->name('staff.fees.paid');

        // Platform super-admin
        Route::get('admin', [AdminController::class, 'index'])->name('admin');

        // Push token capture from the native client.
        Route::post('push/token', [AuthController::class, 'storePushToken'])->name('push.token');
    });
});
