
<x-guest-layout>

    <style>
        .login-laravenos,
        .login-laravenos * {
            box-sizing: border-box;
        }

        .login-laravenos {
            width: 100%;
            color: #0f172a;
        }

        /* ENCABEZADO */

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-logo {
            width: 65px;
            height: 65px;
            margin: 0 auto 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            color: white;
            font-size: 30px;
            box-shadow: 0 8px 22px rgba(37, 99, 235, .20);
        }

        .login-marca {
            margin: 0;
            color: #0f172a;
            font-size: 26px;
            font-weight: 900;
            letter-spacing: -.7px;
        }

        .login-marca span {
            color: #2563eb;
        }

        .login-subtitulo {
            margin: 9px 0 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        /* SEPARADOR */

        .login-separador {
            height: 1px;
            background: #e2e8f0;
            margin-bottom: 25px;
        }

        /* FORMULARIO */

        .login-formulario {
            width: 100%;
        }

        .login-titulo {
            margin: 0 0 7px;
            color: #0f172a;
            font-size: 19px;
            font-weight: 800;
        }

        .login-descripcion {
            margin: 0 0 25px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .login-campos {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .login-grupo {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .login-label {
            color: #334155;
            font-size: 13px;
            font-weight: 800;
        }

        .login-input-wrapper {
            position: relative;
            width: 100%;
        }

        .login-input {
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

        .login-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .login-input::placeholder {
            color: #94a3b8;
        }

        .login-input-password {
            padding-right: 100px;
        }

        .login-mostrar {
            position: absolute;
            top: 50%;
            right: 8px;
            transform: translateY(-50%);
            padding: 8px 10px;
            border: none;
            border-radius: 7px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 800;
            cursor: pointer;
        }

        .login-mostrar:hover {
            background: #dbeafe;
        }

        /* OPCIONES */

        .login-opciones {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 23px;
        }

        .login-recordar {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #475569;
            font-size: 12px;
            cursor: pointer;
        }

        .login-recordar input {
            width: 16px;
            height: 16px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            accent-color: #2563eb;
            cursor: pointer;
        }

        .login-recuperar {
            color: #2563eb;
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
        }

        .login-recuperar:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        /* BOTÓN */

        .login-boton {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            margin-top: 27px;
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

        .login-boton:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .login-boton:focus-visible,
        .login-mostrar:focus-visible,
        .login-recuperar:focus-visible {
            outline: 3px solid rgba(37, 99, 235, .25);
            outline-offset: 3px;
        }

        /* REGISTRO */

        .login-registro {
            margin-top: 27px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
        }

        .login-registro p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.8;
        }

        .login-registro a {
            color: #2563eb;
            font-weight: 800;
            text-decoration: none;
        }

        .login-registro a:hover {
            text-decoration: underline;
        }

        /* PIE */

        .login-footer {
            margin-top: 23px;
            text-align: center;
        }

        .login-footer a {
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .login-footer a:hover {
            color: #2563eb;
        }

        @media (max-width: 480px) {
            .login-marca {
                font-size: 23px;
            }

            .login-opciones {
                align-items: flex-start;
            }
        }
    </style>

    {{-- SweetAlert2 para la pantalla de inicio de sesión --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div
        class="login-laravenos"
        x-data="{ mostrarPassword: false }"
    >

        {{-- ENCABEZADO DE LA TIENDA --}}
        <div class="login-header">

            <div class="login-logo">
                🛍️
            </div>

            <h1 class="login-marca">
                Los <span>Laraveños</span>
            </h1>

            <p class="login-subtitulo">
                Tu tienda de ropa en línea
            </p>

        </div>

        <div class="login-separador"></div>

        {{-- ESTADO DE SESIÓN --}}
        <div id="mensajes-login">

            <x-auth-session-status
                class="mb-4"
                :status="session('status')"
            />

            @if(session('success'))

                <div class="mb-4 rounded-lg bg-green-100 p-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>

            @endif

            @if(session('error'))

                <div class="mb-4 rounded-lg bg-red-100 p-4 text-sm text-red-800">
                    {{ session('error') }}
                </div>

            @endif

        </div>

        {{-- FORMULARIO --}}
        <div class="login-formulario">

            <h2 class="login-titulo">
                ¡Bienvenido de nuevo!
            </h2>

            <p class="login-descripcion">
                Ingresa tus datos para acceder a tu cuenta
                y continuar comprando en Los Laraveños.
            </p>

            <form
                method="POST"
                action="{{ route('login') }}"
            >
                @csrf

                <div class="login-campos">

                    {{-- CORREO ELECTRÓNICO --}}
                    <div class="login-grupo">

                        <label
                            for="email"
                            class="login-label"
                        >
                            ✉️ Correo electrónico
                        </label>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            class="login-input"
                            value="{{ old('email') }}"
                            placeholder="ejemplo@correo.com"
                            required
                            autofocus
                            autocomplete="username"
                        >

                        <x-input-error
                            :messages="$errors->get('email')"
                            class="mt-1"
                        />

                    </div>

                    {{-- CONTRASEÑA --}}
                    <div class="login-grupo">

                        <label
                            for="password"
                            class="login-label"
                        >
                            🔐 Contraseña
                        </label>

                        <div class="login-input-wrapper">

                            <input
                                id="password"
                                name="password"
                                :type="mostrarPassword ? 'text' : 'password'"
                                class="login-input login-input-password"
                                placeholder="Ingresa tu contraseña"
                                required
                                autocomplete="current-password"
                            >

                            <button
                                type="button"
                                class="login-mostrar"
                                x-on:click="mostrarPassword = !mostrarPassword"
                                x-bind:aria-label="mostrarPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                                x-bind:aria-pressed="mostrarPassword.toString()"
                                x-text="mostrarPassword ? 'Ocultar' : 'Mostrar'"
                            ></button>

                        </div>

                        <x-input-error
                            :messages="$errors->get('password')"
                            class="mt-1"
                        />

                    </div>

                </div>

                {{-- RECORDAR Y RECUPERAR --}}
                <div class="login-opciones">

                    <label
                        for="remember_me"
                        class="login-recordar"
                    >
                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                            {{ old('remember') ? 'checked' : '' }}
                        >

                        <span>
                            Recordar mi sesión
                        </span>
                    </label>

                    @if (Route::has('password.request'))

                        <a
                            href="{{ route('password.request') }}"
                            class="login-recuperar"
                        >
                            ¿Olvidaste tu contraseña?
                        </a>

                    @endif

                </div>

                {{-- BOTÓN INICIAR SESIÓN --}}
                <button
                    type="submit"
                    class="login-boton"
                >
                    🔓 Iniciar sesión
                </button>

            </form>

            {{-- CREAR CUENTA --}}
            @if (Route::has('register'))

                <div class="login-registro">

                    <p>
                        ¿Todavía no tienes una cuenta?
                        <a href="{{ route('register') }}">
                            Regístrate aquí
                        </a>
                    </p>

                </div>

            @endif

            {{-- VOLVER AL CATÁLOGO --}}
            <div class="login-footer">

                <a href="{{ route('catalogo.index') }}">
                    ← Volver a la tienda
                </a>

            </div>

        </div>

    </div>

    {{-- SweetAlert2: estado de sesión, éxito, error y validaciones --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const estadoSesion = @json(session('status'));
            const mensajeExito = @json(session('success'));
            const mensajeError = @json(session('error'));
            const erroresValidacion = @json($errors->all());

            /*
             * Si SweetAlert2 no está disponible,
             * se mantienen los mensajes HTML
             * y los errores originales de Breeze.
             */
            if (typeof Swal === 'undefined') {
                return;
            }

            let tipo = null;
            let titulo = '';
            let contenido = '';

            /*
             * Prioridad:
             * 1. Errores de validación o credenciales.
             * 2. Error enviado por sesión.
             * 3. Mensaje de éxito.
             * 4. Estado de autenticación de Breeze.
             */
            if (erroresValidacion.length > 0) {

                tipo = 'error';
                titulo = 'No se pudo iniciar sesión';
                contenido = erroresValidacion.join('\n');

            } else if (mensajeError) {

                tipo = 'error';
                titulo = 'Ocurrió un error';
                contenido = mensajeError;

            } else if (mensajeExito) {

                tipo = 'success';
                titulo = '¡Operación realizada!';
                contenido = mensajeExito;

            } else if (estadoSesion) {

                tipo = 'success';
                titulo = 'Información de tu cuenta';
                contenido = estadoSesion;

            }

            if (!tipo) {
                return;
            }

            /*
             * Ocultar mensajes de sesión HTML
             * solamente cuando SweetAlert2
             * puede mostrarlos.
             */
            const mensajesLogin =
                document.getElementById('mensajes-login');

            if (mensajesLogin) {
                mensajesLogin.style.display = 'none';
            }

            /*
             * Los errores de cada campo se conservan
             * visibles debajo de los inputs para
             * facilitar su corrección.
             */
            Swal.fire({
                icon: tipo,
                title: titulo,
                text: contenido,
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#2563eb'
            });

        });
    </script>

</x-guest-layout>
