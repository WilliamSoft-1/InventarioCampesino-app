<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Categoria;

class ProductoController extends Controller
{
    // GET /api/productos
    public function index()
    {
        return response()->json(
            Producto::with('categoria')->get(),
            200
        );
    }

    // POST /api/productos
    public function store(Request $request)
    {   
        $messages = [
        'categoria_id.exists' => 'La categoría seleccionada no existe.'
        ];
        
        $datos = $request->validate([
            'nombre' => 'required|string|max:255|unique:productos,nombre',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',

            'categoria_id' => [
                'required',
                'integer',
                Rule::exists('categorias', 'id')
            ]
        ],[
                
            'nombre.unique' => 'Ya existe un producto con ese nombre.',
            'categoria_id.exists' => 'La categoría seleccionada no existe.'


        ]);

        $producto = Producto::create($datos);

        return response()->json([
            'message' => 'Producto creado correctamente',
            'data' => $producto->load('categoria')
        ], 201);
    }

    // GET /api/productos/{id}
    public function show($id)
    {
        $producto = Producto::with('categoria')->find($id);

        if (!$producto) {
            return response()->json([
                'message' => 'Producto no encontrado'
            ], 404);
        }

        return response()->json($producto);
    }

    // PUT /api/productos/{id}
    public function update(Request $request, $id)
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json([
                'message' => 'Producto no encontrado'
            ], 404);
        }

        $datos = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);

        $producto->update($datos);

        return response()->json([
            'message' => 'Producto actualizado correctamente',
            'data' => $producto->load('categoria')
        ]);
    }

    // DELETE /api/productos/{id}
    public function destroy($id)
    {
        $producto = Producto::find($id);

        if (!$producto) {
            return response()->json([
                'message' => 'Producto no encontrado'
            ], 404);
        }

        $producto->delete();

        return response()->json([
            'message' => 'Producto eliminado correctamente'
        ]);
    }
}

