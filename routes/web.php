<?php

use App\Http\Controllers\PrintController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
Route::redirect('/', '/admin/login');

//Print routes
Route::get('/all-task-report', [PrintController::class, 'PrintAllTasks'])->name('all.report');
Route::get('/single-task-report', [PrintController::class, 'PrintSingleTask'])->name('single.report');
