<?php

namespace App\Http\Controllers\Estudiante;

use App\Models\Estudiante;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index(Request $request) {

        $estudiantes = Estudiante::get();

        return $estudiantes;
    }

    public function store(Request $request) {


        return $request->all();

        $estudiante = Estudiante::create($request->all());

        return $estudiante;
    }
}
