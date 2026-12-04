<?php

namespace App\Http\Controllers;

use App\Models\Alumno;

class MisAlumnosController extends Controller
{
    public function index()
    {
        $tutor = auth()->user()->tutor;
        abort_unless($tutor, 403, 'El usuario no está asociado a un registro de tutor.');

        // Include pivot associations and legacy direct thesis assignments while
        // installations migrate to tutor_alumno as their source of truth.
        $alumnos = Alumno::with(['carrera', 'tesis' => fn ($query) => $query
                ->where('tutor_id', $tutor->id)
                ->latest()])
            ->where(function ($query) use ($tutor) {
                $query->whereHas('tutores', fn ($q) => $q->where('tutores.id', $tutor->id))
                    ->orWhereHas('tesis', fn ($q) => $q->where('tutor_id', $tutor->id));
            })
            ->orderBy('apellido')
            ->orderBy('nombre')
            ->get();

        return view('tutores.mis-alumnos', compact('tutor', 'alumnos'));
    }
}
