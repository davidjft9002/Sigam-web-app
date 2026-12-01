<?php

namespace App\Http\Controllers;

use App\Models\Categorium;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    private $mensajes = [
        'required' => 'El campo :attribute es obligatorio.',
        'max' => 'El campo :attribute no puede tener mas de :max caracteres.',
        'unique' => 'Ya existe una categoria con ese nombre.',
        'in' => 'El valor elegido en :attribute no es valido.',
    ];

    private $nombres = [
        'nombre_categoria' => 'nombre',
        'descripcion_categoria' => 'descripcion',
        'estado' => 'estado',
    ];

    public function index()
    {
        $categorias = Categorium::withCount('productos')->orderBy('nombre_categoria')->get();

        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre_categoria' => ['required', 'string', 'max:50', 'unique:categoria,nombre_categoria'],
            'descripcion_categoria' => ['nullable', 'string', 'max:200'],
            'estado' => ['required', 'in:Activo,Inactivo'],
        ], $this->mensajes, $this->nombres);

        Categorium::create($datos);

        return redirect()->route('categorias.index')
            ->with('exito', 'Categoria registrada correctamente.');
    }

    public function edit(Categorium $categoria)
    {
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, Categorium $categoria)
    {
        $datos = $request->validate([
            'nombre_categoria' => ['required', 'string', 'max:50',
                Rule::unique('categoria', 'nombre_categoria')->ignore($categoria->id_categoria, 'id_categoria')],
            'descripcion_categoria' => ['nullable', 'string', 'max:200'],
            'estado' => ['required', 'in:Activo,Inactivo'],
        ], $this->mensajes, $this->nombres);

        $categoria->update($datos);

        return redirect()->route('categorias.index')
            ->with('exito', 'Categoria actualizada correctamente.');
    }

    public function destroy(Categorium $categoria)
    {
        try {
            $categoria->delete();
        } catch (QueryException $e) {
            return redirect()->route('categorias.index')
                ->with('error', 'No se puede eliminar esta categoria porque tiene productos. Puedes cambiar su estado a Inactivo.');
        }

        return redirect()->route('categorias.index')
            ->with('exito', 'Categoria eliminada correctamente.');
    }
}