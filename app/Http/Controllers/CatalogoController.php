<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CatalogoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Mostrar el catálogo público
    |--------------------------------------------------------------------------
    |
    | Mostramos únicamente productos activos.
    |
    | Cargamos:
    | - Categoría del producto.
    | - Variantes de talla, color y existencia.
    |
    | Conservamos la búsqueda, los filtros,
    | la paginación y la respuesta AJAX.
    |
    */
    public function index(Request $request)
    {
        // Obtener las categorías ordenadas por nombre.
        $categorias = Categoria::orderBy('nombre')->get();

        // Obtener productos activos con sus relaciones.
        $productos = Producto::with([
                'categoria',
                'variantes',
            ])
            ->where('estado', 'activo')

            // Buscar productos por nombre.
            ->when($request->filled('buscar'), function ($query) use ($request) {
                $query->where(
                    'nombre',
                    'like',
                    '%' . $request->buscar . '%'
                );
            })

            // Filtrar productos por categoría.
            ->when($request->filled('categoria'), function ($query) use ($request) {
                $query->where(
                    'categoria_id',
                    $request->categoria
                );
            })

            // Mostrar primero los productos más recientes.
            ->orderBy('id', 'desc')

            // Mantener la paginación original.
            ->paginate(12)
            ->withQueryString();

        /*
         * Respuesta para búsquedas dinámicas con JavaScript.
         *
         * La vista parcial también recibe los productos
         * con sus variantes cargadas.
         */
        if ($request->ajax()) {
            return response()->json([
                'html' => view(
                    'catalogo.partials.productos',
                    compact('productos')
                )->render(),

                'total' => $productos->total(),
            ]);
        }

        // Mostrar la página completa del catálogo.
        return view(
            'catalogo.index',
            compact('productos', 'categorias')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Mostrar los detalles de un producto
    |--------------------------------------------------------------------------
    |
    | Solo permitimos visualizar productos activos.
    */
    public function show(Producto $producto)
    {
        // No permitir visualizar productos inactivos.
        if ($producto->estado !== 'activo') {
            abort(404);
        }

        $producto->load([
            'categoria',
            'variantes',
        ]);

        return view(
            'catalogo.show',
            compact('producto')
        );
    }
}