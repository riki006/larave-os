
<nav class="lar-navbar" id="lar-navbar">

    <style>
        .lar-navbar,
        .lar-navbar * {
            box-sizing: border-box;
        }

        .lar-navbar {
            position: relative;
            z-index: 50;
            width: 100%;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 2px 12px rgba(15, 23, 42, .04);
            font-family: inherit;
        }

        .lar-navbar a {
            text-decoration: none;
        }

        .lar-navbar button {
            font-family: inherit;
            cursor: pointer;
        }

        /* CONTENEDOR PRINCIPAL */

        .lar-nav-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .lar-nav-main {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            min-height: 78px;
        }

        /* LOGOTIPO */

        .lar-nav-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            flex-shrink: 0;
            color: #0f172a;
        }

        .lar-nav-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            flex-shrink: 0;
            border-radius: 12px;
            background: #ffffff;
            overflow: hidden;
        }

        .lar-nav-logo img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .lar-nav-brand-name {
            font-size: 17px;
            font-weight: 900;
            line-height: 1.3;
            color: #0f172a;
        }

        .lar-nav-brand-name span {
            color: #2563eb;
        }

        .lar-nav-brand-subtitle {
            margin-top: 3px;
            color: #64748b;
            font-size: 10px;
            font-weight: 600;
        }

        /* ENLACES DE ESCRITORIO */

        .lar-nav-desktop {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            min-width: 0;
        }

        .lar-nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 11px 12px;
            border-radius: 9px;
            color: #475569;
            font-size: 12px;
            font-weight: 750;
            white-space: nowrap;
            transition: background .2s, color .2s;
        }

        .lar-nav-link:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .lar-nav-link.active {
            background: #dbeafe;
            color: #1d4ed8;
        }

        /* ACCIONES */

        .lar-nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .lar-nav-user-area {
            position: relative;
        }

        .lar-nav-user-button {
            display: flex;
            align-items: center;
            gap: 9px;
            padding: 7px 10px;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            background: #fff;
            color: #334155;
        }

        .lar-nav-user-button:hover {
            background: #f8fafc;
        }

        .lar-nav-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            font-size: 14px;
            font-weight: 900;
        }

        .lar-nav-user-text {
            text-align: left;
            max-width: 115px;
        }

        .lar-nav-user-name {
            display: block;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            color: #0f172a;
            font-size: 12px;
            font-weight: 800;
        }

        .lar-nav-user-caption {
            display: block;
            margin-top: 3px;
            color: #64748b;
            font-size: 10px;
        }

        .lar-nav-chevron {
            font-size: 11px;
            color: #64748b;
        }

        /* MENÚ DE USUARIO */

        .lar-nav-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 10px);
            width: 250px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            background: white;
            box-shadow: 0 15px 35px rgba(15, 23, 42, .14);
            z-index: 100;
        }

        .lar-nav-dropdown.is-open {
            display: block;
        }

        .lar-nav-dropdown-header {
            padding: 17px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .lar-nav-dropdown-name {
            margin: 0;
            color: #0f172a;
            font-size: 13px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .lar-nav-dropdown-email {
            margin: 5px 0 0;
            color: #64748b;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .lar-nav-dropdown-options {
            padding: 7px;
        }

        .lar-nav-option {
            display: flex;
            align-items: center;
            gap: 9px;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: transparent;
            color: #334155;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
        }

        .lar-nav-option:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .lar-nav-option-danger {
            color: #dc2626;
        }

        .lar-nav-option-danger:hover {
            background: #fef2f2;
            color: #b91c1c;
        }

        .lar-nav-dropdown-divider {
            height: 1px;
            margin: 5px 0;
            background: #e2e8f0;
        }

        /* BOTÓN MÓVIL */

        .lar-nav-mobile-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 43px;
            height: 43px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: white;
            color: #0f172a;
            font-size: 22px;
        }

        .lar-nav-mobile-toggle:hover {
            background: #eff6ff;
        }

        /* MENÚ MÓVIL */

        .lar-nav-mobile {
            display: none;
            border-top: 1px solid #e2e8f0;
            background: #fff;
        }

        .lar-nav-mobile.is-open {
            display: block;
        }

        .lar-nav-mobile-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 14px 24px 22px;
        }

        .lar-nav-mobile-link {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 13px 15px;
            margin-bottom: 3px;
            border-radius: 9px;
            color: #475569;
            font-size: 13px;
            font-weight: 700;
        }

        .lar-nav-mobile-link:hover,
        .lar-nav-mobile-link.active {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .lar-nav-mobile-divider {
            height: 1px;
            margin: 13px 0;
            background: #e2e8f0;
        }

        .lar-nav-mobile-user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
        }

        .lar-nav-mobile-user-info {
            min-width: 0;
        }

        .lar-nav-mobile-user-info strong {
            display: block;
            color: #0f172a;
            font-size: 13px;
            overflow-wrap: anywhere;
        }

        .lar-nav-mobile-user-info small {
            display: block;
            margin-top: 4px;
            color: #64748b;
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .lar-nav-mobile-logout {
            width: 100%;
            border: none;
            background: transparent;
            text-align: left;
            color: #dc2626;
            cursor: pointer;
        }

        .lar-nav-mobile-logout:hover {
            background: #fef2f2;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .lar-nav-desktop {
                display: none;
            }

            .lar-nav-mobile-toggle {
                display: flex;
            }
        }

        @media (min-width: 1101px) {
            .lar-nav-mobile {
                display: none !important;
            }
        }

        @media (max-width: 600px) {
            .lar-nav-container {
                padding: 0 16px;
            }

            .lar-nav-main {
                min-height: 70px;
            }

            .lar-nav-brand-name {
                font-size: 15px;
            }

            .lar-nav-brand-subtitle {
                font-size: 9px;
            }

            .lar-nav-logo {
                width: 39px;
                height: 39px;
            }

            .lar-nav-user-area {
                display: none;
            }

            .lar-nav-mobile-inner {
                padding: 12px 16px 20px;
            }
        }

        @media (max-width: 350px) {
            .lar-nav-brand-subtitle {
                display: none;
            }

            .lar-nav-brand-name {
                font-size: 13px;
            }
        }

        .lar-navbar button:focus-visible,
        .lar-navbar a:focus-visible {
            outline: 3px solid rgba(37, 99, 235, .3);
            outline-offset: 2px;
        }
    </style>

    {{-- BARRA PRINCIPAL --}}
    <div class="lar-nav-container">

        <div class="lar-nav-main">

            {{-- LOGOTIPO --}}
            <a
                href="{{ route('dashboard') }}"
                class="lar-nav-brand"
            >
                <div class="lar-nav-logo">
                    <img
                        src="{{ asset('images/logo-laravenos.jpeg') }}"
                        alt="Logo de Los Laraveños"
                        width="43"
                        height="43"
                    >
                </div>

                <div>
                    <div class="lar-nav-brand-name">
                        Los <span>Laraveños</span>
                    </div>

                    <div class="lar-nav-brand-subtitle">
                        Tu tienda de moda en línea
                    </div>
                </div>
            </a>

            {{-- NAVEGACIÓN DE ESCRITORIO --}}
            <div class="lar-nav-desktop">

                <a
                    href="{{ route('dashboard') }}"
                    class="lar-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                >
                    🏠 Inicio
                </a>

                <a
                    href="{{ route('catalogo.index') }}"
                    class="lar-nav-link {{ request()->routeIs('catalogo.*') ? 'active' : '' }}"
                >
                    👕 Catálogo
                </a>

                <a
                    href="{{ route('carrito.index') }}"
                    class="lar-nav-link {{ request()->routeIs('carrito.*') ? 'active' : '' }}"
                >
                    🛒 Carrito
                </a>

                <a
                    href="{{ route('pedidos.index') }}"
                    class="lar-nav-link {{ request()->routeIs('pedidos.*') ? 'active' : '' }}"
                >
                    📦 Mis pedidos
                </a>

                {{-- ADMINISTRADOR --}}
                @if(auth()->user()->role?->nombre === 'administrador')

                    <a
                        href="{{ route('admin.index') }}"
                        class="lar-nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}"
                    >
                        ⚙️ Administración
                    </a>

                @endif

            </div>

            {{-- ACCIONES --}}
            <div class="lar-nav-actions">

                {{-- MENÚ DE USUARIO --}}
                <div class="lar-nav-user-area">

                    <button
                        type="button"
                        class="lar-nav-user-button"
                        id="lar-user-toggle"
                        aria-expanded="false"
                        aria-controls="lar-user-dropdown"
                    >
                        <span class="lar-nav-avatar">
                            {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                        </span>

                        <span class="lar-nav-user-text">
                            <span class="lar-nav-user-name">
                                {{ Auth::user()->name }}
                            </span>

                            <span class="lar-nav-user-caption">
                                Mi cuenta
                            </span>
                        </span>

                        <span class="lar-nav-chevron">
                            ▾
                        </span>
                    </button>

                    {{-- DESPLEGABLE --}}
                    <div
                        class="lar-nav-dropdown"
                        id="lar-user-dropdown"
                    >

                        <div class="lar-nav-dropdown-header">

                            <p class="lar-nav-dropdown-name">
                                {{ Auth::user()->name }}
                            </p>

                            <p class="lar-nav-dropdown-email">
                                {{ Auth::user()->email }}
                            </p>

                        </div>

                        <div class="lar-nav-dropdown-options">

                            <a
                                href="{{ route('profile.edit') }}"
                                class="lar-nav-option"
                            >
                                👤 Mi perfil
                            </a>

                            <a
                                href="{{ route('pedidos.index') }}"
                                class="lar-nav-option"
                            >
                                📦 Mis pedidos
                            </a>

                            @if(auth()->user()->role?->nombre === 'administrador')

                                <a
                                    href="{{ route('admin.index') }}"
                                    class="lar-nav-option"
                                >
                                    ⚙️ Panel de administración
                                </a>

                            @endif

                            <div class="lar-nav-dropdown-divider"></div>

                            {{-- CERRAR SESIÓN EN ESCRITORIO --}}
                            <form
                                method="POST"
                                action="{{ route('logout') }}"
                                data-confirm="Tu sesión actual se cerrará y tendrás que iniciar sesión nuevamente para acceder a tu cuenta."
                                data-confirm-title="¿Deseas cerrar sesión?"
                                data-confirm-button="Sí, cerrar sesión"
                                data-confirm-cancel="Cancelar"
                                data-confirm-icon="question"
                                data-confirm-color="#dc2626"
                            >
                                @csrf

                                <button
                                    type="submit"
                                    class="lar-nav-option lar-nav-option-danger"
                                >
                                    🚪 Cerrar sesión
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

                {{-- BOTÓN DE MENÚ MÓVIL --}}
                <button
                    type="button"
                    class="lar-nav-mobile-toggle"
                    id="lar-mobile-toggle"
                    aria-label="Abrir menú"
                    aria-expanded="false"
                    aria-controls="lar-mobile-menu"
                >
                    ☰
                </button>

            </div>

        </div>

    </div>

    {{-- NAVEGACIÓN MÓVIL --}}
    <div
        class="lar-nav-mobile"
        id="lar-mobile-menu"
    >

        <div class="lar-nav-mobile-inner">

            <a
                href="{{ route('dashboard') }}"
                class="lar-nav-mobile-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
            >
                🏠 Inicio
            </a>

            <a
                href="{{ route('catalogo.index') }}"
                class="lar-nav-mobile-link {{ request()->routeIs('catalogo.*') ? 'active' : '' }}"
            >
                👕 Catálogo de productos
            </a>

            <a
                href="{{ route('carrito.index') }}"
                class="lar-nav-mobile-link {{ request()->routeIs('carrito.*') ? 'active' : '' }}"
            >
                🛒 Mi carrito
            </a>

            <a
                href="{{ route('pedidos.index') }}"
                class="lar-nav-mobile-link {{ request()->routeIs('pedidos.*') ? 'active' : '' }}"
            >
                📦 Mis pedidos
            </a>

            @if(auth()->user()->role?->nombre === 'administrador')

                <a
                    href="{{ route('admin.index') }}"
                    class="lar-nav-mobile-link {{ request()->routeIs('admin.*') ? 'active' : '' }}"
                >
                    ⚙️ Panel de administración
                </a>

            @endif

            <div class="lar-nav-mobile-divider"></div>

            {{-- INFORMACIÓN DEL USUARIO --}}
            <div class="lar-nav-mobile-user">

                <span class="lar-nav-avatar">
                    {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                </span>

                <div class="lar-nav-mobile-user-info">

                    <strong>
                        {{ Auth::user()->name }}
                    </strong>

                    <small>
                        {{ Auth::user()->email }}
                    </small>

                </div>

            </div>

            <a
                href="{{ route('profile.edit') }}"
                class="lar-nav-mobile-link"
            >
                👤 Mi perfil
            </a>

            {{-- CERRAR SESIÓN EN MÓVIL --}}
            <form
                method="POST"
                action="{{ route('logout') }}"
                data-confirm="Tu sesión actual se cerrará y tendrás que iniciar sesión nuevamente para acceder a tu cuenta."
                data-confirm-title="¿Deseas cerrar sesión?"
                data-confirm-button="Sí, cerrar sesión"
                data-confirm-cancel="Cancelar"
                data-confirm-icon="question"
                data-confirm-color="#dc2626"
            >
                @csrf

                <button
                    type="submit"
                    class="lar-nav-mobile-link lar-nav-mobile-logout"
                >
                    🚪 Cerrar sesión
                </button>

            </form>

        </div>

    </div>

    {{-- CONTROL DEL MENÚ SIN DEPENDER DE ALPINE --}}
    <script>
        (function () {

            const nav = document.getElementById('lar-navbar');

            if (!nav) return;

            const userButton = nav.querySelector('#lar-user-toggle');
            const userDropdown = nav.querySelector('#lar-user-dropdown');
            const mobileButton = nav.querySelector('#lar-mobile-toggle');
            const mobileMenu = nav.querySelector('#lar-mobile-menu');

            if (nav.dataset.initialized === 'true') return;

            nav.dataset.initialized = 'true';

            function closeUserMenu() {

                userDropdown.classList.remove('is-open');

                userButton.setAttribute(
                    'aria-expanded',
                    'false'
                );
            }

            function closeMobileMenu() {

                mobileMenu.classList.remove('is-open');

                mobileButton.setAttribute(
                    'aria-expanded',
                    'false'
                );

                mobileButton.setAttribute(
                    'aria-label',
                    'Abrir menú'
                );

                mobileButton.textContent = '☰';
            }

            userButton.addEventListener('click', function () {

                const isOpen = userDropdown.classList.contains(
                    'is-open'
                );

                closeMobileMenu();

                userDropdown.classList.toggle(
                    'is-open',
                    !isOpen
                );

                userButton.setAttribute(
                    'aria-expanded',
                    String(!isOpen)
                );
            });

            mobileButton.addEventListener('click', function () {

                const isOpen = mobileMenu.classList.contains(
                    'is-open'
                );

                closeUserMenu();

                mobileMenu.classList.toggle(
                    'is-open',
                    !isOpen
                );

                mobileButton.setAttribute(
                    'aria-expanded',
                    String(!isOpen)
                );

                mobileButton.setAttribute(
                    'aria-label',
                    isOpen ? 'Abrir menú' : 'Cerrar menú'
                );

                mobileButton.textContent = isOpen ? '☰' : '✕';
            });

            document.addEventListener('click', function (event) {

                if (!event.target.closest('.lar-nav-user-area')) {
                    closeUserMenu();
                }

                if (
                    !event.target.closest('#lar-mobile-menu') &&
                    !event.target.closest('#lar-mobile-toggle')
                ) {
                    closeMobileMenu();
                }
            });

            document.addEventListener('keydown', function (event) {

                if (event.key === 'Escape') {
                    closeUserMenu();
                    closeMobileMenu();
                }
            });

            window.addEventListener('resize', function () {

                if (window.innerWidth > 1100) {
                    closeMobileMenu();
                }
            });

        })();
    </script>

</nav>
