
<section class="perfil-formulario">

    <style>
        .perfil-formulario {
            width: 100%;
        }

        .perfil-formulario * {
            box-sizing: border-box;
        }

        .perfil-form-descripcion {
            color: #64748b;
            font-size: 13px;
            line-height: 1.8;
            margin: 0 0 25px;
        }

        .perfil-form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 23px;
        }

        .perfil-form-group {
            display: flex;
            flex-direction: column;
            gap: 9px;
        }

        .perfil-form-label {
            font-size: 13px;
            font-weight: 800;
            color: #334155;
        }

        .perfil-form-input {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            background: #fff;
            color: #0f172a;
            font-size: 14px;
            outline: none;
            transition: all .2s ease;
        }

        .perfil-form-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .perfil-form-input::placeholder {
            color: #94a3b8;
        }

        .perfil-form-help {
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.7;
        }

        .perfil-form-verificacion {
            margin-top: 14px;
            padding: 16px 18px;
            border: 1px solid #fde68a;
            background: #fffbeb;
            border-radius: 10px;
            color: #92400e;
            font-size: 13px;
            line-height: 1.8;
        }

        .perfil-form-verificacion p {
            margin: 0;
        }

        .perfil-form-verificacion button {
            display: inline;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 800;
            text-decoration: underline;
            cursor: pointer;
            border: none;
            background: transparent;
            padding: 0;
            margin-top: 8px;
        }

        .perfil-form-verificacion button:hover {
            color: #1e40af;
        }

        .perfil-form-verificado {
            margin-top: 13px;
            padding: 13px 15px;
            border-radius: 9px;
            background: #dcfce7;
            color: #166534;
            font-size: 12px;
            font-weight: bold;
            line-height: 1.7;
        }

        .perfil-form-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 17px;
            margin-top: 27px;
            padding-top: 23px;
            border-top: 1px solid #e2e8f0;
        }

        .perfil-form-save {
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
            transition: background .2s ease;
        }

        .perfil-form-save:hover {
            background: #1d4ed8;
        }

        .perfil-form-save:focus {
            outline: 3px solid rgba(37, 99, 235, .25);
            outline-offset: 2px;
        }

        .perfil-form-success {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #15803d;
            font-size: 13px;
            font-weight: bold;
        }

        @media (max-width: 550px) {
            .perfil-form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .perfil-form-save {
                width: 100%;
            }

            .perfil-form-success {
                justify-content: center;
            }
        }
    </style>

    {{-- DESCRIPCIÓN --}}
    <p class="perfil-form-descripcion">
        Mantén actualizados tus datos personales para
        identificar correctamente tu cuenta en Los Laraveños.
        Puedes modificar tu nombre y correo electrónico
        cuando lo necesites.
    </p>

    {{-- FORMULARIO DE VERIFICACIÓN --}}
    <form
        id="send-verification"
        method="POST"
        action="{{ route('verification.send') }}"
    >
        @csrf
    </form>

    {{-- FORMULARIO PRINCIPAL --}}
    <form
        method="POST"
        action="{{ route('profile.update') }}"
    >
        @csrf
        @method('PATCH')

        <div class="perfil-form-grid">

            {{-- NOMBRE --}}
            <div class="perfil-form-group">

                <label
                    for="name"
                    class="perfil-form-label"
                >
                    👤 Nombre completo
                </label>

                <input
                    id="name"
                    name="name"
                    type="text"
                    class="perfil-form-input"
                    value="{{ old('name', $user->name) }}"
                    placeholder="Escribe tu nombre completo"
                    required
                    autofocus
                    autocomplete="name"
                >

                <span class="perfil-form-help">
                    Este nombre aparecerá en tu cuenta
                    y en la información de tus pedidos.
                </span>

                <x-input-error
                    class="mt-1"
                    :messages="$errors->get('name')"
                />

            </div>

            {{-- CORREO ELECTRÓNICO --}}
            <div class="perfil-form-group">

                <label
                    for="email"
                    class="perfil-form-label"
                >
                    ✉️ Correo electrónico
                </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    class="perfil-form-input"
                    value="{{ old('email', $user->email) }}"
                    placeholder="ejemplo@correo.com"
                    required
                    autocomplete="username"
                >

                <span class="perfil-form-help">
                    Utiliza un correo electrónico al que
                    tengas acceso.
                </span>

                <x-input-error
                    class="mt-1"
                    :messages="$errors->get('email')"
                />

                {{-- VERIFICACIÓN DEL CORREO --}}
                @if (
                    $user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail
                    && ! $user->hasVerifiedEmail()
                )

                    <div class="perfil-form-verificacion">

                        <p>
                            ⚠️ Tu correo electrónico todavía
                            no ha sido verificado.
                        </p>

                        <button
                            type="submit"
                            form="send-verification"
                        >
                            Reenviar correo de verificación
                        </button>

                    </div>

                    @if (session('status') === 'verification-link-sent')

                        <div class="perfil-form-verificado">
                            ✅ Se ha enviado un nuevo enlace
                            de verificación a tu correo electrónico.
                        </div>

                    @endif

                @endif

            </div>

        </div>

        {{-- BOTÓN GUARDAR --}}
        <div class="perfil-form-actions">

            <button
                type="submit"
                class="perfil-form-save"
            >
                💾 Guardar cambios
            </button>

            {{-- MENSAJE DE CONFIRMACIÓN --}}
            @if (session('status') === 'profile-updated')

                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="perfil-form-success"
                    role="status"
                >
                    ✅ Información actualizada correctamente.
                </p>

            @endif

        </div>

    </form>

</section>
