<?php

use App\Models\Estudiante;
use App\Http\Controllers\Estudiante\EstudianteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {

    //$estudiante = Estudiante::get();
    //return $estudiante;


    /*$estudiante = new Estudiante();

    $estudiante->codigo = '100';
    $estudiante->nombres = 'Gimber';
    $estudiante->apellidos = 'Mendoza';
    $estudiante->dni = '27364758';

    $estudiante->save();*/

    //return $estudiante;

    //return view('welcome');
});

Route::get('/bienvenidos', function() {

    return 'Hola!';
});

Route::get('/ejemplo', function() {

    return view('ejemplo.prueba');
});


//Route::get('/estudiantes', [EstudianteController::class, 'index'])->name('estudiantes.index');
//Route::post('/estudiantes', [EstudianteController::class, 'store'])->name('estudiantes.store');
//Route::resource('/estudiantes', EstudianteController::class);