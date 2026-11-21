<?php

namespace App\Http\Controllers;

use App\Models\Carrito;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Validar el carrito antes del pago de prueba
    |--------------------------------------------------------------------------
    |
    | Comprueba que cada producto tenga una variante válida,
    | que siga activo y que existan unidades suficientes
    | de la talla y el color seleccionados.
    |
    | Esta validación no descuenta inventario.
    | El descuento definitivo ocurre en PedidoController.
    |
    */

    private function validarCarrito(Request $request): array
    {
        $carrito = Carrito::with([
            'detalles.producto',
            'detalles.variante',
        ])
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$carrito || $carrito->detalles->isEmpty()) {
            return [
                'valido' => false,
                'carrito' => $carrito,
                'total' => '0.00',
                'mensaje' => 'Agrega productos antes de pagar.',
            ];
        }

        $totalCentavos = 0;

        foreach ($carrito->detalles as $detalle) {

            $producto = $detalle->producto;
            $variante = $detalle->variante;
            $cantidad = (int) $detalle->cantidad;

            /*
            |--------------------------------------------------------------------------
            | Comprobar que el producto esté disponible
            |--------------------------------------------------------------------------
            */

            if (!$producto || $producto->estado !== 'activo') {
                return [
                    'valido' => false,
                    'carrito' => $carrito,
                    'total' => '0.00',
                    'mensaje' =>
                        'Uno de los productos de tu carrito '
                        . 'ya no está disponible.',
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | Comprobar que exista una variante válida
            |--------------------------------------------------------------------------
            */

            if (
                !$variante ||
                (int) $variante->producto_id !== (int) $producto->id
            ) {
                return [
                    'valido' => false,
                    'carrito' => $carrito,
                    'total' => '0.00',
                    'mensaje' =>
                        'Uno de los artículos no tiene una talla '
                        . 'y un color válidos. Elimínalo del carrito '
                        . 'y agrégalo nuevamente.',
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | Validar cantidad y existencias de la variante
            |--------------------------------------------------------------------------
            */

            if ($cantidad < 1) {
                return [
                    'valido' => false,
                    'carrito' => $carrito,
                    'total' => '0.00',
                    'mensaje' =>
                        'Hay una cantidad inválida en tu carrito.',
                ];
            }

            if ($cantidad > (int) $variante->existencia) {
                return [
                    'valido' => false,
                    'carrito' => $carrito,
                    'total' => '0.00',
                    'mensaje' =>
                        'No hay suficientes existencias de '
                        . $producto->nombre
                        . ' (talla ' . $variante->talla
                        . ', color ' . $variante->color . '). '
                        . 'Disponibles: ' . $variante->existencia . '.',
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | Calcular el total en centavos
            |--------------------------------------------------------------------------
            */

            $precioCentavos = (int) round(
                (float) $producto->precio * 100
            );

            $totalCentavos += $precioCentavos * $cantidad;
        }

        return [
            'valido' => true,
            'carrito' => $carrito,
            'total' => number_format(
                $totalCentavos / 100,
                2,
                '.',
                ''
            ),
            'mensaje' => null,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Mostrar pantalla de pago de prueba
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $validacion = $this->validarCarrito($request);

        if (!$validacion['valido']) {
            return redirect()
                ->route('carrito.index')
                ->with('error', $validacion['mensaje']);
        }

        $carrito = $validacion['carrito'];
        $total = $validacion['total'];

        return view(
            'pagos.index',
            compact('carrito', 'total')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Procesar pago simulado
    |--------------------------------------------------------------------------
    */

    public function procesar(Request $request)
    {
        $datos = $request->validate([
            'resultado' => [
                'required',
                'in:aprobado,rechazado',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Evitar reutilizar una autorización anterior
        |--------------------------------------------------------------------------
        */

        $request->session()->forget('pago_demo_autorizado');

        /*
        |--------------------------------------------------------------------------
        | Pago de prueba rechazado
        |--------------------------------------------------------------------------
        */

        if ($datos['resultado'] === 'rechazado') {
            return redirect()
                ->route('pago.index')
                ->with(
                    'error',
                    'El pago de prueba fue rechazado. '
                    . 'No se realizó ningún cobro ni se registró el pedido.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Comprobar nuevamente el carrito
        |--------------------------------------------------------------------------
        |
        | El inventario o las cantidades pueden cambiar mientras
        | el cliente está en la pantalla de pago.
        |
        */

        $validacion = $this->validarCarrito($request);

        if (!$validacion['valido']) {
            return redirect()
                ->route('carrito.index')
                ->with('error', $validacion['mensaje']);
        }

        /*
        |--------------------------------------------------------------------------
        | Autorizar la finalización del pago de prueba
        |--------------------------------------------------------------------------
        */

        $request->session()->put(
            'pago_demo_autorizado',
            true
        );

        /*
        |--------------------------------------------------------------------------
        | Registrar el pedido
        |--------------------------------------------------------------------------
        |
        | PedidoController vuelve a validar el inventario
        | dentro de una transacción con bloqueos.
        |
        | Si falla la validación, no se registra un pedido
        | parcial ni se descuenta inventario.
        |
        */

        return app(PedidoController::class)->finalizar($request);
    }
}