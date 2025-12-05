<?php

use App\Http\Controllers\AsignaturaController;

Route::get('/asignaturas/crear', [AsignaturaController::class, 'crear']);
Route::get('/asignaturas/listar', [AsignaturaController::class, 'listar']);

Route::get('/asignaturas', function () {
    $asignaturas = \App\Models\Asignatura::all();
    return view('asignaturas.index', compact('asignaturas'));
});
