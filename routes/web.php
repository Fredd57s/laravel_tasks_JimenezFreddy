<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return redirect()->route('tasks.index');
});

/*Route::get('/', function () {
    return view('welcome');
});*/

Route::resource(
    'tasks', TaskController::class
);
Route::post(
    '/tasks/{task}/toggle', [TaskController::class, 'toggle']
    )->name('tasks.toggle');

Route::post(
    '/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle'
);
