<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentsController;
use App\Http\Controllers\SchoolsController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/saludar', function () {
    return view('saludo');
});

//rutas students
Route::get('/students', [StudentsController::class, 'list']);
Route::get('/students/create', [StudentsController::class, 'create']);
Route::post('/students', [StudentsController::class, 'store']);
Route::get('/students/{id}/edit', [StudentsController::class, 'edit']);
Route::put('/students/{id}', [StudentsController::class, 'update']);
Route::get('/students/{id}', [StudentsController::class, 'show']); 

// rutas schools
Route::resource('schools', SchoolsController::class);
