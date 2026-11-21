
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pedido #{{ $pedido->id }} | Administración - Los Laraveños</title>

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
            padding: 19px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: 800;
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
            font-weight: bold;
        }

        .nav-links a:hover {
            color: #93c5fd;
        }

        .barra {
            background: #eaf1ff;
            color: #1e40af;
            padding: 13px 20px;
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
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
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
            font-size: 31px;
            color: #0f172a;
            margin: 0 0 10px;
        }

        .encabezado p {
            color: var(--gris);
            font-size: 14px;
            line-height: 1.7;
            margin: 0;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--principal);
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn:hover {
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

        .btn-verde {
            background: #16a34a;
        }

        .btn-verde:hover {
            background: #15803d;
        }

        .btn:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .mensaje {
            padding: 17px 20px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 14px;
            line-height: 1.7;
        }

        .exito {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .error p {
            margin: 5px 0;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .info-card {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 13px;
            padding: 24px;
            box-shadow: 0 5px 20px rgba(15, 23, 42, .04);
            min-width: 0;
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
            overflow-wrap: anywhere;
        }

        .info-card .correo {
            display: block;
            color: var(--gris);
            font-size: 13px;
            margin-top: 8px;
            overflow-wrap: anywhere;
        }

        .estado {
            display: inline-block;
            padding: 9px 14px;
            border-radius: 20px;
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

        .card {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(15, 23, 42, .04);
            margin-bottom: 25px;
        }

        .card-header {
            padding: 24px;
            border-bottom: 1px solid var(--borde);
        }

        .card-header h2 {
            font-size: 20px;
            color: #0f172a;
            margin: 0 0 8px;
        }

        .card-header p {
            font-size: 13px;
            color: var(--gris);
            line-height: 1.7;
            margin: 0;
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
            padding: 18px 16px;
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

        .producto {
            display: flex;
            align-items: center;
            gap: 13px;
            min-width: 190px;
        }

        .producto img {
            width: 70px;
            height: 80px;
            object-fit: cover;
            border-radius: 9px;
            border: 1px solid var(--borde);
        }

        .sin-imagen {
            width: 70px;
            height: 80px;
            background: #e2e8f0;
            border-radius: 9px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            font-size: 11px;
            color: var(--gris);
            flex-shrink: 0;
        }

        .producto-nombre {
            display: block;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 7px;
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
            white-space: nowrap;
        }

        .total {
            padding: 23px 25px;
            text-align: right;
            border-top: 1px solid var(--borde);
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
        }

        .total span {
            color: var(--principal);
        }

        .administracion {
            padding: 25px;
        }

        .administracion h3 {
            font-size: 19px;
            color: #0f172a;
            margin: 0 0 12px;
        }

        .administracion > p {
            color: var(--gris);
            font-size: 14px;
            line-height: 1.7;
        }

        .form-estado {
            display: flex;
            align-items: end;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 24px;
        }

        .campo {
            flex: 1;
            min-width: 220px;
        }

        .campo label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: white;
            color: #1e293b;
            font-size: 14px;
        }

        select:focus {
            outline: none;
            border-color: var(--principal);
        }

        .nota {
            background: #eff6ff;
            color: #1e40af;
            padding: 17px 20px;
            border-radius: 9px;
            margin-top: 22px;
            font-size: 13px;
            line-height: 1.8;
        }

        .nota-advertencia {
            background: #fff7ed;
            color: #9a3412;
        }

        .bloqueado {
            background: #f8fafc;
            border: 1px solid var(--borde);
            border-radius: 10px;
            padding: 22px;
            margin-top: 20px;
        }

        .bloqueado strong {
            color: #0f172a;
        }

        .bloqueado p {
            color: var(--gris);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 0;
        }

        .acciones {
            margin-top: 28px;
        }

        .footer {
            background: #0f172a;
            color: #cbd5e1;
            text-align: center;
            padding: 30px 20px;
            font-size: 13px;
        }

        @media (max-width: 850px) {
            .info-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 18px 5%;
            }

            .logo {
                font-size: 22px;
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

            .encabezado h1 {
                font-size: 26px;
            }

            .card-header,
            .administracion {
                padding: 19px;
            }

            .info-card {
                padding: 20px;
            }

            .form-estado {
                flex-direction: column;
                align-items: stretch;
            }

            .campo {
                min-width: 0;
                width: 100%;
            }

            .form-estado .btn {
                width: 100%;
            }

            .total {
                font-size: 21px;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <header class="navbar">
        <a href="{{ route('admin.index') }}" class="logo">
            Los <span>Laraveños</span>
        </a>

        <nav class="nav-links">
            <a href="{{ route('admin.index') }}">Panel principal</a>
            <a href="{{ route('productos.index') }}">Productos</a>
            <a href="{{ route('categorias.index') }}">Categorías</a>
            <a href="{{ route('admin.clientes.index') }}">Clientes</a>
            <a href="{{ route('admin.pedidos.index') }}">Pedidos</a>
            <a href="{{ route('catalogo.index') }}">Ver tienda</a>
        </nav>
    </header>

    <div class="barra">
        📦 Administración de pedidos | Los Laraveños
    </div>

    <main class="container">

        <div class="migas">
            <a href="{{ route('admin.index') }}">Administración</a>
            <span>/</span>
            <a href="{{ route('admin.pedidos.index') }}">Pedidos</a>
            <span>/</span>
            <span>Pedido #{{ $pedido->id }}</span>
        </div>

        <div id="mensajes-pedido">

            @if(session('success'))
                <div class="mensaje exito">
                    ✓ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mensaje error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mensaje error">
                    <strong>Revisa los siguientes errores:</strong>

                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

        </div>

        <div class="encabezado">
            <div>
                <h1>Pedido #{{ $pedido->id }}</h1>

                <p>
                    Consulta los productos del pedido
                    y administra su estado.
                </p>
            </div>

            <a href="{{ route('admin.pedidos.index') }}" class="btn btn-claro">
                ← Volver a pedidos
            </a>
        </div>

        <section class="info-grid">

            <div class="info-card">
                <div class="info-icono">👤</div>

                <small>Información del cliente</small>

                <strong>
                    {{ $pedido->user?->name ?? 'No disponible' }}
                </strong>

                <span class="correo">
                    {{ $pedido->user?->email ?? 'No disponible' }}
                </span>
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

                <small>Estado actual del pedido</small>

                <span class="estado {{ $pedido->estado }}">
                    {{ ucfirst($pedido->estado) }}
                </span>
            </div>

        </section>

        <section class="card">

            <div class="card-header">
                <h2>Productos del pedido</h2>

                <p>
                    Revisa las prendas, tallas, colores, cantidades
                    y precios registrados en esta compra.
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
                        @forelse($pedido->detalles as $detalle)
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
                                    <span class="precio">
                                        ${{ number_format($detalle->subtotal, 2) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center; padding:30px;">
                                    No hay productos registrados en este pedido.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="total">
                Total del pedido:
                <span>
                    ${{ number_format($pedido->total, 2) }}
                </span>
            </div>

        </section>

        <section class="card">

            <div class="card-header">
                <h2>Actualizar estado del pedido</h2>

                <p>
                    Gestiona el avance del pedido
                    según su estado actual.
                </p>
            </div>

            <div class="administracion">

                @if(in_array($pedido->estado, ['entregado', 'cancelado']))

                    <div class="bloqueado">
                        <span class="estado {{ $pedido->estado }}">
                            {{ ucfirst($pedido->estado) }}
                        </span>

                        <p>
                            Este pedido se encuentra
                            <strong>{{ $pedido->estado }}</strong>
                            y ya no puede modificarse.
                        </p>
                    </div>

                @else

                    @php
                        $opciones = match ($pedido->estado) {
                            'pendiente' => [
                                'pendiente' => 'Pendiente',
                                'confirmado' => 'Confirmado',
                                'enviado' => 'Enviado',
                                'entregado' => 'Entregado',
                                'cancelado' => 'Cancelar pedido',
                            ],
                            'confirmado' => [
                                'confirmado' => 'Confirmado',
                                'enviado' => 'Enviado',
                                'entregado' => 'Entregado',
                                'cancelado' => 'Cancelar pedido',
                            ],
                            'enviado' => [
                                'enviado' => 'Enviado',
                                'entregado' => 'Entregado',
                            ],
                            default => [],
                        };
                    @endphp

                    <form
                        id="formulario-estado-pedido"
                        action="{{ route('admin.pedidos.estado', $pedido) }}"
                        method="POST"
                        class="form-estado">

                        @csrf
                        @method('PUT')

                        <div class="campo">
                            <label for="estado">
                                Selecciona el nuevo estado
                            </label>

                            <select name="estado" id="estado" required>
                                @foreach($opciones as $valor => $nombre)
                                    <option
                                        value="{{ $valor }}"
                                        {{ old('estado', $pedido->estado) === $valor ? 'selected' : '' }}>
                                        {{ $nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button
                            type="submit"
                            id="boton-guardar-estado"
                            class="btn btn-verde">
                            ✓ Guardar estado
                        </button>

                    </form>

                    <div class="nota">
                        ℹ️ Los pedidos pendientes o confirmados
                        pueden cancelarse. La devolución de existencias
                        debe aplicarse a las variantes compradas.
                    </div>

                    <div class="nota nota-advertencia">
                        ⚠️ Los pedidos enviados solamente
                        pueden marcarse como entregados.
                        Los pedidos entregados o cancelados
                        no pueden modificarse nuevamente.
                    </div>

                @endif

            </div>

        </section>

        <div class="acciones">
            <a href="{{ route('admin.pedidos.index') }}" class="btn btn-claro">
                ← Volver al listado de pedidos
            </a>
        </div>

    </main>

    <footer class="footer">
        © {{ date('Y') }} Los Laraveños.
        Panel de administración.
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const formulario = document.getElementById('formulario-estado-pedido');
            const botonGuardar = document.getElementById('boton-guardar-estado');
            const mensajes = document.getElementById('mensajes-pedido');

            const mensajeExito = @json(session('success'));
            const mensajeError = @json(session('error'));
            const erroresValidacion = @json($errors->all());

            if (typeof Swal !== 'undefined') {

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

                if (tipo) {
                    if (mensajes) {
                        mensajes.style.display = 'none';
                    }

                    Swal.fire({
                        icon: tipo,
                        title: titulo,
                        text: contenido,
                        confirmButtonText: 'Entendido',
                        confirmButtonColor: '#2563eb'
                    });
                }
            }

            if (!formulario) {
                return;
            }

            let formularioEnviado = false;

            formulario.addEventListener('submit', async function (evento) {

                evento.preventDefault();

                if (formularioEnviado || !formulario.reportValidity()) {
                    return;
                }

                const selector = document.getElementById('estado');

                if (!selector) {
                    return;
                }

                const estado = selector.value;
                const opcionSeleccionada = selector.options[selector.selectedIndex];

                const nombreEstado = opcionSeleccionada
                    ? opcionSeleccionada.textContent.trim()
                    : estado;

                const esCancelacion = estado === 'cancelado';

                const titulo = esCancelacion
                    ? '¿Cancelar este pedido?'
                    : '¿Actualizar estado del pedido?';

                const mensaje = esCancelacion
                    ? 'Se cancelará el pedido #{{ $pedido->id }}. Esta acción no se puede deshacer desde esta pantalla.'
                    : 'El pedido #{{ $pedido->id }} cambiará al estado "' +
                      nombreEstado +
                      '". ¿Deseas guardar este cambio?';

                let confirmado = false;

                if (typeof Swal !== 'undefined') {
                    const resultado = await Swal.fire({
                        icon: esCancelacion ? 'warning' : 'question',
                        title: titulo,
                        text: mensaje,
                        showCancelButton: true,
                        confirmButtonText: esCancelacion
                            ? 'Sí, cancelar pedido'
                            : 'Sí, guardar estado',
                        cancelButtonText: 'Volver',
                        confirmButtonColor: esCancelacion
                            ? '#dc2626'
                            : '#16a34a',
                        cancelButtonColor: '#64748b',
                        reverseButtons: true,
                        focusCancel: esCancelacion,
                        allowOutsideClick: false
                    });

                    confirmado = resultado.isConfirmed;
                } else {
                    confirmado = window.confirm(mensaje);
                }

                if (!confirmado) {
                    return;
                }

                formularioEnviado = true;

                if (botonGuardar) {
                    botonGuardar.disabled = true;
                    botonGuardar.textContent = 'Guardando...';
                }

                HTMLFormElement.prototype.submit.call(formulario);
            });

        });
    </script>

</body>
</html>
