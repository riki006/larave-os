
<section class="eliminar-cuenta">

    <style>
        .eliminar-cuenta {
            width: 100%;
        }

        .eliminar-cuenta * {
            box-sizing: border-box;
        }

        /* DESCRIPCIÓN */

        .eliminar-descripcion {
            color: #64748b;
            font-size: 13px;
            line-height: 1.9;
            margin: 0 0 22px;
        }

        /* ADVERTENCIA */

        .eliminar-advertencia {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 18px;
            border: 1px solid #fecaca;
            border-radius: 11px;
            background: #fef2f2;
            margin-bottom: 24px;
        }

        .eliminar-advertencia-icono {
            font-size: 23px;
            flex-shrink: 0;
        }

        .eliminar-advertencia h4 {
            color: #991b1b;
            font-size: 13px;
            font-weight: 800;
            margin: 0 0 7px;
        }

        .eliminar-advertencia p {
            color: #b91c1c;
            font-size: 12px;
            line-height: 1.8;
            margin: 0;
        }

        /* BOTÓN PRINCIPAL */

        .eliminar-boton {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 22px;
            border: none;
            border-radius: 9px;
            background: #dc2626;
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: all .2s ease;
        }

        .eliminar-boton:hover {
            background: #b91c1c;
        }

        .eliminar-boton:focus-visible {
            outline: 3px solid rgba(220, 38, 38, .25);
            outline-offset: 3px;
        }

        /* MODAL */

        .eliminar-modal {
            padding: 30px;
            background: white;
        }

        .eliminar-modal-icono {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 55px;
            height: 55px;
            margin-bottom: 18px;
            border-radius: 15px;
            background: #fee2e2;
            font-size: 27px;
        }

        .eliminar-modal-titulo {
            margin: 0 0 12px;
            color: #0f172a;
            font-size: 21px;
            font-weight: 800;
            line-height: 1.4;
        }

        .eliminar-modal-descripcion {
            margin: 0 0 23px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.9;
        }

        /* CAMPO CONTRASEÑA */

        .eliminar-form-group {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .eliminar-label {
            color: #334155;
            font-size: 13px;
            font-weight: 800;
        }

        .eliminar-input-wrapper {
            position: relative;
            width: 100%;
        }

        .eliminar-input {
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

        .eliminar-input:focus {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, .12);
        }

        .eliminar-input::placeholder {
            color: #94a3b8;
        }

        .eliminar-mostrar {
            position: absolute;
            top: 50%;
            right: 8px;
            transform: translateY(-50%);
            padding: 8px 10px;
            border: none;
            border-radius: 7px;
            background: #f1f5f9;
            color: #334155;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .eliminar-mostrar:hover {
            background: #e2e8f0;
        }

        /* BOTONES MODAL */

        .eliminar-modal-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 27px;
            padding-top: 22px;
            border-top: 1px solid #e2e8f0;
        }

        .eliminar-cancelar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 20px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: white;
            color: #334155;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: background .2s;
        }

        .eliminar-cancelar:hover {
            background: #f1f5f9;
        }

        .eliminar-confirmar {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 20px;
            border: none;
            border-radius: 9px;
            background: #dc2626;
            color: white;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
            transition: background .2s;
        }

        .eliminar-confirmar:hover {
            background: #b91c1c;
        }

        .eliminar-cancelar:focus-visible,
        .eliminar-confirmar:focus-visible,
        .eliminar-mostrar:focus-visible {
            outline: 3px solid rgba(37, 99, 235, .25);
            outline-offset: 2px;
        }

        @media (max-width: 550px) {
            .eliminar-modal {
                padding: 22px;
            }

            .eliminar-modal-titulo {
                font-size: 18px;
            }

            .eliminar-modal-actions {
                flex-direction: column-reverse;
            }

            .eliminar-cancelar,
            .eliminar-confirmar,
            .eliminar-boton {
                width: 100%;
            }
        }
    </style>

    {{-- DESCRIPCIÓN --}}
    <p class="eliminar-descripcion">
        Si ya no deseas utilizar tu cuenta de
        Los Laraveños, puedes solicitar su eliminación
        permanente desde esta sección.
    </p>

    {{-- ADVERTENCIA --}}
    <div class="eliminar-advertencia">

        <div class="eliminar-advertencia-icono">
            ⚠️
        </div>

        <div>
            <h4>
                Esta acción no se puede deshacer
            </h4>

            <p>
                Al eliminar tu cuenta, se eliminarán
                permanentemente los datos y recursos
                asociados a ella, según la configuración
                del sistema. Antes de continuar, guarda
                cualquier información que necesites conservar.
            </p>
        </div>

    </div>

    {{-- BOTÓN ABRIR MODAL --}}
    <button
        type="button"
        class="eliminar-boton"
        x-data
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        🗑️ Eliminar mi cuenta
    </button>

    {{-- MODAL DE CONFIRMACIÓN --}}
    <x-modal
        name="confirm-user-deletion"
        :show="$errors->userDeletion->isNotEmpty()"
        focusable
    >

        <form
            method="POST"
            action="{{ route('profile.destroy') }}"
            class="eliminar-modal"
            x-data="{ mostrarPassword: false }"
        >
            @csrf
            @method('DELETE')

            {{-- ICONO --}}
            <div class="eliminar-modal-icono">
                🗑️
            </div>

            {{-- TÍTULO --}}
            <h2 class="eliminar-modal-titulo">
                ¿Estás seguro de eliminar tu cuenta?
            </h2>

            {{-- DESCRIPCIÓN --}}
            <p class="eliminar-modal-descripcion">
                Estás a punto de eliminar tu cuenta
                de Los Laraveños de forma permanente.
                Para confirmar que eres el propietario
                de esta cuenta, ingresa tu contraseña
                actual.
            </p>

            {{-- CONTRASEÑA --}}
            <div class="eliminar-form-group">

                <label
                    for="delete_account_password"
                    class="eliminar-label"
                >
                    🔐 Contraseña actual
                </label>

                <div class="eliminar-input-wrapper">

                    <input
                        id="delete_account_password"
                        name="password"
                        :type="mostrarPassword ? 'text' : 'password'"
                        class="eliminar-input"
                        placeholder="Ingresa tu contraseña"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="eliminar-mostrar"
                        x-on:click="mostrarPassword = !mostrarPassword"
                        x-bind:aria-label="mostrarPassword ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                        x-bind:aria-pressed="mostrarPassword.toString()"
                        x-text="mostrarPassword ? 'Ocultar' : 'Mostrar'"
                    ></button>

                </div>

                {{-- ERRORES DE VALIDACIÓN --}}
                <x-input-error
                    :messages="$errors->userDeletion->get('password')"
                    class="mt-2"
                />

            </div>

            {{-- BOTONES --}}
            <div class="eliminar-modal-actions">

                <button
                    type="button"
                    class="eliminar-cancelar"
                    x-on:click="$dispatch('close')"
                >
                    Cancelar
                </button>

                <button
                    type="submit"
                    class="eliminar-confirmar"
                >
                    🗑️ Eliminar definitivamente
                </button>

            </div>

        </form>

    </x-modal>

</section>
