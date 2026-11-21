
<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-900 leading-tight">
                    Mi perfil
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Administra la información y seguridad de tu cuenta
                </p>
            </div>

            <span class="inline-flex items-center gap-2 px-4 py-2
                         bg-blue-100 text-blue-700 rounded-full
                         text-xs font-bold">
                👤 Mi cuenta
            </span>
        </div>
    </x-slot>

    <style>
        .perfil-container {
            max-width: 1150px;
            margin: 0 auto;
            padding: 35px 20px 65px;
        }

        /* BIENVENIDA */

        .perfil-banner {
            background: linear-gradient(120deg, #0f172a, #1e40af);
            color: white;
            border-radius: 17px;
            padding: 32px;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .perfil-avatar {
            width: 75px;
            height: 75px;
            border-radius: 50%;
            background: rgba(255,255,255,.16);
            border: 2px solid rgba(255,255,255,.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .perfil-banner-info {
            min-width: 0;
        }

        .perfil-banner-info h1 {
            font-size: 25px;
            font-weight: 800;
            margin: 0 0 9px;
            overflow-wrap: anywhere;
        }

        .perfil-banner-info p {
            font-size: 13px;
            color: #cbd5e1;
            margin: 0;
            overflow-wrap: anywhere;
        }

        /* INTRODUCCIÓN */

        .perfil-intro {
            margin-bottom: 26px;
        }

        .perfil-intro h2 {
            font-size: 23px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 9px;
        }

        .perfil-intro p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        /* TARJETAS */

        .perfil-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 23px;
        }

        .perfil-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 18px rgba(15,23,42,.04);
        }

        .perfil-card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 23px 28px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .perfil-card-icon {
            width: 47px;
            height: 47px;
            border-radius: 12px;
            background: #dbeafe;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 23px;
            flex-shrink: 0;
        }

        .perfil-card-icon.green {
            background: #dcfce7;
        }

        .perfil-card-icon.red {
            background: #fee2e2;
        }

        .perfil-card-header h3 {
            margin: 0 0 7px;
            color: #0f172a;
            font-size: 17px;
            font-weight: 800;
        }

        .perfil-card-header p {
            margin: 0;
            color: #64748b;
            font-size: 12px;
            line-height: 1.6;
        }

        .perfil-card-body {
            padding: 28px;
        }

        .perfil-form-container {
            max-width: 650px;
        }

        /* ZONA PELIGROSA */

        .perfil-danger {
            border-color: #fecaca;
        }

        .perfil-danger .perfil-card-header {
            background: #fff7f7;
            border-bottom-color: #fee2e2;
        }

        /* INFORMACIÓN */

        .perfil-note {
            margin-top: 27px;
            padding: 19px 22px;
            border: 1px solid #bfdbfe;
            border-radius: 11px;
            background: #eff6ff;
            color: #1e40af;
            font-size: 13px;
            line-height: 1.8;
        }

        /* NAVEGACIÓN */

        .perfil-actions {
            margin-top: 25px;
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .perfil-back {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            background: #2563eb;
            color: white;
            padding: 13px 19px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            transition: background .2s;
        }

        .perfil-back:hover {
            background: #1d4ed8;
        }

        .perfil-footer {
            text-align: center;
            padding-top: 30px;
            font-size: 12px;
            color: #94a3b8;
            line-height: 1.8;
        }

        /* RESPONSIVE */

        @media (max-width: 700px) {
            .perfil-container {
                padding: 23px 13px 45px;
            }

            .perfil-banner {
                padding: 24px;
            }

            .perfil-banner-info h1 {
                font-size: 21px;
            }

            .perfil-intro h2 {
                font-size: 21px;
            }

            .perfil-card-header {
                padding: 20px;
            }

            .perfil-card-body {
                padding: 20px;
            }

            .perfil-back {
                width: 100%;
            }
        }
    </style>

    <main class="perfil-container">

        {{-- INFORMACIÓN PRINCIPAL --}}
        <section class="perfil-banner">

            <div class="perfil-avatar">
                {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
            </div>

            <div class="perfil-banner-info">

                <h1>
                    {{ Auth::user()->name }}
                </h1>

                <p>
                    ✉️ {{ Auth::user()->email }}
                </p>

            </div>

        </section>

        {{-- INTRODUCCIÓN --}}
        <div class="perfil-intro">

            <h2>⚙️ Configuración de mi cuenta</h2>

            <p>
                Desde esta sección puedes actualizar tus datos personales,
                cambiar tu contraseña y administrar la seguridad
                de tu cuenta en Los Laraveños.
            </p>

        </div>

        <div class="perfil-grid">

            {{-- ACTUALIZAR INFORMACIÓN --}}
            <section class="perfil-card">

                <div class="perfil-card-header">

                    <div class="perfil-card-icon">
                        👤
                    </div>

                    <div>
                        <h3>Información personal</h3>

                        <p>
                            Actualiza tu nombre y correo electrónico.
                        </p>
                    </div>

                </div>

                <div class="perfil-card-body">

                    <div class="perfil-form-container">

                        @include('profile.partials.update-profile-information-form')

                    </div>

                </div>

            </section>

            {{-- ACTUALIZAR CONTRASEÑA --}}
            <section class="perfil-card">

                <div class="perfil-card-header">

                    <div class="perfil-card-icon green">
                        🔐
                    </div>

                    <div>
                        <h3>Seguridad de la cuenta</h3>

                        <p>
                            Cambia tu contraseña para mantener
                            protegida tu información.
                        </p>
                    </div>

                </div>

                <div class="perfil-card-body">

                    <div class="perfil-form-container">

                        @include('profile.partials.update-password-form')

                    </div>

                </div>

            </section>

            {{-- ELIMINAR CUENTA --}}
            <section class="perfil-card perfil-danger">

                <div class="perfil-card-header">

                    <div class="perfil-card-icon red">
                        ⚠️
                    </div>

                    <div>
                        <h3>Administración de la cuenta</h3>

                        <p>
                            Opciones relacionadas con la eliminación
                            permanente de tu cuenta.
                        </p>
                    </div>

                </div>

                <div class="perfil-card-body">

                    <div class="perfil-form-container">

                        @include('profile.partials.delete-user-form')

                    </div>

                </div>

            </section>

        </div>

        {{-- NOTA INFORMATIVA --}}
        <div class="perfil-note">

            ℹ️ Mantén actualizados tus datos personales
            y utiliza una contraseña segura para proteger
            tu cuenta. Los cambios se guardan mediante
            los formularios correspondientes.

        </div>

        {{-- VOLVER --}}
        <div class="perfil-actions">

            <a
                href="{{ route('dashboard') }}"
                class="perfil-back"
            >
                ← Volver a mi panel
            </a>

        </div>

        <footer class="perfil-footer">

            © {{ date('Y') }} Los Laraveños.

            <div>
                Administración de cuenta de usuario.
            </div>

        </footer>

    </main>

</x-app-layout>
