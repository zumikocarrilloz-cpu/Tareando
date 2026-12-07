<?php

use App\Http\Controllers\AutenticacionControlador;
use App\Http\Controllers\ComentarioProyectoControlador;
use App\Http\Controllers\PanelControlador;
use App\Http\Controllers\ProyectoControlador;
use App\Http\Controllers\TareaControlador;
use App\Http\Controllers\UsuarioControlador;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/ingresar', [AutenticacionControlador::class, 'mostrarIngreso'])->name('ingreso');
    Route::post('/ingresar', [AutenticacionControlador::class, 'ingresar'])->name('ingreso.intentar');

    Route::get('/registro', [AutenticacionControlador::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [AutenticacionControlador::class, 'registrar'])->name('registro.guardar');
});

Route::middleware('auth')->group(function () {
    Route::post('/salir', [AutenticacionControlador::class, 'salir'])->name('salir');

    Route::get('/', [PanelControlador::class, 'inicio'])->name('panel');

    Route::prefix('/usuarios')->name('usuarios.')->group(function () {
        Route::get('/', [UsuarioControlador::class, 'indice'])->name('indice');
        Route::get('/crear', [UsuarioControlador::class, 'crear'])->name('crear');
        Route::post('/', [UsuarioControlador::class, 'guardar'])->name('guardar');
        Route::get('/{usuario}', [UsuarioControlador::class, 'mostrar'])->name('mostrar');
        Route::get('/{usuario}/editar', [UsuarioControlador::class, 'editar'])->name('editar');
        Route::put('/{usuario}', [UsuarioControlador::class, 'actualizar'])->name('actualizar');
        Route::delete('/{usuario}', [UsuarioControlador::class, 'eliminar'])->name('eliminar');
    });

    Route::prefix('/proyectos')->name('proyectos.')->group(function () {
        Route::get('/', [ProyectoControlador::class, 'indice'])->name('indice');
        Route::get('/crear', [ProyectoControlador::class, 'crear'])->name('crear');
        Route::post('/', [ProyectoControlador::class, 'guardar'])->name('guardar');
        Route::get('/{proyecto}', [ProyectoControlador::class, 'mostrar'])->name('mostrar');
        Route::get('/{proyecto}/editar', [ProyectoControlador::class, 'editar'])->name('editar');
        Route::put('/{proyecto}', [ProyectoControlador::class, 'actualizar'])->name('actualizar');
        Route::delete('/{proyecto}', [ProyectoControlador::class, 'eliminar'])->name('eliminar');

        Route::get('/{proyecto}/historial', [ProyectoControlador::class, 'historial'])->name('historial');
        Route::post('/{proyecto}/colaboradores', [ProyectoControlador::class, 'agregarColaborador'])->name('colaboradores.agregar');
        Route::delete('/{proyecto}/colaboradores/{colaborador}', [ProyectoControlador::class, 'eliminarColaborador'])->name('colaboradores.eliminar');

        Route::prefix('/{proyecto}/tareas')->name('tareas.')->group(function () {
            Route::get('/crear', [TareaControlador::class, 'crear'])->name('crear');
            Route::post('/', [TareaControlador::class, 'guardar'])->name('guardar');
            Route::get('/{tarea}', [TareaControlador::class, 'mostrar'])->name('mostrar');
            Route::get('/{tarea}/editar', [TareaControlador::class, 'editar'])->name('editar');
            Route::put('/{tarea}', [TareaControlador::class, 'actualizar'])->name('actualizar');
            Route::patch('/{tarea}/estado', [TareaControlador::class, 'cambiarEstado'])->name('estado');
            Route::patch('/{tarea}/autoasignar', [TareaControlador::class, 'autoasignar'])->name('autoasignar');
            Route::delete('/{tarea}', [TareaControlador::class, 'eliminar'])->name('eliminar');
        });

        Route::post('/{proyecto}/comentarios', [ComentarioProyectoControlador::class, 'guardar'])->name('comentarios.guardar');
        Route::delete('/{proyecto}/comentarios/{comentario}', [ComentarioProyectoControlador::class, 'eliminar'])->name('comentarios.eliminar');
    });
});
