<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\ProductoVariante;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminPedidoController extends Controller
{
    public function index()
    {
        $pedidos = Pedido::with('user')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.pedidos.index', compact('pedidos'));
    }

    public function show(Pedido $pedido)
    {
        $pedido->load([
            'user',
            'detalles.producto',
            'detalles.variante'
        ]);

        return view('admin.pedidos.show', compact('pedido'));
    }

    public function actualizarEstado(Request $request, Pedido $pedido)
    {
        $datos = $request->validate([
            'estado' => [
                'required',
                Rule::in([
                    'pendiente',
                    'confirmado',
                    'enviado',
                    'entregado',
                    'cancelado'
                ])
            ]
        ]);

        DB::transaction(function () use ($pedido, $datos) {

            $pedido = Pedido::whereKey($pedido->id)
                ->lockForUpdate()
                ->firstOrFail();

            $estadoActual = $pedido->estado;
            $nuevoEstado = $datos['estado'];

            if (in_array($estadoActual, ['entregado', 'cancelado'], true)) {
                throw ValidationException::withMessages([
                    'estado' => 'No se puede modificar un pedido entregado o cancelado.'
                ]);
            }

            if ($nuevoEstado === 'cancelado') {

                if (!in_array($estadoActual, ['pendiente', 'confirmado'], true)) {
                    throw ValidationException::withMessages([
                        'estado' => 'Solo puedes cancelar pedidos pendientes o confirmados.'
                    ]);
                }

                $detalles = $pedido->detalles()
                    ->orderBy('variante_id')
                    ->orderBy('id')
                    ->get();

                if ($detalles->isEmpty()) {
                    throw ValidationException::withMessages([
                        'estado' => 'No se puede cancelar un pedido sin productos registrados.'
                    ]);
                }

                if ($detalles->contains(fn ($detalle) => $detalle->variante_id === null)) {
                    throw ValidationException::withMessages([
                        'estado' => 'Este pedido contiene productos antiguos sin una variante registrada. Se requiere revisión antes de devolver el inventario.'
                    ]);
                }

                $cantidadesPorVariante = $detalles
                    ->groupBy('variante_id')
                    ->map(fn ($grupo) => $grupo->sum('cantidad'));

                foreach ($cantidadesPorVariante as $varianteId => $cantidad) {

                    $variante = ProductoVariante::whereKey($varianteId)
                        ->lockForUpdate()
                        ->first();

                    if (!$variante) {
                        throw ValidationException::withMessages([
                            'estado' => 'No se encontró una de las variantes compradas. No se canceló el pedido ni se modificó el inventario.'
                        ]);
                    }

                    if ($cantidad <= 0) {
                        throw ValidationException::withMessages([
                            'estado' => 'El pedido contiene una cantidad inválida. No se puede devolver el inventario.'
                        ]);
                    }

                    $variante->increment('existencia', $cantidad);
                }

                $pedido->update([
                    'estado' => 'cancelado'
                ]);

                return;
            }

            $orden = [
                'pendiente' => 1,
                'confirmado' => 2,
                'enviado' => 3,
                'entregado' => 4
            ];

            if (!isset($orden[$estadoActual], $orden[$nuevoEstado])) {
                throw ValidationException::withMessages([
                    'estado' => 'La transición de estado solicitada no es válida.'
                ]);
            }

            if ($orden[$nuevoEstado] < $orden[$estadoActual]) {
                throw ValidationException::withMessages([
                    'estado' => 'No puedes regresar un pedido a un estado anterior.'
                ]);
            }

            $pedido->update([
                'estado' => $nuevoEstado
            ]);

        }, 3);

        return redirect()
            ->route('admin.pedidos.show', $pedido)
            ->with(
                'success',
                $datos['estado'] === 'cancelado'
                    ? 'Pedido cancelado. Las existencias fueron devueltas a las variantes correspondientes.'
                    : 'Estado del pedido actualizado correctamente.'
            );
    }
}