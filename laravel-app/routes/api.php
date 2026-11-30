<?php

use App\Models\Course;
use Illuminate\Support\Facades\Route;

Route::get('/courses', function () {
    return Course::query()->orderBy('code')->get();
})->name('api.courses.index');
