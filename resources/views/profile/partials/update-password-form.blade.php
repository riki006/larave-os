
<section
    class="password-formulario"
    x-data="{ mostrarActual: false, mostrarNueva: false, mostrarConfirmacion: false }"
>

    <style>
        .password-formulario {
            width: 100%;
        }

        .password-formulario * {
            box-sizing: border-box;
        }

        .password-descripcion {
            margin: 0 0 25px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.8;
        }

        .password-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 23px;
        }

        .password-group {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .password-label {
            color: #334155;
            font-size: 13px;
            font-weight: 800;
        }

        .password-input-wrapper {
            position: relative;
            width: 100%;
        }

        .password-input {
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

        .password-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .password-input::placeholder {
            color: #94a3b8;
        }

        .password-toggle {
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
            font-weight: bold;
            cursor: pointer;
            transition: background .2s;
        }

        .password-toggle:hover {
            background: #dbeafe;
        }

        .password-help {
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.7;
        }

        /* RECOMENDACIONES */

        .password-recomendaciones {
            margin-top: 24px;
            padding: 19px 20px;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            background: #eff6ff;
        }

        .password-recomendaciones h4 {
            margin: 0 0 13px;
            color: #1e40af;
            font-size: 13px;
            font-weight: 800;
        }

        .password-recomendaciones ul {
            margin: 0;
            padding-left: 20px;
            color: #1e40af;
            font-size: 12px;
            line-height: 2;
        }

        /* ACCIONES */

        .password-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 17px;
            margin-top: 27px;
            padding-top: 23px;
            border-top: 1px solid #e2e8f0;
        }

        .password-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 22px;
            border: none;
            border-radius: 9px;
            background: #2563eb;
            color: white;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: background .2s;
        }

        .password-save:hover {
            background: #1d4ed8;
        }

        .password-save:focus {
            outline: 3px solid rgba(37, 99, 235, .25);
            outline-offset: 2px;
        }

        .password-success {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #15803d;
            font-size: 13px;
            font-weight: bold;
        }

        @media (max-width: 550px) {
            .password-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .password-save {
                width: 100%;
            }

            .password-success {
                justify-content: center;
            }

            .password-recomendaciones {
                padding: 16px;
            }
        }
    </style>

    {{-- DESCRIPCIÓN --}}
    <p class="password-descripcion">
        Protege tu cuenta de Los Laraveños
        utilizando una contraseña segura.
        Para cambiarla, ingresa tu contraseña
        actual y escribe la nueva contraseña
        dos veces para confirmarla.
    </p>

    {{-- FORMULARIO PRINCIPAL --}}
    <form
        method="POST"
        action="{{ route('password.update') }}"
    >
        @csrf
        @method('PUT')

        <div class="password-grid">

            {{-- CONTRASEÑA ACTUAL --}}
            <div class="password-group">

                <label
                    for="update_password_current_password"
                    class="password-label"
                >
                    🔐 Contraseña actual
                </label>

                <div class="password-input-wrapper">

                    <input
                        id="update_password_current_password"
                        name="current_password"
                        :type="mostrarActual ? 'text' : 'password'"
                        class="password-input"
                        placeholder="Ingresa tu contraseña actual"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        @click="mostrarActual = !mostrarActual"
                        :aria-label="mostrarActual ? 'Ocultar contraseña actual' : 'Mostrar contraseña actual'"
                        :aria-pressed="mostrarActual.toString()"
                        x-text="mostrarActual ? 'Ocultar' : 'Mostrar'"
                    ></button>

                </div>

                <span class="password-help">
                    Escribe la contraseña que utilizas
                    actualmente para iniciar sesión.
                </span>

                <x-input-error
                    :messages="$errors->updatePassword->get('current_password')"
                    class="mt-1"
                />

            </div>

            {{-- NUEVA CONTRASEÑA --}}
            <div class="password-group">

                <label
                    for="update_password_password"
                    class="password-label"
                >
                    🔑 Nueva contraseña
                </label>

                <div class="password-input-wrapper">

                    <input
                        id="update_password_password"
                        name="password"
                        :type="mostrarNueva ? 'text' : 'password'"
                        class="password-input"
                        placeholder="Escribe tu nueva contraseña"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        @click="mostrarNueva = !mostrarNueva"
                        :aria-label="mostrarNueva ? 'Ocultar nueva contraseña' : 'Mostrar nueva contraseña'"
                        :aria-pressed="mostrarNueva.toString()"
                        x-text="mostrarNueva ? 'Ocultar' : 'Mostrar'"
                    ></button>

                </div>

                <span class="password-help">
                    Elige una contraseña segura
                    que no hayas utilizado anteriormente.
                </span>

                <x-input-error
                    :messages="$errors->updatePassword->get('password')"
                    class="mt-1"
                />

            </div>

            {{-- CONFIRMAR CONTRASEÑA --}}
            <div class="password-group">

                <label
                    for="update_password_password_confirmation"
                    class="password-label"
                >
                    ✅ Confirmar nueva contraseña
                </label>

                <div class="password-input-wrapper">

                    <input
                        id="update_password_password_confirmation"
                        name="password_confirmation"
                        :type="mostrarConfirmacion ? 'text' : 'password'"
                        class="password-input"
                        placeholder="Repite tu nueva contraseña"
                        autocomplete="new-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        @click="mostrarConfirmacion = !mostrarConfirmacion"
                        :aria-label="mostrarConfirmacion ? 'Ocultar confirmación' : 'Mostrar confirmación'"
                        :aria-pressed="mostrarConfirmacion.toString()"
                        x-text="mostrarConfirmacion ? 'Ocultar' : 'Mostrar'"
                    ></button>

                </div>

                <span class="password-help">
                    Escribe exactamente la misma
                    contraseña del campo anterior.
                </span>

                <x-input-error
                    :messages="$errors->updatePassword->get('password_confirmation')"
                    class="mt-1"
                />

            </div>

        </div>

        {{-- RECOMENDACIONES DE SEGURIDAD --}}
        <div class="password-recomendaciones">

            <h4>🛡️ Recomendaciones de seguridad</h4>

            <ul>
                <li>
                    Utiliza una contraseña larga y difícil de adivinar.
                </li>

                <li>
                    Evita utilizar tu nombre, fecha de nacimiento
                    o información personal.
                </li>

                <li>
                    No compartas tu contraseña con otras personas.
                </li>

                <li>
                    Utiliza una contraseña diferente
                    para cada cuenta importante.
                </li>
            </ul>

        </div>

        {{-- GUARDAR CAMBIOS --}}
        <div class="password-actions">

            <button
                type="submit"
                class="password-save"
            >
                💾 Actualizar contraseña
            </button>

            {{-- MENSAJE DE CONFIRMACIÓN --}}
            @if (session('status') === 'password-updated')

                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="password-success"
                    role="status"
                >
                    ✅ Contraseña actualizada correctamente.
                </p>

            @endif

        </div>

    </form>

</section>
