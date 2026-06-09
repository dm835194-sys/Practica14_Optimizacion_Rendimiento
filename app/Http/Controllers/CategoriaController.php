<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Http\Resources\CategoriaResource;
use App\Http\Resources\ProductoResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache; // <-- Aquí está la importación de Cache

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Cache::remember busca 'categorias.todas'. Si no existe, ejecuta la función y lo guarda por 3600 seg (1 hora).
        $categorias = Cache::remember('categorias.todas', 3600, function () {
            // Guardamos en caché las categorías incluyendo sus productos (Eager Loading)
            return Categoria::with('productos')->get();
        });

        // Retornamos los datos cacheados a través del Resource
        return CategoriaResource::collection($categorias);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Aquí iría tu lógica de creación: $categoria = Categoria::create($request->all());

        Cache::forget('categorias.todas'); // <-- Limpiamos la caché
        
        // 2. Aquí iría tu return
        // return new CategoriaResource($categoria);
    }

    /**
     * Display the specified resource.
     */
    public function show(Categoria $categoria)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categoria $categoria)
    {
        // 1. Aquí iría tu lógica de actualización: $categoria->update($request->all());

        Cache::forget('categorias.todas'); // <-- Limpiamos la caché
        
        // 2. Aquí iría tu return
        // return new CategoriaResource($categoria);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categoria)
    {
        // 1. Aquí iría tu lógica de eliminación: $categoria->delete();

        Cache::forget('categorias.todas'); // <-- Limpiamos la caché
        
        // 2. Aquí iría tu return
        // return response()->json(null, 204);
    }

    /**
     * Filtra y devuelve solo los productos de la categoría seleccionada
     */
    public function productos(Categoria $categoria) 
    {
        return ProductoResource::collection($categoria->productos()->with('categoria')->get());
    }
}