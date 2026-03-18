<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SerpApiController;
use App\Http\Controllers\SocialMediaApiController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Admin\BarberController as AdminBarberController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Payment\PayPalController;
use App\Http\Controllers\Payment\StripeSimulationController;
use App\Http\Controllers\LandingController;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::view('/acerca', 'about')->name('about');

Route::get('/redes', [SocialMediaApiController::class, 'index'])->name('socials.index');

Route::get('/serpapi/local', [SerpApiController::class, 'local'])->name('serpapi.local');

Route::get('/reservar', [AppointmentController::class, 'create'])
    ->name('appointments.create')
    ->middleware('auth');

Route::post('/reservar', [AppointmentController::class, 'store'])
    ->name('appointments.store')
    ->middleware('auth');

Route::get('/payments/paypal/return', [PayPalController::class, 'handleReturn'])
    ->name('payments.paypal.return');

Route::get('/payments/paypal/cancel', [PayPalController::class, 'handleCancel'])
    ->name('payments.paypal.cancel');

Route::get('/payments/stripe/simulation/{appointment}', [StripeSimulationController::class, 'show'])
    ->name('payments.stripe.simulation.show')
    ->middleware('auth');

Route::post('/payments/stripe/simulation/{appointment}', [StripeSimulationController::class, 'complete'])
    ->name('payments.stripe.simulation.complete')
    ->middleware('auth');

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/clientes/{user}', [AdminDashboardController::class, 'showClientProfile'])
        ->name('admin.clients.show');
    Route::patch('/citas/{appointment}/estado', [AdminDashboardController::class, 'updateAppointmentStatus'])
        ->name('admin.appointments.status');
    Route::patch('/citas/{appointment}/pagar', [AdminDashboardController::class, 'markAsPaid'])
        ->name('admin.appointments.mark-paid');
    Route::delete('/citas/{appointment}', [AdminDashboardController::class, 'destroyAppointment'])
        ->name('admin.appointments.destroy');
    
    // Rutas para recordatorios
    Route::post('/citas/{appointment}/crear-recordatorio', [AdminDashboardController::class, 'createReminder'])
        ->name('admin.appointments.create-reminder');
    Route::get('/citas/{appointment}/ver-recordatorio', [AdminDashboardController::class, 'showReminder'])
        ->name('admin.appointments.show-reminder');
    Route::post('/citas/{appointment}/enviar-recordatorio', [AdminDashboardController::class, 'sendReminder'])
        ->name('admin.appointments.send-reminder');

    Route::get('/barberos', [AdminBarberController::class, 'index'])->name('admin.barbers.index');
    Route::post('/barberos', [AdminBarberController::class, 'store'])->name('admin.barbers.store');
    Route::delete('/barberos/{barber}', [AdminBarberController::class, 'destroy'])->name('admin.barbers.destroy');

    Route::get('/servicios', [AdminServiceController::class, 'index'])->name('admin.services.index');
    Route::post('/servicios', [AdminServiceController::class, 'store'])->name('admin.services.store');
    Route::delete('/servicios/{service}', [AdminServiceController::class, 'destroy'])->name('admin.services.destroy');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Ejemplo: Reddit Tech Feed
Route::view('/reddit-feed', 'reddit-feed.index')->name('reddit.feed');
