
<x-guest-layout>

    <style>
        .reset-laravenos,
        .reset-laravenos * {
            box-sizing: border-box;
        }

        .reset-laravenos {
            width: 100%;
            color: #0f172a;
        }

        /* ENCABEZADO */

        .reset-header {
            text-align: center;
            margin-bottom: 27px;
        }

        .reset-logo {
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

        .reset-marca {
            margin: 0;
            color: #0f172a;
            font-size: 26px;
            font-weight: 900;
            letter-spacing: -.7px;
        }

        .reset-marca span {
            color: #2563eb;
        }

        .reset-subtitulo {
            margin: 9px 0 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .reset-separador {
            height: 1px;
            margin-bottom: 26px;
            background: #e2e8f0;
        }

        /* TÍTULOS */

        .reset-icono {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 55px;
            height: 55px;
            margin-bottom: 17px;
            border-radius: 15px;
            background: #eff6ff;
            font-size: 26px;
        }

        .reset-titulo {
            margin: 0 0 10px;
            color: #0f172a;
            font-size: 21px;
            font-weight: 800;
            line-height: 1.4;
        }

        .reset-descripcion {
            margin: 0 0 25px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.9;
        }

        /* FORMULARIO */

        .reset-campos {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .reset-grupo {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .reset-label {
            color: #334155;
            font-size: 13px;
            font-weight: 800;
        }

        .reset-input-wrapper {
            position: relative;
            width: 100%;
        }

        .reset-input {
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

        .reset-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .reset-input::placeholder {
            color: #94a3b8;
        }

        .reset-input-password {
            padding-right: 100px;
        }

        .reset-mostrar {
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

        .reset-mostrar:hover {
            background: #dbeafe;
        }

        .reset-ayuda {
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.7;
        }

        /* RECOMENDACIONES */

        .reset-info {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-top: 24px;
            padding: 16px;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            background: #eff6ff;
        }

        .reset-info-icono {
            flex-shrink: 0;
            font-size: 19px;
        }

        .reset-info p {
            margin: 0;
            color: #1e40af;
            font-size: 12px;
            line-height: 1.8;
        }

        /* BOTÓN */

        .reset-boton {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            margin-top: 26px;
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

        .reset-boton:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .reset-boton:focus-visible,
        .reset-mostrar:focus-visible {
            outline: 3px solid rgba(37, 99, 235, .25);
            outline-offset: 3px;
        }

        /* PIE */

        .reset-login {
            margin-top: 27px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
        }

        .reset-login a {
            color: #2563eb;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
        }

        .reset-login a:hover {
            text-decoration: underline;
        }

        .reset-footer {
            margin-top: 22px;
            text-align: center;
        }

        .reset-footer a {
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        .reset-footer a:hover {
            color: #2563eb;
        }

        @media (max-width: 480px) {
            .reset-marca {
                font-size: 23px;
            }

            .reset-titulo {
                font-size: 19px;
            }

            .reset-info {
                padding: 13px;
            }
        }
    </style>

    <div
        class="reset-laravenos"
        x-data="{
            mostrarPassword: false,
            mostrarConfirmacion: false
        }"
    >

        {{-- ENCABEZADO --}}
        <div class="reset-header">

            <div class="reset-logo">
                🛍️
            </div>

            <h1 class="reset-marca">
                Los <span>Laraveños</span>
            </h1>

            <p class="reset-subtitulo">
                Tu tienda de ropa en línea
            </p>

        </div>

        <div class="reset-separador"></div>

        {{-- ICONO --}}
        <div class="reset-icono">
            🔐
        </div>

        {{-- TÍTULO --}}
        <h2 class="reset-titulo">
            Crear nueva contraseña
        </h2>

        <p class="reset-descripcion">
            Ya casi recuperas el acceso a tu cuenta.
            Ingresa tu correo electrónico y establece
            una nueva contraseña para continuar
            utilizando Los Laraveños.
        </p>

        {{-- FORMULARIO --}}
        <form
            method="POST"
            action="{{ route('password.store') }}"
        >
            @csrf

            {{-- TOKEN DE RECUPERACIÓN --}}
            <input
                type="hidden"
                name="token"
                value="{{ $request->route('token') }}"
            >

            <div class="reset-campos">

                {{-- CORREO ELECTRÓNICO --}}
                <div class="reset-grupo">

                    <label
                        for="email"
                        class="reset-label"
                    >
                        ✉️ Correo electrónico
                    </label>

                    <input
                        id="email"
                        name="email"
                        type="email"
                        class="reset-input"
                        value="{{ old('email', $request->email) }}"
                        placeholder="ejemplo@correo.com"
                        required
                        autofocus
                        autocomplete="username"
                    >

                    <span class="reset-ayuda">
                        Utiliza el correo electrónico
                        asociado a tu cuenta.
                    </span>

                    <x-input-error
                        :messages="$errors->get('email')"
                        class="mt-1"
                    />

                </div>

                {{-- NUEVA CONTRASEÑA --}}
                <div class="reset-grupo">

                    <label
                        for="password"
                        class="reset-label"
                    >
                        🔑 Nueva contraseña
                    </label>

                    <div class="reset-input-wrapper">

                        <input
                            id="password"
                            name="password"
                            :type="mostrarPassword ? 'text' : 'password'"
                            class="reset-input reset-input-password"
                            placeholder="Escribe tu nueva contraseña"
                            required
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="reset-mostrar"
                            x-on:click="mostrarPassword = !mostrarPassword"
                            x-bind:aria-label="mostrarPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                            x-bind:aria-pressed="mostrarPassword.toString()"
                            x-text="mostrarPassword ? 'Ocultar' : 'Mostrar'"
                        ></button>

                    </div>

                    <span class="reset-ayuda">
                        Elige una contraseña segura
                        y difícil de adivinar.
                    </span>

                    <x-input-error
                        :messages="$errors->get('password')"
                        class="mt-1"
                    />

                </div>

                {{-- CONFIRMAR CONTRASEÑA --}}
                <div class="reset-grupo">

                    <label
                        for="password_confirmation"
                        class="reset-label"
                    >
                        ✅ Confirmar nueva contraseña
                    </label>

                    <div class="reset-input-wrapper">

                        <input
                            id="password_confirmation"
                            name="password_confirmation"
                            :type="mostrarConfirmacion ? 'text' : 'password'"
                            class="reset-input reset-input-password"
                            placeholder="Repite tu nueva contraseña"
                            required
                            autocomplete="new-password"
                        >

                        <button
                            type="button"
                            class="reset-mostrar"
                            x-on:click="mostrarConfirmacion = !mostrarConfirmacion"
                            x-bind:aria-label="mostrarConfirmacion ? 'Ocultar confirmación' : 'Mostrar confirmación'"
                            x-bind:aria-pressed="mostrarConfirmacion.toString()"
                            x-text="mostrarConfirmacion ? 'Ocultar' : 'Mostrar'"
                        ></button>

                    </div>

                    <span class="reset-ayuda">
                        Escribe exactamente la misma
                        contraseña del campo anterior.
                    </span>

                    <x-input-error
                        :messages="$errors->get('password_confirmation')"
                        class="mt-1"
                    />

                </div>

            </div>

            {{-- INFORMACIÓN DE SEGURIDAD --}}
            <div class="reset-info">

                <span class="reset-info-icono">
                    🛡️
                </span>

                <p>
                    Utiliza una contraseña diferente
                    a las que usas en otras cuentas.
                    No compartas tu contraseña
                    con ninguna otra persona.
                </p>

            </div>

            {{-- BOTÓN RESTABLECER --}}
            <button
                type="submit"
                class="reset-boton"
            >
                🔐 Restablecer contraseña
            </button>

        </form>

        {{-- VOLVER AL LOGIN --}}
        <div class="reset-login">

            <a href="{{ route('login') }}">
                ← Volver al inicio de sesión
            </a>

        </div>

        {{-- VOLVER A LA TIENDA --}}
        <div class="reset-footer">

            <a href="{{ route('catalogo.index') }}">
                Volver a la tienda
            </a>

        </div>

    </div>

</x-guest-layout>
