<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\ProductoVariante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PedidoController extends Controller
{
    public function finalizar(Request $request)
    {
        if (!$request->session()->get('pago_demo_autorizado', false)) {
            return redirect()
                ->route('pago.index')
                ->with(
                    'error',
                    'Primero debes completar el pago de prueba.'
                );
        }

        $pedido = DB::transaction(function () use ($request) {

            $carrito = Carrito::where(
                'user_id',
                $request->user()->id
            )->first();

            if (!$carrito) {
                throw ValidationException::withMessages([
                    'carrito' => 'Tu carrito está vacío.',
                ]);
            }

            $seleccionInicial = $carrito->detalles()
                ->orderBy('id')
                ->get([
                    'id',
                    'producto_id',
                    'variante_id',
                    'cantidad',
                ]);

            if ($seleccionInicial->isEmpty()) {
                throw ValidationException::withMessages([
                    'carrito' => 'Tu carrito está vacío.',
                ]);
            }

            foreach ($seleccionInicial as $detalle) {
                if (!$detalle->variante_id) {
                    throw ValidationException::withMessages([
                        'carrito' =>
                            'Hay un artículo sin talla y color válidos. '
                            . 'Elimínalo del carrito y agrégalo nuevamente.',
                    ]);
                }
            }

            $productoIds = $seleccionInicial
                ->pluck('producto_id')
                ->unique()
                ->sort()
                ->values();

            $productosBloqueados = collect();

            foreach ($productoIds as $productoId) {

                $producto = Producto::whereKey($productoId)
                    ->lockForUpdate()
                    ->first();

                if (!$producto || $producto->estado !== 'activo') {
                    throw ValidationException::withMessages([
                        'carrito' =>
                            'Uno de los productos ya no está disponible.',
                    ]);
                }

                $productosBloqueados->put(
                    $producto->id,
                    $producto
                );
            }

            $varianteIds = $seleccionInicial
                ->pluck('variante_id')
                ->unique()
                ->sort()
                ->values();

            $variantesBloqueadas = collect();

            foreach ($varianteIds as $varianteId) {

                $variante = ProductoVariante::whereKey($varianteId)
                    ->lockForUpdate()
                    ->first();

                if (!$variante) {
                    throw ValidationException::withMessages([
                        'carrito' =>
                            'Una combinación de talla y color ya no existe. '
                            . 'Revisa tu carrito e intenta nuevamente.',
                    ]);
                }

                $variantesBloqueadas->put(
                    $variante->id,
                    $variante
                );
            }

            $carrito = Carrito::whereKey($carrito->id)
                ->where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->firstOrFail();

            $detalles = $carrito->detalles()
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($detalles->isEmpty()) {
                throw ValidationException::withMessages([
                    'carrito' => 'Tu carrito está vacío.',
                ]);
            }

            $seleccionOriginal = $seleccionInicial
                ->map(function ($detalle) {
                    return [
                        'id' => (int) $detalle->id,
                        'producto_id' => (int) $detalle->producto_id,
                        'variante_id' => (int) $detalle->variante_id,
                        'cantidad' => (int) $detalle->cantidad,
                    ];
                })
                ->values()
                ->all();

            $seleccionActual = $detalles
                ->map(function ($detalle) {
                    return [
                        'id' => (int) $detalle->id,
                        'producto_id' => (int) $detalle->producto_id,
                        'variante_id' => (int) $detalle->variante_id,
                        'cantidad' => (int) $detalle->cantidad,
                    ];
                })
                ->values()
                ->all();

            if ($seleccionOriginal !== $seleccionActual) {
                throw ValidationException::withMessages([
                    'carrito' =>
                        'Tu carrito cambió durante la compra. '
                        . 'Revísalo e intenta nuevamente.',
                ]);
            }

            $items = [];
            $total = 0;
            $cantidadesPorVariante = [];

            foreach ($detalles as $detalle) {

                $producto = $productosBloqueados->get(
                    $detalle->producto_id
                );

                $variante = $variantesBloqueadas->get(
                    $detalle->variante_id
                );

                if (!$producto || $producto->estado !== 'activo') {
                    throw ValidationException::withMessages([
                        'carrito' =>
                            'Uno de los productos ya no está disponible.',
                    ]);
                }

                if (
                    !$variante ||
                    (int) $variante->producto_id !== (int) $producto->id
                ) {
                    throw ValidationException::withMessages([
                        'carrito' =>
                            'Una talla o color no corresponde al producto. '
                            . 'Revisa tu carrito.',
                    ]);
                }

                $cantidad = (int) $detalle->cantidad;

                if ($cantidad < 1) {
                    throw ValidationException::withMessages([
                        'carrito' =>
                            'Hay una cantidad inválida en tu carrito.',
                    ]);
                }

                $varianteId = (int) $variante->id;

                $cantidadesPorVariante[$varianteId] =
                    ($cantidadesPorVariante[$varianteId] ?? 0)
                    + $cantidad;

                if (
                    $cantidadesPorVariante[$varianteId] >
                    (int) $variante->existencia
                ) {
                    throw ValidationException::withMessages([
                        'carrito' =>
                            'No hay suficientes existencias de '
                            . $producto->nombre
                            . ' (talla ' . $variante->talla
                            . ', color ' . $variante->color . '). '
                            . 'Disponibles: ' . $variante->existencia . '.',
                    ]);
                }

                $precio = (int) round(
                    (float) $producto->precio * 100
                );

                $subtotal = $precio * $cantidad;
                $total += $subtotal;

                $items[] = [
                    'producto' => $producto,
                    'variante' => $variante,
                    'cantidad' => $cantidad,
                    'precio' => $precio,
                    'subtotal' => $subtotal,
                ];
            }

            $pedido = Pedido::create([
                'user_id' => $request->user()->id,
                'total' => number_format(
                    $total / 100,
                    2,
                    '.',
                    ''
                ),
                'estado' => 'pendiente',
            ]);

            foreach ($items as $item) {

                $pedido->detalles()->create([
                    'producto_id' => $item['producto']->id,
                    'variante_id' => $item['variante']->id,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => number_format(
                        $item['precio'] / 100,
                        2,
                        '.',
                        ''
                    ),
                    'subtotal' => number_format(
                        $item['subtotal'] / 100,
                        2,
                        '.',
                        ''
                    ),
                ]);
            }

            foreach ($cantidadesPorVariante as $varianteId => $cantidad) {
                $variantesBloqueadas
                    ->get($varianteId)
                    ->decrement('existencia', $cantidad);
            }

            $carrito->detalles()->delete();

            return $pedido;

        }, 3);

        $request->session()->forget('pago_demo_autorizado');

        return redirect()
            ->route('pedidos.show', $pedido)
            ->with(
                'success',
                '¡Pago de prueba aprobado! Tu pedido se registró correctamente.'
            );
    }

    public function show(Request $request, Pedido $pedido)
    {
        if ((int) $pedido->user_id !== (int) $request->user()->id) {
            abort(
                403,
                'No tienes permiso para ver este pedido.'
            );
        }

        $pedido->load([
            'detalles.producto',
            'detalles.variante',
        ]);

        return view(
            'pedidos.show',
            compact('pedido')
        );
    }

    public function index(Request $request)
    {
        $pedidos = Pedido::where(
            'user_id',
            $request->user()->id
        )
            ->orderByDesc('id')
            ->paginate(10);

        return view(
            'pedidos.index',
            compact('pedidos')
        );
    }
}