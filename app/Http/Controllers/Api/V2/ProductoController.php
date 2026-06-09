<?php

namespace App\Http\Controllers\Api\V2;

// Importamos tu controlador original V1 para heredar de él
use App\Http\Controllers\ProductoController as V1ProductoController;
use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends V1ProductoController 
{
    // Sobreescribimos solo el método index
    public function index(Request $request) 
    {
        // v2: agrega búsqueda full-text con MySQL
        $query = Producto::with('categoria');
        
        if ($request->q) {
            $query->whereFullText(['nombre', 'descripcion'], $request->q);
        }
        
        // Retornamos los productos igual que en v1, pero con la nueva consulta
        return $query->paginate(15);
    }
}