
<x-guest-layout>

    <style>
        .confirmar-laravenos,
        .confirmar-laravenos * {
            box-sizing: border-box;
        }

        .confirmar-laravenos {
            width: 100%;
            color: #0f172a;
        }

        /* ENCABEZADO */

        .confirmar-header {
            text-align: center;
            margin-bottom: 27px;
        }

        .confirmar-logo {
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

        .confirmar-marca {
            margin: 0;
            color: #0f172a;
            font-size: 26px;
            font-weight: 900;
            letter-spacing: -.7px;
        }

        .confirmar-marca span {
            color: #2563eb;
        }

        .confirmar-subtitulo {
            margin: 9px 0 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .confirmar-separador {
            height: 1px;
            margin-bottom: 27px;
            background: #e2e8f0;
        }

        /* CONTENIDO */

        .confirmar-icono {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 65px;
            height: 65px;
            margin-bottom: 19px;
            border-radius: 17px;
            background: #eff6ff;
            font-size: 30px;
        }

        .confirmar-titulo {
            margin: 0 0 10px;
            color: #0f172a;
            font-size: 21px;
            font-weight: 800;
            line-height: 1.4;
        }

        .confirmar-descripcion {
            margin: 0 0 24px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.9;
        }

        /* MENSAJE DE SEGURIDAD */

        .confirmar-info {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            margin-bottom: 25px;
            padding: 16px;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            background: #eff6ff;
        }

        .confirmar-info-icono {
            flex-shrink: 0;
            font-size: 20px;
        }

        .confirmar-info h4 {
            margin: 0 0 6px;
            color: #1e40af;
            font-size: 13px;
            font-weight: 800;
        }

        .confirmar-info p {
            margin: 0;
            color: #1e40af;
            font-size: 12px;
            line-height: 1.8;
        }

        /* FORMULARIO */

        .confirmar-grupo {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .confirmar-label {
            color: #334155;
            font-size: 13px;
            font-weight: 800;
        }

        .confirmar-input-wrapper {
            position: relative;
            width: 100%;
        }

        .confirmar-input {
            display: block;
            width: 100%;
            padding: 13px 100px 13px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: white;
            color: #0f172a;
            font-size: 14px;
            outline: none;
            transition: all .2s ease;
        }

        .confirmar-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .confirmar-input::placeholder {
            color: #94a3b8;
        }

        .confirmar-mostrar {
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

        .confirmar-mostrar:hover {
            background: #dbeafe;
        }

        .confirmar-ayuda {
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.7;
        }

        /* BOTÓN */

        .confirmar-boton {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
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

        .confirmar-boton:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        .confirmar-boton:focus-visible,
        .confirmar-mostrar:focus-visible {
            outline: 3px solid rgba(37, 99, 235, .25);
            outline-offset: 3px;
        }

        /* PIE */

        .confirmar-footer {
            margin-top: 25px;
            padding-top: 21px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
        }

        .confirmar-footer p {
            margin: 0;
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.8;
        }

        @media (max-width: 480px) {
            .confirmar-marca {
                font-size: 23px;
            }

            .confirmar-titulo {
                font-size: 19px;
            }

            .confirmar-info {
                padding: 13px;
            }
        }
    </style>

    <div
        class="confirmar-laravenos"
        x-data="{ mostrarPassword: false }"
    >

        {{-- ENCABEZADO --}}
        <div class="confirmar-header">

            <div class="confirmar-logo">
                🛍️
            </div>

            <h1 class="confirmar-marca">
                Los <span>Laraveños</span>
            </h1>

            <p class="confirmar-subtitulo">
                Tu tienda de ropa en línea
            </p>

        </div>

        <div class="confirmar-separador"></div>

        {{-- ICONO DE SEGURIDAD --}}
        <div class="confirmar-icono">
            🔐
        </div>

        {{-- TÍTULO --}}
        <h2 class="confirmar-titulo">
            Confirma tu contraseña
        </h2>

        {{-- DESCRIPCIÓN --}}
        <p class="confirmar-descripcion">
            Estás ingresando a una sección protegida
            de Los Laraveños. Por tu seguridad,
            necesitamos confirmar tu contraseña
            antes de continuar.
        </p>

        {{-- INFORMACIÓN --}}
        <div class="confirmar-info">

            <span class="confirmar-info-icono">
                🛡️
            </span>

            <div>
                <h4>
                    Verificación de seguridad
                </h4>

                <p>
                    Ingresa la contraseña que utilizas
                    para iniciar sesión en tu cuenta.
                    Esto nos ayuda a proteger
                    tu información personal.
                </p>
            </div>

        </div>

        {{-- FORMULARIO --}}
        <form
            method="POST"
            action="{{ route('password.confirm') }}"
        >
            @csrf

            {{-- CONTRASEÑA --}}
            <div class="confirmar-grupo">

                <label
                    for="password"
                    class="confirmar-label"
                >
                    🔑 Contraseña actual
                </label>

                <div class="confirmar-input-wrapper">

                    <input
                        id="password"
                        name="password"
                        :type="mostrarPassword ? 'text' : 'password'"
                        class="confirmar-input"
                        placeholder="Ingresa tu contraseña"
                        required
                        autofocus
                        autocomplete="current-password"
                    >

                    <button
                        type="button"
                        class="confirmar-mostrar"
                        x-on:click="mostrarPassword = !mostrarPassword"
                        x-bind:aria-label="mostrarPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                        x-bind:aria-pressed="mostrarPassword.toString()"
                        x-text="mostrarPassword ? 'Ocultar' : 'Mostrar'"
                    ></button>

                </div>

                <span class="confirmar-ayuda">
                    Escribe la contraseña de tu cuenta
                    para confirmar tu identidad.
                </span>

                {{-- MENSAJES DE ERROR --}}
                <x-input-error
                    :messages="$errors->get('password')"
                    class="mt-1"
                />

            </div>

            {{-- BOTÓN CONFIRMAR --}}
            <button
                type="submit"
                class="confirmar-boton"
            >
                🔒 Confirmar y continuar
            </button>

        </form>

        {{-- PIE --}}
        <div class="confirmar-footer">

            <p>
                Tu seguridad es importante para nosotros.
                Los Laraveños protege el acceso
                a las funciones sensibles de tu cuenta.
            </p>

        </div>

    </div>

</x-guest-layout>
