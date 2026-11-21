
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Los Laraveños | Tienda de Ropa</title>

    <style>
        :root {
            --oscuro: #111827;
            --oscuro-suave: #1f2937;
            --principal: #2563eb;
            --fondo: #f8fafc;
            --texto: #1e293b;
            --gris: #64748b;
            --borde: #e2e8f0;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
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
            color: white;
            padding: 17px 6%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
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
            flex-wrap: wrap;
            gap: 22px;
        }

        .nav-links a {
            color: #e5e7eb;
            font-size: 14px;
            font-weight: 600;
            transition: color .2s;
        }

        .nav-links a:hover {
            color: #93c5fd;
        }

        .nav-links .btn-cuenta {
            background: var(--principal);
            color: white;
            padding: 11px 17px;
            border-radius: 8px;
        }

        .nav-links .btn-cuenta:hover {
            background: #1d4ed8;
            color: white;
        }

        .barra-beneficios {
            background: #eaf1ff;
            text-align: center;
            padding: 12px 15px;
            color: #1e40af;
            font-size: 13px;
            font-weight: 600;
        }

        .hero {
            background:
                radial-gradient(
                    circle at 80% 30%,
                    rgba(96,165,250,.25),
                    transparent 35%
                ),
                linear-gradient(
                    115deg,
                    #0f172a,
                    #1e3a5f
                );
            color: white;
            padding: 95px 7%;
        }

        .hero-contenido {
            max-width: 1150px;
            margin: auto;
        }

        .hero-etiqueta {
            display: inline-block;
            background: rgba(255,255,255,.12);
            color: #bfdbfe;
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1.5px;
            margin-bottom: 22px;
        }

        .hero h1 {
            font-size: clamp(34px, 5vw, 60px);
            line-height: 1.12;
            max-width: 680px;
            margin: 0 0 22px;
            letter-spacing: -1.5px;
        }

        .hero h1 span {
            color: #93c5fd;
        }

        .hero p {
            max-width: 550px;
            font-size: 17px;
            line-height: 1.8;
            color: #cbd5e1;
            margin-bottom: 30px;
        }

        .btn-hero {
            display: inline-block;
            background: white;
            color: #0f172a;
            padding: 15px 25px;
            border-radius: 9px;
            font-weight: bold;
            transition: .2s;
        }

        .btn-hero:hover {
            background: #dbeafe;
            transform: translateY(-2px);
        }

        .contenedor {
            max-width: 1250px;
            margin: 55px auto;
            padding: 0 20px;
        }

        .encabezado-seccion {
            display: flex;
            justify-content: space-between;
            align-items: end;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        .subtitulo {
            color: var(--principal);
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 9px;
        }

        .titulo-seccion {
            font-size: 32px;
            margin: 0;
            letter-spacing: -0.8px;
        }

        .descripcion-seccion {
            color: var(--gris);
            margin: 10px 0 0;
            font-size: 14px;
        }

        .contador {
            background: #e2e8f0;
            padding: 10px 15px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: bold;
        }

        .filtros {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
            align-items: center;
            background: white;
            padding: 20px;
            border: 1px solid var(--borde);
            border-radius: 14px;
            margin-bottom: 30px;
            box-shadow: 0 3px 15px rgba(0,0,0,.03);
        }

        .filtros input,
        .filtros select {
            padding: 13px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            flex: 1;
            min-width: 180px;
            font-size: 14px;
            background: white;
            outline: none;
        }

        .filtros input:focus,
        .filtros select:focus {
            border-color: var(--principal);
        }

        .btn-buscar,
        .btn-limpiar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 13px 21px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            border: none;
        }

        .btn-buscar {
            background: var(--principal);
            color: white;
        }

        .btn-buscar:hover {
            background: #1d4ed8;
        }

        .btn-limpiar {
            background: #f1f5f9;
            color: #475569;
            border: 1px solid var(--borde);
        }

        .btn-limpiar:hover {
            background: #e2e8f0;
        }

        .productos-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 23px;
        }

        .producto-card {
            background: white;
            border-radius: 13px;
            overflow: hidden;
            border: 1px solid var(--borde);
            transition: transform .25s, box-shadow .25s;
            display: flex;
            flex-direction: column;
        }

        .producto-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 30px rgba(15,23,42,.1);
        }

        .imagen-contenedor {
            position: relative;
            background: #f1f5f9;
            overflow: hidden;
        }

        .producto-imagen {
            display: block;
            width: 100%;
            height: 265px;
            object-fit: cover;
            transition: transform .35s;
        }

        .producto-card:hover .producto-imagen {
            transform: scale(1.05);
        }

        .sin-imagen {
            height: 265px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 10px;
            background: #e2e8f0;
            color: #64748b;
            font-size: 14px;
        }

        .sin-imagen span {
            font-size: 45px;
        }

        .etiqueta-stock {
            position: absolute;
            top: 13px;
            left: 13px;
            background: #dcfce7;
            color: #166534;
            font-size: 11px;
            font-weight: bold;
            padding: 7px 11px;
            border-radius: 6px;
        }

        .etiqueta-stock.agotado {
            background: #fee2e2;
            color: #991b1b;
        }

        .producto-info {
            padding: 19px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .categoria {
            color: var(--principal);
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: .8px;
        }

        .producto-nombre {
            font-size: 17px;
            line-height: 1.4;
            font-weight: bold;
            margin: 10px 0 8px;
            min-height: 47px;
        }

        .atributos {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .atributo {
            background: #f1f5f9;
            color: #475569;
            font-size: 12px;
            padding: 6px 9px;
            border-radius: 5px;
        }

        .precio {
            font-size: 25px;
            font-weight: 800;
            color: #0f172a;
            margin: 10px 0 5px;
        }

        .existencia {
            font-size: 12px;
            color: #16a34a;
            margin: 4px 0 17px;
        }

        .existencia.agotado {
            color: #dc2626;
        }

        .btn-detalles {
            display: block;
            text-align: center;
            background: var(--oscuro);
            color: white;
            padding: 13px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 13px;
            margin-top: auto;
            transition: .2s;
        }

        .btn-detalles:hover {
            background: var(--principal);
        }

        .sin-productos {
            text-align: center;
            background: white;
            padding: 65px 20px;
            border: 1px solid var(--borde);
            border-radius: 14px;
        }

        .sin-productos h3 {
            margin-bottom: 8px;
        }

        .sin-productos p {
            color: var(--gris);
        }

        .paginacion {
            margin-top: 35px;
            overflow-x: auto;
        }

        .estado-busqueda {
            display: none;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            color: var(--principal);
            font-size: 14px;
            font-weight: bold;
        }

        .estado-busqueda.visible {
            display: flex;
        }

        .spinner {
            width: 18px;
            height: 18px;
            border: 3px solid #bfdbfe;
            border-top-color: var(--principal);
            border-radius: 50%;
            animation: girar .7s linear infinite;
        }

        @keyframes girar {
            to {
                transform: rotate(360deg);
            }
        }

        .mensaje-error {
            display: none;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .mensaje-error.visible {
            display: block;
        }

        /* Mensajes de Laravel como respaldo de SweetAlert2 */
        .mensaje-flash {
            padding: 16px 20px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 14px;
            line-height: 1.7;
        }

        .mensaje-flash.exito {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .mensaje-flash.fallo {
            background: #fee2e2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .mensaje-flash ul {
            margin: 8px 0 0;
            padding-left: 20px;
        }

        .footer {
            background: #0f172a;
            color: #cbd5e1;
            margin-top: 70px;
            padding: 45px 20px 20px;
        }

        .footer-contenido {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            gap: 30px;
            flex-wrap: wrap;
        }

        .footer-marca h2 {
            color: white;
            margin: 0 0 12px;
        }

        .footer-marca p {
            font-size: 14px;
            line-height: 1.8;
            max-width: 360px;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-links strong {
            color: white;
            margin-bottom: 5px;
        }

        .footer-links a {
            color: #cbd5e1;
            font-size: 14px;
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-final {
            max-width: 1200px;
            margin: 35px auto 0;
            padding-top: 20px;
            border-top: 1px solid #334155;
            text-align: center;
            font-size: 12px;
        }

        @media (max-width: 1050px) {
            .productos-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 750px) {
            .productos-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 15px;
            }

            .hero {
                padding: 65px 6%;
            }

            .hero h1 {
                font-size: 38px;
            }

            .producto-imagen,
            .sin-imagen {
                height: 215px;
            }

            .producto-info {
                padding: 14px;
            }

            .producto-nombre {
                font-size: 15px;
            }

            .precio {
                font-size: 21px;
            }
        }

        @media (max-width: 480px) {
            .navbar {
                padding: 17px 5%;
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

            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 15px;
            }

            .contenedor {
                padding: 0 13px;
                margin-top: 35px;
            }

            .titulo-seccion {
                font-size: 26px;
            }

            .filtros input,
            .filtros select,
            .btn-buscar,
            .btn-limpiar {
                width: 100%;
                flex: auto;
            }

            .productos-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 11px;
            }

            .producto-imagen,
            .sin-imagen {
                height: 175px;
            }

            .producto-info {
                padding: 11px;
            }

            .producto-nombre {
                font-size: 14px;
                min-height: 40px;
            }

            .precio {
                font-size: 19px;
            }

            .atributo {
                font-size: 10px;
            }

            .btn-detalles {
                padding: 11px 5px;
                font-size: 12px;
            }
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
                Productos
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

                <a
                    href="{{ route('register') }}"
                    class="btn-cuenta">
                    Crear cuenta
                </a>

            @endauth

        </nav>

    </header>

    {{-- Barra informativa --}}
    <div class="barra-beneficios">
        ✨ Descubre tu estilo con Los Laraveños
        | Compra en línea de forma sencilla
    </div>

    {{-- Presentación principal --}}
    <section class="hero">

        <div class="hero-contenido">

            <span class="hero-etiqueta">
                TU ESTILO, TU ELECCIÓN
            </span>

            <h1>
                Viste a tu manera.
                <span>Destaca con tu estilo.</span>
            </h1>

            <p>
                Bienvenido a Los Laraveños.
                Explora nuestra colección de prendas de vestir,
                encuentra tus favoritas y realiza tus compras
                de forma fácil desde donde estés.
            </p>

            <a href="#productos" class="btn-hero">
                Explorar colección →
            </a>

        </div>

    </section>

    {{-- Catálogo de productos --}}
    <main class="contenedor" id="productos">

        {{-- Mensajes de Laravel con respaldo HTML --}}
        <div id="mensajes-catalogo">

            @if(session('success'))

                <div class="mensaje-flash exito">
                    ✓ {{ session('success') }}
                </div>

            @endif

            @if(session('error'))

                <div class="mensaje-flash fallo">
                    {{ session('error') }}
                </div>

            @endif

            @if($errors->any())

                <div class="mensaje-flash fallo">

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

        <div class="encabezado-seccion">

            <div>

                <div class="subtitulo">
                    Nuestra colección
                </div>

                <h2 class="titulo-seccion">
                    Explora nuestros productos
                </h2>

                <p class="descripcion-seccion">
                    Encuentra prendas para complementar tu estilo.
                </p>

            </div>

            <span class="contador" id="contador-productos">
                {{ $productos->total() }}
                productos encontrados
            </span>

        </div>

        {{-- Buscador dinámico --}}
        <form
            id="formulario-filtros"
            action="{{ route('catalogo.index') }}"
            method="GET"
            class="filtros">

            <input
                id="buscar-producto"
                type="text"
                name="buscar"
                value="{{ request('buscar') }}"
                placeholder="🔎 Buscar productos por nombre..."
                autocomplete="off">

            <select
                id="categoria-producto"
                name="categoria">

                <option value="">
                    Todas las categorías
                </option>

                @foreach($categorias as $categoria)

                    <option
                        value="{{ $categoria->id }}"
                        {{ request('categoria') == $categoria->id ? 'selected' : '' }}>
                        {{ $categoria->nombre }}
                    </option>

                @endforeach

            </select>

            <button type="submit" class="btn-buscar">
                Buscar
            </button>

            <a
                href="{{ route('catalogo.index') }}"
                id="limpiar-filtros"
                class="btn-limpiar">
                Limpiar
            </a>

        </form>

        {{-- Indicador de búsqueda --}}
        <div
            id="estado-busqueda"
            class="estado-busqueda"
            role="status">

            <span class="spinner"></span>
            Buscando productos...

        </div>

        {{-- Mensaje de error original, conservado como respaldo --}}
        <div
            id="mensaje-error"
            class="mensaje-error"
            role="alert">

            No se pudieron cargar los productos.
            Inténtalo nuevamente.

        </div>

        {{-- Resultados sin recarga --}}
        <div id="resultados-productos" aria-live="polite">

            @include('catalogo.partials.productos')

        </div>

    </main>

    {{-- Pie de página --}}
    <footer class="footer">

        <div class="footer-contenido">

            <div class="footer-marca">

                <h2>Los Laraveños</h2>

                <p>
                    Tu tienda de ropa en línea.
                    Encuentra prendas que se adapten
                    a tu estilo y disfruta de una
                    experiencia de compra sencilla.
                </p>

            </div>

            <div class="footer-links">

                <strong>Explorar</strong>

                <a href="{{ route('catalogo.index') }}">
                    Catálogo
                </a>

                @guest

                    <a href="{{ route('login') }}">
                        Iniciar sesión
                    </a>

                    <a href="{{ route('register') }}">
                        Registrarse
                    </a>

                @endguest

                @auth

                    @if(auth()->user()->isAdmin())

                        <a href="{{ route('admin.index') }}">
                            Panel administrativo
                        </a>

                    @else

                        <a href="{{ route('carrito.index') }}">
                            Mi carrito
                        </a>

                        <a href="{{ route('pedidos.index') }}">
                            Mis pedidos
                        </a>

                    @endif

                @endauth

            </div>

        </div>

        <div class="footer-final">
            © {{ date('Y') }} Los Laraveños.
            Todos los derechos reservados.
        </div>

    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /*
             * SWEETALERT2:
             * Mensajes de éxito, error y validación de Laravel.
             */

            const mensajeExitoLaravel = @json(session('success'));
            const mensajeErrorLaravel = @json(session('error'));
            const erroresLaravel = @json($errors->all());

            const mensajesCatalogo =
                document.getElementById('mensajes-catalogo');

            if (typeof Swal !== 'undefined') {

                let tipoAlerta = null;
                let tituloAlerta = '';
                let textoAlerta = '';

                if (erroresLaravel.length > 0) {

                    tipoAlerta = 'error';
                    tituloAlerta = 'Revisa la información';
                    textoAlerta = erroresLaravel.join('\n');

                } else if (mensajeErrorLaravel) {

                    tipoAlerta = 'error';
                    tituloAlerta = 'Ocurrió un error';
                    textoAlerta = mensajeErrorLaravel;

                } else if (mensajeExitoLaravel) {

                    tipoAlerta = 'success';
                    tituloAlerta = '¡Operación realizada!';
                    textoAlerta = mensajeExitoLaravel;

                }

                if (tipoAlerta) {

                    if (mensajesCatalogo) {
                        mensajesCatalogo.style.display = 'none';
                    }

                    Swal.fire({
                        icon: tipoAlerta,
                        title: tituloAlerta,
                        text: textoAlerta,
                        confirmButtonText: 'Entendido',
                        confirmButtonColor: '#2563eb'
                    });

                }

            }

            /*
             * BUSCADOR DINÁMICO ORIGINAL.
             * Se conserva la búsqueda AJAX, los filtros,
             * la paginación y el historial del navegador.
             */

            const formulario = document.getElementById('formulario-filtros');
            const buscar = document.getElementById('buscar-producto');
            const categoria = document.getElementById('categoria-producto');
            const limpiar = document.getElementById('limpiar-filtros');
            const resultados = document.getElementById('resultados-productos');
            const contador = document.getElementById('contador-productos');
            const estado = document.getElementById('estado-busqueda');
            const mensajeError = document.getElementById('mensaje-error');

            let temporizador = null;
            let controladorActual = null;
            let numeroSolicitud = 0;

            function construirUrl(pagina = 1) {
                const url = new URL(formulario.action);

                const texto = buscar.value.trim();

                if (texto !== '') {
                    url.searchParams.set('buscar', texto);
                }

                if (categoria.value !== '') {
                    url.searchParams.set('categoria', categoria.value);
                }

                if (pagina > 1) {
                    url.searchParams.set('page', pagina);
                }

                return url;
            }

            async function cargarProductos(url, guardarHistorial = true) {

                if (controladorActual) {
                    controladorActual.abort();
                }

                const controlador = new AbortController();
                controladorActual = controlador;
                const solicitud = ++numeroSolicitud;

                estado.classList.add('visible');
                mensajeError.classList.remove('visible');
                resultados.setAttribute('aria-busy', 'true');

                try {
                    const respuesta = await fetch(url.toString(), {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        signal: controlador.signal
                    });

                    if (!respuesta.ok) {
                        throw new Error('Error al cargar productos');
                    }

                    const datos = await respuesta.json();

                    if (solicitud !== numeroSolicitud) {
                        return;
                    }

                    resultados.innerHTML = datos.html;
                    contador.textContent =
                        datos.total + ' productos encontrados';

                    if (guardarHistorial) {
                        window.history.pushState({}, '', url.toString());
                    }

                } catch (error) {

                    if (error.name !== 'AbortError' &&
                        solicitud === numeroSolicitud) {

                        /*
                         * Se conserva el aviso HTML original
                         * para que el error también sea visible
                         * cuando SweetAlert2 no esté disponible.
                         */
                        mensajeError.classList.add('visible');
                        console.error(error);

                        /*
                         * SweetAlert2 para errores reales de carga.
                         * No se muestra al cancelar búsquedas anteriores.
                         */
                        if (typeof Swal !== 'undefined') {

                            Swal.fire({
                                icon: 'error',
                                title: 'No se pudieron cargar los productos',
                                text: 'Ocurrió un problema al realizar la búsqueda. Inténtalo nuevamente.',
                                confirmButtonText: 'Entendido',
                                confirmButtonColor: '#2563eb'
                            });

                        }

                    }

                } finally {

                    if (solicitud === numeroSolicitud) {
                        estado.classList.remove('visible');
                        resultados.removeAttribute('aria-busy');
                        controladorActual = null;
                    }

                }
            }

            function buscarAutomaticamente() {
                clearTimeout(temporizador);

                if (controladorActual) {
                    controladorActual.abort();
                    controladorActual = null;
                }

                numeroSolicitud++;

                estado.classList.remove('visible');
                resultados.removeAttribute('aria-busy');

                temporizador = setTimeout(function () {
                    cargarProductos(construirUrl());
                }, 300);
            }

            buscar.addEventListener('input', buscarAutomaticamente);

            categoria.addEventListener('change', function () {
                clearTimeout(temporizador);
                cargarProductos(construirUrl());
            });

            formulario.addEventListener('submit', function (evento) {
                evento.preventDefault();
                clearTimeout(temporizador);
                cargarProductos(construirUrl());
            });

            limpiar.addEventListener('click', function (evento) {
                evento.preventDefault();
                clearTimeout(temporizador);

                buscar.value = '';
                categoria.value = '';

                cargarProductos(construirUrl());
            });

            resultados.addEventListener('click', function (evento) {

                const enlace = evento.target.closest('a');

                if (!enlace) {
                    return;
                }

                if (enlace.closest('.paginacion')) {
                    evento.preventDefault();
                    clearTimeout(temporizador);

                    cargarProductos(new URL(enlace.href));
                    return;
                }

                if (enlace.closest('.sin-productos')) {
                    evento.preventDefault();
                    clearTimeout(temporizador);

                    buscar.value = '';
                    categoria.value = '';

                    cargarProductos(construirUrl());
                }

            });

            window.addEventListener('popstate', function () {

                clearTimeout(temporizador);

                const url = new URL(window.location.href);

                buscar.value = url.searchParams.get('buscar') || '';
                categoria.value = url.searchParams.get('categoria') || '';

                cargarProductos(url, false);

            });

        });
    </script>

</body>
</html>

