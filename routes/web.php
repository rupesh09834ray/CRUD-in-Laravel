<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layout');
});


Route::get('/student/index', [StudentController::class, 'index'])->name('student.index');

Route::get('/student/create', [StudentController::class, 'create'])->name('student.create');

Route::post('/student/store', [StudentController::class, 'store'])->name('student.store');

Route::get('/student/edit/{student}', [StudentController::class, 'edit'])->name('student.edit');

Route::put('/student/update/{student}', [StudentController::class, 'update'])->name('student.update');

Route::delete('/student/delete/{student}', [StudentController::class, 'destroy'])->name('student.destroy');


// Route::get('/student/view', function () {
//     return view('student.view');
// });

Route::get('/student', [StudentController::class, 'ind'])->name('student.index');
