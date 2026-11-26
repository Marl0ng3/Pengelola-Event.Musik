<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\ScannerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicEventController::class,'home'])->name('home');
Route::get('/events',[PublicEventController::class,'index'])->name('events.index');
Route::get('/tentang-kami',[PublicEventController::class,'about'])->name('about');
Route::get('/events/{event:slug}',[PublicEventController::class,'show'])->name('events.show');
Route::get('/events/{event:slug}/seat-availability',[PublicEventController::class,'seatAvailability'])->name('events.availability');
Route::get('/events/{event:slug}/register/{category}',[PublicEventController::class,'checkout'])->name('registrations.create');
Route::post('/events/{event:slug}/registrations',[PublicEventController::class,'storeRegistration'])->name('registrations.store');
Route::get('/registrations/{registration:code}/tickets',[PublicEventController::class,'tickets'])->name('tickets.show');
Route::get('/registrations/{registration:code}/tickets/{ticket}/download',[PublicEventController::class,'downloadTicket'])->name('tickets.download');

Route::get('/login',[AdminAuthController::class,'create'])->name('login');
Route::post('/admin/login',[AdminAuthController::class,'store'])->name('admin.login');
Route::post('/logout',[AdminAuthController::class,'destroy'])->name('logout');

Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function(){
    Route::get('/',[AdminController::class,'dashboard'])->name('dashboard');
    Route::get('/events',[AdminController::class,'events'])->name('events');
    Route::get('/events/create',[AdminController::class,'eventCreate'])->name('events.create');
    Route::post('/events',[AdminController::class,'eventStore'])->name('events.store');
    Route::get('/events/{event}/edit',[AdminController::class,'eventEdit'])->name('events.edit');
    Route::put('/events/{event}',[AdminController::class,'eventUpdate'])->name('events.update');
    Route::delete('/events/{event}',[AdminController::class,'eventDestroy'])->name('events.destroy');
    Route::get('/categories',[AdminController::class,'categoryEvents'])->name('categories.index');
    Route::get('/events/{event}/categories',[AdminController::class,'categories'])->name('categories');
    Route::patch('/categories/{category}/toggle',[AdminController::class,'categoryToggle'])->name('categories.toggle');
    Route::patch('/categories/{category}',[AdminController::class,'categoryUpdate'])->name('categories.update');
    Route::get('/attendees',[AdminController::class,'attendees'])->name('attendees');
    Route::get('/registrations',[AdminController::class,'registrations'])->name('registrations');
    Route::post('/registrations/{registration}/cancel',[AdminController::class,'registrationCancel'])->name('registrations.cancel');
    Route::delete('/registrations/attendees/{attendee}',[AdminController::class,'attendeeDestroy'])->name('registrations.attendees.destroy');
    Route::get('/tickets',[AdminController::class,'tickets'])->name('tickets');
    Route::post('/tickets/{ticket}/cancel',[AdminController::class,'ticketCancel'])->name('tickets.cancel');
    Route::post('/tickets/{ticket}/resend',[AdminController::class,'ticketResend'])->name('tickets.resend');
    Route::get('/check-ins',[AdminController::class,'checkIns'])->name('check-ins');
    Route::get('/settings',[AdminController::class,'settings'])->name('settings');
    Route::get('/scanners',[AdminController::class,'scanners'])->name('scanners');
    Route::post('/events/{event}/scanner',[AdminController::class,'generateScanner'])->name('scanners.generate');
    Route::patch('/scanners/{link}/toggle',[AdminController::class,'scannerToggle'])->name('scanners.toggle');
});

Route::get('/scanner/{token}',[ScannerController::class,'show'])->name('scanner.show');
Route::post('/scanner/{token}/validate',[ScannerController::class,'validateTicket'])->middleware('throttle:30,1')->name('scanner.validate');
Route::middleware('auth')->get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
