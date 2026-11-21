
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pedido #{{ $pedido->id }} | Los Laraveños</title>

    <style>
        :root {
            --oscuro: #111827;
            --principal: #2563eb;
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
            color: white;
            font-size: 26px;
            font-weight: 800;
            letter-spacing: -0.7px;
        }

        .logo span {
            color: #60a5fa;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: #e5e7eb;
            font-size: 14px;
            font-weight: bold;
        }

        .nav-links a:hover {
            color: #93c5fd;
        }

        .barra-superior {
            background: #eaf1ff;
            color: #1e40af;
            text-align: center;
            padding: 12px 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto 70px;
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
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }

        .encabezado h1 {
            color: #0f172a;
            font-size: 32px;
            margin: 0 0 10px;
            letter-spacing: -1px;
        }

        .encabezado p {
            color: var(--gris);
            font-size: 14px;
            margin: 0;
            line-height: 1.7;
        }

        .acciones-superiores {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            transition: .2s;
        }

        .btn-azul {
            background: var(--principal);
            color: white;
        }

        .btn-azul:hover {
            background: #1d4ed8;
        }

        .btn-claro {
            background: white;
            color: #334155;
            border: 1px solid var(--borde);
        }

        .btn-claro:hover {
            background: #f1f5f9;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 17px 20px;
            border-radius: 10px;
            border: 1px solid #bbf7d0;
            margin-bottom: 25px;
            font-size: 14px;
            line-height: 1.7;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 17px 20px;
            border-radius: 10px;
            border: 1px solid #fecaca;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .error ul {
            margin: 10px 0 0;
            padding-left: 20px;
            line-height: 1.7;
        }

        .estado {
            display: inline-block;
            padding: 9px 15px;
            border-radius: 25px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .pendiente {
            background: #fef3c7;
            color: #92400e;
        }

        .confirmado {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .enviado {
            background: #e0e7ff;
            color: #4338ca;
        }

        .entregado {
            background: #dcfce7;
            color: #166534;
        }

        .cancelado {
            background: #fee2e2;
            color: #991b1b;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-card {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 13px;
            padding: 24px;
            box-shadow: 0 5px 20px rgba(15, 23, 42, .04);
        }

        .info-icono {
            font-size: 27px;
            margin-bottom: 15px;
        }

        .info-card small {
            display: block;
            color: var(--gris);
            font-size: 13px;
            margin-bottom: 10px;
        }

        .info-card strong {
            display: block;
            color: #0f172a;
            font-size: 17px;
            line-height: 1.5;
        }

        .info-card .estado {
            display: inline-block;
        }

        .pedido-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 320px;
            gap: 25px;
            align-items: start;
        }

        .card {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(15, 23, 42, .04);
        }

        .card-header {
            padding: 24px;
            border-bottom: 1px solid var(--borde);
        }

        .card-header h2 {
            font-size: 20px;
            margin: 0 0 8px;
            color: #0f172a;
        }

        .card-header p {
            color: var(--gris);
            font-size: 13px;
            margin: 0;
            line-height: 1.7;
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
            color: #475569;
            text-align: left;
            padding: 16px;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        td {
            padding: 19px 16px;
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
            min-width: 190px;
        }

        .producto img {
            width: 75px;
            height: 85px;
            object-fit: cover;
            border-radius: 9px;
            border: 1px solid var(--borde);
            background: #f1f5f9;
        }

        .sin-imagen {
            width: 75px;
            height: 85px;
            background: #e2e8f0;
            border-radius: 9px;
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
            color: #0f172a;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 8px;
            line-height: 1.5;
        }

        .producto small {
            display: block;
            color: var(--gris);
            font-size: 12px;
            line-height: 1.7;
        }

        .variante-antigua {
            display: block;
            color: #92400e;
            font-size: 12px;
            margin-top: 5px;
            line-height: 1.6;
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

        .resumen {
            padding: 25px;
        }

        .resumen h2 {
            font-size: 20px;
            margin: 0 0 25px;
        }

        .resumen-fila {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .resumen-fila span:first-child {
            color: var(--gris);
        }

        .resumen-separador {
            height: 1px;
            background: var(--borde);
            margin: 25px 0;
        }

        .resumen-total {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .resumen-total strong {
            font-size: 17px;
        }

        .resumen-total .monto {
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
        }

        .nota {
            background: #eff6ff;
            color: #1e40af;
            border-radius: 9px;
            padding: 16px;
            font-size: 12px;
            line-height: 1.8;
            margin-top: 25px;
        }

        .resumen-acciones {
            margin-top: 25px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .resumen-acciones .btn {
            width: 100%;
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
            font-size: 13px;
        }

        @media (max-width: 1000px) {
            .pedido-layout {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 800px) {
            .info-grid {
                grid-template-columns: 1fr;
                gap: 13px;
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
                gap: 12px;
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

            .info-card {
                padding: 20px;
            }

            .resumen-total .monto {
                font-size: 24px;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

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
        📦 Consulta los detalles de tus compras en Los Laraveños
    </div>

    <main class="container">

        <div class="migas">
            <a href="{{ route('catalogo.index') }}">Inicio</a>
            <span>/</span>
            <a href="{{ route('pedidos.index') }}">Mis pedidos</a>
            <span>/</span>
            <span>Pedido #{{ $pedido->id }}</span>
        </div>

        <div id="mensajes-pedido">

            @if(session('success'))
                <div class="success">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error">
                    <strong>Revisa los siguientes errores:</strong>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>

        <div class="encabezado">
            <div>
                <h1>Pedido #{{ $pedido->id }}</h1>

                <p>
                    Consulta los productos comprados
                    y el estado actual de tu pedido.
                </p>
            </div>

            <div class="acciones-superiores">
                <a href="{{ route('pedidos.index') }}" class="btn btn-claro">
                    ← Mis pedidos
                </a>

                <a href="{{ route('catalogo.index') }}" class="btn btn-azul">
                    Seguir comprando
                </a>
            </div>
        </div>

        <section class="info-grid">

            <div class="info-card">
                <div class="info-icono">👤</div>
                <small>Cliente</small>
                <strong>{{ auth()->user()->name }}</strong>
            </div>

            <div class="info-card">
                <div class="info-icono">📅</div>
                <small>Fecha de compra</small>

                <strong>
                    {{ $pedido->created_at->format('d/m/Y H:i') }}
                </strong>
            </div>

            <div class="info-card">
                <div class="info-icono">📦</div>
                <small>Estado del pedido</small>

                <span class="estado {{ $pedido->estado }}">
                    {{ ucfirst($pedido->estado) }}
                </span>
            </div>

        </section>

        <div class="pedido-layout">

            <section class="card">

                <div class="card-header">
                    <h2>Productos de tu pedido</h2>

                    <p>
                        Detalle de las prendas incluidas en esta compra,
                        con sus tallas y colores seleccionados.
                    </p>
                </div>

                <div class="tabla-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Precio unitario</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($pedido->detalles as $detalle)
                                <tr>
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
                                                <span class="producto-nombre">
                                                    {{ $detalle->producto?->nombre ?? 'Producto no disponible' }}
                                                </span>

                                                @if($detalle->variante)
                                                    <small>
                                                        Talla:
                                                        {{ $detalle->variante->talla ?: 'N/D' }}
                                                    </small>

                                                    <small>
                                                        Color:
                                                        {{ $detalle->variante->color ?: 'N/D' }}
                                                    </small>
                                                @else
                                                    <span class="variante-antigua">
                                                        Variante no registrada
                                                    </span>
                                                @endif
                                            </div>

                                        </div>
                                    </td>

                                    <td>
                                        {{ $detalle->cantidad }}
                                    </td>

                                    <td>
                                        <span class="precio">
                                            ${{ number_format($detalle->precio_unitario, 2) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="subtotal">
                                            ${{ number_format($detalle->subtotal, 2) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </section>

            <aside class="card">
                <div class="resumen">

                    <h2>Resumen de compra</h2>

                    <div class="resumen-fila">
                        <span>Número de pedido</span>
                        <strong>#{{ $pedido->id }}</strong>
                    </div>

                    <div class="resumen-fila">
                        <span>Artículos comprados</span>

                        <strong>
                            {{ $pedido->detalles->sum('cantidad') }}
                        </strong>
                    </div>

                    <div class="resumen-fila">
                        <span>Total registrado</span>

                        <strong>
                            ${{ number_format($pedido->total, 2) }}
                        </strong>
                    </div>

                    <div class="resumen-separador"></div>

                    <div class="resumen-total">
                        <strong>Total</strong>

                        <span class="monto">
                            ${{ number_format($pedido->total, 2) }}
                        </span>
                    </div>

                    <div class="nota">
                        Los precios mostrados corresponden
                        al momento en que realizaste tu pedido.
                    </div>

                    <div class="resumen-acciones">
                        <a href="{{ route('pedidos.index') }}" class="btn btn-azul">
                            Ver mis pedidos
                        </a>

                        <a href="{{ route('catalogo.index') }}" class="btn btn-claro">
                            Seguir comprando
                        </a>
                    </div>

                </div>
            </aside>

        </div>

        <section class="beneficios">

            <div class="beneficio">
                <div class="beneficio-icono">🛍️</div>

                <strong>Historial de compras</strong>

                <p>
                    Consulta los productos de tus pedidos anteriores.
                </p>
            </div>

            <div class="beneficio">
                <div class="beneficio-icono">📦</div>

                <strong>Seguimiento del pedido</strong>

                <p>
                    Revisa si tu pedido está pendiente,
                    confirmado, enviado o entregado.
                </p>
            </div>

            <div class="beneficio">
                <div class="beneficio-icono">👕</div>

                <strong>Sigue explorando</strong>

                <p>
                    Descubre otras prendas disponibles en nuestra tienda.
                </p>
            </div>

        </section>

    </main>

    <footer class="footer">
        © {{ date('Y') }} Los Laraveños.
        Todos los derechos reservados.
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const mensajeExito = @json(session('success'));
            const mensajeError = @json(session('error'));
            const erroresValidacion = @json($errors->all());

            const contenedorMensajes =
                document.getElementById('mensajes-pedido');

            if (typeof Swal === 'undefined') {
                return;
            }

            let tipo = null;
            let titulo = '';
            let contenido = '';

            if (erroresValidacion.length > 0) {
                tipo = 'error';
                titulo = 'Revisa la información';
                contenido = erroresValidacion.join('\n');
            } else if (mensajeError) {
                tipo = 'error';
                titulo = 'No se pudo completar la operación';
                contenido = mensajeError;
            } else if (mensajeExito) {
                tipo = 'success';
                titulo = 'Operación realizada';
                contenido = mensajeExito;
            }

            if (!tipo) {
                return;
            }

            if (contenedorMensajes) {
                contenedorMensajes.style.display = 'none';
            }

            Swal.fire({
                icon: tipo,
                title: titulo,
                text: contenido,
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#2563eb'
            });

        });
    </script>

</body>
</html>
