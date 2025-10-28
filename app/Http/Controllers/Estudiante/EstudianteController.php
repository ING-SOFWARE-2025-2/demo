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

        $estudiante = Estudiante::create($request->all());

        return $estudiante;
    }

    public function update(Request $request, $id) {

        $estudiante = Estudiante::find($id);

        $estudiante->update($request->all());

        return $estudiante;
    }

    public function destroy($id) {

        $estudiante = Estudiante::find($id);

        $estudiante->delete();

        return 'ok';
    }
}
