
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administración de Clientes | Los Laraveños</title>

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

        .clientes-header {
            background: #0f172a;
            color: white;
            padding: 23px 5%;
        }

        .clientes-header-inner {
            max-width: 1250px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
        }

        .clientes-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .clientes-logo {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .clientes-brand h2 {
            margin: 0 0 6px;
            font-size: 21px;
            font-weight: 800;
        }

        .clientes-brand p {
            margin: 0;
            color: #cbd5e1;
            font-size: 12px;
        }

        .clientes-header-link {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: white;
            background: #1e293b;
            border: 1px solid #475569;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 13px;
            font-weight: bold;
            transition: background .2s;
        }

        .clientes-header-link:hover {
            background: #334155;
        }

        /* CONTENEDOR */

        .clientes-container {
            max-width: 1250px;
            margin: 35px auto 65px;
            padding: 0 20px;
        }

        .clientes-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 26px;
            color: #64748b;
            font-size: 13px;
        }

        .clientes-breadcrumb a {
            color: #2563eb;
            font-weight: bold;
        }

        .clientes-title-area {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 28px;
        }

        .clientes-title-area h1 {
            margin: 0 0 10px;
            font-size: 30px;
            font-weight: 800;
            color: #0f172a;
        }

        .clientes-title-area p {
            margin: 0;
            font-size: 14px;
            color: #64748b;
            line-height: 1.7;
        }

        .clientes-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 17px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: background .2s;
        }

        .clientes-btn:hover {
            background: #1d4ed8;
        }

        .clientes-btn-light {
            background: white;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .clientes-btn-light:hover {
            background: #f8fafc;
        }

        /* ESTADÍSTICAS */

        .clientes-stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 30px;
        }

        .clientes-stat-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 23px;
            box-shadow: 0 4px 16px rgba(15,23,42,.04);
        }

        .clientes-stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .clientes-stat-icon {
            width: 46px;
            height: 46px;
            background: #dbeafe;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
        }

        .clientes-stat-icon-purple {
            background: #f3e8ff;
        }

        .clientes-stat-label {
            font-size: 13px;
            font-weight: bold;
            color: #64748b;
            margin: 0 0 10px;
        }

        .clientes-stat-number {
            font-size: 31px;
            font-weight: 800;
            color: #0f172a;
        }

        .clientes-stat-description {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 9px;
        }

        /* TARJETA PRINCIPAL */

        .clientes-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(15,23,42,.04);
        }

        .clientes-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 25px 28px;
            border-bottom: 1px solid #e2e8f0;
        }

        .clientes-card-header h2 {
            margin: 0 0 9px;
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
        }

        .clientes-card-header p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .clientes-count {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            border-radius: 20px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: bold;
        }

        /* TABLA */

        .clientes-table-responsive {
            overflow-x: auto;
        }

        .clientes-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        .clientes-table th {
            background: #f8fafc;
            padding: 17px 20px;
            color: #475569;
            font-size: 12px;
            font-weight: bold;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        .clientes-table td {
            padding: 17px 20px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13px;
            color: #475569;
        }

        .clientes-table tbody tr:hover {
            background: #f8fafc;
        }

        .clientes-table tbody tr:last-child td {
            border-bottom: none;
        }

        .clientes-id {
            font-weight: bold;
            color: #2563eb;
        }

        .clientes-persona {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .clientes-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .clientes-nombre {
            font-weight: bold;
            color: #0f172a;
            line-height: 1.5;
        }

        .clientes-correo {
            color: #64748b;
            overflow-wrap: anywhere;
        }

        .clientes-pedidos {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            padding: 8px 12px;
            border-radius: 20px;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: bold;
        }

        .clientes-empty {
            text-align: center;
            padding: 55px 20px;
        }

        .clientes-empty-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .clientes-empty h3 {
            color: #0f172a;
            margin: 0 0 10px;
        }

        .clientes-empty p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        /* PAGINACIÓN */

        .clientes-pagination {
            padding: 22px 25px;
            border-top: 1px solid #e2e8f0;
        }

        .clientes-pagination svg {
            width: 20px;
            height: 20px;
        }

        /* INFORMACIÓN */

        .clientes-info {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 18px 20px;
            margin-top: 25px;
            font-size: 13px;
            line-height: 1.8;
            color: #1e40af;
        }

        /* MENSAJES DE RESPALDO */

        .clientes-mensaje {
            padding: 16px 20px;
            border-radius: 9px;
            margin-bottom: 25px;
            font-size: 13px;
            line-height: 1.7;
        }

        .clientes-mensaje-exito {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .clientes-mensaje-error {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .clientes-mensaje-error ul {
            margin: 9px 0 0;
            padding-left: 20px;
        }

        /* FOOTER */

        .clientes-footer {
            text-align: center;
            padding: 28px 15px;
            font-size: 12px;
            color: #94a3b8;
            line-height: 1.8;
        }

        /* RESPONSIVE */

        @media (max-width: 700px) {
            .clientes-container {
                padding: 0 13px;
                margin-top: 25px;
            }

            .clientes-title-area h1 {
                font-size: 25px;
            }

            .clientes-stats {
                grid-template-columns: 1fr;
            }

            .clientes-card-header {
                padding: 20px;
            }

            .clientes-header {
                padding: 20px 15px;
            }

            .clientes-title-area .clientes-btn {
                width: 100%;
            }

            .clientes-header-link {
                width: 100%;
                justify-content: center;
            }

            .clientes-stat-number {
                font-size: 27px;
            }

            .clientes-pagination {
                padding: 18px 12px;
            }
        }
    </style>

    {{-- SweetAlert2 para esta vista independiente --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    {{-- ENCABEZADO --}}
    <header class="clientes-header">

        <div class="clientes-header-inner">

            <div class="clientes-brand">

                <div class="clientes-logo">
                    👥
                </div>

                <div>

                    <h2>Los Laraveños</h2>

                    <p>
                        Administración de clientes
                    </p>

                </div>

            </div>

            <a
                href="{{ route('admin.index') }}"
                class="clientes-header-link">

                ← Volver al panel

            </a>

        </div>

    </header>

    <main class="clientes-container">

        {{-- NAVEGACIÓN --}}
        <div class="clientes-breadcrumb">

            <a href="{{ route('admin.index') }}">
                Administración
            </a>

            <span>/</span>

            <span>Clientes</span>

        </div>

        {{-- TÍTULO --}}
        <div class="clientes-title-area">

            <div>

                <h1>👥 Clientes registrados</h1>

                <p>
                    Consulta los clientes registrados
                    y revisa su historial de compras
                    en Los Laraveños.
                </p>

            </div>

            <a
                href="{{ route('admin.index') }}"
                class="clientes-btn clientes-btn-light">

                ← Panel de administración

            </a>

        </div>

        {{--
            Mensajes de Laravel.
            Se muestran con SweetAlert2 cuando está disponible.
            Si no carga, se conservan los mensajes HTML.
        --}}
        <div id="clientes-mensajes">

            @if(session('success'))

                <div class="clientes-mensaje clientes-mensaje-exito">
                    ✓ {{ session('success') }}
                </div>

            @endif

            @if(session('error'))

                <div class="clientes-mensaje clientes-mensaje-error">
                    {{ session('error') }}
                </div>

            @endif

            @if($errors->any())

                <div class="clientes-mensaje clientes-mensaje-error">

                    <strong>
                        Revisa los siguientes errores:
                    </strong>

                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif

        </div>

        {{-- ESTADÍSTICAS --}}
        <section class="clientes-stats">

            <div class="clientes-stat-card">

                <div class="clientes-stat-top">

                    <div class="clientes-stat-icon">
                        👥
                    </div>

                </div>

                <p class="clientes-stat-label">
                    Total de clientes
                </p>

                <div class="clientes-stat-number">
                    {{ $clientes->total() }}
                </div>

                <div class="clientes-stat-description">
                    Clientes registrados en la tienda
                </div>

            </div>

            <div class="clientes-stat-card">

                <div class="clientes-stat-top">

                    <div class="clientes-stat-icon clientes-stat-icon-purple">
                        📋
                    </div>

                </div>

                <p class="clientes-stat-label">
                    Clientes en esta página
                </p>

                <div class="clientes-stat-number">
                    {{ $clientes->count() }}
                </div>

                <div class="clientes-stat-description">
                    Registros mostrados actualmente
                </div>

            </div>

        </section>

        {{-- LISTADO --}}
        <section class="clientes-card">

            <div class="clientes-card-header">

                <div>

                    <h2>📋 Listado de clientes</h2>

                    <p>
                        Información de los usuarios
                        registrados como clientes.
                    </p>

                </div>

                <span class="clientes-count">

                    👤 {{ $clientes->total() }} clientes

                </span>

            </div>

            @if($clientes->isEmpty())

                <div class="clientes-empty">

                    <div class="clientes-empty-icon">
                        📭
                    </div>

                    <h3>No hay clientes registrados</h3>

                    <p>
                        Los clientes aparecerán aquí
                        cuando creen una cuenta en la tienda.
                    </p>

                </div>

            @else

                <div class="clientes-table-responsive">

                    <table class="clientes-table">

                        <thead>

                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Correo electrónico</th>
                                <th>Fecha de registro</th>
                                <th>Pedidos</th>
                                <th>Acción</th>
                            </tr>

                        </thead>

                        <tbody>

                            @foreach($clientes as $cliente)

                                <tr>

                                    <td>

                                        <span class="clientes-id">
                                            #{{ $cliente->id }}
                                        </span>

                                    </td>

                                    <td>

                                        <div class="clientes-persona">

                                            <div class="clientes-avatar">

                                                {{ strtoupper(mb_substr($cliente->name, 0, 1)) }}

                                            </div>

                                            <span class="clientes-nombre">
                                                {{ $cliente->name }}
                                            </span>

                                        </div>

                                    </td>

                                    <td>

                                        <span class="clientes-correo">
                                            {{ $cliente->email }}
                                        </span>

                                    </td>

                                    <td>
                                        {{ $cliente->created_at->format('d/m/Y') }}
                                    </td>

                                    <td>

                                        <span class="clientes-pedidos">
                                            {{ $cliente->pedidos_count }}
                                        </span>

                                    </td>

                                    <td>

                                        <a
                                            href="{{ route('admin.clientes.show', $cliente) }}"
                                            class="clientes-btn">

                                            Ver historial

                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- PAGINACIÓN --}}
                <div class="clientes-pagination">

                    {{ $clientes->links() }}

                </div>

            @endif

        </section>

        {{-- INFORMACIÓN --}}
        <div class="clientes-info">

            ℹ️ Desde esta sección puedes consultar
            los clientes registrados y acceder a su
            historial de pedidos. La cantidad de pedidos
            se muestra junto a cada cliente.

        </div>

    </main>

    <footer class="clientes-footer">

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
                document.getElementById('clientes-mensajes');

            /*
             * Si SweetAlert2 no está disponible,
             * permanecen visibles los mensajes HTML.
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
             * Ocultar los mensajes HTML únicamente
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
