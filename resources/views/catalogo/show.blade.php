
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $producto->nombre }} | Los Laraveños</title>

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

        .contenedor {
            max-width: 1200px;
            margin: 35px auto 65px;
            padding: 0 20px;
        }

        .migas {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 25px;
            color: var(--gris);
            font-size: 13px;
        }

        .migas a {
            color: var(--principal);
            font-weight: bold;
        }

        .producto-detalle {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 16px;
            padding: 35px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 45px;
            box-shadow: 0 8px 30px rgba(15, 23, 42, .05);
        }

        .imagen-contenedor {
            position: relative;
            background: #f1f5f9;
            border-radius: 13px;
            overflow: hidden;
            border: 1px solid var(--borde);
        }

        .imagen-producto {
            display: block;
            width: 100%;
            height: 500px;
            object-fit: contain;
        }

        .sin-imagen {
            min-height: 500px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 15px;
            color: var(--gris);
            font-size: 15px;
        }

        .sin-imagen span {
            font-size: 70px;
        }

        .etiqueta {
            position: absolute;
            top: 18px;
            left: 18px;
            background: #dcfce7;
            color: #166534;
            padding: 9px 13px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
        }

        .etiqueta.agotado {
            background: #fee2e2;
            color: #991b1b;
        }

        .categoria {
            display: inline-block;
            color: var(--principal);
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .nombre {
            font-size: 35px;
            line-height: 1.2;
            letter-spacing: -1px;
            margin: 10px 0 15px;
            color: #0f172a;
        }

        .codigo {
            color: var(--gris);
            font-size: 13px;
            margin-bottom: 20px;
        }

        .precio {
            font-size: 37px;
            font-weight: 800;
            color: #0f172a;
            margin: 15px 0;
        }

        .separador {
            height: 1px;
            background: var(--borde);
            margin: 24px 0;
        }

        .subtitulo {
            font-size: 16px;
            margin-bottom: 12px;
            color: #0f172a;
        }

        .descripcion {
            color: #475569;
            font-size: 15px;
            line-height: 1.8;
            white-space: pre-line;
        }

        .atributos {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin: 20px 0;
        }

        .atributo {
            background: #f8fafc;
            border: 1px solid var(--borde);
            padding: 14px 18px;
            border-radius: 9px;
            min-width: 120px;
        }

        .atributo small {
            display: block;
            color: var(--gris);
            font-size: 12px;
            margin-bottom: 7px;
        }

        .atributo strong {
            font-size: 15px;
        }

        .disponibilidad {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
            padding: 14px 16px;
            border-radius: 9px;
            background: #f0fdf4;
            color: #166534;
            font-size: 14px;
            font-weight: bold;
        }

        .disponibilidad.agotado {
            background: #fef2f2;
            color: #991b1b;
        }

        .form-carrito {
            background: #f8fafc;
            border: 1px solid var(--borde);
            padding: 22px;
            border-radius: 12px;
            margin-top: 22px;
        }

        .form-carrito label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .selector-variante {
            margin-bottom: 18px;
        }

        .selector-variante select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: white;
            color: var(--texto);
            font-size: 14px;
            outline: none;
        }

        .selector-variante select:focus {
            border-color: var(--principal);
            box-shadow: 0 0 0 3px rgba(37,99,235,.12);
        }

        .selector-variante select:disabled {
            background: #e2e8f0;
            cursor: not-allowed;
        }

        .selector-ayuda {
            color: var(--gris);
            font-size: 12px;
            line-height: 1.6;
            margin: 8px 0 0;
        }

        .cantidad-contenedor {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }

        .cantidad-compra {
            width: 110px;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 16px;
            outline: none;
        }

        .cantidad-compra:focus {
            border-color: var(--principal);
        }

        .cantidad-ayuda {
            color: var(--gris);
            font-size: 12px;
        }

        .btn-carrito {
            display: block;
            width: 100%;
            background: #16a34a;
            color: white;
            padding: 16px;
            border: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn-carrito:hover {
            background: #15803d;
        }

        .btn-carrito:disabled {
            background: #94a3b8;
            cursor: not-allowed;
        }

        .btn-login {
            display: block;
            background: var(--principal);
            color: white;
            text-align: center;
            padding: 16px;
            border-radius: 9px;
            margin-top: 25px;
            font-size: 15px;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #1d4ed8;
        }

        .aviso {
            background: #eff6ff;
            color: #1e40af;
            padding: 17px;
            border-radius: 9px;
            margin-top: 25px;
            line-height: 1.7;
            font-size: 14px;
        }

        .mensaje-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 14px;
        }

        .mensaje-exito {
            background: #dcfce7;
            color: #166534;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 14px;
        }

        .btn-volver {
            display: inline-block;
            background: #f1f5f9;
            color: #334155;
            padding: 13px 20px;
            border-radius: 8px;
            margin-top: 25px;
            font-size: 14px;
            font-weight: bold;
            border: 1px solid var(--borde);
        }

        .btn-volver:hover {
            background: #e2e8f0;
        }

        .beneficios {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 25px;
        }

        .beneficio {
            background: white;
            border: 1px solid var(--borde);
            border-radius: 12px;
            padding: 22px;
            text-align: center;
        }

        .beneficio-icono {
            font-size: 29px;
            margin-bottom: 10px;
        }

        .beneficio strong {
            display: block;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .beneficio p {
            color: var(--gris);
            font-size: 12px;
            line-height: 1.6;
            margin: 0;
        }

        .footer {
            background: #0f172a;
            color: #cbd5e1;
            text-align: center;
            padding: 30px 20px;
            font-size: 13px;
        }

        @media (max-width: 850px) {
            .producto-detalle {
                gap: 25px;
                padding: 23px;
            }

            .imagen-producto,
            .sin-imagen {
                height: 390px;
                min-height: 390px;
            }

            .nombre {
                font-size: 29px;
            }
        }

        @media (max-width: 700px) {
            .producto-detalle {
                grid-template-columns: 1fr;
            }

            .imagen-producto,
            .sin-imagen {
                height: 340px;
                min-height: 340px;
            }

            .beneficios {
                grid-template-columns: 1fr;
                gap: 12px;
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

            .contenedor {
                padding: 0 13px;
                margin-top: 22px;
            }

            .producto-detalle {
                padding: 16px;
                gap: 22px;
            }

            .imagen-producto,
            .sin-imagen {
                height: 300px;
                min-height: 300px;
            }

            .nombre {
                font-size: 27px;
            }

            .precio {
                font-size: 31px;
            }

            .form-carrito {
                padding: 16px;
            }
        }
    </style>

    {{-- SweetAlert2 para esta vista independiente --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    @php
        /*
         * Fuente principal del inventario:
         * producto_variantes.
         *
         * No usamos producto->existencia para
         * determinar qué combinación puede comprarse.
         */
        $variantesProducto = $producto->variantes
            ->sortBy([
                ['talla', 'asc'],
                ['color', 'asc'],
            ])
            ->values();

        $variantesDisponibles = $variantesProducto
            ->filter(fn ($variante) => $variante->existencia > 0)
            ->values();

        $totalDisponible = $variantesDisponibles
            ->sum('existencia');

        $tallasDisponibles = $variantesDisponibles
            ->pluck('talla')
            ->unique()
            ->values();

        $variantesParaJavascript = $variantesProducto
            ->map(function ($variante) {
                return [
                    'id' => $variante->id,
                    'talla' => $variante->talla,
                    'color' => $variante->color,
                    'existencia' => (int) $variante->existencia,
                ];
            })
            ->values()
            ->all();
    @endphp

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

            @auth

                @if(auth()->user()->isAdmin())

                    <a href="{{ route('admin.index') }}">
                        Administración
                    </a>

                @else

                    <a href="{{ route('carrito.index') }}">
                        🛒 Mi carrito
                    </a>

                    <a href="{{ route('pedidos.index') }}">
                        Mis pedidos
                    </a>

                @endif

                <a href="{{ route('dashboard') }}">
                    Mi cuenta
                </a>

            @else

                <a href="{{ route('login') }}">
                    Iniciar sesión
                </a>

                <a href="{{ route('register') }}">
                    Registrarse
                </a>

            @endauth

        </nav>

    </header>

    <div class="barra-superior">
        ✨ Encuentra tu estilo en Los Laraveños
    </div>

    <main class="contenedor">

        {{-- Navegación --}}
        <div class="migas">

            <a href="{{ route('catalogo.index') }}">
                Inicio
            </a>

            <span>/</span>

            <a href="{{ route('catalogo.index') }}#productos">
                Productos
            </a>

            <span>/</span>

            <span>{{ $producto->nombre }}</span>

        </div>

        {{-- Detalles principales --}}
        <div class="producto-detalle">

            {{-- Imagen del producto --}}
            <div>

                <div class="imagen-contenedor">

                    @if($producto->imagen)

                        <img
                            src="{{ asset('storage/' . $producto->imagen) }}"
                            alt="{{ $producto->nombre }}"
                            class="imagen-producto">

                    @else

                        <div class="sin-imagen">
                            <span>👕</span>
                            Sin imagen disponible
                        </div>

                    @endif

                    @if($totalDisponible > 0)

                        <span class="etiqueta">
                            Disponible
                        </span>

                    @else

                        <span class="etiqueta agotado">
                            Agotado
                        </span>

                    @endif

                </div>

            </div>

            {{-- Información del producto --}}
            <div>

                <span class="categoria">
                    {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                </span>

                <h1 class="nombre">
                    {{ $producto->nombre }}
                </h1>

                <p class="codigo">
                    Código del producto:
                    {{ $producto->codigo }}
                </p>

                <div class="precio">
                    ${{ number_format($producto->precio, 2) }}
                </div>

                <div class="separador"></div>

                <h3 class="subtitulo">
                    Descripción del producto
                </h3>

                <p class="descripcion">
                    {{ $producto->descripcion ?: 'Sin descripción disponible.' }}
                </p>

                <div class="atributos">

                    <div class="atributo">
                        <small>Tallas disponibles</small>
                        <strong>
                            {{ $tallasDisponibles->isNotEmpty()
                                ? $tallasDisponibles->implode(', ')
                                : 'Agotadas' }}
                        </strong>
                    </div>

                    <div class="atributo">
                        <small>Colores disponibles</small>
                        <strong>
                            {{ $variantesDisponibles->isNotEmpty()
                                ? $variantesDisponibles->pluck('color')->unique()->implode(', ')
                                : 'Agotados' }}
                        </strong>
                    </div>

                </div>

                {{-- Disponibilidad total --}}
                @if($totalDisponible > 0)

                    <div class="disponibilidad">
                        ✓ Disponible:
                        {{ $totalDisponible }}
                        unidades entre todas las combinaciones
                    </div>

                @else

                    <div class="disponibilidad agotado">
                        ✕ Producto agotado en todas sus combinaciones
                    </div>

                @endif

                {{-- Mensajes del sistema con respaldo HTML --}}
                <div id="mensajes-producto">

                    @if(session('error'))
                        <div class="mensaje-error">
                            {{ session('error') }}
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="mensaje-exito">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())

                        <div class="mensaje-error">

                            <strong>
                                No se pudo agregar el producto:
                            </strong>

                            <ul>
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>

                        </div>

                    @endif

                </div>

                {{-- Compra del producto --}}
                @auth

                    @if(auth()->user()->role?->nombre === 'cliente')

                        @if($totalDisponible > 0)

                            <form
                                action="{{ route('carrito.agregar') }}"
                                method="POST"
                                class="form-carrito"
                                id="formulario-agregar-carrito">

                                @csrf

                                <input
                                    type="hidden"
                                    name="producto_id"
                                    value="{{ $producto->id }}">

                                <input
                                    type="hidden"
                                    id="variante_id"
                                    name="variante_id"
                                    value="">

                                {{-- Seleccionar talla --}}
                                <div class="selector-variante">

                                    <label for="talla">
                                        Selecciona una talla
                                    </label>

                                    <select
                                        id="talla"
                                        required>

                                        <option value="">
                                            Selecciona una talla
                                        </option>

                                        @foreach($tallasDisponibles as $talla)
                                            <option value="{{ $talla }}">
                                                {{ $talla }}
                                            </option>
                                        @endforeach

                                    </select>

                                </div>

                                {{-- Seleccionar color --}}
                                <div class="selector-variante">

                                    <label for="color">
                                        Selecciona un color
                                    </label>

                                    <select
                                        id="color"
                                        required
                                        disabled>

                                        <option value="">
                                            Primero selecciona una talla
                                        </option>

                                    </select>

                                    <p class="selector-ayuda">
                                        Los colores disponibles dependen
                                        de la talla seleccionada.
                                    </p>

                                </div>

                                {{-- Existencias de la combinación --}}
                                <div
                                    id="disponibilidad-variante"
                                    class="disponibilidad agotado"
                                    aria-live="polite">

                                    Selecciona una talla y un color
                                    para consultar las existencias.

                                </div>

                                {{-- Cantidad --}}
                                <label for="cantidad">
                                    Selecciona la cantidad
                                </label>

                                <div class="cantidad-contenedor">

                                    <input
                                        type="number"
                                        id="cantidad"
                                        name="cantidad"
                                        value="{{ old('cantidad', 1) }}"
                                        min="1"
                                        max="1"
                                        required
                                        disabled
                                        class="cantidad-compra">

                                    <span
                                        id="cantidad-ayuda"
                                        class="cantidad-ayuda">

                                        Selecciona una combinación
                                        para conocer el máximo disponible.

                                    </span>

                                </div>

                                <button
                                    type="submit"
                                    id="boton-agregar-carrito"
                                    class="btn-carrito"
                                    disabled>

                                    🛒 Agregar al carrito

                                </button>

                            </form>

                        @else

                            <div class="aviso">
                                Este producto se encuentra agotado
                                en todas sus tallas y colores,
                                por lo que no puede agregarse
                                al carrito en este momento.
                            </div>

                        @endif

                    @else

                        <div class="aviso">
                            Estás utilizando una cuenta de administrador.
                            Para realizar compras debes iniciar sesión
                            con una cuenta de cliente.
                        </div>

                    @endif

                @else

                    <a
                        href="{{ route('login') }}"
                        class="btn-login">

                        Iniciar sesión para comprar

                    </a>

                @endauth

                <a
                    href="{{ route('catalogo.index') }}"
                    class="btn-volver">

                    ← Volver al catálogo

                </a>

            </div>

        </div>

        {{-- Información adicional --}}
        <section class="beneficios">

            <div class="beneficio">

                <div class="beneficio-icono">
                    🛍️
                </div>

                <strong>
                    Compra sencilla
                </strong>

                <p>
                    Explora productos, selecciona tus
                    favoritos y agrégalos al carrito.
                </p>

            </div>

            <div class="beneficio">

                <div class="beneficio-icono">
                    👕
                </div>

                <strong>
                    Encuentra tu estilo
                </strong>

                <p>
                    Consulta las tallas, colores
                    y características de cada prenda.
                </p>

            </div>

            <div class="beneficio">

                <div class="beneficio-icono">
                    📦
                </div>

                <strong>
                    Consulta tus pedidos
                </strong>

                <p>
                    Revisa el historial y el estado
                    de tus compras desde tu cuenta.
                </p>

            </div>

        </section>

    </main>

    <footer class="footer">
        © {{ date('Y') }} Los Laraveños.
        Todos los derechos reservados.
    </footer>

    {{-- SweetAlert2 y selección de variantes --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /*
             * Mensajes enviados por Laravel.
             */
            const mensajeExito = @json(session('success'));
            const mensajeError = @json(session('error'));
            const erroresValidacion = @json($errors->all());

            const contenedorMensajes =
                document.getElementById('mensajes-producto');

            if (typeof Swal !== 'undefined') {

                let tipo = null;
                let titulo = '';
                let contenido = '';

                if (erroresValidacion.length > 0) {

                    tipo = 'error';
                    titulo = 'No se pudo agregar el producto';
                    contenido = erroresValidacion.join('\n');

                } else if (mensajeError) {

                    tipo = 'error';
                    titulo = 'Ocurrió un error';
                    contenido = mensajeError;

                } else if (mensajeExito) {

                    tipo = 'success';
                    titulo = '¡Operación realizada!';
                    contenido = mensajeExito;

                }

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
            }

            /*
             * Datos de las variantes enviados por Laravel.
             */
            const variantes = @json($variantesParaJavascript);

            const formulario = document.getElementById(
                'formulario-agregar-carrito'
            );

            if (!formulario) {
                return;
            }

            const campoTalla = document.getElementById('talla');
            const campoColor = document.getElementById('color');
            const campoVariante = document.getElementById('variante_id');
            const campoCantidad = document.getElementById('cantidad');
            const botonCarrito = document.getElementById(
                'boton-agregar-carrito'
            );
            const disponibilidad = document.getElementById(
                'disponibilidad-variante'
            );
            const ayudaCantidad = document.getElementById(
                'cantidad-ayuda'
            );

            /*
             * Restablecer la selección.
             */
            function limpiarSeleccion() {

                campoVariante.value = '';

                campoCantidad.disabled = true;
                campoCantidad.max = 1;
                campoCantidad.value = 1;

                botonCarrito.disabled = true;

                disponibilidad.classList.add('agotado');

                disponibilidad.textContent =
                    'Selecciona una talla y un color para consultar las existencias.';

                ayudaCantidad.textContent =
                    'Selecciona una combinación para conocer el máximo disponible.';
            }

            /*
             * Cargar únicamente colores con stock
             * para la talla seleccionada.
             */
            function actualizarColores() {

                const talla = campoTalla.value;

                campoColor.innerHTML = '';

                const opcionInicial = document.createElement('option');
                opcionInicial.value = '';
                opcionInicial.textContent = 'Selecciona un color';

                campoColor.appendChild(opcionInicial);

                limpiarSeleccion();

                if (!talla) {

                    campoColor.disabled = true;

                    opcionInicial.textContent =
                        'Primero selecciona una talla';

                    return;
                }

                const disponibles = variantes.filter(function (variante) {
                    return variante.talla === talla &&
                        Number(variante.existencia) > 0;
                });

                const coloresAgregados = new Set();

                disponibles.forEach(function (variante) {

                    if (coloresAgregados.has(variante.color)) {
                        return;
                    }

                    coloresAgregados.add(variante.color);

                    const opcion = document.createElement('option');

                    opcion.value = variante.color;
                    opcion.textContent = variante.color;

                    campoColor.appendChild(opcion);
                });

                campoColor.disabled = disponibles.length === 0;
            }

            /*
             * Actualizar variante seleccionada,
             * existencias y cantidad máxima.
             */
            function actualizarVariante() {

                limpiarSeleccion();

                const talla = campoTalla.value;
                const color = campoColor.value;

                if (!talla || !color) {
                    return;
                }

                const variante = variantes.find(function (item) {
                    return item.talla === talla &&
                        item.color === color &&
                        Number(item.existencia) > 0;
                });

                if (!variante) {
                    return;
                }

                const existencia = Number(variante.existencia);

                campoVariante.value = variante.id;

                campoCantidad.disabled = false;
                campoCantidad.max = existencia;

                botonCarrito.disabled = false;

                disponibilidad.classList.remove('agotado');

                disponibilidad.textContent =
                    '✓ Disponible: ' +
                    existencia +
                    (existencia === 1 ? ' unidad' : ' unidades') +
                    ' de esta combinación.';

                ayudaCantidad.textContent =
                    'Máximo: ' + existencia +
                    (existencia === 1 ? ' unidad' : ' unidades');
            }

            campoTalla.addEventListener(
                'change',
                actualizarColores
            );

            campoColor.addEventListener(
                'change',
                actualizarVariante
            );

            /*
             * Validar la selección y cantidad
             * antes de enviar al carrito.
             */
            formulario.addEventListener('submit', function (evento) {

                const cantidad = Number(campoCantidad.value);
                const maximo = Number(campoCantidad.max);

                const varianteSeleccionada = variantes.find(function (item) {
                    return String(item.id) === campoVariante.value &&
                        Number(item.existencia) > 0;
                });

                let mensaje = '';

                if (!varianteSeleccionada) {

                    mensaje =
                        'Selecciona una talla y un color disponibles.';

                } else if (
                    !Number.isInteger(cantidad) ||
                    cantidad < 1 ||
                    cantidad > maximo
                ) {

                    mensaje =
                        'Selecciona una cantidad válida entre 1 y ' +
                        maximo + ' unidades.';
                }

                if (mensaje) {

                    evento.preventDefault();

                    if (typeof Swal !== 'undefined') {

                        Swal.fire({
                            icon: 'warning',
                            title: 'Revisa tu selección',
                            text: mensaje,
                            confirmButtonText: 'Entendido',
                            confirmButtonColor: '#2563eb'
                        });

                    } else {

                        window.alert(mensaje);
                    }

                    return;
                }

                /*
                 * Si todo es válido, el formulario
                 * continúa su POST normal a Laravel.
                 *
                 * La validación definitiva del stock
                 * se implementará en el controlador
                 * del carrito y en la compra final.
                 */
            });

            /*
             * Estado inicial del formulario.
             */
            limpiarSeleccion();

            /*
             * Restaurar la talla y el color después
             * de errores de validación de Laravel.
             */
            const tallaAnterior = @json(old('talla'));
            const colorAnterior = @json(old('color'));

            if (tallaAnterior) {

                campoTalla.value = tallaAnterior;

                actualizarColores();

                if (colorAnterior) {

                    campoColor.value = colorAnterior;

                    actualizarVariante();
                }
            }
        });
    </script>

</body>
</html>
