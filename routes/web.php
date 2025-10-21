<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Producto_ARA_Controller;

Route::get('/', fn () => redirect()->route('productos.index'));

Route::get('/productos', [Producto_ARA_Controller::class, 'index'])->name('productos.index');
Route::get('/productos/{id}', [Producto_ARA_Controller::class, 'show'])->name('productos.show');
