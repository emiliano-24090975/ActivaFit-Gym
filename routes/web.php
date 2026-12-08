<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\RecepcionistaController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\AdminController;

// Autenticación
Route::get('/', [AuthController::class, 'mostrarLogin'])->name('login');
Route::post('/login', [AuthController::class, 'verificarAcceso'])->name('login.verificar');
Route::match(['get', 'post'], '/logout', [AuthController::class, 'cerrarSesion'])->name('logout');

// Módulo Cliente
Route::get('/catalogo', [ClienteController::class, 'dashboard'])->name('cliente.dashboard');
Route::post('/reservar', [ClienteController::class, 'reservarClase'])->name('cliente.reservar');
Route::post('/cancelar-reserva', [ClienteController::class, 'cancelarReserva'])->name('cliente.cancelar');
Route::post('/cliente/asesorias/registrar', [ClienteController::class, 'registrarAsesoria'])->name('cliente.registrar_asesoria');

// Módulo Recepcionista
Route::get('/recepcion', [RecepcionistaController::class, 'dashboard'])->name('recepcionista.dashboard');
Route::post('/registrar-cliente', [RecepcionistaController::class, 'registrarCliente'])->name('recepcionista.registrar_cliente');
Route::post('/actualizar-cliente', [RecepcionistaController::class, 'actualizarCliente'])->name('recepcionista.actualizar_cliente');
Route::post('/eliminar-cliente', [RecepcionistaController::class, 'eliminarCliente'])->name('recepcionista.eliminar_cliente');
Route::post('/recepcionista/pagos/registrar', [RecepcionistaController::class, 'registrarPago'])->name('recepcionista.registrar_pago');
Route::post('/recepcionista/pagos/corregir', [RecepcionistaController::class, 'corregirPago'])->name('recepcionista.corregir_pago');
Route::post('/recepcionista/pagos/anular', [RecepcionistaController::class, 'anularPago'])->name('recepcionista.anular_pago');
Route::post('/recepcionista/asistencias/registrar', [RecepcionistaController::class, 'registrarAsistencia'])->name('recepcionista.registrar_asistencia');

// Módulo Instructor
Route::get('/instructor', [InstructorController::class, 'dashboard'])->name('instructor.dashboard');
Route::post('/instructor/solicitar-cambio', [InstructorController::class, 'solicitarCambio'])->name('instructor.solicitar_cambio');
Route::post('/instructor/asesorias/actualizar', [InstructorController::class, 'actualizarAsesoria'])->name('instructor.actualizar_asesoria');

// Módulo Administrador
Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::post('/admin/responder-solicitud', [AdminController::class, 'responderSolicitud'])->name('admin.responder_solicitud');
Route::get('/admin/exportar-excel', [AdminController::class, 'descargarReporteExcel'])->name('admin.exportar_excel');
Route::post('/admin/membresias/registrar', [AdminController::class, 'registrarMembresia'])->name('admin.registrar_membresia');
Route::post('/admin/membresias/modificar', [AdminController::class, 'modificarMembresia'])->name('admin.modificar_membresia');
Route::post('/admin/clases/registrar', [AdminController::class, 'registrarClase'])->name('admin.registrar_clase');
Route::post('/admin/clases/modificar-horario', [AdminController::class, 'modificarHorarioClase'])->name('admin.modificar_horario_clase');
Route::get('/admin/pagos/exportar-xlsx', [AdminController::class, 'exportarPagosXlsx'])->name('admin.exportar_pagos_xlsx');

require __DIR__.'/settings.php';