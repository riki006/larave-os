
<x-guest-layout>

    <style>
        .registro-laravenos,
        .registro-laravenos * {
            box-sizing: border-box;
        }

        .registro-laravenos {
            width: 100%;
            color: #0f172a;
        }

        /* ENCABEZADO */

        .registro-header {
            text-align: center;
            margin-bottom: 27px;
        }

        .registro-logo {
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

        .registro-marca {
            margin: 0;
            color: #0f172a;
            font-size: 26px;
            font-weight: 900;
            letter-spacing: -.7px;
        }

        .registro-marca span {
            color: #2563eb;
        }

        .registro-subtitulo {
            margin: 9px 0 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .registro-separador {
            height: 1px;
            margin-bottom: 25px;
            background: #e2e8f0;
        }

        /* TÍTULOS */

        .registro-titulo {
            margin: 0 0 7px;
            color: #0f172a;
            font-size: 19px;
            font-weight: 800;
        }

        .registro-descripcion {
            margin: 0 0 25px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.8;
        }

        /* FORMULARIO */

        .registro-formulario {
            width: 100%;
        }

        .registro-campos {
            display: flex;
            flex-direction: column;
            gap: 21px;
        }

        .registro-grupo {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .registro-label {
            color: #334155;
            font-size: 13px;
            font-weight: 800;
        }

        .registro-input-wrapper {
            position: relative;
            width: 100%;
        }

        .registro-input {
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

        .registro-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .registro-input::placeholder {
            color: #94a3b8;
        }

        .registro-input-password {
            padding-right: 100px;
        }

        .registro-mostrar {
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
            transition: background .2s;
        }

        .registro-mostrar:hover {
            background: #dbeafe;
        }

        .registro-ayuda {
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.7;
        }

        /* INFORMACIÓN */

        .registro-info {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-top: 23px;
            padding: 15px 16px;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            background: #eff6ff;
        }

        .registro-info-icono {
            flex-shrink: 0;
            font-size: 18px;
        }

        .registro-info p {
            margin: 0;
            color: #1e40af;
            font-size: 12px;
            line-height: 1.8;
        }

        /* BOTÓN REGISTRO */

        .registro-boton {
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

        .registro-boton:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .registro-boton:focus-visible,
        .registro-mostrar:focus-visible {
            outline: 3px solid rgba(37, 99, 235, .25);
            outline-offset: 3px;
        }

        /* INICIO DE SESIÓN */

        .registro-login {
            margin-top: 27px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
        }

        .registro-login p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.8;
        }

        .registro-login a {
            color: #2563eb;
            font-weight: 800;
            text-decoration: none;
        }

        .registro-login a:hover {
            text-decoration: underline;
        }

        /* PIE */

        .registro-footer {
            margin-top: 22px;
            text-align: center;
        }

        .registro-footer a {
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .registro-footer a:hover {
            color: #2563eb;
        }

        @media (max-width: 480px) {
            .registro-marca {
                font-size: 23px;
            }

            .registro-info {
                padding: 13px;
            }
        }
    </style>

    {{-- SweetAlert2 para el registro de usuarios --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <div
        class="registro-laravenos"
        x-data="{
            mostrarPassword: false,
            mostrarConfirmacion: false
        }"
    >

        {{-- ENCABEZADO --}}
        <div class="registro-header">

            <div class="registro-logo">
                🛍️
            </div>

            <h1 class="registro-marca">
                Los <span>Laraveños</span>
            </h1>

            <p class="registro-subtitulo">
                Tu tienda de ropa en línea
            </p>

        </div>

        <div class="registro-separador"></div>

        {{-- TÍTULO --}}
        <h2 class="registro-titulo">
            ¡Crea tu cuenta!
        </h2>

        <p class="registro-descripcion">
            Regístrate en Los Laraveños para comenzar
            a comprar, consultar tus pedidos y disfrutar
            de nuestra tienda en línea.
        </p>

        {{-- Mensajes de sesión: respaldo si SweetAlert2 no carga --}}
        <div id="mensajes-registro">
            @if(session('success'))
                <div style="margin-bottom:16px;padding:14px;border-radius:8px;background:#dcfce7;color:#166534;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="margin-bottom:16px;padding:14px;border-radius:8px;background:#fee2e2;color:#991b1b;">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        {{-- FORMULARIO --}}
        <form
            method="POST"
            action="{{ route('register') }}"
            class="registro-formulario"
        >
            @csrf

            <div class="registro-campos">

                {{-- NOMBRE --}}
                <div class="registro-grupo">

                    <label
                        for="name"
                        class="registro-label"
                    >
                        👤 Nombre completo
                    </label>

                    <input
                        id="name"
                        name="name"
                        type="text"
                        class="registro-input"
                        value="{{ old('name') }}"
                        placeholder="Escribe tu nombre completo"
                        required
                        autofocus
                        autocomplete="name"
                    >

                    <x-input-error
                        :messages="$errors->get('name')"
                        class="mt-1"
                    />

                </div>

                {{-- CORREO --}}
                <div class="registro-grupo">

                    <label
                        for="email"
                        class="registro-label"
                    >
                        ✉️ Correo electrónico
                    </label>

                    <input
                        id="email"
                        name="email"
                        type="email"
                        class="registro-input"
                        value="{{ old('email') }}"
                        placeholder="ejemplo@correo.com"
                        required
                        autocomplete="username"
                    >

                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-1"
                    />

                </div>

                {{-- CONTRASEÑA --}}
                <div class="registro-grupo">

                    <label
                        for="password"
                        class="registro-label"
                    >
                        🔐 Contraseña
                    </label>

                    <div class="registro-input-wrapper">

                        <input
                            id="password"
                            name="password"
                            :type="mostrarPassword ? 'text' : 'password'"
                            class="registro-input registro-input-password"
                            placeholder="Crea una contraseña segura"
                            required
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="registro-mostrar"
                            x-on:click="mostrarPassword = !mostrarPassword"
                            x-bind:aria-label="mostrarPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                            x-bind:aria-pressed="mostrarPassword.toString()"
                            x-text="mostrarPassword ? 'Ocultar' : 'Mostrar'"
                        ></button>

                    </div>

                    <span class="registro-ayuda">
                        Utiliza una contraseña larga
                        y difícil de adivinar.
                    </span>

                    <x-input-error
                        :messages="$errors->get('password')"
                        class="mt-1"
                    />

                </div>

                {{-- CONFIRMAR CONTRASEÑA --}}
                <div class="registro-grupo">

                    <label
                        for="password_confirmation"
                        class="registro-label"
                    >
                        ✅ Confirmar contraseña
                    </label>

                    <div class="registro-input-wrapper">

                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            :type="mostrarConfirmacion ? 'text' : 'password'"
                            class="registro-input registro-input-password"
                            placeholder="Repite tu contraseña"
                            required
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="registro-mostrar"
                            x-on:click="mostrarConfirmacion = !mostrarConfirmacion"
                            x-bind:aria-label="mostrarConfirmacion ? 'Ocultar confirmación' : 'Mostrar confirmación'"
                            x-bind:aria-pressed="mostrarConfirmacion.toString()"
                            x-text="mostrarConfirmacion ? 'Ocultar' : 'Mostrar'"
                        ></button>

                    </div>

                    <span class="registro-ayuda">
                        Debe coincidir con la contraseña anterior.
                    </span>

                    <x-input-error
                        :messages="$errors->get('password_confirmation')"
                        class="mt-1"
                    />

                </div>

            </div>

            {{-- INFORMACIÓN --}}
            <div class="registro-info">

                <span class="registro-info-icono">
                    🛡️
                </span>

                <p>
                    Tu cuenta estará protegida con una
                    contraseña personal. Recuerda no
                    compartir tus datos de acceso
                    con otras personas.
                </p>

            </div>

            {{-- BOTÓN CREAR CUENTA --}}
            <button
                type="submit"
                class="registro-boton"
            >
                👤 Crear mi cuenta
            </button>

        </form>

        {{-- INICIAR SESIÓN --}}
        <div class="registro-login">

            <p>
                ¿Ya tienes una cuenta?

                <a href="{{ route('login') }}">
                    Inicia sesión aquí
                </a>
            </p>

        </div>

        {{-- VOLVER A LA TIENDA --}}
        <div class="registro-footer">

            <a href="{{ route('catalogo.index') }}">
                ← Volver a la tienda
            </a>

        </div>

    </div>

    {{-- Alertas del servidor; los errores por campo permanecen visibles --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mensajeExito = @json(session('success'));
            const mensajeError = @json(session('error'));
            const erroresValidacion = @json($errors->all());

            if (typeof Swal === 'undefined') {
                return;
            }

            let icono = null;
            let titulo = '';
            let mensaje = '';

            if (erroresValidacion.length > 0) {
                icono = 'error';
                titulo = 'Revisa los datos del registro';
                mensaje = erroresValidacion.join('\n');
            } else if (mensajeError) {
                icono = 'error';
                titulo = 'No se pudo completar la operación';
                mensaje = mensajeError;
            } else if (mensajeExito) {
                icono = 'success';
                titulo = '¡Operación realizada!';
                mensaje = mensajeExito;
            }

            if (!icono) {
                return;
            }

            const contenedor = document.getElementById('mensajes-registro');

            if (contenedor) {
                contenedor.style.display = 'none';
            }

            Swal.fire({
                icon: icono,
                title: titulo,
                text: mensaje,
                confirmButtonText: 'Entendido',
                confirmButtonColor: '#2563eb'
            });
        });
    </script>

</x-guest-layout>
