
<x-guest-layout>

    <style>
        .recuperar-laravenos,
        .recuperar-laravenos * {
            box-sizing: border-box;
        }

        .recuperar-laravenos {
            width: 100%;
            color: #0f172a;
        }

        /* ENCABEZADO */

        .recuperar-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .recuperar-logo {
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

        .recuperar-marca {
            margin: 0;
            color: #0f172a;
            font-size: 26px;
            font-weight: 900;
            letter-spacing: -.7px;
        }

        .recuperar-marca span {
            color: #2563eb;
        }

        .recuperar-subtitulo {
            margin: 9px 0 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .recuperar-separador {
            height: 1px;
            margin-bottom: 27px;
            background: #e2e8f0;
        }

        /* ICONO */

        .recuperar-icono {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 55px;
            height: 55px;
            margin-bottom: 17px;
            border-radius: 15px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 26px;
        }

        /* TÍTULOS */

        .recuperar-titulo {
            margin: 0 0 10px;
            color: #0f172a;
            font-size: 21px;
            font-weight: 800;
            line-height: 1.4;
        }

        .recuperar-descripcion {
            margin: 0 0 26px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.9;
        }

        /* FORMULARIO */

        .recuperar-grupo {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .recuperar-label {
            color: #334155;
            font-size: 13px;
            font-weight: 800;
        }

        .recuperar-input {
            display: block;
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: white;
            color: #0f172a;
            font-size: 14px;
            outline: none;
            transition: all .2s ease;
        }

        .recuperar-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .recuperar-input::placeholder {
            color: #94a3b8;
        }

        .recuperar-ayuda {
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.7;
        }

        /* INFORMACIÓN */

        .recuperar-info {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-top: 22px;
            padding: 16px;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            background: #eff6ff;
        }

        .recuperar-info-icono {
            flex-shrink: 0;
            font-size: 18px;
        }

        .recuperar-info p {
            margin: 0;
            color: #1e40af;
            font-size: 12px;
            line-height: 1.8;
        }

        /* BOTÓN */

        .recuperar-boton {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            margin-top: 25px;
            padding: 14px 20px;
            border: none;
            border-radius: 9px;
            background: #2563eb;
            color: white;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            transition: all .2s ease;
        }

        .recuperar-boton:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .recuperar-boton:focus-visible {
            outline: 3px solid rgba(37, 99, 235, .25);
            outline-offset: 3px;
        }

        /* ENLACES */

        .recuperar-login {
            margin-top: 27px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
        }

        .recuperar-login a {
            color: #2563eb;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
        }

        .recuperar-login a:hover {
            text-decoration: underline;
        }

        .recuperar-footer {
            margin-top: 22px;
            text-align: center;
        }

        .recuperar-footer a {
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .recuperar-footer a:hover {
            color: #2563eb;
        }

        @media (max-width: 480px) {
            .recuperar-marca {
                font-size: 23px;
            }

            .recuperar-titulo {
                font-size: 19px;
            }

            .recuperar-info {
                padding: 13px;
            }
        }
    </style>

    <div class="recuperar-laravenos">

        {{-- ENCABEZADO DE LA TIENDA --}}
        <div class="recuperar-header">

            <div class="recuperar-logo">
                🛍️
            </div>

            <h1 class="recuperar-marca">
                Los <span>Laraveños</span>
            </h1>

            <p class="recuperar-subtitulo">
                Tu tienda de ropa en línea
            </p>

        </div>

        <div class="recuperar-separador"></div>

        {{-- ICONO --}}
        <div class="recuperar-icono">
            🔑
        </div>

        {{-- TÍTULO --}}
        <h2 class="recuperar-titulo">
            ¿Olvidaste tu contraseña?
        </h2>

        {{-- DESCRIPCIÓN --}}
        <p class="recuperar-descripcion">
            ¡No te preocupes! Ingresa el correo
            electrónico asociado a tu cuenta
            de Los Laraveños y te enviaremos
            un enlace para que puedas crear
            una nueva contraseña.
        </p>

        {{-- MENSAJE DE ESTADO --}}
        <x-auth-session-status
            class="mb-4"
            :status="session('status')"
        />

        {{-- FORMULARIO --}}
        <form
            method="POST"
            action="{{ route('password.email') }}"
        >
            @csrf

            {{-- CORREO ELECTRÓNICO --}}
            <div class="recuperar-grupo">

                <label
                    for="email"
                    class="recuperar-label"
                >
                    ✉️ Correo electrónico
                </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    class="recuperar-input"
                    value="{{ old('email') }}"
                    placeholder="ejemplo@correo.com"
                    required
                    autofocus
                    autocomplete="email"
                >

                <span class="recuperar-ayuda">
                    Utiliza el correo electrónico
                    con el que registraste tu cuenta.
                </span>

                {{-- ERRORES DE VALIDACIÓN --}}
                <x-input-error
                    :messages="$errors->get('email')"
                    class="mt-1"
                />

            </div>

            {{-- INFORMACIÓN --}}
            <div class="recuperar-info">

                <span class="recuperar-info-icono">
                    🛡️
                </span>

                <p>
                    Por seguridad, el enlace de recuperación
                    se enviará al correo electrónico
                    asociado a tu cuenta, siempre que
                    el servicio de correo esté configurado
                    correctamente.
                </p>

            </div>

            {{-- BOTÓN ENVIAR --}}
            <button
                type="submit"
                class="recuperar-boton"
            >
                ✉️ Enviar enlace de recuperación
            </button>

        </form>

        {{-- VOLVER AL LOGIN --}}
        <div class="recuperar-login">

            <a href="{{ route('login') }}">
                ← Volver al inicio de sesión
            </a>

        </div>

        {{-- VOLVER A LA TIENDA --}}
        <div class="recuperar-footer">

            <a href="{{ route('catalogo.index') }}">
                Volver a la tienda
            </a>

        </div>

    </div>

</x-guest-layout>
