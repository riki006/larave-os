
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago de prueba | Los Laraveños</title>

    <style>
        :root {
            --azul: #2563eb;
            --oscuro: #111827;
            --fondo: #f8fafc;
            --texto: #1e293b;
            --gris: #64748b;
            --borde: #e2e8f0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--fondo);
            color: var(--texto);
        }

        .navbar {
            background: var(--oscuro);
            padding: 20px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .logo {
            font-size: 26px;
            font-weight: 800;
            color: white;
            text-decoration: none;
        }

        .logo span {
            color: #60a5fa;
        }

        .volver {
            color: #e5e7eb;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .container {
            max-width: 1100px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .encabezado {
            text-align: center;
            margin-bottom: 35px;
        }

        .encabezado h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .encabezado p {
            color: var(--gris);
            line-height: 1.7;
        }

        .aviso {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 15px 20px;
            margin-bottom: 25px;
            color: #1e40af;
            font-size: 14px;
            line-height: 1.7;
        }

        .layout {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 25px;
            align-items: start;
        }

        .card {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 15px;
            padding: 28px;
            box-shadow: 0 5px 20px rgba(15,23,42,.04);
        }

        .card h2 {
            margin: 0 0 22px;
            font-size: 21px;
        }

        .campo {
            margin-bottom: 22px;
        }

        .campo label {
            display: block;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 9px;
        }

        .campo input,
        .campo select {
            width: 100%;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 14px;
            font-family: inherit;
            background: white;
        }

        .campo input:focus,
        .campo select:focus {
            outline: none;
            border-color: var(--azul);
        }

        .fila {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .tarjeta {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            min-height: 175px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .tarjeta-superior {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            font-weight: bold;
        }

        .tarjeta-numero {
            font-size: 21px;
            letter-spacing: 3px;
            margin: 20px 0;
        }

        .tarjeta-inferior {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            font-size: 12px;
        }

        .btn-pagar {
            width: 100%;
            background: #16a34a;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 17px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-pagar:hover {
            background: #15803d;
        }

        .btn-pagar:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .btn-volver {
            display: block;
            margin-top: 13px;
            padding: 14px;
            text-align: center;
            text-decoration: none;
            border: 1px solid var(--borde);
            border-radius: 9px;
            color: #334155;
            font-size: 14px;
            font-weight: bold;
        }

        .producto {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 14px 0;
            border-bottom: 1px solid var(--borde);
            font-size: 14px;
        }

        .producto small {
            display: block;
            color: var(--gris);
            margin-top: 6px;
            line-height: 1.5;
        }

        .producto .precio-producto {
            white-space: nowrap;
        }

        .total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 25px;
            font-size: 18px;
            font-weight: bold;
        }

        .total strong {
            font-size: 27px;
            color: #0f172a;
        }

        .nota {
            margin-top: 22px;
            color: var(--gris);
            font-size: 12px;
            line-height: 1.8;
            text-align: center;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 13px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .error p {
            margin: 5px 0;
        }

        .footer {
            background: #0f172a;
            color: #cbd5e1;
            text-align: center;
            padding: 30px;
            margin-top: 70px;
            font-size: 13px;
        }

        @media (max-width: 850px) {
            .layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 500px) {
            .container {
                padding: 0 13px;
                margin-top: 25px;
            }

            .card {
                padding: 20px;
            }

            .fila {
                grid-template-columns: 1fr;
            }

            .encabezado h1 {
                font-size: 26px;
            }

            .tarjeta-numero {
                font-size: 17px;
            }
        }
    </style>
</head>

<body>

    <header class="navbar">
        <a href="{{ route('catalogo.index') }}" class="logo">
            Los <span>Laraveños</span>
        </a>

        <a href="{{ route('carrito.index') }}" class="volver">
            ← Volver al carrito
        </a>
    </header>

    <main class="container">

        <div class="encabezado">
            <h1>💳 Pago con tarjeta</h1>
            <p>
                Completa tu compra utilizando nuestro
                sistema de pagos de demostración.
            </p>
        </div>

        <div class="aviso">
            🔒 <strong>Modo de prueba:</strong>
            Esta pantalla es una simulación académica.
            No se realizarán cobros reales.
            No introduzcas información de tarjetas verdaderas.
        </div>

        {{-- Mensajes de Laravel --}}
        @if(session('error'))
            <div class="error">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="layout">

            {{-- Información de pago --}}
            <section class="card">

                <h2>Información de pago</h2>

                <div class="tarjeta">
                    <div class="tarjeta-superior">
                        <span>LOS LARAVEÑOS</span>
                        <span>DEMO</span>
                    </div>

                    <div class="tarjeta-numero">
                        •••• •••• •••• 4242
                    </div>

                    <div class="tarjeta-inferior">
                        <span>TARJETA DE PRUEBA</span>
                        <span>NO VÁLIDA PARA COMPRAS</span>
                    </div>
                </div>

                {{-- Formulario de pago simulado --}}
                <form
                    id="formulario-pago"
                    action="{{ route('pago.procesar') }}"
                    method="POST">

                    @csrf

                    <div class="campo">
                        <label for="titular">
                            Nombre del titular
                        </label>

                        <input
                            type="text"
                            id="titular"
                            value="CLIENTE DE PRUEBA"
                            readonly>
                    </div>

                    <div class="campo">
                        <label for="numero">
                            Número de tarjeta de demostración
                        </label>

                        <input
                            type="text"
                            id="numero"
                            value="4242 4242 4242 4242"
                            readonly>
                    </div>

                    <div class="fila">
                        <div class="campo">
                            <label for="vencimiento">
                                Vencimiento de ejemplo
                            </label>

                            <input
                                type="text"
                                id="vencimiento"
                                value="12/30"
                                readonly>
                        </div>

                        <div class="campo">
                            <label for="codigo">
                                Código de ejemplo
                            </label>

                            <input
                                type="text"
                                id="codigo"
                                value="***"
                                readonly>
                        </div>
                    </div>

                    <div class="campo">
                        <label for="resultado">
                            Resultado de la simulación
                        </label>

                        <select
                            id="resultado"
                            name="resultado"
                            required>

                            <option value="aprobado"
                                {{ old('resultado') === 'aprobado' ? 'selected' : '' }}>
                                Pago aprobado
                            </option>

                            <option value="rechazado"
                                {{ old('resultado') === 'rechazado' ? 'selected' : '' }}>
                                Pago rechazado
                            </option>

                        </select>
                    </div>

                    <button
                        type="submit"
                        class="btn-pagar"
                        id="btn-procesar">

                        💳 Procesar pago de prueba

                    </button>

                </form>

                <a href="{{ route('carrito.index') }}"
                   class="btn-volver">
                    ← Regresar al carrito
                </a>

                <p class="nota">
                    Los datos mostrados son ficticios.
                    Este sistema es únicamente una simulación
                    para fines académicos.
                    No procesa pagos bancarios reales.
                </p>

            </section>

            {{-- Resumen de compra --}}
            <aside class="card">

                <h2>Resumen de compra</h2>

                @foreach($carrito->detalles as $detalle)

                    <div class="producto">

                        <div>
                            <strong>
                                {{ $detalle->producto?->nombre ?? 'Producto no disponible' }}
                            </strong>

                            <small>
                                Talla:
                                {{ $detalle->variante?->talla ?? 'N/D' }}
                            </small>

                            <small>
                                Color:
                                {{ $detalle->variante?->color ?? 'N/D' }}
                            </small>

                            <small>
                                Cantidad: {{ $detalle->cantidad }}
                            </small>
                        </div>

                        <strong class="precio-producto">
                            ${{ number_format($detalle->subtotal, 2) }}
                        </strong>

                    </div>

                @endforeach

                <div class="total">
                    <span>Total</span>

                    <strong>
                        ${{ number_format((float) $total, 2) }}
                    </strong>
                </div>

                <p class="nota">
                    Verifica la talla, el color, las cantidades
                    y el total antes de confirmar tu compra.
                </p>

            </aside>

        </div>

    </main>

    <footer class="footer">
        © {{ date('Y') }} Los Laraveños.
        Todos los derechos reservados.
    </footer>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const formularioPago = document.getElementById('formulario-pago');
        const botonProcesar = document.getElementById('btn-procesar');

        let pagoEnviado = false;

        formularioPago.addEventListener('submit', async function (evento) {

            evento.preventDefault();

            if (pagoEnviado) {
                return;
            }

            if (!formularioPago.reportValidity()) {
                return;
            }

            /*
            |--------------------------------------------------------------------------
            | Confirmación del pago de prueba
            |--------------------------------------------------------------------------
            */

            let confirmado = false;

            if (typeof Swal === 'undefined') {

                confirmado = window.confirm(
                    '¿Confirmar pago de prueba?\n\n'
                    + 'Se procesará una simulación de pago. '
                    + 'No se realizará ningún cobro real.'
                );

            } else {

                const resultado = await Swal.fire({
                    title: '¿Confirmar pago de prueba?',
                    text: 'Se procesará una simulación de pago. No se realizará ningún cobro real.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, procesar pago',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#16a34a',
                    cancelButtonColor: '#64748b',
                    reverseButtons: true,
                    allowOutsideClick: false
                });

                confirmado = resultado.isConfirmed;
            }

            if (!confirmado) {
                return;
            }

            pagoEnviado = true;

            botonProcesar.disabled = true;
            botonProcesar.textContent = 'Procesando pago de prueba...';

            HTMLFormElement.prototype.submit.call(formularioPago);
        });
    </script>

</body>
</html>
