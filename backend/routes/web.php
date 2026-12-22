<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // Route::view('/dashboard', 'dashboard')->name('dashboard');

    Route::resource('courses', CourseController::class);

});


// Route::patch('/courses/{id}/restore', [CourseController::class, 'restore'])
//     ->name('courses.restore');

// Route::view('/docs', 'scribe.index');