<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;

/**
 * Controlador del catálogo de productos (vista del cliente).
 */
class CatalogoController extends Controller
{
    /**
     * Muestra el catálogo de productos.
     * Parámetros GET opcionales (se pueden combinar):
     *   ?buscar=texto       -> busca por nombre del producto
     *   ?categorias[]=ID    -> una o varias categorías
     *   ?precio_min=NUMERO  -> precio mínimo
     */
    public function index(Request $request)
    {
        // Categorías activas para el panel de filtros, en orden alfabético
        $categorias = Categoria::where('activa', true)
            ->orderBy('nombre')
            ->get();

        // Texto buscado, sin espacios sobrantes
        $buscar = trim((string) $request->query('buscar', ''));

        // Ids de las categorías marcadas (convertidos a número por seguridad)
        $categoriasSel = array_map('intval', (array) $request->query('categorias', []));

        // Precio mínimo elegido (0 significa "todos los precios")
        $precioMin = (int) $request->query('precio_min', 0);

        // Solo productos activos cuya categoría también esté activa.
        // Cada filtro se aplica únicamente si el cliente lo usó.
        $productos = Producto::with('categoria')
            ->where('activo', true)
            ->whereHas('categoria', fn ($q) => $q->where('activa', true))
            ->when($buscar !== '', fn ($q) => $q->where('nombre', 'like', "%{$buscar}%"))
            ->when(! empty($categoriasSel), fn ($q) => $q->whereIn('categoria_id', $categoriasSel))
            ->when($precioMin > 0, fn ($q) => $q->where('precio', '>=', $precioMin))
            ->orderBy('nombre')
            ->get();

        return view('catalogo', compact('categorias', 'productos', 'buscar', 'categoriasSel', 'precioMin'));
    }
}