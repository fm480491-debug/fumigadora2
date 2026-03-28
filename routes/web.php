<?php

use App\Http\Controllers\ServicioController;
use App\Http\Controllers\AuthController;

Route::get('/', [ServicioController::class, 'index']);
Route::post('/guardar', [ServicioController::class, 'store']);
Route::get('/admin', [ServicioController::class, 'admin']);
Route::get('/editar/{id}', [ServicioController::class, 'edit']);
Route::post('/actualizar/{id}', [ServicioController::class, 'update']);
Route::get('/reporte/servicios', [ServicioController::class, 'reporteServicios']);
Route::get('/reporte/plagas', [ServicioController::class, 'reportePlagas']);
Route::get('/reporte/clientes', [ServicioController::class, 'reporteClientes']);
Route::get('/agenda', [ServicioController::class, 'agenda']);
Route::post('/guardar', [ServicioController::class, 'guardar']);
Route::post('/actualizar/{id}', [ServicioController::class, 'actualizar']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/admin', [AuthController::class, 'dashboard'])->middleware('auth');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');