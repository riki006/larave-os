
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi carrito | Los Laraveños</title>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --oscuro: #111827;
            --principal: #2563eb;
            --verde: #16a34a;
            --rojo: #dc2626;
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

        a {
            text-decoration: none;
        }

        .navbar {
            background: var(--oscuro);
            padding: 18px 6%;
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
            letter-spacing: -0.7px;
        }

        .logo span {
            color: #60a5fa;
        }

        .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .nav-links a {
            color: #e5e7eb;
            font-size: 14px;
            font-weight: 600;
        }

        .nav-links a:hover {
            color: #93c5fd;
        }

        .barra-superior {
            background: #eaf1ff;
            color: #1e40af;
            padding: 12px 20px;
            text-align: center;
            font-size: 13px;
            font-weight: 600;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto 65px;
            padding: 0 20px;
        }

        .migas {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            color: var(--gris);
            font-size: 13px;
            margin-bottom: 25px;
        }

        .migas a {
            color: var(--principal);
            font-weight: bold;
        }

        .encabezado {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .encabezado h1 {
            font-size: 32px;
            letter-spacing: -1px;
            margin: 0 0 10px;
        }

        .encabezado p {
            color: var(--gris);
            font-size: 14px;
            margin: 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 17px;
            border-radius: 8px;
            border: none;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
            font-family: inherit;
        }

        .btn-azul {
            background: var(--principal);
            color: white;
        }

        .btn-azul:hover {
            background: #1d4ed8;
        }

        .btn-verde {
            background: var(--verde);
            color: white;
        }

        .btn-verde:hover {
            background: #15803d;
        }

        .btn-rojo {
            background: #fee2e2;
            color: #b91c1c;
        }

        .btn-rojo:hover {
            background: #fecaca;
        }

        .btn-amarillo {
            background: #fef3c7;
            color: #92400e;
        }

        .btn-amarillo:hover {
            background: #fde68a;
        }

        .btn-claro {
            background: white;
            border: 1px solid var(--borde);
            color: #334155;
        }

        .btn-claro:hover {
            background: #f1f5f9;
        }

        .acciones-superiores {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .mensaje-exito,
        .mensaje-error {
            padding: 15px 18px;
            border-radius: 9px;
            margin-bottom: 22px;
            font-size: 14px;
            line-height: 1.7;
        }

        .mensaje-exito {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .mensaje-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .mensaje-error p {
            margin: 4px 0;
        }

        .carrito-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 330px;
            align-items: start;
            gap: 25px;
        }

        .card {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(15, 23, 42, .04);
            overflow: hidden;
        }

        .card-header {
            padding: 22px 24px;
            border-bottom: 1px solid var(--borde);
        }

        .card-header h2 {
            margin: 0;
            font-size: 19px;
        }

        .card-header p {
            margin: 9px 0 0;
            font-size: 13px;
            color: var(--gris);
        }

        .tabla-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f8fafc;
            text-align: left;
            color: #475569;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
            padding: 15px;
            white-space: nowrap;
        }

        td {
            padding: 18px 15px;
            border-bottom: 1px solid var(--borde);
            vertical-align: middle;
            font-size: 14px;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .producto {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 195px;
        }

        .producto img {
            width: 80px;
            height: 90px;
            object-fit: cover;
            border-radius: 9px;
            background: #f1f5f9;
            border: 1px solid var(--borde);
        }

        .sin-imagen {
            width: 80px;
            height: 90px;
            border-radius: 9px;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--gris);
            font-size: 11px;
            flex-shrink: 0;
        }

        .producto-nombre {
            display: block;
            font-size: 14px;
            color: #0f172a;
            font-weight: bold;
            line-height: 1.5;
            margin-bottom: 7px;
        }

        .producto-nombre:hover {
            color: var(--principal);
        }

        .producto small {
            display: block;
            color: var(--gris);
            font-size: 12px;
            line-height: 1.7;
        }

        .variante-aviso {
            display: block;
            color: #b91c1c;
            font-size: 12px;
            font-weight: 600;
            margin-top: 6px;
            line-height: 1.5;
        }

        .variante-stock {
            color: #15803d;
            font-size: 12px;
        }

        .precio {
            font-weight: bold;
            color: #334155;
            white-space: nowrap;
        }

        .subtotal {
            font-weight: 800;
            color: #0f172a;
            white-space: nowrap;
        }

        .form-cantidad {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .form-cantidad input {
            width: 65px;
            padding: 10px 7px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        .form-cantidad input:focus {
            border-color: var(--principal);
        }

        .form-cantidad button {
            padding: 10px;
            font-size: 12px;
        }

        .resumen {
            padding: 25px;
        }

        .resumen h2 {
            margin: 0 0 25px;
            font-size: 21px;
        }

        .resumen-fila {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-size: 14px;
            margin-bottom: 17px;
        }

        .resumen-fila span:first-child {
            color: var(--gris);
        }

        .resumen-separador {
            height: 1px;
            background: var(--borde);
            margin: 23px 0;
        }

        .resumen-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin-bottom: 23px;
        }

        .resumen-total strong {
            font-size: 17px;
        }

        .resumen-total .monto {
            font-size: 27px;
            font-weight: 800;
            color: #0f172a;
        }

        .btn-finalizar {
            display: block;
            width: 100%;
            background: var(--verde);
            color: white;
            border: none;
            border-radius: 9px;
            padding: 16px 12px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
            text-align: center;
        }

        .btn-finalizar:hover {
            background: #15803d;
        }

        .btn-finalizar:disabled {
            background: #94a3b8;
            cursor: not-allowed;
        }

        .btn-vaciar {
            display: block;
            width: 100%;
            margin-top: 12px;
            background: white;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-radius: 9px;
            padding: 13px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-vaciar:hover {
            background: #fef2f2;
        }

        .nota {
            color: var(--gris);
            font-size: 12px;
            line-height: 1.7;
            text-align: center;
            margin: 20px 0 0;
        }

        .vacio {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 14px;
            text-align: center;
            padding: 65px 20px;
            box-shadow: 0 5px 20px rgba(15, 23, 42, .04);
        }

        .vacio-icono {
            font-size: 65px;
            margin-bottom: 18px;
        }

        .vacio h2 {
            font-size: 26px;
            margin-bottom: 12px;
        }

        .vacio p {
            color: var(--gris);
            line-height: 1.8;
            max-width: 450px;
            margin: 0 auto 25px;
        }

        .beneficios {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 30px;
        }

        .beneficio {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 12px;
            padding: 22px;
            text-align: center;
        }

        .beneficio-icono {
            font-size: 28px;
            margin-bottom: 12px;
        }

        .beneficio strong {
            display: block;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .beneficio p {
            color: var(--gris);
            font-size: 12px;
            line-height: 1.7;
            margin: 0;
        }

        .footer {
            background: #0f172a;
            color: #cbd5e1;
            text-align: center;
            padding: 30px 20px;
            margin-top: 70px;
            font-size: 13px;
        }

        @media (max-width: 1000px) {
            .carrito-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 700px) {
            .beneficios {
                grid-template-columns: 1fr;
            }

            .encabezado h1 {
                font-size: 27px;
            }
        }

        @media (max-width: 480px) {
            .navbar {
                padding: 18px 5%;
            }

            .logo {
                font-size: 23px;
            }

            .nav-links {
                gap: 13px;
            }

            .nav-links a {
                font-size: 12px;
            }

            .container {
                padding: 0 13px;
                margin-top: 25px;
            }

            .card-header,
            .resumen {
                padding: 18px;
            }

            .producto img,
            .sin-imagen {
                width: 65px;
                height: 75px;
            }

            .producto {
                min-width: 170px;
            }

            .resumen-total .monto {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    {{-- Barra de navegación --}}
    <header class="navbar">
        <a href="{{ route('catalogo.index') }}" class="logo">
            Los <span>Laraveños</span>
        </a>

        <nav class="nav-links">
            <a href="{{ route('catalogo.index') }}">Inicio</a>
            <a href="{{ route('catalogo.index') }}#productos">Catálogo</a>
            <a href="{{ route('carrito.index') }}">🛒 Mi carrito</a>
            <a href="{{ route('pedidos.index') }}">Mis pedidos</a>
            <a href="{{ route('dashboard') }}">Mi cuenta</a>
        </nav>
    </header>

    <div class="barra-superior">
        ✨ Tu próxima prenda favorita está a un paso
    </div>

    <main class="container">

        {{-- Navegación --}}
        <div class="migas">
            <a href="{{ route('catalogo.index') }}">Inicio</a>
            <span>/</span>
            <span>Mi carrito</span>
        </div>

        {{-- Encabezado --}}
        <div class="encabezado">
            <div>
                <h1>🛒 Mi carrito de compras</h1>
                <p>
                    Revisa tus productos y las variantes seleccionadas.
                </p>
            </div>

            <div class="acciones-superiores">
                <a href="{{ route('catalogo.index') }}"
                   class="btn btn-claro">
                    ← Seguir comprando
                </a>

                <a href="{{ route('pedidos.index') }}"
                   class="btn btn-azul">
                    📦 Mis pedidos
                </a>
            </div>
        </div>

        {{-- Mensajes de Laravel --}}
        <div id="mensajes-carrito">

            @if(session('success'))
                <div class="mensaje-exito" data-tipo="success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mensaje-error" data-tipo="error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mensaje-error" data-tipo="error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

        </div>

        {{-- Carrito vacío --}}
        @if(!$carrito || $carrito->detalles->isEmpty())

            <div class="vacio">
                <div class="vacio-icono">🛒</div>

                <h2>Tu carrito está vacío</h2>

                <p>
                    Todavía no has agregado productos.
                    Explora nuestro catálogo y encuentra
                    las prendas que más te gusten.
                </p>

                <a href="{{ route('catalogo.index') }}"
                   class="btn btn-azul">
                    Explorar productos →
                </a>
            </div>

        @else

            <div class="carrito-layout">

                {{-- Tabla de productos --}}
                <section class="card">

                    <div class="card-header">
                        <h2>Productos seleccionados</h2>
                        <p>
                            {{ $carrito->detalles->count() }}
                            combinaciones de productos en tu carrito
                        </p>
                    </div>

                    <div class="tabla-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Precio</th>
                                    <th>Cantidad</th>
                                    <th>Subtotal</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($carrito->detalles as $detalle)

                                    @php
                                        $varianteValida = $detalle->producto
                                            && $detalle->variante
                                            && (int) $detalle->variante->producto_id === (int) $detalle->producto_id;

                                        $stockVariante = $varianteValida
                                            ? (int) $detalle->variante->existencia
                                            : 0;

                                        $productoActivo = $detalle->producto
                                            && $detalle->producto->estado === 'activo';
                                    @endphp

                                    <tr>

                                        {{-- Producto --}}
                                        <td>
                                            <div class="producto">

                                                @if($detalle->producto?->imagen)
                                                    <img
                                                        src="{{ asset('storage/' . $detalle->producto->imagen) }}"
                                                        alt="{{ $detalle->producto->nombre }}">
                                                @else
                                                    <div class="sin-imagen">
                                                        Sin imagen
                                                    </div>
                                                @endif

                                                <div>
                                                    @if($detalle->producto)

                                                        <a
                                                            href="{{ route('catalogo.show', $detalle->producto) }}"
                                                            class="producto-nombre">
                                                            {{ $detalle->producto->nombre }}
                                                        </a>

                                                        <small>
                                                            Talla:
                                                            {{ $varianteValida ? ($detalle->variante->talla ?: 'N/D') : 'Sin variante válida' }}
                                                        </small>

                                                        <small>
                                                            Color:
                                                            {{ $varianteValida ? ($detalle->variante->color ?: 'N/D') : 'Sin variante válida' }}
                                                        </small>

                                                        @if(!$varianteValida)

                                                            <span class="variante-aviso">
                                                                Esta combinación necesita revisión.
                                                                Elimina el artículo y agrégalo nuevamente.
                                                            </span>

                                                        @elseif(!$productoActivo)

                                                            <span class="variante-aviso">
                                                                Producto no disponible actualmente.
                                                            </span>

                                                        @elseif($stockVariante < 1)

                                                            <span class="variante-aviso">
                                                                Esta variante está agotada.
                                                            </span>

                                                        @elseif($detalle->cantidad > $stockVariante)

                                                            <span class="variante-aviso">
                                                                Solo hay {{ $stockVariante }}
                                                                unidades disponibles.
                                                                Actualiza la cantidad.
                                                            </span>

                                                        @else

                                                            <small class="variante-stock">
                                                                Existencia disponible:
                                                                {{ $stockVariante }}
                                                            </small>

                                                        @endif

                                                    @else

                                                        <strong class="producto-nombre">
                                                            Producto no disponible
                                                        </strong>

                                                        <span class="variante-aviso">
                                                            Elimina este artículo del carrito.
                                                        </span>

                                                    @endif
                                                </div>

                                            </div>
                                        </td>

                                        {{-- Precio --}}
                                        <td>
                                            <span class="precio">
                                                ${{ number_format($detalle->producto?->precio ?? 0, 2) }}
                                            </span>
                                        </td>

                                        {{-- Cantidad --}}
                                        <td>

                                            @if($varianteValida && $productoActivo && $stockVariante > 0)

                                                <form
                                                    action="{{ route('carrito.actualizar', $detalle->id) }}"
                                                    method="POST"
                                                    class="form-cantidad form-confirmar"
                                                    data-titulo="¿Actualizar cantidad?"
                                                    data-mensaje="Se actualizará la cantidad de la talla {{ $detalle->variante->talla }} y color {{ $detalle->variante->color }}."
                                                    data-boton="Sí, actualizar"
                                                    data-color="#d97706"
                                                    data-icono="question">

                                                    @csrf
                                                    @method('PUT')

                                                    <input
                                                        type="number"
                                                        name="cantidad"
                                                        value="{{ $detalle->cantidad }}"
                                                        min="1"
                                                        max="{{ $stockVariante }}"
                                                        required
                                                        aria-label="Cantidad de la variante">

                                                    <button
                                                        type="submit"
                                                        class="btn btn-amarillo">
                                                        Actualizar
                                                    </button>
                                                </form>

                                            @else

                                                <span style="color:#dc2626;font-size:12px;">
                                                    No disponible
                                                </span>

                                            @endif

                                        </td>

                                        {{-- Subtotal --}}
                                        <td>
                                            <span class="subtotal">
                                                ${{ number_format($detalle->subtotal, 2) }}
                                            </span>
                                        </td>

                                        {{-- Eliminar producto --}}
                                        <td>
                                            <form
                                                action="{{ route('carrito.eliminar', $detalle->id) }}"
                                                method="POST"
                                                class="form-confirmar"
                                                data-titulo="¿Eliminar producto?"
                                                data-mensaje="Se eliminará esta combinación de talla y color de tu carrito."
                                                data-boton="Sí, eliminar"
                                                data-color="#dc2626"
                                                data-icono="warning">

                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-rojo">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </td>

                                    </tr>

                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- Resumen de compra --}}
                <aside class="card">
                    <div class="resumen">

                        <h2>Resumen del pedido</h2>

                        <div class="resumen-fila">
                            <span>Cantidad de artículos</span>
                            <strong>
                                {{ $carrito->detalles->sum('cantidad') }}
                            </strong>
                        </div>

                        <div class="resumen-fila">
                            <span>Subtotal</span>
                            <strong>
                                ${{ number_format($total, 2) }}
                            </strong>
                        </div>

                        <div class="resumen-separador"></div>

                        <div class="resumen-total">
                            <strong>Total</strong>
                            <span class="monto">
                                ${{ number_format($total, 2) }}
                            </span>
                        </div>

                        {{--
                            Comprobar que todos los artículos
                            sean válidos antes de habilitar
                            el acceso al pago de prueba.

                            La validación definitiva se realiza
                            nuevamente en los controladores.
                        --}}

                        @php
                            $carritoListoParaPagar = $carrito->detalles->isNotEmpty()
                                && $carrito->detalles->every(function ($detalle) {
                                    return $detalle->producto
                                        && $detalle->producto->estado === 'activo'
                                        && $detalle->variante
                                        && (int) $detalle->variante->producto_id === (int) $detalle->producto_id
                                        && (int) $detalle->cantidad >= 1
                                        && (int) $detalle->cantidad <= (int) $detalle->variante->existencia;
                                });
                        @endphp

                        @if($carritoListoParaPagar)

                            <a
                                href="{{ route('pago.index') }}"
                                class="btn-finalizar">
                                💳 Continuar al pago de prueba
                            </a>

                        @else

                            <button
                                type="button"
                                class="btn-finalizar"
                                disabled
                                title="Revisa los productos, las variantes y las cantidades de tu carrito">
                                🔒 Revisa tu carrito para continuar
                            </button>

                        @endif

                        {{-- Vaciar carrito --}}
                        <form
                            action="{{ route('carrito.vaciar') }}"
                            method="POST"
                            class="form-confirmar"
                            data-titulo="¿Vaciar todo el carrito?"
                            data-mensaje="Se eliminarán todos los productos seleccionados. Esta acción no se puede deshacer."
                            data-boton="Sí, vaciar carrito"
                            data-color="#dc2626"
                            data-icono="warning">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn-vaciar">
                                🗑️ Vaciar carrito
                            </button>
                        </form>

                        <p class="nota">
                            Comprueba las tallas, los colores y las cantidades
                            antes de continuar al pago de prueba.
                            No se realizará ningún cobro real.
                        </p>

                    </div>
                </aside>

            </div>

        @endif

        {{-- Información adicional --}}
        <section class="beneficios">

            <div class="beneficio">
                <div class="beneficio-icono">🛍️</div>
                <strong>Explora nuestra colección</strong>
                <p>
                    Encuentra prendas para complementar
                    tu estilo personal.
                </p>
            </div>

            <div class="beneficio">
                <div class="beneficio-icono">🛒</div>
                <strong>Administra tu carrito</strong>
                <p>
                    Actualiza cantidades o elimina
                    productos antes de confirmar.
                </p>
            </div>

            <div class="beneficio">
                <div class="beneficio-icono">📦</div>
                <strong>Consulta tus pedidos</strong>
                <p>
                    Revisa el historial y estado
                    de tus pedidos desde tu cuenta.
                </p>
            </div>

        </section>

    </main>

    <footer class="footer">
        © {{ date('Y') }} Los Laraveños.
        Todos los derechos reservados.
    </footer>

    {{-- SweetAlert2: confirmaciones y mensajes --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /*
            |--------------------------------------------------------------------------
            | Confirmaciones para formularios
            |--------------------------------------------------------------------------
            */

            document.querySelectorAll('.form-confirmar')
                .forEach(function (formulario) {

                    let enviado = false;

                    formulario.addEventListener('submit', function (evento) {

                        evento.preventDefault();

                        if (enviado) {
                            return;
                        }

                        if (!formulario.reportValidity()) {
                            return;
                        }

                        const titulo =
                            formulario.dataset.titulo ||
                            '¿Confirmar acción?';

                        const mensaje =
                            formulario.dataset.mensaje ||
                            '¿Deseas continuar?';

                        const textoBoton =
                            formulario.dataset.boton ||
                            'Sí, continuar';

                        const color =
                            formulario.dataset.color ||
                            '#2563eb';

                        const icono =
                            formulario.dataset.icono ||
                            'warning';

                        function enviarFormulario() {

                            if (enviado) {
                                return;
                            }

                            enviado = true;

                            const boton = formulario.querySelector(
                                'button[type="submit"]'
                            );

                            if (boton) {
                                boton.disabled = true;
                                boton.textContent = 'Procesando...';
                            }

                            HTMLFormElement.prototype.submit.call(
                                formulario
                            );
                        }

                        // Alternativa si SweetAlert2 no carga.
                        if (typeof Swal === 'undefined') {

                            if (window.confirm(
                                titulo + '\n\n' + mensaje
                            )) {
                                enviarFormulario();
                            }

                            return;
                        }

                        Swal.fire({
                            title: titulo,
                            text: mensaje,
                            icon: icono,
                            showCancelButton: true,
                            confirmButtonColor: color,
                            cancelButtonColor: '#64748b',
                            confirmButtonText: textoBoton,
                            cancelButtonText: 'Cancelar',
                            reverseButtons: true,
                            focusCancel: true,
                            allowOutsideClick: false
                        }).then(function (resultado) {

                            if (resultado.isConfirmed) {
                                enviarFormulario();
                            }

                        });

                    });

                });

            /*
            |--------------------------------------------------------------------------
            | Alertas de éxito y error de Laravel
            |--------------------------------------------------------------------------
            */

            const contenedorMensajes = document.getElementById(
                'mensajes-carrito'
            );

            if (
                contenedorMensajes &&
                typeof Swal !== 'undefined'
            ) {

                const mensajes = contenedorMensajes.querySelectorAll(
                    '[data-tipo]'
                );

                if (mensajes.length > 0) {

                    const errores = [];
                    const exitos = [];

                    mensajes.forEach(function (elemento) {

                        const texto = elemento.innerText.trim();

                        if (elemento.dataset.tipo === 'error') {
                            errores.push(texto);
                        } else {
                            exitos.push(texto);
                        }

                    });

                    const hayErrores = errores.length > 0;

                    contenedorMensajes.style.display = 'none';

                    Swal.fire({
                        title: hayErrores
                            ? 'No se pudo completar la operación'
                            : '¡Operación exitosa!',
                        text: hayErrores
                            ? errores.join('\n')
                            : exitos.join('\n'),
                        icon: hayErrores ? 'error' : 'success',
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#2563eb'
                    });

                }

            }

        });
    </script>

</body>
</html>
