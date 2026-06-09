<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use App\Http\Resources\ProductoResource; // <-- Aquí está la nueva importación
use Illuminate\Support\Facades\Storage; // <-- Importación necesaria para borrar imágenes
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest; // <-- Importamos el Form Request para actualizar
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // <-- 1. Agregamos esta línea aquí arriba
use OpenApi\Attributes as OA;

class ProductoController extends Controller
{
    use AuthorizesRequests; // <-- 2. Agregamos el trait dentro de la clase

    #[OA\Get(
        path: "/api/v1/productos",
        summary: "Listar todos los productos",
        tags: ["Productos"]
    )]
    #[OA\Response(response: 200, description: "Lista paginada de productos")]
    public function index(Request $request) 
    {
        $productos = Producto::with('categoria')
            ->buscar($request->busqueda) // Aplica el scope de búsqueda
            ->deCategoria($request->categoria_id) // Aplica el scope de categoría
            ->rangoPrecio($request->precio_min, $request->precio_max) // Aplica el scope de precio
            ->orderBy($request->get('orden', 'id'), $request->get('dir', 'desc')) // Ordenamiento dinámico
            ->paginate($request->get('por_pagina', 15)); // Pagina de 15 en 15 por defecto

        // Retornamos usando el Resource para mantener el formato de la URL de las imágenes y categorías anidadas
        return ProductoResource::collection($productos);
    }

    #[OA\Post(
        path: "/api/v1/productos",
        summary: "Crear un nuevo producto",
        tags: ["Productos"]
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            required: ["nombre", "precio", "stock", "categoria_id"],
            properties: [
                new OA\Property(property: "nombre", type: "string", example: "Laptop Gamer"),
                new OA\Property(property: "descripcion", type: "string", example: "Potente laptop de 16GB RAM"),
                new OA\Property(property: "precio", type: "number", format: "float", example: 15000.50),
                new OA\Property(property: "stock", type: "integer", example: 10),
                new OA\Property(property: "categoria_id", type: "integer", example: 1)
            ]
        )
    )]
    #[OA\Response(response: 201, description: "Producto creado exitosamente")]
    #[OA\Response(response: 422, description: "Error de validación en los campos")]
    public function store(StoreProductoRequest $request) 
    {
        $this->authorize('create', Producto::class); // Protege la creación

        // 1. La validación ya ocurrió en StoreProductoRequest

        // 2. Extraemos todos los datos excepto el archivo de imagen
        $data = $request->except('imagen'); 

        // 3. Verificamos si la petición incluye un archivo llamado 'imagen'
        if ($request->hasFile('imagen')) { 
            // Guardamos la imagen en storage/app/public/productos
            $data['imagen'] = $request->file('imagen')->store('productos', 'public'); 
        }

        // 4. Creamos el producto y lo retornamos usando el Resource
        $producto = Producto::create($data);
        return new ProductoResource($producto); 
    }

    #[OA\Get(
        path: "/api/v1/productos/{id}",
        summary: "Obtener un producto específico",
        tags: ["Productos"]
    )]
    #[OA\Parameter(
        name: "id",
        in: "path",
        required: true,
        description: "ID del producto",
        schema: new OA\Schema(type: "integer")
    )]
    #[OA\Response(response: 200, description: "Detalles del producto")]
    #[OA\Response(response: 404, description: "Producto no encontrado")]
    public function show($id)
    {
        $producto = Producto::findOrFail($id);
        return new ProductoResource($producto); // Aplica el mismo filtro
    }

    #[OA\Put(
        path: "/api/v1/productos/{id}",
        summary: "Actualizar un producto existente",
        tags: ["Productos"]
    )]
    #[OA\Parameter(
        name: "id",
        in: "path",
        required: true,
        description: "ID del producto a actualizar",
        schema: new OA\Schema(type: "integer")
    )]
    #[OA\RequestBody(
        required: true,
        content: new OA\JsonContent(
            properties: [
                new OA\Property(property: "precio", type: "number", format: "float", example: 14500.00),
                new OA\Property(property: "stock", type: "integer", example: 5)
            ]
        )
    )]
    #[OA\Response(response: 200, description: "Producto actualizado correctamente")]
    #[OA\Response(response: 404, description: "Producto no encontrado")]
    public function update(UpdateProductoRequest $request, $id) // <-- Usamos UpdateProductoRequest
    {
        $producto = Producto::findOrFail($id);
        $this->authorize('update', $producto); // Protege la edición

        // La validación ya ocurrió en UpdateProductoRequest

        $data = $request->except('imagen');

        // Si el usuario subió una nueva imagen
        if ($request->hasFile('imagen')) {
            // Borramos la imagen anterior si es que tenía una
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }
            // Guardamos la nueva
            $data['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        $producto->update($data);

        return new ProductoResource($producto);
    }

    #[OA\Delete(
        path: "/api/v1/productos/{id}",
        summary: "Eliminar un producto",
        tags: ["Productos"]
    )]
    #[OA\Parameter(
        name: "id",
        in: "path",
        required: true,
        description: "ID del producto a eliminar",
        schema: new OA\Schema(type: "integer")
    )]
    #[OA\Response(response: 200, description: "Producto eliminado")]
    #[OA\Response(response: 404, description: "Producto no encontrado")]
    public function destroy(string $id)
    {
        $producto = Producto::findOrFail($id);
        $this->authorize('delete', $producto); // Protege la eliminación

        $producto->delete();
        return response()->json(null, 204); // 204 No Content
    }
}