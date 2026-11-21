<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Producto;
use App\Models\ProductoVariante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CarritoController extends Controller
{
    public function index()
    {
        $carrito = Carrito::with([
            'detalles.producto',
            'detalles.variante'
        ])
            ->where('user_id', auth()->id())
            ->first();

        $total = 0;

        if ($carrito) {
            foreach ($carrito->detalles as $detalle) {
                $total += $detalle->subtotal;
            }
        }

        return view('carrito.index', compact('carrito', 'total'));
    }

    public function agregar(Request $request)
    {
        $validated = $request->validate([
            'producto_id' => 'required|integer|exists:productos,id',
            'variante_id' => 'required|integer|exists:producto_variantes,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($validated) {

            $producto = Producto::whereKey($validated['producto_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($producto->estado !== 'activo') {
                throw ValidationException::withMessages([
                    'producto_id' => 'Este producto no está disponible.'
                ]);
            }

            $variante = ProductoVariante::whereKey($validated['variante_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $variante->producto_id !== (int) $producto->id) {
                throw ValidationException::withMessages([
                    'variante_id' => 'La talla y el color seleccionados no corresponden a este producto.'
                ]);
            }

            if ((int) $variante->existencia < 1) {
                throw ValidationException::withMessages([
                    'variante_id' => 'Esta combinación de talla y color está agotada.'
                ]);
            }

            DB::table('users')
                ->where('id', auth()->id())
                ->lockForUpdate()
                ->first();

            $carrito = Carrito::firstOrCreate([
                'user_id' => auth()->id(),
            ]);

            $carrito = Carrito::whereKey($carrito->id)
                ->lockForUpdate()
                ->firstOrFail();

            $detalle = $carrito->detalles()
                ->where('variante_id', $variante->id)
                ->lockForUpdate()
                ->first();

            $cantidadActual = $detalle
                ? (int) $detalle->cantidad
                : 0;

            $nuevaCantidad = $cantidadActual + (int) $validated['cantidad'];

            if ($nuevaCantidad > (int) $variante->existencia) {
                throw ValidationException::withMessages([
                    'cantidad' => 'Solo hay '
                        . $variante->existencia
                        . ' unidad(es) disponibles de la talla '
                        . $variante->talla
                        . ' y color '
                        . $variante->color
                        . '.'
                ]);
            }

            if ($detalle) {
                $detalle->update([
                    'cantidad' => $nuevaCantidad,
                ]);
            } else {
                $carrito->detalles()->create([
                    'producto_id' => $producto->id,
                    'variante_id' => $variante->id,
                    'cantidad' => (int) $validated['cantidad'],
                ]);
            }

            return redirect()
                ->route('carrito.index')
                ->with(
                    'success',
                    'Producto agregado al carrito correctamente.'
                );

        }, 3);
    }

    public function actualizar(Request $request, $id)
    {
        $validated = $request->validate([
            'cantidad' => 'required|integer|min:1',
        ]);

        return DB::transaction(function () use ($validated, $id) {

            $carrito = Carrito::where('user_id', auth()->id())
                ->firstOrFail();

            $detalleInicial = $carrito->detalles()
                ->whereKey($id)
                ->firstOrFail();

            if (!$detalleInicial->variante_id) {
                throw ValidationException::withMessages([
                    'cantidad' => 'Este artículo no tiene una variante válida. Elimínalo y agrégalo nuevamente.'
                ]);
            }

            $producto = Producto::whereKey($detalleInicial->producto_id)
                ->lockForUpdate()
                ->firstOrFail();

            $variante = ProductoVariante::whereKey($detalleInicial->variante_id)
                ->lockForUpdate()
                ->first();

            if (!$variante) {
                throw ValidationException::withMessages([
                    'cantidad' => 'La variante seleccionada ya no existe.'
                ]);
            }

            $carrito = Carrito::whereKey($carrito->id)
                ->lockForUpdate()
                ->firstOrFail();

            $detalle = $carrito->detalles()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                (int) $detalle->producto_id !== (int) $producto->id ||
                (int) $detalle->variante_id !== (int) $variante->id
            ) {
                throw ValidationException::withMessages([
                    'cantidad' => 'El artículo cambió durante la actualización. Actualiza el carrito e inténtalo nuevamente.'
                ]);
            }

            if ($producto->estado !== 'activo') {
                throw ValidationException::withMessages([
                    'cantidad' => 'Este producto ya no está disponible.'
                ]);
            }

            if ((int) $variante->producto_id !== (int) $producto->id) {
                throw ValidationException::withMessages([
                    'cantidad' => 'La variante no corresponde al producto.'
                ]);
            }

            if ((int) $variante->existencia < 1) {
                throw ValidationException::withMessages([
                    'cantidad' => 'Esta combinación está agotada.'
                ]);
            }

            if ((int) $validated['cantidad'] > (int) $variante->existencia) {
                throw ValidationException::withMessages([
                    'cantidad' => 'Solo hay '
                        . $variante->existencia
                        . ' unidad(es) disponibles de esta combinación.'
                ]);
            }

            $detalle->update([
                'cantidad' => (int) $validated['cantidad'],
            ]);

            return redirect()
                ->route('carrito.index')
                ->with(
                    'success',
                    'Cantidad actualizada correctamente.'
                );

        }, 3);
    }

    public function eliminar($id)
    {
        return DB::transaction(function () use ($id) {

            $carrito = Carrito::where('user_id', auth()->id())
                ->lockForUpdate()
                ->firstOrFail();

            $detalle = $carrito->detalles()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $detalle->delete();

            return redirect()
                ->route('carrito.index')
                ->with(
                    'success',
                    'Producto eliminado del carrito.'
                );

        }, 3);
    }

    public function vaciar()
    {
        return DB::transaction(function () {

            $carrito = Carrito::where('user_id', auth()->id())
                ->lockForUpdate()
                ->first();

            if ($carrito) {
                $carrito->detalles()->delete();
            }

            return redirect()
                ->route('carrito.index')
                ->with(
                    'success',
                    'El carrito se ha vaciado correctamente.'
                );

        }, 3);
    }
}