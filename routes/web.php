<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\SummaryController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', [ContactController::class, 'create'])->name('contact');

Route::get('/skills', function () {
    return view('skills');
});

Route::get('/summary', [SummaryController::class, 'index'])->name('summary');

Route::get('/login', [AuthController::class, 'showLogin'])->name('show.login');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function() {
    Route::get('/admin/home', function () {
        return view('admin-home');
    })->name('admin-home');
    Route::resource('admin/contacts', ContactController::class);
    Route::resource('admin/experiences', ExperienceController::class);
    // Route::resource('admin/educations', [EducationController::class. 'create'])->name('admin-education');
    Route::resource('admin/educations', EducationController::class);
});
