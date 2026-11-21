
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Los Laraveños | Tu tienda de moda en línea</title>

    <!-- FUENTES -->
    <link rel="preconnect" href="https://fonts.bunny.net">

    <link
        href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap"
        rel="stylesheet"
    >

    <!-- ESTILOS Y SCRIPTS DE LARAVEL -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Figtree', sans-serif;
            color: #0f172a;
            background: #f1f5f9;
        }

        /* CONTENEDOR GENERAL */

        .lar-guest-page {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 45px 20px;
            overflow: hidden;
            background:
                radial-gradient(
                    circle at 12% 15%,
                    rgba(37, 99, 235, .12),
                    transparent 32%
                ),
                radial-gradient(
                    circle at 90% 85%,
                    rgba(59, 130, 246, .10),
                    transparent 35%
                ),
                linear-gradient(
                    135deg,
                    #f8fafc 0%,
                    #eff6ff 50%,
                    #f1f5f9 100%
                );
        }

        /* ELEMENTOS DECORATIVOS */

        .lar-guest-circle {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .lar-guest-circle-one {
            top: -150px;
            left: -140px;
            width: 380px;
            height: 380px;
            border: 65px solid rgba(37, 99, 235, .045);
        }

        .lar-guest-circle-two {
            right: -120px;
            bottom: -170px;
            width: 430px;
            height: 430px;
            border: 75px solid rgba(37, 99, 235, .045);
        }

        /* COLUMNA CENTRAL */

        .lar-guest-content {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 470px;
        }

        /* ENCABEZADO */

        .lar-guest-top {
            margin-bottom: 25px;
            text-align: center;
        }

        .lar-guest-top-brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            color: #0f172a;
            text-decoration: none;
        }

        .lar-guest-top-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 47px;
            height: 47px;
            border-radius: 14px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff;
            font-size: 24px;
            box-shadow: 0 7px 17px rgba(37, 99, 235, .18);
        }

        .lar-guest-top-name {
            font-size: 22px;
            font-weight: 900;
            letter-spacing: -.6px;
        }

        .lar-guest-top-name span {
            color: #2563eb;
        }

        .lar-guest-top-caption {
            margin: 9px 0 0;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
        }

        /* TARJETA */

        .lar-guest-card {
            width: 100%;
            padding: 32px;
            border: 1px solid #e2e8f0;
            border-radius: 19px;
            background: #ffffff;
            box-shadow:
                0 18px 45px rgba(15, 23, 42, .07),
                0 3px 10px rgba(15, 23, 42, .025);
        }

        /* PIE DE PÁGINA */

        .lar-guest-footer {
            margin-top: 23px;
            text-align: center;
        }

        .lar-guest-footer-text {
            margin: 0;
            color: #64748b;
            font-size: 12px;
            line-height: 1.8;
        }

        .lar-guest-footer-copy {
            margin: 8px 0 0;
            color: #94a3b8;
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media (max-width: 600px) {
            .lar-guest-page {
                align-items: flex-start;
                padding: 35px 15px;
            }

            .lar-guest-content {
                max-width: 100%;
            }

            .lar-guest-card {
                padding: 25px 20px;
                border-radius: 15px;
            }

            .lar-guest-top {
                margin-bottom: 22px;
            }

            .lar-guest-top-name {
                font-size: 20px;
            }

            .lar-guest-circle-one {
                width: 250px;
                height: 250px;
            }

            .lar-guest-circle-two {
                width: 260px;
                height: 260px;
            }
        }

        @media (max-width: 360px) {
            .lar-guest-card {
                padding: 22px 15px;
            }

            .lar-guest-top-name {
                font-size: 18px;
            }
        }
    </style>

</head>

<body class="antialiased">

    <main class="lar-guest-page">

        <!-- DECORACIÓN DE FONDO -->
        <div class="lar-guest-circle lar-guest-circle-one"></div>

        <div class="lar-guest-circle lar-guest-circle-two"></div>

        <div class="lar-guest-content">

            <!-- LOGOTIPO PRINCIPAL -->
            <header class="lar-guest-top">

                <a
                    href="{{ url('/') }}"
                    class="lar-guest-top-brand"
                >

                    <div class="lar-guest-top-logo">
                        🛍️
                    </div>

                    <div class="lar-guest-top-name">
                        Los <span>Laraveños</span>
                    </div>

                </a>

                <p class="lar-guest-top-caption">
                    Tu tienda de moda en línea
                </p>

            </header>

            <!-- CONTENEDOR DE FORMULARIOS -->
            <section class="lar-guest-card">

                {{ $slot }}

            </section>

            <!-- PIE DE PÁGINA -->
            <footer class="lar-guest-footer">

                <p class="lar-guest-footer-text">
                    Compra con estilo, comodidad y confianza.
                </p>

                <p class="lar-guest-footer-copy">
                    &copy; {{ date('Y') }} Los Laraveños.
                    Todos los derechos reservados.
                </p>

            </footer>

        </div>

    </main>

</body>

</html>
