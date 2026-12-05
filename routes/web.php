<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\filmeController;
use App\Http\Controllers\formatoController;
use App\Http\Controllers\vendaController;

Route::get('/', [filmeController::class,'index'])->name('filme.index');
Route::get('/filme/create', [filmeController::class, 'create'])->middleware('auth')->name('filme.create');
Route::get('/filme/edit/{id}',[filmeController::class, 'edit'])->middleware('auth')->name('filme.edit');
Route::get('/filme/{id}', [filmeController::class,'show'])->name('filme.show');
Route::post('/filme/store', [filmeController::class,'store'])->middleware('auth')->name('filme.store');
Route::put('/filme/update/{id}',[filmeController::class, 'update'])->middleware('auth')->name('filme.update');
Route::delete('filme/{id}', [filmeController::class, 'destroy'])->middleware('auth')->name('filme.destroy');

Route::get('/formato',[formatoController::class, 'index'])->middleware('auth')->name('formato.index');
Route::get('/formato/create',[formatoController::class, 'create'])->middleware('auth')->name('formato.create');
Route::get('/formato/edit/{id}',[formatoController::class, 'edit'])->middleware('auth')->name('formato.edit');
Route::get('/formato/{id}/produtos',[formatoController::class, 'indexbyCategory'])->name('formato.products');
Route::post('/formato/store',[formatoController::class, 'store'])->middleware('auth')->name('formato.store');
Route::put('/formato/update/{id}',[formatoController::class, 'update'])->middleware('auth')->name('formato.update');
Route::delete('formato/{id}',[formatoController::class, 'destroy'])->middleware('auth')->name('formato.destroy');

Route::get('/venda', [vendaController::class,'index'])->middleware('auth')->name('venda.index');
Route::post('/venda/store{p_id}', [vendaController::class,'store'])->middleware('auth')->name('venda.store');

Route::get('/dashboard', function () {

require __DIR__.'/auth.php';
});


