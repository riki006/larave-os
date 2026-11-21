
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>
        Los Laraveños | Tu tienda de moda en línea
    </title>

    <!-- FUENTES -->
    <link rel="preconnect" href="https://fonts.bunny.net">

    <link
        href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap"
        rel="stylesheet"
    >

    <!-- ESTILOS Y SCRIPTS DE LARAVEL -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- SWEETALERT2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* CONFIGURACIÓN GENERAL */

        html {
            min-height: 100%;
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Figtree', sans-serif;
            color: #0f172a;
            background: #f8fafc;
        }

        .lar-app,
        .lar-app * {
            box-sizing: border-box;
        }

        /* CONTENEDOR GENERAL */

        .lar-app {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background: linear-gradient(
                180deg,
                #f8fafc 0%,
                #f1f5f9 100%
            );
        }

        /* ENCABEZADO DE PÁGINAS */

        .lar-page-header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
        }

        .lar-page-header-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 25px 24px;
        }

        .lar-page-header h1,
        .lar-page-header h2 {
            margin-top: 0;
            margin-bottom: 0;
            color: #0f172a;
            font-weight: 800;
            letter-spacing: -.4px;
        }

        /* CONTENIDO PRINCIPAL */

        .lar-page-main {
            flex: 1;
            width: 100%;
            min-width: 0;
        }

        /* PIE DE PÁGINA */

        .lar-app-footer {
            margin-top: auto;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
        }

        .lar-app-footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
            max-width: 1280px;
            margin: 0 auto;
            padding: 24px;
        }

        .lar-footer-brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .lar-footer-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 19px;
        }

        .lar-footer-name {
            color: #0f172a;
            font-size: 13px;
            font-weight: 900;
        }

        .lar-footer-description {
            margin-top: 4px;
            color: #64748b;
            font-size: 11px;
        }

        .lar-footer-right {
            color: #64748b;
            font-size: 12px;
            text-align: right;
            line-height: 1.8;
        }

        .lar-footer-right strong {
            color: #2563eb;
        }

        /* ESTILO GLOBAL DE SWEETALERT2 */

        .swal2-popup {
            border-radius: 18px !important;
            font-family: 'Figtree', sans-serif !important;
            padding: 25px !important;
        }

        .swal2-title {
            color: #0f172a !important;
            font-weight: 800 !important;
        }

        .swal2-html-container {
            color: #475569 !important;
            line-height: 1.7 !important;
        }

        .swal2-confirm {
            border-radius: 9px !important;
            padding: 11px 23px !important;
            font-weight: 700 !important;
        }

        .swal2-cancel {
            border-radius: 9px !important;
            padding: 11px 23px !important;
            font-weight: 700 !important;
        }

        /* MENSAJES ALTERNATIVOS */

        .lar-alerta-fallback {
            max-width: 1200px;
            margin: 15px auto;
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 14px;
            line-height: 1.6;
        }

        .lar-alerta-exito {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
        }

        .lar-alerta-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
        }

        .lar-alerta-advertencia {
            background: #fef3c7;
            border: 1px solid #fcd34d;
            color: #92400e;
        }

        /* ADAPTACIÓN A CELULARES */

        @media (max-width: 768px) {

            .lar-page-header-inner {
                padding: 20px 16px;
            }

            .lar-app-footer-inner {
                flex-direction: column;
                align-items: center;
                padding: 23px 16px;
                text-align: center;
            }

            .lar-footer-right {
                text-align: center;
            }

            .lar-footer-brand {
                justify-content: center;
            }

            .swal2-popup {
                padding: 18px !important;
            }
        }
    </style>

</head>

<body class="font-sans antialiased">

    <div class="lar-app">

        {{-- MENÚ PRINCIPAL --}}
        @include('layouts.navigation')

        {{-- ENCABEZADO DE LA PÁGINA --}}
        @isset($header)

            <header class="lar-page-header">

                <div class="lar-page-header-inner">

                    {{ $header }}

                </div>

            </header>

        @endisset

        {{-- CONTENIDO DE LA PÁGINA --}}
        <main class="lar-page-main">

            {{-- MENSAJES DE RESPALDO --}}
            <div id="lar-mensajes-globales">

                @if(session('success'))

                    <div
                        class="lar-alerta-fallback lar-alerta-exito"
                        data-alerta-tipo="success">

                        {{ session('success') }}

                    </div>

                @endif

                @if(session('error'))

                    <div
                        class="lar-alerta-fallback lar-alerta-error"
                        data-alerta-tipo="error">

                        {{ session('error') }}

                    </div>

                @endif

                @if($errors->any())

                    <div
                        class="lar-alerta-fallback lar-alerta-advertencia"
                        data-alerta-tipo="warning">

                        <strong>
                            Revisa la información:
                        </strong>

                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>

                @endif

            </div>

            {{ $slot }}

        </main>

        {{-- PIE DE PÁGINA --}}
        <footer class="lar-app-footer">

            <div class="lar-app-footer-inner">

                {{-- MARCA --}}
                <div class="lar-footer-brand">

                    <div class="lar-footer-icon">
                        🛍️
                    </div>

                    <div>

                        <div class="lar-footer-name">
                            Los Laraveños
                        </div>

                        <div class="lar-footer-description">
                            Tu tienda de moda en línea
                        </div>

                    </div>

                </div>

                {{-- INFORMACIÓN --}}
                <div class="lar-footer-right">

                    <div>
                        &copy; {{ date('Y') }}
                        <strong>Los Laraveños</strong>
                    </div>

                    <div>
                        Todos los derechos reservados.
                    </div>

                </div>

            </div>

        </footer>

    </div>

    {{-- SISTEMA GLOBAL DE SWEETALERT2 --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /*
            |--------------------------------------------------------------------------
            | 1. MENSAJES GLOBALES DE LARAVEL
            |--------------------------------------------------------------------------
            */

            const contenedorMensajes = document.getElementById(
                'lar-mensajes-globales'
            );

            if (
                contenedorMensajes &&
                typeof Swal !== 'undefined'
            ) {

                const mensajes = contenedorMensajes.querySelectorAll(
                    '[data-alerta-tipo]'
                );

                if (mensajes.length > 0) {

                    const errores = [];
                    const advertencias = [];
                    const exitos = [];

                    mensajes.forEach(function (elemento) {

                        const texto = elemento.innerText.trim();

                        if (!texto) {
                            return;
                        }

                        const tipo = elemento.dataset.alertaTipo;

                        if (tipo === 'error') {
                            errores.push(texto);
                        } else if (tipo === 'warning') {
                            advertencias.push(texto);
                        } else {
                            exitos.push(texto);
                        }

                    });

                    let icono = 'success';
                    let titulo = '¡Operación exitosa!';
                    let contenido = exitos.join('\n');

                    if (errores.length > 0) {

                        icono = 'error';
                        titulo = 'Ocurrió un problema';
                        contenido = errores.join('\n');

                    } else if (advertencias.length > 0) {

                        icono = 'warning';
                        titulo = 'Revisa la información';
                        contenido = advertencias.join('\n');

                    }

                    if (contenido) {

                        contenedorMensajes.style.display = 'none';

                        Swal.fire({
                            icon: icono,
                            title: titulo,
                            text: contenido,
                            confirmButtonText: 'Aceptar',
                            confirmButtonColor: '#2563eb'
                        });

                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 2. SISTEMA GLOBAL DE CONFIRMACIONES
            |--------------------------------------------------------------------------
            |
            | Se activa en formularios que tengan:
            |
            | data-confirm="Mensaje de confirmación"
            |
            | Atributos opcionales:
            |
            | data-confirm-title
            | data-confirm-button
            | data-confirm-icon
            | data-confirm-color
            | data-confirm-cancel
            |
            */

            document.addEventListener('submit', function (evento) {

                const formulario = evento.target;

                if (!(formulario instanceof HTMLFormElement)) {
                    return;
                }

                if (!formulario.hasAttribute('data-confirm')) {
                    return;
                }

                // Permitir otros controladores que hayan cancelado
                // el envío por validaciones o motivos propios.
                if (evento.defaultPrevented) {
                    return;
                }

                evento.preventDefault();

                // Impedir envíos repetidos.
                if (formulario.dataset.confirmEnviado === 'true') {
                    return;
                }

                if (!formulario.reportValidity()) {
                    return;
                }

                const mensaje =
                    formulario.dataset.confirm ||
                    '¿Deseas continuar con esta operación?';

                const titulo =
                    formulario.dataset.confirmTitle ||
                    '¿Confirmar operación?';

                const botonConfirmar =
                    formulario.dataset.confirmButton ||
                    'Sí, continuar';

                const botonCancelar =
                    formulario.dataset.confirmCancel ||
                    'Cancelar';

                const icono =
                    formulario.dataset.confirmIcon ||
                    'question';

                const color =
                    formulario.dataset.confirmColor ||
                    '#2563eb';

                function enviarFormulario() {

                    if (formulario.dataset.confirmEnviado === 'true') {
                        return;
                    }

                    formulario.dataset.confirmEnviado = 'true';

                    const boton = formulario.querySelector(
                        'button[type="submit"]'
                    );

                    if (boton) {
                        boton.disabled = true;
                    }

                    HTMLFormElement.prototype.submit.call(
                        formulario
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | RESPALDO SI SWEETALERT2 NO CARGA
                |--------------------------------------------------------------------------
                */

                if (typeof Swal === 'undefined') {

                    if (window.confirm(
                        titulo + '\n\n' + mensaje
                    )) {
                        enviarFormulario();
                    }

                    return;
                }

                /*
                |--------------------------------------------------------------------------
                | MOSTRAR CONFIRMACIÓN
                |--------------------------------------------------------------------------
                */

                Swal.fire({
                    title: titulo,
                    text: mensaje,
                    icon: icono,
                    showCancelButton: true,
                    confirmButtonColor: color,
                    cancelButtonColor: '#64748b',
                    confirmButtonText: botonConfirmar,
                    cancelButtonText: botonCancelar,
                    reverseButtons: true,
                    focusCancel: true,
                    allowOutsideClick: false
                }).then(function (resultado) {

                    if (resultado.isConfirmed) {
                        enviarFormulario();
                    }

                });

            });

            /*
            |--------------------------------------------------------------------------
            | 3. FUNCIÓN GLOBAL PARA ALERTAS MANUALES
            |--------------------------------------------------------------------------
            |
            | Permite mostrar una alerta desde otras vistas:
            |
            | window.alertaLaravenos(
            |     'success',
            |     '¡Excelente!',
            |     'Operación completada.'
            | );
            |
            */

            window.alertaLaravenos = function (
                icono,
                titulo,
                mensaje
            ) {

                if (typeof Swal !== 'undefined') {

                    return Swal.fire({
                        icon: icono || 'info',
                        title: titulo || 'Los Laraveños',
                        text: mensaje || '',
                        confirmButtonText: 'Aceptar',
                        confirmButtonColor: '#2563eb'
                    });

                }

                window.alert(
                    (titulo || 'Los Laraveños') +
                    '\n\n' +
                    (mensaje || '')
                );

                return Promise.resolve();
            };

        });
    </script>

</body>

</html>
