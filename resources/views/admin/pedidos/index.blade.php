
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar pedidos - Los Laraveños</title>

    <style>
        * { box-sizing: border-box; }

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

        header h2 { margin: 0; }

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

        .btn {
            display: inline-block;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 11px 16px;
            border-radius: 7px;
            font-weight: bold;
            font-size: 14px;
        }

        .tabla-responsive { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #0f172a;
            color: white;
            text-align: left;
            padding: 14px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        tr:hover { background: #f8fafc; }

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

        .paginacion { margin-top: 20px; }

        /*
         * Mensajes de respaldo.
         * Se muestran si SweetAlert2 no está disponible.
         */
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
    </style>

    {{-- SweetAlert2 para esta vista independiente --}}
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
                Volver al panel
            </a>
        </div>

        {{--
            Mensajes de Laravel.
            SweetAlert2 los mostrará cuando esté disponible.
            Si no carga, se conservarán estos avisos.
        --}}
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
                <p>Los pedidos aparecerán aquí cuando los clientes compren.</p>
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
                                <td><strong>#{{ $pedido->id }}</strong></td>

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
                {{ $pedidos->links() }}
            </div>

        @endif

    </div>
</div>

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
         * Ocultar avisos HTML únicamente cuando
         * SweetAlert2 está disponible.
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
