<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;

Route::get('/', function () {
    return redirect()->route('courses.index'); // redirect to courses list
});

// Resource route for courses
Route::resource('courses', CourseController::class);

// Nested resource route for lessons under courses
Route::resource('courses.lessons', LessonController::class);
