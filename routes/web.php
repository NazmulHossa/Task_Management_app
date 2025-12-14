<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;


Route::get('/',[TaskController::class,'index'])->name('tasks.index');
Route::get('/create',[TaskController::class,'create'])->name('tasks.create');
Route::post('/store',[TaskController::class,'store'])->name('tasks.store');
 Route::get('/editPage/{id}',[TaskController::class,'editPage'])->name('tasks.editPage');
Route::put('/update/{id}',[TaskController::class,'update'])->name('tasks.update');
Route::delete('/destroy/{id}',[TaskController::class,'destroy'])->name('tasks.destroy');


// require __DIR__ . '/auth.php';

 Route::get('/test',[TaskController::class,'test']);
