
<x-app-layout>

    <x-slot name="header">
        
    </x-slot>

    <style>
        .dash-container {
            max-width: 1250px;
            margin: 0 auto;
            padding: 35px 20px 65px;
        }

        /* BIENVENIDA */

        .dash-welcome {
            background: linear-gradient(120deg, #0f172a, #1e40af);
            border-radius: 18px;
            padding: 38px;
            color: white;
            margin-bottom: 30px;
            position: relative;
            overflow: hidden;
        }

        .dash-welcome::after {
            content: "";
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .06);
            right: -60px;
            top: -90px;
            pointer-events: none;
        }

        .dash-welcome-content {
            position: relative;
            z-index: 1;
        }

        .dash-welcome-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 7px 14px 7px 7px;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: 25px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 19px;
        }

        /* LOGO EN LA BIENVENIDA */

        .dash-welcome-logo {
            display: block;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: contain;
            background: white;
            flex-shrink: 0;
        }

        .dash-welcome h1 {
            font-size: 32px;
            font-weight: 800;
            margin: 0 0 15px;
            line-height: 1.3;
        }

        .dash-welcome p {
            color: #cbd5e1;
            font-size: 14px;
            line-height: 1.9;
            max-width: 610px;
            margin-bottom: 23px;
        }

        .dash-btn-white {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 13px 20px;
            border-radius: 9px;
            background: white;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: 800;
            text-decoration: none;
            transition: all .2s;
        }

        .dash-btn-white:hover {
            background: #eff6ff;
            transform: translateY(-2px);
        }

        /* SECCIONES */

        .dash-section-heading {
            margin-bottom: 22px;
        }

        .dash-section-heading h2 {
            font-size: 23px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 8px;
        }

        .dash-section-heading p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        /* ACCESOS RÁPIDOS */

        .dash-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 19px;
            margin-bottom: 35px;
        }

        .dash-action {
            display: flex;
            flex-direction: column;
            background: white;
            padding: 25px;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
            text-decoration: none;
            transition: all .2s ease;
        }

        .dash-action:hover {
            transform: translateY(-4px);
            border-color: #bfdbfe;
            box-shadow: 0 12px 25px rgba(37, 99, 235, .09);
        }

        .dash-action-icon {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            font-size: 27px;
            background: #dbeafe;
            margin-bottom: 20px;
        }

        .dash-action.green .dash-action-icon {
            background: #dcfce7;
        }

        .dash-action.purple .dash-action-icon {
            background: #f3e8ff;
        }

        .dash-action.orange .dash-action-icon {
            background: #ffedd5;
        }

        .dash-action h3 {
            margin: 0 0 11px;
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
        }

        .dash-action p {
            margin: 0 0 23px;
            font-size: 12px;
            line-height: 1.8;
            color: #64748b;
            flex: 1;
        }

        .dash-action-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 13px;
            font-weight: 800;
            color: #2563eb;
        }

        /* INFORMACIÓN */

        .dash-info-grid {
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 22px;
            margin-bottom: 30px;
        }

        .dash-info-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 28px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, .04);
        }

        .dash-info-card h3 {
            margin: 0 0 16px;
            font-size: 19px;
            font-weight: 800;
            color: #0f172a;
        }

        .dash-info-card p {
            color: #64748b;
            font-size: 13px;
            line-height: 1.9;
            margin-bottom: 16px;
        }

        .dash-feature {
            display: flex;
            align-items: flex-start;
            gap: 13px;
            padding: 14px 0;
            border-bottom: 1px solid #f1f5f9;
        }

        .dash-feature:last-child {
            border-bottom: none;
        }

        .dash-feature-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: #eff6ff;
            font-size: 20px;
            flex-shrink: 0;
        }

        .dash-feature h4 {
            font-size: 13px;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 5px;
        }

        .dash-feature p {
            margin: 0;
            font-size: 12px;
            line-height: 1.7;
        }

        /* PERFIL */

        .dash-profile-row {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 17px;
            background: #f8fafc;
            border-radius: 11px;
            margin-bottom: 18px;
        }

        .dash-profile-avatar {
            width: 53px;
            height: 53px;
            border-radius: 50%;
            background: #dbeafe;
            color: #1d4ed8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .dash-profile-name {
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 5px;
            overflow-wrap: anywhere;
        }

        .dash-profile-email {
            font-size: 12px;
            color: #64748b;
            overflow-wrap: anywhere;
        }

        .dash-btn-blue {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 9px;
            background: #2563eb;
            color: white;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            transition: background .2s;
        }

        .dash-btn-blue:hover {
            background: #1d4ed8;
        }

        /* NOTA FINAL */

        .dash-note {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 11px;
            padding: 19px 22px;
            color: #1e40af;
            font-size: 13px;
            line-height: 1.8;
        }

        .dash-footer {
            text-align: center;
            padding-top: 30px;
            color: #94a3b8;
            font-size: 12px;
            line-height: 1.8;
        }

        /* RESPONSIVE */

        @media (max-width: 1050px) {
            .dash-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 750px) {
            .dash-info-grid {
                grid-template-columns: 1fr;
            }

            .dash-welcome {
                padding: 27px;
            }

            .dash-welcome h1 {
                font-size: 26px;
            }
        }

        @media (max-width: 550px) {
            .dash-container {
                padding: 23px 13px 45px;
            }

            .dash-grid {
                grid-template-columns: 1fr;
            }

            .dash-action {
                padding: 22px;
            }

            .dash-section-heading h2 {
                font-size: 21px;
            }

            .dash-info-card {
                padding: 21px;
            }

            .dash-welcome h1 {
                font-size: 24px;
            }

            .dash-btn-white,
            .dash-btn-blue {
                width: 100%;
            }

            .dash-welcome-label {
                font-size: 11px;
            }

            .dash-welcome-logo {
                width: 34px;
                height: 34px;
            }
        }
    </style>

    <div class="dash-container">

        {{-- BIENVENIDA --}}
        <section class="dash-welcome">

            <div class="dash-welcome-content">

                <span class="dash-welcome-label">
                    <img
                        src="{{ asset('images/logo-laravenos.jpeg') }}"
                        alt="Logo de Los Laraveños"
                        class="dash-welcome-logo"
                        width="38"
                        height="38"
                    >
                    Bienvenido a nuestra tienda
                </span>

                <h1>
                    ¡Hola, {{ Auth::user()->name }}! 👋
                </h1>

                <p>
                    Nos alegra tenerte en Los Laraveños.
                    Explora nuestra colección de prendas de vestir,
                    descubre los productos disponibles y disfruta
                    de una experiencia de compra sencilla
                    desde cualquier lugar.
                </p>

                <a
                    href="{{ route('catalogo.index') }}"
                    class="dash-btn-white"
                >
                    🛍️ Explorar catálogo
                    <span>→</span>
                </a>

            </div>

        </section>

        {{-- ACCESOS RÁPIDOS --}}
        <section>

            <div class="dash-section-heading">

                <h2>¿Qué deseas hacer hoy?</h2>

                <p>
                    Accede rápidamente a las principales
                    opciones de tu cuenta.
                </p>

            </div>

            <div class="dash-grid">

                {{-- CATÁLOGO --}}
                <a
                    href="{{ route('catalogo.index') }}"
                    class="dash-action"
                >

                    <div class="dash-action-icon">
                        👕
                    </div>

                    <h3>Explorar productos</h3>

                    <p>
                        Descubre las prendas disponibles,
                        sus precios, tallas y colores.
                    </p>

                    <span class="dash-action-link">
                        Ver catálogo →
                    </span>

                </a>

                {{-- CARRITO --}}
                <a
                    href="{{ route('carrito.index') }}"
                    class="dash-action green"
                >

                    <div class="dash-action-icon">
                        🛒
                    </div>

                    <h3>Mi carrito</h3>

                    <p>
                        Revisa los productos que has
                        agregado antes de realizar tu compra.
                    </p>

                    <span class="dash-action-link">
                        Ir al carrito →
                    </span>

                </a>

                {{-- PEDIDOS --}}
                <a
                    href="{{ route('pedidos.index') }}"
                    class="dash-action purple"
                >

                    <div class="dash-action-icon">
                        📦
                    </div>

                    <h3>Mis pedidos</h3>

                    <p>
                        Consulta tus compras realizadas
                        y revisa el estado de cada pedido.
                    </p>

                    <span class="dash-action-link">
                        Ver mis pedidos →
                    </span>

                </a>

                {{-- PERFIL --}}
                <a
                    href="{{ route('profile.edit') }}"
                    class="dash-action orange"
                >

                    <div class="dash-action-icon">
                        👤
                    </div>

                    <h3>Mi perfil</h3>

                    <p>
                        Consulta y actualiza la información
                        personal de tu cuenta.
                    </p>

                    <span class="dash-action-link">
                        Administrar perfil →
                    </span>

                </a>

            </div>

        </section>

        {{-- INFORMACIÓN --}}
        <section class="dash-info-grid">

            {{-- SOBRE LA TIENDA --}}
            <div class="dash-info-card">

                <h3>🛍️ Compra fácilmente en Los Laraveños</h3>

                <p>
                    Nuestra tienda en línea está diseñada
                    para que puedas encontrar prendas de vestir,
                    revisar sus características y realizar
                    tus pedidos de forma organizada.
                </p>

                <div class="dash-feature">

                    <div class="dash-feature-icon">
                        👕
                    </div>

                    <div>

                        <h4>Variedad de productos</h4>

                        <p>
                            Consulta las prendas disponibles,
                            sus tallas, colores y precios.
                        </p>

                    </div>

                </div>

                <div class="dash-feature">

                    <div class="dash-feature-icon">
                        🛒
                    </div>

                    <div>

                        <h4>Carrito de compras</h4>

                        <p>
                            Agrega tus productos favoritos
                            y revisa tu selección antes
                            de confirmar el pedido.
                        </p>

                    </div>

                </div>

                <div class="dash-feature">

                    <div class="dash-feature-icon">
                        📦
                    </div>

                    <div>

                        <h4>Seguimiento de pedidos</h4>

                        <p>
                            Consulta el estado de tus compras
                            desde tu cuenta.
                        </p>

                    </div>

                </div>

            </div>

            {{-- MI CUENTA --}}
            <div class="dash-info-card">

                <h3>👤 Información de mi cuenta</h3>

                <div class="dash-profile-row">

                    <div class="dash-profile-avatar">
                        {{ strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <div class="min-w-0">

                        <div class="dash-profile-name">
                            {{ Auth::user()->name }}
                        </div>

                        <div class="dash-profile-email">
                            {{ Auth::user()->email }}
                        </div>

                    </div>

                </div>

                <p>
                    Desde tu perfil puedes mantener
                    actualizada tu información personal
                    y administrar los datos de tu cuenta.
                </p>

                <a
                    href="{{ route('profile.edit') }}"
                    class="dash-btn-blue"
                >
                    ⚙️ Administrar mi perfil
                </a>

            </div>

        </section>

        {{-- INFORMACIÓN FINAL --}}
        <div class="dash-note">
            ℹ️ Recuerda que puedes consultar tus pedidos
            en cualquier momento desde la sección
            <strong>Mis pedidos</strong>, donde encontrarás
            el estado de cada compra realizada.
        </div>

    </div>

</x-app-layout>
