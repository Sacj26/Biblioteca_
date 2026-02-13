<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\libro_controller;

// Listar todos los libros (Index)
Route::get('/', [libro_controller::class, 'listar'])->name('libros.leer');

// Mostrar formulario para crear libro (Create)
Route::get('/libros/crear', [libro_controller::class, 'crear'])->name('libros.crear');

// Guardar nuevo libro (Store)
Route::post('/libros', [libro_controller::class, 'store'])->name('libros.store');

// Ver detalles de un libro (Show)
Route::get('/libros/{libro}', [libro_controller::class, 'show'])->name('libros.detalles');

// Mostrar formulario para editar libro (Edit)
Route::get('/libros/{libro}/editar', [libro_controller::class, 'edit'])->name('libros.edit');

// Actualizar libro (Update)
Route::put('/libros/{libro}', [libro_controller::class, 'update'])->name('libros.update');

// Eliminar libro (Destroy)
Route::delete('/libros/{libro}', [libro_controller::class, 'destroy'])->name('libros.delete');

// Eliminar todos los libros (Destroy All)
Route::delete('/libros', [libro_controller::class, 'destroyAll'])->name('libros.deleteAll');
