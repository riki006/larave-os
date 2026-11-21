
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Historial del Cliente | Los Laraveños</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f1f5f9;
            color: #1e293b;
            font-family: Arial, Helvetica, sans-serif;
        }

        a {
            text-decoration: none;
        }

        /* ENCABEZADO */

        .hist-header {
            background: #0f172a;
            color: white;
            padding: 23px 5%;
        }

        .hist-header-inner {
            max-width: 1200px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .hist-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .hist-logo {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .hist-brand h2 {
            margin: 0 0 6px;
            font-size: 21px;
            font-weight: 800;
        }

        .hist-brand p {
            margin: 0;
            color: #cbd5e1;
            font-size: 12px;
        }

        .hist-header-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: white;
            background: #1e293b;
            border: 1px solid #475569;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 13px;
            font-weight: bold;
        }

        .hist-header-link:hover {
            background: #334155;
        }

        /* CONTENEDOR */

        .hist-container {
            max-width: 1200px;
            margin: 35px auto 65px;
            padding: 0 20px;
        }

        .hist-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 26px;
            font-size: 13px;
            color: #64748b;
        }

        .hist-breadcrumb a {
            color: #2563eb;
            font-weight: bold;
        }

        .hist-title-area {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .hist-title-area h1 {
            margin: 0 0 10px;
            color: #0f172a;
            font-size: 30px;
            font-weight: 800;
        }

        .hist-title-area p {
            margin: 0;
            font-size: 14px;
            line-height: 1.7;
            color: #64748b;
        }

        .hist-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 17px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: background .2s;
        }

        .hist-btn:hover {
            background: #1d4ed8;
        }

        .hist-btn-light {
            background: white;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .hist-btn-light:hover {
            background: #f8fafc;
        }

        /* TARJETAS */

        .hist-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            margin-bottom: 27px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, .04);
        }

        .hist-card-header {
            padding: 25px 28px;
            border-bottom: 1px solid #e2e8f0;
        }

        .hist-card-header h2 {
            margin: 0 0 9px;
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
        }

        .hist-card-header p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        /* INFORMACIÓN DEL CLIENTE */

        .hist-profile {
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 25px 28px;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .hist-avatar {
            width: 66px;
            height: 66px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .hist-profile h3 {
            margin: 0 0 7px;
            font-size: 19px;
            color: #0f172a;
        }

        .hist-profile p {
            margin: 0;
            font-size: 13px;
            color: #64748b;
            overflow-wrap: anywhere;
        }

        .hist-info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 25px;
            padding: 28px;
        }

        .hist-info-item {
            min-width: 0;
        }

        .hist-info-label {
            display: block;
            margin-bottom: 10px;
            font-size: 12px;
            font-weight: bold;
            color: #64748b;
        }

        .hist-info-value {
            display: block;
            color: #0f172a;
            font-size: 14px;
            font-weight: bold;
            line-height: 1.6;
            overflow-wrap: anywhere;
        }

        /* ESTADÍSTICAS */

        .hist-stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 28px;
        }

        .hist-stat {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 25px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
        }

        .hist-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 18px;
        }

        .hist-stat-icon {
            width: 49px;
            height: 49px;
            background: #dbeafe;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .hist-stat-green .hist-stat-icon {
            background: #dcfce7;
        }

        .hist-stat-label {
            margin: 0 0 12px;
            font-size: 13px;
            font-weight: bold;
            color: #64748b;
        }

        .hist-stat-number {
            font-size: 31px;
            font-weight: 800;
            color: #0f172a;
            overflow-wrap: anywhere;
        }

        .hist-stat-description {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 10px;
            line-height: 1.6;
        }

        /* TABLA DE PEDIDOS */

        .hist-table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .hist-table {
            width: 100%;
            min-width: 740px;
            border-collapse: collapse;
        }

        .hist-table th {
            padding: 17px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            color: #475569;
            font-size: 12px;
            font-weight: bold;
            text-align: left;
        }

        .hist-table td {
            padding: 18px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
            color: #475569;
        }

        .hist-table tbody tr:hover {
            background: #f8fafc;
        }

        .hist-table tbody tr:last-child td {
            border-bottom: none;
        }

        .hist-order-id {
            color: #2563eb;
            font-weight: bold;
        }

        .hist-total {
            color: #0f172a;
            font-weight: 800;
        }

        /* ESTADOS */

        .hist-status {
            display: inline-block;
            padding: 8px 12px;
            border-radius: 20px;
            background: #e2e8f0;
            color: #475569;
            font-size: 11px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .hist-status.pendiente {
            background: #fef3c7;
            color: #92400e;
        }

        .hist-status.confirmado {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .hist-status.enviado {
            background: #e0e7ff;
            color: #4338ca;
        }

        .hist-status.entregado {
            background: #dcfce7;
            color: #166534;
        }

        .hist-status.cancelado {
            background: #fee2e2;
            color: #991b1b;
        }

        /* ESTADO VACÍO */

        .hist-empty {
            text-align: center;
            padding: 55px 20px;
        }

        .hist-empty-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .hist-empty h3 {
            margin: 0 0 10px;
            color: #0f172a;
        }

        .hist-empty p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        /* PAGINACIÓN */

        .hist-pagination {
            padding: 22px 25px;
            border-top: 1px solid #e2e8f0;
        }

        .hist-pagination svg {
            width: 20px;
            height: 20px;
        }

        /* NOTA */

        .hist-note {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 18px 20px;
            color: #1e40af;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 27px;
        }

        /* MENSAJES DE RESPALDO */

        .hist-mensaje {
            padding: 16px 20px;
            border-radius: 9px;
            margin-bottom: 25px;
            font-size: 13px;
            line-height: 1.7;
        }

        .hist-mensaje-exito {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .hist-mensaje-error {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .hist-mensaje-error ul {
            margin: 9px 0 0;
            padding-left: 20px;
        }

        /* FOOTER */

        .hist-footer {
            text-align: center;
            padding: 28px 15px;
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.8;
        }

        /* RESPONSIVE */

        @media (max-width: 700px) {
            .hist-container {
                padding: 0 13px;
                margin-top: 25px;
            }

            .hist-title-area h1 {
                font-size: 25px;
            }

            .hist-header {
                padding: 20px 15px;
            }

            .hist-header-link {
                width: 100%;
                justify-content: center;
            }

            .hist-title-area .hist-btn {
                width: 100%;
            }

            .hist-info-grid {
                grid-template-columns: 1fr;
                gap: 22px;
                padding: 20px;
            }

            .hist-profile {
                padding: 20px;
            }

            .hist-stats {
                grid-template-columns: 1fr;
            }

            .hist-card-header {
                padding: 20px;
            }

            .hist-stat-number {
                font-size: 27px;
            }

            .hist-pagination {
                padding: 18px 12px;
            }
        }
    </style>

    {{-- SweetAlert2 para esta vista independiente --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    {{-- ENCABEZADO --}}
    <header class="hist-header">

        <div class="hist-header-inner">

            <div class="hist-brand">

                <div class="hist-logo">
                    👥
                </div>

                <div>
                    <h2>Los Laraveños</h2>
                    <p>Historial de compras del cliente</p>
                </div>

            </div>

            <a
                href="{{ route('admin.clientes.index') }}"
                class="hist-header-link">

                ← Volver a clientes

            </a>

        </div>

    </header>

    <main class="hist-container">

        {{-- NAVEGACIÓN --}}
        <div class="hist-breadcrumb">

            <a href="{{ route('admin.index') }}">
                Administración
            </a>

            <span>/</span>

            <a href="{{ route('admin.clientes.index') }}">
                Clientes
            </a>

            <span>/</span>

            <span>Historial</span>

        </div>

        {{-- TÍTULO --}}
        <div class="hist-title-area">

            <div>

                <h1>📋 Historial del cliente</h1>

                <p>
                    Consulta la información y los pedidos
                    realizados por este cliente.
                </p>

            </div>

            <a
                href="{{ route('admin.clientes.index') }}"
                class="hist-btn hist-btn-light">

                ← Volver al listado

            </a>

        </div>

        {{--
            Mensajes de Laravel.
            SweetAlert2 los mostrará cuando esté disponible.
            Si no carga, permanecerán visibles estos avisos.
        --}}
        <div id="hist-mensajes">

            @if(session('success'))

                <div class="hist-mensaje hist-mensaje-exito">
                    ✓ {{ session('success') }}
                </div>

            @endif

            @if(session('error'))

                <div class="hist-mensaje hist-mensaje-error">
                    {{ session('error') }}
                </div>

            @endif

            @if($errors->any())

                <div class="hist-mensaje hist-mensaje-error">

                    <strong>Revisa los siguientes errores:</strong>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif

        </div>

        {{-- INFORMACIÓN DEL CLIENTE --}}
        <section class="hist-card">

            <div class="hist-card-header">

                <h2>👤 Información del cliente</h2>

                <p>
                    Datos generales de la cuenta registrada
                    en Los Laraveños.
                </p>

            </div>

            <div class="hist-profile">

                <div class="hist-avatar">
                    {{ strtoupper(mb_substr($cliente->name, 0, 1)) }}
                </div>

                <div>

                    <h3>{{ $cliente->name }}</h3>

                    <p>{{ $cliente->email }}</p>

                </div>

            </div>

            <div class="hist-info-grid">

                <div class="hist-info-item">

                    <span class="hist-info-label">
                        Nombre completo
                    </span>

                    <span class="hist-info-value">
                        {{ $cliente->name }}
                    </span>

                </div>

                <div class="hist-info-item">

                    <span class="hist-info-label">
                        Correo electrónico
                    </span>

                    <span class="hist-info-value">
                        {{ $cliente->email }}
                    </span>

                </div>

                <div class="hist-info-item">

                    <span class="hist-info-label">
                        Fecha de registro
                    </span>

                    <span class="hist-info-value">
                        {{ $cliente->created_at->format('d/m/Y') }}
                    </span>

                </div>

                <div class="hist-info-item">

                    <span class="hist-info-label">
                        Identificador del cliente
                    </span>

                    <span class="hist-info-value">
                        #{{ $cliente->id }}
                    </span>

                </div>

            </div>

        </section>

        {{-- ESTADÍSTICAS --}}
        <section class="hist-stats">

            <div class="hist-stat">

                <div class="hist-stat-top">

                    <div class="hist-stat-icon">
                        🛒
                    </div>

                </div>

                <p class="hist-stat-label">
                    Total de pedidos
                </p>

                <div class="hist-stat-number">
                    {{ $totalPedidos }}
                </div>

                <div class="hist-stat-description">
                    Pedidos realizados por este cliente
                </div>

            </div>

            <div class="hist-stat hist-stat-green">

                <div class="hist-stat-top">

                    <div class="hist-stat-icon">
                        💰
                    </div>

                </div>

                <p class="hist-stat-label">
                    Total de compras no canceladas
                </p>

                <div class="hist-stat-number">
                    ${{ number_format($totalCompras, 2) }}
                </div>

                <div class="hist-stat-description">
                    Monto acumulado de pedidos no cancelados
                </div>

            </div>

        </section>

        {{-- HISTORIAL DE PEDIDOS --}}
        <section class="hist-card">

            <div class="hist-card-header">

                <h2>🛍️ Historial de compras</h2>

                <p>
                    Revisa los pedidos realizados,
                    sus fechas, montos y estados.
                </p>

            </div>

            @if($pedidos->isEmpty())

                <div class="hist-empty">

                    <div class="hist-empty-icon">
                        📭
                    </div>

                    <h3>Sin pedidos registrados</h3>

                    <p>
                        Este cliente todavía no ha
                        realizado compras en la tienda.
                    </p>

                </div>

            @else

                <div class="hist-table-responsive">

                    <table class="hist-table">

                        <thead>

                            <tr>
                                <th>Pedido</th>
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

                                        <span class="hist-order-id">
                                            #{{ $pedido->id }}
                                        </span>

                                    </td>

                                    <td>
                                        {{ $pedido->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    <td>

                                        <span class="hist-total">
                                            ${{ number_format($pedido->total, 2) }}
                                        </span>

                                    </td>

                                    <td>

                                        <span class="hist-status {{ $pedido->estado }}">
                                            {{ ucfirst($pedido->estado) }}
                                        </span>

                                    </td>

                                    <td>

                                        <a
                                            href="{{ route('admin.pedidos.show', $pedido) }}"
                                            class="hist-btn">

                                            Ver pedido

                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- PAGINACIÓN --}}
                <div class="hist-pagination">
                    {{ $pedidos->links() }}
                </div>

            @endif

        </section>

        {{-- NOTA --}}
        <div class="hist-note">

            ℹ️ El total de compras mostrado corresponde
            a los pedidos que no han sido cancelados.
            Desde el historial puedes consultar los detalles
            de cada pedido registrado.

        </div>

        {{-- VOLVER --}}
        <a
            href="{{ route('admin.clientes.index') }}"
            class="hist-btn hist-btn-light">

            ← Volver a clientes

        </a>

    </main>

    <footer class="hist-footer">

        © {{ date('Y') }} Los Laraveños.

        <div>
            Sistema de administración de tienda en línea.
        </div>

    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /*
             * Mensajes enviados desde Laravel.
             */
            const mensajeExito = @json(session('success'));
            const mensajeError = @json(session('error'));
            const erroresValidacion = @json($errors->all());

            const contenedorMensajes =
                document.getElementById('hist-mensajes');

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
             * Prioridad de los mensajes:
             * 1. Errores de validación.
             * 2. Errores de sesión.
             * 3. Mensajes de éxito.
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
             * Ocultar mensajes HTML solamente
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
