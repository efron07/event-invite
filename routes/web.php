<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\InvitationTemplateController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\CheckinController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::patch('/profile/settings', [ProfileController::class, 'updateSettings'])->name('profile.settings');
    Route::get('/profile/activity', [ProfileController::class, 'activity'])->name('profile.activity');
    Route::get('/profile/statistics', [ProfileController::class, 'statistics'])->name('profile.statistics');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Events management routes
    Route::resource('events', EventController::class);
    Route::post('/events/{event}/duplicate', [EventController::class, 'duplicate'])->name('events.duplicate');
    Route::post('/events/{event}/status', [EventController::class, 'updateStatus'])->name('events.updateStatus');
    
    // Guests management routes
    Route::resource('guests', GuestController::class);
    Route::post('/guests/{guest}/rsvp', [GuestController::class, 'updateRsvpStatus'])->name('guests.rsvp');
    Route::post('/guests/{guest}/checkin', [GuestController::class, 'checkIn'])->name('guests.checkin');
    Route::post('/guests/{guest}/toggle-attendance', [GuestController::class, 'toggleAttendance'])->name('guests.toggle-attendance');
    Route::post('/guests/import', [GuestController::class, 'import'])->name('guests.import');
    Route::get('/guests/export', [GuestController::class, 'export'])->name('guests.export');
    
    // Invitations management routes
    Route::resource('invitations', InvitationController::class);
    Route::post('invitations/bulk-send', [InvitationController::class, 'bulkSend'])->name('invitations.bulk-send');
    Route::get('invitations/{invitation}/preview', [InvitationController::class, 'preview'])->name('invitations.preview');
    
    // Templates management routes
    Route::resource('templates', InvitationTemplateController::class);
    
    // Analytics routes
    Route::get('analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('analytics/events', [AnalyticsController::class, 'events'])->name('analytics.events');
    Route::get('analytics/guests', [AnalyticsController::class, 'guests'])->name('analytics.guests');
    Route::get('analytics/invitations', [AnalyticsController::class, 'invitations'])->name('analytics.invitations');
    
    // QR Check-in routes
    Route::get('checkin', [CheckinController::class, 'index'])->name('checkin.index');
    Route::post('checkin/scan', [CheckinController::class, 'scan'])->name('checkin.scan');
    Route::get('checkin/{invitation}', [CheckinController::class, 'show'])->name('checkin.show');
});

require __DIR__.'/auth.php';
