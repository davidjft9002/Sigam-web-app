<?php

namespace App\Http\Controllers;

use App\Models\OrdenProduccion;
use App\Models\TrazabilidadProduccion;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ActividadController extends Controller
{
    private $mensajes = [
        'required' => 'El campo :attribute es obligatorio.',
        'exists' => 'La :attribute elegida no es valida o ya esta Finalizada.',
        'max' => 'El campo :attribute no puede tener mas de :max caracteres.',
    ];

    private $nombres = [
        'id_orden_produccion' => 'orden de produccion',
        'id_usuario' => 'responsable',
        'actividad' => 'actividad',
        'observacion' => 'observacion',
    ];

    public function index()
    {
        $actividades = TrazabilidadProduccion::with(['orden_produccion', 'usuario'])
            ->orderByDesc('fecha_evento')
            ->get();

        return view('actividades.index', compact('actividades'));
    }

    public function create()
    {
        $ordenes = OrdenProduccion::where('estado_orden', '!=', 'Finalizada')
            ->orderByDesc('id_orden_produccion')
            ->get();

        $usuarios = Usuario::where('estado_usuario', 'Activo')->orderBy('nombre_usuario')->get();

        return view('actividades.create', compact('ordenes', 'usuarios'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'id_orden_produccion' => ['required',
                Rule::exists('orden_produccion', 'id_orden_produccion')->whereNot('estado_orden', 'Finalizada')],
            'id_usuario' => ['required', 'exists:usuario,id_usuario'],
            'actividad' => ['required', 'string', 'max:150'],
            'observacion' => ['nullable', 'string', 'max:200'],
        ], $this->mensajes, $this->nombres);

        TrazabilidadProduccion::create($datos);

        return redirect()->route('actividades.index')
            ->with('exito', 'Actividad registrada correctamente.');
    }

    public function edit(TrazabilidadProduccion $actividad)
    {
        $usuarios = Usuario::where('estado_usuario', 'Activo')->orderBy('nombre_usuario')->get();

        return view('actividades.edit', compact('actividad', 'usuarios'));
    }

    public function update(Request $request, TrazabilidadProduccion $actividad)
    {
        $datos = $request->validate([
            'id_usuario' => ['required', 'exists:usuario,id_usuario'],
            'actividad' => ['required', 'string', 'max:150'],
            'observacion' => ['nullable', 'string', 'max:200'],
        ], $this->mensajes, $this->nombres);

        $actividad->update($datos);

        return redirect()->route('actividades.index')
            ->with('exito', 'Actividad actualizada correctamente.');
    }

    public function destroy(TrazabilidadProduccion $actividad)
    {
        $actividad->delete();

        return redirect()->route('actividades.index')
            ->with('exito', 'Actividad eliminada correctamente.');
    }
}
