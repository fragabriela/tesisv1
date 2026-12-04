<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\SeguimientoTesis;
use App\Models\Tesis;
use App\Models\Tutor;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SeguimientoTesisController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $canManage = $user->hasRole(['administrador', 'coordinador']);
        $tesisQuery = Tesis::with(['alumno', 'tutor']);
        $alumnosQuery = Alumno::query();
        $tutoresQuery = Tutor::query();

        if ($user->hasRole('tutor')) {
            abort_unless($user->tutor, 403, 'El usuario no está asociado a un registro de tutor.');
            $tutorId = $user->tutor->id;
            $tesisQuery->where('tutor_id', $tutorId);
            $alumnosQuery->whereHas('tesis', fn ($query) => $query->where('tutor_id', $tutorId));
            $tutoresQuery->whereKey($tutorId);
        } elseif ($user->hasRole('alumno')) {
            abort_unless($user->alumno, 403, 'El usuario no está asociado a un registro de alumno.');
            $alumnoId = $user->alumno->id;
            $tesisQuery->where('alumno_id', $alumnoId);
            $alumnosQuery->whereKey($alumnoId);
            $tutoresQuery->whereHas('tesis', fn ($query) => $query->where('alumno_id', $alumnoId));
        }

        return view('seguimientos.index', [
            'tesis' => $tesisQuery->orderBy('titulo')->get(),
            'alumnos' => $alumnosQuery->orderBy('apellido')->orderBy('nombre')->get(),
            'tutores' => $tutoresQuery->orderBy('apellido')->orderBy('nombre')->get(),
            'etapas' => SeguimientoTesis::ETAPAS,
            'estados' => SeguimientoTesis::ESTADOS,
            'canManage' => $canManage,
        ]);
    }

    public function events(Request $request)
    {
        $request->validate([
            'alumno_id' => 'nullable|integer|exists:alumnos,id',
            'tutor_id' => 'nullable|integer|exists:tutores,id',
            'etapa' => ['nullable', Rule::in(array_keys(SeguimientoTesis::ETAPAS))],
        ]);

        $query = SeguimientoTesis::with(['tesis.alumno', 'tesis.tutor', 'creador'])->whereHas('tesis');
        if (auth()->user()->hasRole('tutor')) {
            abort_unless(auth()->user()->tutor, 403);
            $query->whereHas('tesis', fn ($tesis) => $tesis->where('tutor_id', auth()->user()->tutor->id));
        } elseif (auth()->user()->hasRole('alumno')) {
            abort_unless(auth()->user()->alumno, 403);
            $query->whereHas('tesis', fn ($tesis) => $tesis->where('alumno_id', auth()->user()->alumno->id));
        }
        $query->when($request->alumno_id, fn ($q, $id) => $q->whereHas('tesis', fn ($t) => $t->where('alumno_id', $id)));
        $query->when($request->tutor_id, fn ($q, $id) => $q->whereHas('tesis', fn ($t) => $t->where('tutor_id', $id)));
        $query->when($request->etapa, fn ($q, $etapa) => $q->where('etapa', $etapa));
        $query->when($request->start, fn ($q, $start) => $q->whereDate('fecha', '>=', $start));
        $query->when($request->end, fn ($q, $end) => $q->whereDate('fecha', '<', $end));

        $colors = ['pendiente' => '#f39c12', 'en_proceso' => '#17a2b8', 'finalizada' => '#28a745'];

        return response()->json($query->orderBy('fecha')->get()->map(fn ($item) => [
            'id' => $item->id,
            'title' => (SeguimientoTesis::ETAPAS[$item->etapa] ?? $item->etapa).' · '.$item->tesis->alumno->full_name,
            'start' => $item->fecha->format('Y-m-d'),
            'allDay' => true,
            'color' => $colors[$item->estado] ?? '#6c757d',
            'extendedProps' => [
                'tesis_id' => $item->tesis_id,
                'etapa_key' => $item->etapa,
                'estado_key' => $item->estado,
                'fecha' => $item->fecha->format('Y-m-d'),
                'tesis' => $item->tesis->titulo,
                'alumno' => $item->tesis->alumno->full_name,
                'tutor' => $item->tesis->tutor->full_name,
                'etapa' => SeguimientoTesis::ETAPAS[$item->etapa] ?? $item->etapa,
                'estado' => SeguimientoTesis::ESTADOS[$item->estado] ?? $item->estado,
                'observaciones' => $item->observaciones,
            ],
        ]));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['created_by'] = auth()->id();
        SeguimientoTesis::create($data);

        return back()->with('success', 'Etapa registrada en el historial académico.');
    }

    public function update(Request $request, SeguimientoTesis $seguimiento)
    {
        $seguimiento->update($this->validated($request));
        return back()->with('success', 'Evento de seguimiento actualizado.');
    }

    public function destroy(SeguimientoTesis $seguimiento)
    {
        $seguimiento->delete();
        return back()->with('success', 'Evento de seguimiento eliminado.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'tesis_id' => 'required|exists:tesis,id',
            'etapa' => ['required', Rule::in(array_keys(SeguimientoTesis::ETAPAS))],
            'estado' => ['required', Rule::in(array_keys(SeguimientoTesis::ESTADOS))],
            'fecha' => 'required|date',
            'observaciones' => 'nullable|string|max:3000',
        ]);
    }
}
