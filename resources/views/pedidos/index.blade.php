<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mis pedidos | Los Laraveños</title>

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
            padding: 12px 20px;
            text-align: center;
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
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }

        .encabezado h1 {
            font-size: 32px;
            color: #0f172a;
            letter-spacing: -1px;
            margin: 0 0 10px;
        }

        .encabezado p {
            color: var(--gris);
            font-size: 14px;
            margin: 0;
            line-height: 1.7;
        }

        .acciones-superiores {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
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

        .resumen {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .resumen-card {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 13px;
            padding: 24px;
            box-shadow: 0 5px 20px rgba(15,23,42,.04);
        }

        .resumen-icono {
            font-size: 29px;
            margin-bottom: 15px;
        }

        .resumen-card small {
            display: block;
            color: var(--gris);
            font-size: 13px;
            margin-bottom: 10px;
        }

        .resumen-card strong {
            font-size: 27px;
            font-weight: 800;
            color: #0f172a;
        }

        .card {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(15,23,42,.04);
        }

        .card-header {
            padding: 24px;
            border-bottom: 1px solid var(--borde);
        }

        .card-header h2 {
            font-size: 20px;
            margin: 0 0 9px;
            color: #0f172a;
        }

        .card-header p {
            font-size: 13px;
            color: var(--gris);
            margin: 0;
            line-height: 1.6;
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
            padding: 16px;
            text-align: left;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .4px;
            white-space: nowrap;
        }

        td {
            padding: 19px 16px;
            border-bottom: 1px solid var(--borde);
            font-size: 14px;
            vertical-align: middle;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .numero-pedido {
            color: var(--principal);
            font-weight: 800;
            font-size: 15px;
        }

        .fecha {
            color: var(--gris);
            font-size: 13px;
            white-space: nowrap;
        }

        .total {
            color: #0f172a;
            font-weight: 800;
            font-size: 15px;
            white-space: nowrap;
        }

        .estado {
            display: inline-block;
            padding: 8px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
            white-space: nowrap;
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

        .paginacion {
            padding: 22px 24px;
            border-top: 1px solid var(--borde);
        }

        .paginacion {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }
        .paginacion-info { color: var(--gris); font-size: 13px; }
        .paginacion-info strong { color: var(--texto); }
        .paginacion-enlaces { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
        .pagina {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            border: 1px solid var(--borde);
            border-radius: 7px;
            background: white;
            color: var(--texto);
            font-size: 13px;
            font-weight: bold;
        }
        a.pagina:hover { background: #eff6ff; border-color: var(--principal); color: var(--principal); }
        .pagina-activa { background: var(--principal); border-color: var(--principal); color: white; }
        .pagina-deshabilitada { background: #f8fafc; color: #94a3b8; cursor: not-allowed; }
        .pagina-puntos { border-color: transparent; }
        @media (max-width: 700px) {
            .paginacion { justify-content: center; text-align: center; }
            .paginacion-enlaces { justify-content: center; }
        }

        .vacio {
            padding: 65px 20px;
            text-align: center;
        }

        .vacio-icono {
            font-size: 65px;
            margin-bottom: 20px;
        }

        .vacio h3 {
            font-size: 24px;
            margin-bottom: 13px;
        }

        .vacio p {
            color: var(--gris);
            font-size: 14px;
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
            font-size: 13px;
        }

        @media (max-width: 800px) {
            .resumen {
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

            .card-header {
                padding: 18px;
            }

            .resumen-card {
                padding: 20px;
            }

            .paginacion {
                padding: 18px;
            }
        }

        /* MENSAJES DE RESPALDO PARA SWEETALERT2 */

        .mensaje-exito,
        .mensaje-error {
            padding: 16px 20px;
            border-radius: 9px;
            margin-bottom: 25px;
            font-size: 13px;
            line-height: 1.7;
        }

        .mensaje-exito {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .mensaje-error {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .mensaje-error ul {
            margin: 9px 0 0;
            padding-left: 20px;
        }
    </style>

    {{-- SweetAlert2 para esta vista independiente --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    {{-- Barra de navegación --}}
    <header class="navbar">

        <a href="{{ route('catalogo.index') }}" class="logo">
            Los <span>Laraveños</span>
        </a>

        <nav class="nav-links">

            <a href="{{ route('catalogo.index') }}">
                Inicio
            </a>

            <a href="{{ route('catalogo.index') }}#productos">
                Catálogo
            </a>

            <a href="{{ route('carrito.index') }}">
                🛒 Mi carrito
            </a>

            <a href="{{ route('pedidos.index') }}">
                Mis pedidos
            </a>

            <a href="{{ route('dashboard') }}">
                Mi cuenta
            </a>

        </nav>

    </header>

    <div class="barra-superior">
        📦 Consulta el historial de tus compras en Los Laraveños
    </div>

    <main class="container">

        {{-- Navegación --}}
        <div class="migas">

            <a href="{{ route('catalogo.index') }}">
                Inicio
            </a>

            <span>/</span>

            <span>Mis pedidos</span>

        </div>

        {{-- Encabezado --}}
        <div class="encabezado">

            <div>

                <h1>
                    📦 Mis pedidos
                </h1>

                <p>
                    Consulta tus compras y revisa
                    el estado de cada pedido realizado.
                </p>

            </div>

            <div class="acciones-superiores">

                <a
                    href="{{ route('catalogo.index') }}"
                    class="btn btn-claro">

                    ← Seguir comprando

                </a>

                <a
                    href="{{ route('carrito.index') }}"
                    class="btn btn-azul">

                    🛒 Mi carrito

                </a>

            </div>

        </div>

        {{--
            Mensajes de Laravel.
            SweetAlert2 los mostrará cuando esté disponible.
            Si no carga, permanecerán visibles los mensajes HTML.
        --}}
        <div id="mensajes-pedidos">

            @if(session('success'))

                <div class="mensaje-exito">
                    ✓ {{ session('success') }}
                </div>

            @endif

            @if(session('error'))

                <div class="mensaje-error">
                    {{ session('error') }}
                </div>

            @endif

            @if($errors->any())

                <div class="mensaje-error">

                    <strong>Revisa los siguientes errores:</strong>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif

        </div>

        {{-- Resumen de pedidos --}}
        <section class="resumen">

            <div class="resumen-card">

                <div class="resumen-icono">
                    📦
                </div>

                <small>
                    Total de pedidos realizados
                </small>

                <strong>
                    {{ $pedidos->total() }}
                </strong>

            </div>

            <div class="resumen-card">

                <div class="resumen-icono">
                    ⏳
                </div>

                <small>
                    Pendientes en esta página
                </small>

                <strong>
                    {{ $pedidos->where('estado', 'pendiente')->count() }}
                </strong>

            </div>

            <div class="resumen-card">

                <div class="resumen-icono">
                    ✅
                </div>

                <small>
                    Entregados en esta página
                </small>

                <strong>
                    {{ $pedidos->where('estado', 'entregado')->count() }}
                </strong>

            </div>

        </section>

        {{-- Historial --}}
        <section class="card">

            <div class="card-header">

                <h2>
                    Historial de compras
                </h2>

                <p>
                    Aquí puedes consultar los pedidos
                    que has realizado en nuestra tienda.
                </p>

            </div>

            @if($pedidos->isEmpty())

                <div class="vacio">

                    <div class="vacio-icono">
                        🛍️
                    </div>

                    <h3>
                        Aún no has realizado pedidos
                    </h3>

                    <p>
                        Explora nuestro catálogo y encuentra
                        las prendas que más te gusten.
                        Tus compras aparecerán aquí.
                    </p>

                    <a
                        href="{{ route('catalogo.index') }}"
                        class="btn btn-azul">

                        Explorar productos →

                    </a>

                </div>

            @else

                <div class="tabla-responsive">

                    <table>

                        <thead>
                            <tr>
                                <th>N.º pedido</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($pedidos as $pedido)

                                <tr>

                                    <td>
                                        <span class="numero-pedido">
                                            #{{ $pedido->id }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="fecha">
                                            {{ $pedido->created_at->format('d/m/Y H:i') }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="total">
                                            ${{ number_format($pedido->total, 2) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="estado {{ $pedido->estado }}">
                                            {{ ucfirst($pedido->estado) }}
                                        </span>
                                    </td>

                                    <td>
                                        <a
                                            href="{{ route('pedidos.show', $pedido) }}"
                                            class="btn btn-azul">

                                            Ver detalles →

                                        </a>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="paginacion">
                    <div class="paginacion-info">
                        Mostrando del <strong>{{ $pedidos->firstItem() }}</strong>
                        al <strong>{{ $pedidos->lastItem() }}</strong>
                        de <strong>{{ $pedidos->total() }}</strong> pedidos realizados.
                    </div>
                    @if($pedidos->hasPages())
                        @php
                            $actual = $pedidos->currentPage();
                            $ultima = $pedidos->lastPage();
                            $inicio = max(1, $actual - 2);
                            $fin = min($ultima, $actual + 2);
                        @endphp
                        <nav class="paginacion-enlaces" aria-label="Paginación de pedidos">
                            @if($pedidos->onFirstPage())
                                <span class="pagina pagina-deshabilitada" aria-disabled="true">‹ Anterior</span>
                            @else
                                <a class="pagina" href="{{ $pedidos->previousPageUrl() }}" rel="prev">‹ Anterior</a>
                            @endif
                            @if($inicio > 1)
                                <a class="pagina" href="{{ $pedidos->url(1) }}">1</a>
                                @if($inicio > 2)
                                    <span class="pagina pagina-puntos">…</span>
                                @endif
                            @endif
                            @for($pagina = $inicio; $pagina <= $fin; $pagina++)
                                @if($pagina === $actual)
                                    <span class="pagina pagina-activa" aria-current="page">{{ $pagina }}</span>
                                @else
                                    <a class="pagina" href="{{ $pedidos->url($pagina) }}">{{ $pagina }}</a>
                                @endif
                            @endfor
                            @if($fin < $ultima)
                                @if($fin < $ultima - 1)
                                    <span class="pagina pagina-puntos">…</span>
                                @endif
                                <a class="pagina" href="{{ $pedidos->url($ultima) }}">{{ $ultima }}</a>
                            @endif
                            @if($pedidos->hasMorePages())
                                <a class="pagina" href="{{ $pedidos->nextPageUrl() }}" rel="next">Siguiente ›</a>
                            @else
                                <span class="pagina pagina-deshabilitada" aria-disabled="true">Siguiente ›</span>
                            @endif
                        </nav>
                    @endif
                </div>

            @endif

        </section>

        {{-- Información adicional --}}
        <section class="beneficios">

            <div class="beneficio">

                <div class="beneficio-icono">
                    🛍️
                </div>

                <strong>
                    Compra fácilmente
                </strong>

                <p>
                    Explora las prendas disponibles
                    y agrégalas a tu carrito.
                </p>

            </div>

            <div class="beneficio">

                <div class="beneficio-icono">
                    📦
                </div>

                <strong>
                    Consulta tus compras
                </strong>

                <p>
                    Revisa tus pedidos anteriores
                    y los productos que compraste.
                </p>

            </div>

            <div class="beneficio">

                <div class="beneficio-icono">
                    🔎
                </div>

                <strong>
                    Revisa el estado
                </strong>

                <p>
                    Consulta si tu pedido está pendiente,
                    confirmado, enviado o entregado.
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

            /*
             * Mensajes enviados por Laravel.
             */
            const mensajeExito = @json(session('success'));
            const mensajeError = @json(session('error'));
            const erroresValidacion = @json($errors->all());

            const contenedorMensajes =
                document.getElementById('mensajes-pedidos');

            /*
             * Si SweetAlert2 no está disponible,
             * los mensajes HTML permanecen visibles.
             */
            if (typeof Swal === 'undefined') {
                return;
            }

            let tipo = null;
            let titulo = '';
            let contenido = '';

            /*
             * Prioridad:
             * 1. Errores de validación.
             * 2. Error de sesión.
             * 3. Mensaje de éxito.
             */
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

            /*
             * Ocultar los mensajes HTML solamente
             * cuando SweetAlert2 esté disponible.
             */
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
