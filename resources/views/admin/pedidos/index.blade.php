
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar pedidos - Los Laraveños</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #0f172a;
            color: white;
            padding: 22px 8%;
        }

        header h2 {
            margin: 0;
            font-size: 22px;
        }

        .container {
            max-width: 1150px;
            margin: 35px auto;
            padding: 0 18px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0000000d;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .top h2 {
            margin: 0 0 10px;
            color: #0f172a;
            font-size: 24px;
        }

        .top p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 11px 16px;
            border-radius: 7px;
            font-weight: bold;
            font-size: 14px;
            white-space: nowrap;
            transition: background .2s;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .tabla-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th {
            background: #0f172a;
            color: white;
            text-align: left;
            padding: 14px;
            font-size: 13px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .estado {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 13px;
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

        .vacio {
            text-align: center;
            padding: 40px 10px;
            color: #64748b;
        }

        .paginacion {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
        }

        .paginacion-info {
            font-size: 13px;
            color: #64748b;
            line-height: 1.6;
        }

        .paginacion-info strong {
            color: #0f172a;
        }

        .paginacion-enlaces {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
        }

        .pagina {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            min-width: 38px;
            height: 38px;
            padding: 0 12px;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            background: white;
            color: #334155;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: all .2s;
        }

        a.pagina:hover {
            background: #eff6ff;
            border-color: #2563eb;
            color: #2563eb;
        }

        .pagina-activa {
            background: #2563eb;
            border-color: #2563eb;
            color: white;
        }

        .pagina-deshabilitada {
            background: #f8fafc;
            color: #94a3b8;
            cursor: not-allowed;
        }

        .pagina-puntos {
            border-color: transparent;
            background: transparent;
            color: #64748b;
        }

        .mensaje {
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

        .mensaje-error ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        @media (max-width: 768px) {
            header {
                padding: 20px;
            }

            header h2 {
                font-size: 18px;
                line-height: 1.5;
            }

            .container {
                margin: 20px auto;
                padding: 0 12px;
            }

            .card {
                padding: 18px;
            }

            .top h2 {
                font-size: 21px;
            }

            .top {
                align-items: flex-start;
            }

            .paginacion {
                flex-direction: column;
                justify-content: center;
                text-align: center;
            }

            .paginacion-enlaces {
                justify-content: center;
            }

            .pagina {
                min-width: 34px;
                height: 36px;
                padding: 0 9px;
                font-size: 12px;
            }

            th,
            td {
                padding: 12px;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<header>
    <h2>Los Laraveños | Administración de pedidos</h2>
</header>

<div class="container">
    <div class="card">

        <div class="top">
            <div>
                <h2>Pedidos de clientes</h2>
                <p>Consulta y administra las compras realizadas.</p>
            </div>

            <a href="{{ route('admin.index') }}" class="btn">
                ← Volver al panel
            </a>
        </div>

        <div id="mensajes-pedidos">

            @if(session('success'))
                <div class="mensaje mensaje-exito">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mensaje mensaje-error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mensaje mensaje-error">
                    <strong>Revisa los siguientes errores:</strong>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>

        @if($pedidos->isEmpty())

            <div class="vacio">
                <h3>No hay pedidos registrados.</h3>

                <p>
                    Los pedidos aparecerán aquí cuando los clientes compren.
                </p>
            </div>

        @else

            <div class="tabla-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>N.º pedido</th>
                            <th>Cliente</th>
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
                                    <strong>#{{ $pedido->id }}</strong>
                                </td>

                                <td>
                                    {{ $pedido->user?->name ?? 'Usuario no disponible' }}
                                </td>

                                <td>
                                    {{ $pedido->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    <strong>
                                        ${{ number_format($pedido->total, 2) }}
                                    </strong>
                                </td>

                                <td>
                                    <span class="estado {{ $pedido->estado }}">
                                        {{ $pedido->estado }}
                                    </span>
                                </td>

                                <td>
                                    <a
                                        href="{{ route('admin.pedidos.show', $pedido) }}"
                                        class="btn">
                                        Ver detalles
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <div class="paginacion">

                <div class="paginacion-info">

                    Mostrando
                    <strong>{{ $pedidos->firstItem() }}</strong>
                    al
                    <strong>{{ $pedidos->lastItem() }}</strong>
                    de
                    <strong>{{ $pedidos->total() }}</strong>
                    pedidos registrados.

                </div>

                @if($pedidos->hasPages())

                    @php
                        $paginaActual = $pedidos->currentPage();
                        $ultimaPagina = $pedidos->lastPage();

                        $inicio = max(1, $paginaActual - 2);
                        $fin = min($ultimaPagina, $paginaActual + 2);
                    @endphp

                    <nav
                        class="paginacion-enlaces"
                        aria-label="Paginación de pedidos">

                        @if($pedidos->onFirstPage())

                            <span
                                class="pagina pagina-deshabilitada"
                                aria-disabled="true">
                                ‹ Anterior
                            </span>

                        @else

                            <a
                                href="{{ $pedidos->previousPageUrl() }}"
                                class="pagina"
                                rel="prev">
                                ‹ Anterior
                            </a>

                        @endif

                        @if($inicio > 1)

                            <a
                                href="{{ $pedidos->url(1) }}"
                                class="pagina">
                                1
                            </a>

                            @if($inicio > 2)
                                <span class="pagina pagina-puntos">
                                    ...
                                </span>
                            @endif

                        @endif

                        @for($pagina = $inicio; $pagina <= $fin; $pagina++)

                            @if($pagina == $paginaActual)

                                <span
                                    class="pagina pagina-activa"
                                    aria-current="page">
                                    {{ $pagina }}
                                </span>

                            @else

                                <a
                                    href="{{ $pedidos->url($pagina) }}"
                                    class="pagina">
                                    {{ $pagina }}
                                </a>

                            @endif

                        @endfor

                        @if($fin < $ultimaPagina)

                            @if($fin < $ultimaPagina - 1)

                                <span class="pagina pagina-puntos">
                                    ...
                                </span>

                            @endif

                            <a
                                href="{{ $pedidos->url($ultimaPagina) }}"
                                class="pagina">
                                {{ $ultimaPagina }}
                            </a>

                        @endif

                        @if($pedidos->hasMorePages())

                            <a
                                href="{{ $pedidos->nextPageUrl() }}"
                                class="pagina"
                                rel="next">
                                Siguiente ›
                            </a>

                        @else

                            <span
                                class="pagina pagina-deshabilitada"
                                aria-disabled="true">
                                Siguiente ›
                            </span>

                        @endif

                    </nav>

                @endif

            </div>

        @endif

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const mensajeExito = @json(session('success'));
        const mensajeError = @json(session('error'));
        const erroresValidacion = @json($errors->all());

        const contenedorMensajes =
            document.getElementById('mensajes-pedidos');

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
