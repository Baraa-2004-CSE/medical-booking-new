<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AdminController::class, 'index'])->name('admin.index');

// Routes الحجوزات
Route::get('/admin/bookings', [AdminController::class, 'bookings'])->name('admin.bookings');
Route::post('/admin/bookings/store', [AdminController::class, 'storeBooking'])->name('admin.bookings.store');
Route::get('/admin/bookings/delete/{id}', [AdminController::class, 'deleteBooking'])->name('admin.bookings.delete');

// Routes فريق التمريض
Route::get('/admin/team', [AdminController::class, 'team'])->name('admin.team');
Route::post('/admin/team/store', [AdminController::class, 'storeTeam'])->name('admin.team.store');
Route::get('/admin/team/delete/{id}', [AdminController::class, 'deleteTeam'])->name('admin.team.delete');

// Routes آراء العملاء
Route::get('/admin/testimonials', [AdminController::class, 'testimonials'])->name('admin.testimonials');
Route::post('/admin/testimonials/store', [AdminController::class, 'storeTestimonial'])->name('admin.testimonials.store');
Route::get('/admin/testimonials/toggle/{id}', [AdminController::class, 'toggleTestimonial'])->name('admin.testimonials.toggle');
Route::get('/admin/testimonials/delete/{id}', [AdminController::class, 'deleteTestimonial'])->name('admin.testimonials.delete');
