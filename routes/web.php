<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;


Route::get('/', function () {
    return view('welcome');
});

// route viết ở đây
Route::get('/students', [StudentController::class, 'index']);
