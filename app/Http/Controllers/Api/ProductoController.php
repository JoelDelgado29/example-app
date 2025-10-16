<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Producto;
use Illuminate\Http\Response;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //consultar todos los registros que existen en la tabla categorias
        return Producto::query()
        ->withCount('productos')
        ->OrdeBy('id','desc')
        ->paginate(10);
    }
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       //validar la data que nos envia el cliente
        $data = $request->validate([
            'categoria_id' => 'required|exists:categorias,id',
            'nombre' => 'required|string|max:255|unique:productos,nombre',
            'sku' => 'required|string|max:50|unique:productos,sku',
            'precio' => 'required|numeric|decimal:2|min:0',
            'stock' => 'required|integer|min:0',
            'activo' => 'boolean'
       
        ]); 
        //Para agregar un registro en la base de datos
        $producto =Producto::create($data);

        //Devuelve la respuesta
        return response()->json($producto, Response::HTTP_CREATE);

    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $prodcuto)
    {
        return response()->json($producto);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        $data = $request->validate([ 
         'categoria_id' => 'sometimes|required|exists:categorias,id',
        'nombre' => 'sometimes|required|string|max:255|unique:productos,nombre,' . $producto->id,
        'sku' => 'sometimes|required|string|max:50|unique:productos,sku,' . $producto->id,
        'precio' => 'sometimes|required|numeric|decimal:2|min:0',
        'stock' => 'sometimes|required|integer|min:0',
        'activo' => 'sometimes|boolean',   

        ]);

        $producto->update($data);
        return response()->json($producto);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        //Elimina el producto
        $producto->delete();

        //Sin contenido exitoso
        return response()->json(null, \Illuminate\Http\Response::HTTP_NO_CONTENT);
    }
}
