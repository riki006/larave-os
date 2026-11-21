
<x-guest-layout>

    <style>
        .verificacion-laravenos,
        .verificacion-laravenos * {
            box-sizing: border-box;
        }

        .verificacion-laravenos {
            width: 100%;
            color: #0f172a;
        }

        /* ENCABEZADO */

        .verificacion-header {
            text-align: center;
            margin-bottom: 27px;
        }

        .verificacion-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 65px;
            height: 65px;
            margin: 0 auto 16px;
            border-radius: 18px;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            font-size: 30px;
            box-shadow: 0 8px 22px rgba(37, 99, 235, .20);
        }

        .verificacion-marca {
            margin: 0;
            color: #0f172a;
            font-size: 26px;
            font-weight: 900;
            letter-spacing: -.7px;
        }

        .verificacion-marca span {
            color: #2563eb;
        }

        .verificacion-subtitulo {
            margin: 9px 0 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .verificacion-separador {
            height: 1px;
            margin-bottom: 27px;
            background: #e2e8f0;
        }

        /* CONTENIDO */

        .verificacion-icono {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 65px;
            height: 65px;
            margin-bottom: 20px;
            border-radius: 17px;
            background: #eff6ff;
            font-size: 31px;
        }

        .verificacion-titulo {
            margin: 0 0 11px;
            color: #0f172a;
            font-size: 21px;
            font-weight: 800;
            line-height: 1.4;
        }

        .verificacion-descripcion {
            margin: 0 0 24px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.9;
        }

        /* INFORMACIÓN */

        .verificacion-info {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 23px;
            padding: 17px;
            border: 1px solid #bfdbfe;
            border-radius: 11px;
            background: #eff6ff;
        }

        .verificacion-info-icono {
            flex-shrink: 0;
            font-size: 20px;
        }

        .verificacion-info h4 {
            margin: 0 0 6px;
            color: #1e40af;
            font-size: 13px;
            font-weight: 800;
        }

        .verificacion-info p {
            margin: 0;
            color: #1e40af;
            font-size: 12px;
            line-height: 1.8;
        }

        /* CONFIRMACIÓN */

        .verificacion-exito {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 23px;
            padding: 16px;
            border: 1px solid #86efac;
            border-radius: 10px;
            background: #f0fdf4;
        }

        .verificacion-exito-icono {
            flex-shrink: 0;
            font-size: 20px;
        }

        .verificacion-exito p {
            margin: 0;
            color: #166534;
            font-size: 13px;
            font-weight: 700;
            line-height: 1.8;
        }

        /* BOTONES */

        .verificacion-acciones {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .verificacion-form {
            width: 100%;
        }

        .verificacion-reenviar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            padding: 14px 20px;
            border: none;
            border-radius: 9px;
            background: #2563eb;
            color: white;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: all .2s ease;
        }

        .verificacion-reenviar:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .verificacion-salir {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            padding: 13px 20px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: white;
            color: #475569;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: all .2s ease;
        }

        .verificacion-salir:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        .verificacion-reenviar:focus-visible,
        .verificacion-salir:focus-visible {
            outline: 3px solid rgba(37, 99, 235, .25);
            outline-offset: 3px;
        }

        /* PIE */

        .verificacion-footer {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
        }

        .verificacion-footer p {
            margin: 0;
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.8;
        }

        @media (max-width: 480px) {
            .verificacion-marca {
                font-size: 23px;
            }

            .verificacion-titulo {
                font-size: 19px;
            }

            .verificacion-info {
                padding: 14px;
            }
        }
    </style>

    <div class="verificacion-laravenos">

        {{-- ENCABEZADO --}}
        <div class="verificacion-header">

            <div class="verificacion-logo">
                🛍️
            </div>

            <h1 class="verificacion-marca">
                Los <span>Laraveños</span>
            </h1>

            <p class="verificacion-subtitulo">
                Tu tienda de ropa en línea
            </p>

        </div>

        <div class="verificacion-separador"></div>

        {{-- ICONO --}}
        <div class="verificacion-icono">
            📧
        </div>

        {{-- TÍTULO --}}
        <h2 class="verificacion-titulo">
            Verifica tu correo electrónico
        </h2>

        {{-- DESCRIPCIÓN --}}
        <p class="verificacion-descripcion">
            ¡Gracias por registrarte en Los Laraveños!
            Antes de comenzar, necesitamos que verifiques
            tu dirección de correo electrónico mediante
            el enlace que te hemos enviado.
        </p>

        {{-- INFORMACIÓN --}}
        <div class="verificacion-info">

            <span class="verificacion-info-icono">
                💡
            </span>

            <div>
                <h4>
                    ¿Qué debes hacer?
                </h4>

                <p>
                    Revisa tu bandeja de entrada y abre
                    el enlace de verificación.
                    Si no encuentras el mensaje, revisa
                    la carpeta de correo no deseado.
                    También puedes solicitar otro enlace
                    utilizando el botón de abajo.
                </p>
            </div>

        </div>

        {{-- MENSAJE DE CONFIRMACIÓN --}}
        @if (session('status') == 'verification-link-sent')

            <div
                class="verificacion-exito"
                role="status"
            >

                <span class="verificacion-exito-icono">
                    ✅
                </span>

                <p>
                    Se ha solicitado un nuevo enlace
                    de verificación para el correo
                    electrónico que utilizaste al registrarte.
                </p>

            </div>

        @endif

        {{-- ACCIONES --}}
        <div class="verificacion-acciones">

            {{-- REENVIAR VERIFICACIÓN --}}
            <form
                method="POST"
                action="{{ route('verification.send') }}"
                class="verificacion-form"
            >
                @csrf

                <button
                    type="submit"
                    class="verificacion-reenviar"
                >
                    ✉️ Reenviar correo de verificación
                </button>

            </form>

            {{-- CERRAR SESIÓN --}}
            <form
                method="POST"
                action="{{ route('logout') }}"
                class="verificacion-form"
            >
                @csrf

                <button
                    type="submit"
                    class="verificacion-salir"
                >
                    🚪 Cerrar sesión
                </button>

            </form>

        </div>

        {{-- PIE --}}
        <div class="verificacion-footer">

            <p>
                La verificación de correo ayuda a
                proteger tu cuenta y mantener
                segura tu información.
            </p>

        </div>

    </div>

</x-guest-layout>
