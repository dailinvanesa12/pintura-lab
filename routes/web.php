<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\InicioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/inicio', [InicioController::class, 'index'])->name('inicio');
// ---- Módulo: Catálogo de productos (vista del cliente) ----
// GET: muestra los productos; admite ?categoria=ID para filtrar
Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo.index');

// ---- Módulo: Administración de categorías ----
// GET: consultar / mostrar formularios
Route::get('/categorias', [CategoriaController::class, 'index'])->name('categorias.index');
Route::get('/categorias/crear', [CategoriaController::class, 'create'])->name('categorias.create');
Route::get('/categorias/{categoria}/editar', [CategoriaController::class, 'edit'])->name('categorias.edit');

// POST: enviar formularios (crear, actualizar y eliminar)
Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
Route::put('/categorias/{categoria}', [CategoriaController::class, 'update'])->name('categorias.update');
Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');