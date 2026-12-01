<?php

namespace App\Http\Controllers;

use App\Models\OrdenProduccion;
use App\Models\Pedido;
use App\Models\Usuario;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrdenProduccionController extends Controller
{
    private $mensajes = [
        'required' => 'El campo :attribute es obligatorio.',
        'exists' => 'El :attribute elegido no es valido.',
        'in' => 'El valor elegido en :attribute no es valido.',
        'max' => 'El campo :attribute no puede tener mas de :max caracteres.',
    ];

    private $nombres = [
        'id_pedido' => 'pedido',
        'id_usuario' => 'operario',
        'estado_orden' => 'estado',
        'observaciones' => 'observaciones',
    ];

    public function index()
    {
        $ordenes = OrdenProduccion::with(['pedido.cotizacion.cliente.persona', 'usuario'])
            ->orderByDesc('id_orden_produccion')
            ->get();

        return view('ordenes.index', compact('ordenes'));
    }

    public function create()
    {
        // Solo pedidos que aun no se han entregado
        $pedidos = Pedido::with('cotizacion.cliente.persona')
            ->where('estado_pedido', '!=', 'Entregado')
            ->orderByDesc('id_pedido')
            ->get();

        $operarios = $this->operarios();

        return view('ordenes.create', compact('pedidos', 'operarios'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'id_pedido' => ['required',
                Rule::exists('pedido', 'id_pedido')->whereNot('estado_pedido', 'Entregado')],
            'id_usuario' => ['required', 'exists:usuario,id_usuario'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ], $this->mensajes, $this->nombres);

        $datos['estado_orden'] = 'Pendiente';

        OrdenProduccion::create($datos);

        return redirect()->route('ordenes.index')
            ->with('exito', 'Orden de produccion creada correctamente.');
    }

    public function edit(OrdenProduccion $orden)
    {
        $operarios = $this->operarios();

        return view('ordenes.edit', compact('orden', 'operarios'));
    }

    public function update(Request $request, OrdenProduccion $orden)
    {
        $datos = $request->validate([
            'id_usuario' => ['required', 'exists:usuario,id_usuario'],
            'estado_orden' => ['required', 'in:Pendiente,En proceso,Finalizada'],
            'observaciones' => ['nullable', 'string', 'max:500'],
        ], $this->mensajes, $this->nombres);

        // Las fechas de inicio y fin las pone sola la base de datos (trigger)
        $orden->update($datos);

        return redirect()->route('ordenes.index')
            ->with('exito', 'Orden de produccion actualizada correctamente.');
    }

    public function destroy(OrdenProduccion $orden)
    {
        try {
            $orden->delete();
        } catch (QueryException $e) {
            return redirect()->route('ordenes.index')
                ->with('error', 'No se puede eliminar esta orden porque ya tiene actividades, consumos o movimientos registrados.');
        }

        return redirect()->route('ordenes.index')
            ->with('exito', 'Orden de produccion eliminada correctamente.');
    }

    private function operarios()
    {
        return Usuario::with('empleado.persona')
            ->where('estado_usuario', 'Activo')
            ->whereHas('empleado', function ($consulta) {
                $consulta->where('cargo', 'Operario de Produccion');
            })
            ->orderBy('nombre_usuario')
            ->get();
    }
}