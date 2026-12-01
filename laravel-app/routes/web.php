<?php

use App\Http\Controllers\Admin\AdminCourseController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Admin\AdminStaffController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfileController;
use App\Models\Course;
use App\Models\Staff;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');

Route::get('/staff', function () {
    return view('pages.staff', [
        'staff' => Staff::query()->orderBy('name')->get(),
    ]);
})->name('staff.index');

Route::get('/courses', function () {
    return view('pages.courses', [
        'courses' => Course::query()->orderBy('code')->get(),
    ]);
})->name('courses.index');

Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::view('/admissions', 'pages.admissions')->name('admissions');
Route::view('/social-media', 'pages.social')->name('social');
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'staff'])
    ->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');
        Route::resource('courses', AdminCourseController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('staff', AdminStaffController::class)
            ->only(['index', 'store', 'destroy']);
        Route::get('/messages', [AdminMessageController::class, 'index'])->name('messages.index');
    });

Route::get('/dashboard', function () {
    if (auth()->user()->is_staff) {
        return redirect()->route('admin.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
