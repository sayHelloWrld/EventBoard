<?php

use App\Http\Controllers\EventsController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ReviewsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [EventsController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventsController::class, 'details'])->name('events.details');

Route::post('/reservations/create', [ReservationController::class, 'create'])->name('reservations.create');
Route::post('/reviews/create', [ReviewsController::class, 'create'])->name('reviews.create');