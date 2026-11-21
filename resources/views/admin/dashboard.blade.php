
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel de Administración | Los Laraveños</title>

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

        .admin-header {
            background: #0f172a;
            color: white;
            padding: 22px 5%;
        }

        .admin-header-inner {
            max-width: 1250px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .admin-logo {
            width: 48px;
            height: 48px;
            background: #2563eb;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .admin-brand h2 {
            margin: 0 0 5px;
            font-size: 21px;
            font-weight: 800;
        }

        .admin-brand p {
            margin: 0;
            color: #cbd5e1;
            font-size: 12px;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .admin-user-info {
            text-align: right;
        }

        .admin-user-info strong {
            display: block;
            font-size: 13px;
        }

        .admin-user-info span {
            display: block;
            margin-top: 5px;
            font-size: 12px;
            color: #cbd5e1;
        }

        .admin-avatar {
            width: 42px;
            height: 42px;
            background: #334155;
            border: 1px solid #475569;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 19px;
        }

        .admin-logout {
            background: #dc2626;
            color: white;
            border: none;
            border-radius: 8px;
            padding: 11px 15px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .admin-logout:hover {
            background: #b91c1c;
        }

        /* CONTENEDOR */

        .admin-container {
            max-width: 1250px;
            margin: 35px auto 65px;
            padding: 0 20px;
        }

        .admin-breadcrumb {
            color: #64748b;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .admin-breadcrumb strong {
            color: #2563eb;
        }

        .admin-title-area {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 30px;
        }

        .admin-title-area h1 {
            font-size: 30px;
            font-weight: 800;
            margin: 0 0 10px;
            color: #0f172a;
        }

        .admin-title-area p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            margin: 0;
        }

        .admin-date {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 12px 17px;
            color: #475569;
            font-size: 13px;
            font-weight: bold;
        }

        /* ESTADÍSTICAS */

        .admin-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 35px;
        }

        .admin-stat {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 23px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
            transition: transform .2s, box-shadow .2s;
            min-width: 0;
        }

        .admin-stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(15, 23, 42, .08);
        }

        .admin-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
        }

        .admin-stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .admin-stat-blue .admin-stat-icon {
            background: #dbeafe;
        }

        .admin-stat-purple .admin-stat-icon {
            background: #f3e8ff;
        }

        .admin-stat-amber .admin-stat-icon {
            background: #fef3c7;
        }

        .admin-stat-green .admin-stat-icon {
            background: #dcfce7;
        }

        .admin-stat-label {
            margin: 0 0 12px;
            color: #64748b;
            font-size: 13px;
            font-weight: bold;
        }

        .admin-stat-number {
            font-size: 31px;
            font-weight: 800;
            color: #0f172a;
            overflow-wrap: anywhere;
        }

        .admin-stat-description {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 10px;
        }

        .admin-stat-sales {
            grid-column: span 4;
            background: linear-gradient(120deg, #0f172a, #1e40af);
            color: white;
            border: none;
        }

        .admin-stat-sales .admin-stat-label,
        .admin-stat-sales .admin-stat-description {
            color: #cbd5e1;
        }

        .admin-stat-sales .admin-stat-number {
            color: white;
            font-size: 36px;
        }

        .admin-stat-sales .admin-stat-icon {
            background: rgba(255, 255, 255, .15);
        }

        /* SECCIONES */

        .admin-section {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            margin-bottom: 30px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, .04);
            overflow: hidden;
        }

        .admin-section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 25px 28px;
            border-bottom: 1px solid #e2e8f0;
        }

        .admin-section-header h2 {
            margin: 0 0 9px;
            font-size: 21px;
            font-weight: 800;
            color: #0f172a;
        }

        .admin-section-header p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        /* ACCESOS RÁPIDOS */

        .admin-access-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            padding: 28px;
        }

        .admin-access {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 22px;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            background: #f8fafc;
            color: #1e293b;
            transition: all .2s;
            min-width: 0;
        }

        .admin-access:hover {
            background: #eff6ff;
            border-color: #93c5fd;
            transform: translateY(-3px);
        }

        .admin-access-icon {
            width: 48px;
            height: 48px;
            border-radius: 11px;
            background: #dbeafe;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
        }

        .admin-access strong {
            display: block;
            font-size: 15px;
            margin: 3px 0 8px;
            color: #0f172a;
        }

        .admin-access p {
            font-size: 12px;
            line-height: 1.7;
            color: #64748b;
            margin: 0;
        }

        .admin-access-arrow {
            margin-left: auto;
            color: #2563eb;
            font-weight: bold;
            font-size: 18px;
        }

        /* TABLA */

        .admin-table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 760px;
        }

        .admin-table th {
            padding: 16px 20px;
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            text-align: left;
            font-weight: bold;
            border-bottom: 1px solid #e2e8f0;
        }

        .admin-table td {
            padding: 18px 20px;
            font-size: 13px;
            color: #475569;
            border-bottom: 1px solid #f1f5f9;
        }

        .admin-table tbody tr:hover {
            background: #f8fafc;
        }

        .admin-table tbody tr:last-child td {
            border-bottom: none;
        }

        .admin-order-id {
            font-weight: bold;
            color: #2563eb;
        }

        .admin-total {
            color: #0f172a;
            font-weight: 800;
        }

        .admin-status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
            text-transform: capitalize;
            background: #e2e8f0;
            color: #475569;
        }

        .admin-status.pendiente {
            background: #fef3c7;
            color: #92400e;
        }

        .admin-status.confirmado {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .admin-status.enviado {
            background: #e0e7ff;
            color: #4338ca;
        }

        .admin-status.entregado {
            background: #dcfce7;
            color: #166534;
        }

        .admin-status.cancelado {
            background: #fee2e2;
            color: #991b1b;
        }

        .admin-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 10px 14px;
            background: #2563eb;
            color: white;
            font-size: 12px;
            font-weight: bold;
            border-radius: 7px;
            white-space: nowrap;
        }

        .admin-btn:hover {
            background: #1d4ed8;
        }

        .admin-empty {
            padding: 50px 20px;
            text-align: center;
        }

        .admin-empty-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .admin-empty h3 {
            color: #0f172a;
            margin: 0 0 10px;
        }

        .admin-empty p {
            color: #64748b;
            font-size: 13px;
        }

        .admin-footer {
            text-align: center;
            padding: 30px 15px;
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.8;
        }

        /* RESPONSIVE */

        @media (max-width: 1000px) {
            .admin-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-stat-sales {
                grid-column: span 2;
            }

            .admin-access-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 650px) {
            .admin-container {
                padding: 0 13px;
                margin-top: 25px;
            }

            .admin-title-area h1 {
                font-size: 25px;
            }

            .admin-stats {
                grid-template-columns: 1fr;
            }

            .admin-stat-sales {
                grid-column: span 1;
            }

            .admin-access-grid {
                grid-template-columns: 1fr;
                padding: 18px;
            }

            .admin-section-header {
                padding: 20px;
            }

            .admin-header {
                padding: 20px 15px;
            }

            .admin-user {
                width: 100%;
                justify-content: space-between;
            }

            .admin-user-info {
                text-align: left;
            }

            .admin-stat-number {
                font-size: 28px;
            }

            .admin-stat-sales .admin-stat-number {
                font-size: 31px;
            }
        }

        /* MENSAJES DE RESPALDO */

        .admin-mensaje {
            padding: 16px 20px;
            border-radius: 9px;
            margin-bottom: 25px;
            font-size: 13px;
            line-height: 1.7;
        }

        .admin-mensaje-exito {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .admin-mensaje-error {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .admin-mensaje-error ul {
            margin: 9px 0 0;
            padding-left: 20px;
        }
    </style>

    {{-- SweetAlert2 para esta vista independiente --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    {{-- ENCABEZADO --}}
    <header class="admin-header">

        <div class="admin-header-inner">

            <div class="admin-brand">

                <div class="admin-logo">
                    🛍️
                </div>

                <div>
                    <h2>Los Laraveños</h2>
                    <p>Panel de Administración</p>
                </div>

            </div>

            <div class="admin-user">

                <div class="admin-user-info">

                    <strong>
                        {{ auth()->user()->name }}
                    </strong>

                    <span>Administrador</span>

                </div>

                <div class="admin-avatar">
                    👤
                </div>

                <form
                    action="{{ route('logout') }}"
                    method="POST"
                    id="admin-logout-form">

                    @csrf

                    <button
                        type="submit"
                        class="admin-logout">

                        Cerrar sesión

                    </button>

                </form>

            </div>

        </div>

    </header>

    <main class="admin-container">

        {{-- NAVEGACIÓN --}}
        <div class="admin-breadcrumb">

            Administración /
            <strong>Panel principal</strong>

        </div>

        {{-- TÍTULO --}}
        <div class="admin-title-area">

            <div>

                <h1>📊 Resumen de la tienda</h1>

                <p>
                    Consulta las estadísticas generales
                    y administra las diferentes secciones
                    de Los Laraveños.
                </p>

            </div>

            <div class="admin-date">

                📅 {{ now()->format('d/m/Y') }}

            </div>

        </div>

        {{-- Mensajes de Laravel con respaldo HTML --}}
        <div id="admin-mensajes">

            @if(session('success'))

                <div class="admin-mensaje admin-mensaje-exito">
                    ✓ {{ session('success') }}
                </div>

            @endif

            @if(session('error'))

                <div class="admin-mensaje admin-mensaje-error">
                    {{ session('error') }}
                </div>

            @endif

            @if($errors->any())

                <div class="admin-mensaje admin-mensaje-error">

                    <strong>Revisa los siguientes errores:</strong>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif

        </div>

        {{-- ESTADÍSTICAS --}}
        <section class="admin-stats">

            {{-- PRODUCTOS --}}
            <div class="admin-stat admin-stat-blue">

                <div class="admin-stat-top">

                    <div class="admin-stat-icon">
                        📦
                    </div>

                </div>

                <p class="admin-stat-label">
                    Productos registrados
                </p>

                <div class="admin-stat-number">
                    {{ $totalProductos }}
                </div>

                <div class="admin-stat-description">
                    Productos en el sistema
                </div>

            </div>

            {{-- CLIENTES --}}
            <div class="admin-stat admin-stat-purple">

                <div class="admin-stat-top">

                    <div class="admin-stat-icon">
                        👥
                    </div>

                </div>

                <p class="admin-stat-label">
                    Clientes registrados
                </p>

                <div class="admin-stat-number">
                    {{ $totalClientes }}
                </div>

                <div class="admin-stat-description">
                    Clientes de la tienda
                </div>

            </div>

            {{-- PEDIDOS --}}
            <div class="admin-stat admin-stat-blue">

                <div class="admin-stat-top">

                    <div class="admin-stat-icon">
                        🛒
                    </div>

                </div>

                <p class="admin-stat-label">
                    Total de pedidos
                </p>

                <div class="admin-stat-number">
                    {{ $totalPedidos }}
                </div>

                <div class="admin-stat-description">
                    Pedidos registrados
                </div>

            </div>

            {{-- PENDIENTES --}}
            <div class="admin-stat admin-stat-amber">

                <div class="admin-stat-top">

                    <div class="admin-stat-icon">
                        ⏳
                    </div>

                </div>

                <p class="admin-stat-label">
                    Pedidos pendientes
                </p>

                <div class="admin-stat-number">
                    {{ $pedidosPendientes }}
                </div>

                <div class="admin-stat-description">
                    Pendientes de atención
                </div>

            </div>

            {{-- VENTAS --}}
            <div class="admin-stat admin-stat-green admin-stat-sales">

                <div class="admin-stat-top">

                    <div class="admin-stat-icon">
                        💰
                    </div>

                </div>

                <p class="admin-stat-label">
                    Ventas completadas
                </p>

                <div class="admin-stat-number">
                    ${{ number_format($totalVentas, 2) }}
                </div>

                <div class="admin-stat-description">
                    Total acumulado de ventas completadas
                </div>

            </div>

        </section>

        {{-- ACCESOS RÁPIDOS --}}
        <section class="admin-section">

            <div class="admin-section-header">

                <div>

                    <h2>⚙️ Administración de la tienda</h2>

                    <p>
                        Accede rápidamente a las diferentes
                        secciones del sistema.
                    </p>

                </div>

            </div>

            <div class="admin-access-grid">

                {{-- PRODUCTOS --}}
                <a
                    href="{{ route('productos.index') }}"
                    class="admin-access">

                    <div class="admin-access-icon">
                        📦
                    </div>

                    <div>

                        <strong>Productos</strong>

                        <p>
                            Registrar, editar y administrar
                            los productos de la tienda.
                        </p>

                    </div>

                    <span class="admin-access-arrow">›</span>

                </a>

                {{-- CATEGORÍAS --}}
                <a
                    href="{{ route('categorias.index') }}"
                    class="admin-access">

                    <div class="admin-access-icon">
                        🏷️
                    </div>

                    <div>

                        <strong>Categorías</strong>

                        <p>
                            Organizar las categorías
                            de los productos.
                        </p>

                    </div>

                    <span class="admin-access-arrow">›</span>

                </a>

                {{-- CLIENTES --}}
                <a
                    href="{{ route('admin.clientes.index') }}"
                    class="admin-access">

                    <div class="admin-access-icon">
                        👥
                    </div>

                    <div>

                        <strong>Clientes</strong>

                        <p>
                            Consultar clientes registrados
                            y sus historiales de compras.
                        </p>

                    </div>

                    <span class="admin-access-arrow">›</span>

                </a>

                {{-- PEDIDOS --}}
                <a
                    href="{{ route('admin.pedidos.index') }}"
                    class="admin-access">

                    <div class="admin-access-icon">
                        🛒
                    </div>

                    <div>

                        <strong>Pedidos</strong>

                        <p>
                            Consultar pedidos y actualizar
                            sus estados.
                        </p>

                    </div>

                    <span class="admin-access-arrow">›</span>

                </a>

                {{-- CATÁLOGO --}}
                <a
                    href="{{ route('catalogo.index') }}"
                    class="admin-access">

                    <div class="admin-access-icon">
                        🛍️
                    </div>

                    <div>

                        <strong>Ver catálogo</strong>

                        <p>
                            Visualizar los productos
                            publicados en la tienda.
                        </p>

                    </div>

                    <span class="admin-access-arrow">›</span>

                </a>

            </div>

        </section>

        {{-- ÚLTIMOS PEDIDOS --}}
        <section class="admin-section">

            <div class="admin-section-header">

                <div>

                    <h2>📋 Últimos pedidos registrados</h2>

                    <p>
                        Consulta los pedidos recientes
                        y revisa su estado actual.
                    </p>

                </div>

                <a
                    href="{{ route('admin.pedidos.index') }}"
                    class="admin-btn">

                    Ver todos los pedidos

                </a>

            </div>

            @if($ultimosPedidos->isEmpty())

                <div class="admin-empty">

                    <div class="admin-empty-icon">
                        📭
                    </div>

                    <h3>No hay pedidos registrados</h3>

                    <p>
                        Cuando los clientes realicen compras,
                        sus pedidos aparecerán aquí.
                    </p>

                </div>

            @else

                <div class="admin-table-wrap">

                    <table class="admin-table">

                        <thead>

                            <tr>
                                <th>Pedido</th>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($ultimosPedidos as $pedido)

                                <tr>

                                    <td>

                                        <span class="admin-order-id">
                                            #{{ $pedido->id }}
                                        </span>

                                    </td>

                                    <td>
                                        {{ $pedido->user?->name ?? 'No disponible' }}
                                    </td>

                                    <td>
                                        {{ $pedido->created_at->format('d/m/Y') }}
                                    </td>

                                    <td>

                                        <span class="admin-total">
                                            ${{ number_format($pedido->total, 2) }}
                                        </span>

                                    </td>

                                    <td>

                                        <span class="admin-status {{ $pedido->estado }}">
                                            {{ ucfirst($pedido->estado) }}
                                        </span>

                                    </td>

                                    <td>

                                        <a
                                            href="{{ route('admin.pedidos.show', $pedido) }}"
                                            class="admin-btn">

                                            Ver detalles

                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </section>

    </main>

    {{-- PIE DE PÁGINA --}}
    <footer class="admin-footer">

        © {{ date('Y') }} Los Laraveños.

        <div>
            Sistema de administración de tienda en línea.
        </div>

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
                document.getElementById('admin-mensajes');

            const formularioLogout =
                document.getElementById('admin-logout-form');

            /*
             * Si SweetAlert2 no está disponible,
             * los mensajes HTML permanecen visibles
             * y el cierre de sesión funciona normalmente.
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

            /*
             * Mostrar mensajes con SweetAlert2.
             */
            if (tipo) {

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

            }

            /*
             * Confirmación para cerrar sesión.
             */
            if (formularioLogout) {

                formularioLogout.addEventListener(
                    'submit',
                    function (event) {

                        event.preventDefault();

                        Swal.fire({
                            icon: 'question',
                            title: '¿Cerrar sesión?',
                            text: '¿Estás seguro de que deseas salir del panel de administración?',
                            showCancelButton: true,
                            confirmButtonText: 'Sí, cerrar sesión',
                            cancelButtonText: 'Cancelar',
                            confirmButtonColor: '#dc2626',
                            cancelButtonColor: '#64748b'
                        }).then(function (resultado) {

                            if (resultado.isConfirmed) {

                                HTMLFormElement.prototype.submit.call(
                                    formularioLogout
                                );

                            }

                        });

                    }
                );

            }

        });
    </script>

</body>
</html>
