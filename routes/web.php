<?php

use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;

Route::prefix('admin')->name('admin.')->group(function(){
    Route::get('courses', [AdminCourseController::class,'index'])->name('courses.index');
    Route::get('courses/create', [AdminCourseController::class,'create'])->name('courses.create');
    Route::post('courses', [AdminCourseController::class,'store'])->name('courses.store');
    Route::get('courses/{course}/enrollments', [AdminCourseController::class,'enrollments'])->name('courses.enrollments');
});

Route::prefix('student')->name('student.')->group(function(){
    Route::get('courses', [StudentCourseController::class,'index'])->name('courses.index');
    Route::post('courses/{course}/enroll', [StudentCourseController::class,'enroll'])->name('courses.enroll');
});
