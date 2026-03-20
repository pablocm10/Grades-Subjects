<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Grade;
use Illuminate\Http\Request;

class GradeController extends Controller {
    // Listar materias
    public function index() {
        $subjects = Subject::all();
        return view('subjects.index', compact('subjects'));
    }

    // Guardar nueva materia
    public function storeSubject(Request $request) {
        Subject::create($request->all());
        return back();
    }

    // Ver detalle de materia y sus notas
    public function show(Subject $subject) {
        return view('subjects.show', compact('subject'));
    }

    // Guardar nota
    public function storeGrade(Request $request, Subject $subject) {
        $subject->grades()->create($request->all());
        return back();
    }
    
    // Eliminar nota
    public function destroyGrade(Grade $grade) {
        $grade->delete();
        return back();
    }
}