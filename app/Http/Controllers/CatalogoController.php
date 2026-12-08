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
     * Permite filtrar por categoría con el parámetro ?categoria=ID (método GET).
     */
    public function index(Request $request)
    {
        // Categorías activas para los botones de filtro, en orden alfabético
        $categorias = Categoria::where('activa', true)
            ->orderBy('nombre')
            ->get();

        // Id de la categoría elegida (0 significa "todas")
        $categoriaId = (int) $request->query('categoria', 0);

        // Solo productos activos cuya categoría también esté activa.
        // Si hay una categoría elegida, se filtra por ella.
        $productos = Producto::with('categoria')
            ->where('activo', true)
            ->whereHas('categoria', fn ($q) => $q->where('activa', true))
            ->when($categoriaId > 0, fn ($q) => $q->where('categoria_id', $categoriaId))
            ->orderBy('nombre')
            ->get();

        return view('catalogo', compact('categorias', 'productos', 'categoriaId'));
    }
}