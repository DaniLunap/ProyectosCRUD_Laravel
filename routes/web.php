<?php

use App\Http\Controllers\ProyectoController;
use Illuminate\Support\Facades\Route;



Route::get('/', [ProyectoController::class, 'listar'])->name('proyectos.lista');
Route::get('/proyectos/crear', [ProyectoController::class, 'crear'])->name('proyectos.crear');
Route::post('/proyectos/guardar', [ProyectoController::class, 'guardar'])->name('proyectos.guardar');
Route::get('/proyectos/editar/{id}', [ProyectoController::class, 'editar'])->name('proyectos.editar');
Route::put('/proyectos/actualizar/{id}', [ProyectoController::class, 'actualizar'])->name('proyectos.actualizar');
Route::get('/proyectos/eliminar/{id}', [ProyectoController::class, 'eliminar'])->name('proyectos.eliminar');