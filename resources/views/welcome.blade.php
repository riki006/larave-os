
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Los Laraveños | Tienda de ropa en línea</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link
        href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap"
        rel="stylesheet"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: 'Figtree', sans-serif;
            background: #f8fafc;
            color: #0f172a;
        }

        a {
            text-decoration: none;
        }

        .welcome-container {
            width: min(1200px, calc(100% - 40px));
            margin: 0 auto;
        }

        /* NAVEGACIÓN */

        .welcome-navbar {
            background: white;
            border-bottom: 1px solid #e2e8f0;
        }

        .welcome-navbar-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            min-height: 82px;
        }

        .welcome-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .welcome-brand-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 46px;
            height: 46px;
            flex-shrink: 0;
            border-radius: 13px;
            background: #ffffff;
            overflow: hidden;
        }

        .welcome-brand-icon img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .welcome-brand-name {
            color: #0f172a;
            font-size: 20px;
            font-weight: 900;
        }

        .welcome-brand-name span {
            color: #2563eb;
        }

        .welcome-brand-caption {
            margin-top: 3px;
            color: #64748b;
            font-size: 11px;
        }

        .welcome-nav-actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .welcome-nav-link {
            padding: 11px 15px;
            color: #334155;
            font-size: 13px;
            font-weight: 800;
            border-radius: 9px;
        }

        .welcome-nav-link:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .welcome-nav-primary {
            padding: 11px 18px;
            border-radius: 9px;
            background: #2563eb;
            color: white;
            font-size: 13px;
            font-weight: 800;
        }

        .welcome-nav-primary:hover {
            background: #1d4ed8;
        }

        /* HERO */

        .welcome-hero {
            padding: 90px 0;
            background:
                radial-gradient(
                    circle at 85% 20%,
                    rgba(96, 165, 250, .28),
                    transparent 35%
                ),
                linear-gradient(
                    135deg,
                    #0f172a,
                    #1e3a8a 65%,
                    #2563eb
                );
            color: white;
            overflow: hidden;
        }

        .welcome-hero-inner {
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            align-items: center;
            gap: 65px;
        }

        .welcome-eyebrow {
            display: inline-block;
            padding: 9px 15px;
            border: 1px solid rgba(255,255,255,.2);
            border-radius: 30px;
            background: rgba(255,255,255,.10);
            color: #dbeafe;
            font-size: 12px;
            font-weight: 800;
        }

        .welcome-hero h1 {
            margin: 24px 0;
            font-size: clamp(38px, 5vw, 65px);
            font-weight: 900;
            line-height: 1.12;
            letter-spacing: -1.5px;
        }

        .welcome-hero h1 span {
            color: #93c5fd;
        }

        .welcome-hero-description {
            max-width: 540px;
            color: #dbeafe;
            font-size: 16px;
            line-height: 1.9;
        }

        .welcome-hero-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
            margin-top: 32px;
        }

        .welcome-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 15px 23px;
            border-radius: 11px;
            font-size: 14px;
            font-weight: 800;
            transition: transform .2s, background .2s;
        }

        .welcome-btn:hover {
            transform: translateY(-2px);
        }

        .welcome-btn-white {
            background: white;
            color: #1d4ed8;
        }

        .welcome-btn-outline {
            border: 1px solid rgba(255,255,255,.35);
            background: rgba(255,255,255,.08);
            color: white;
        }

        .welcome-hero-visual {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 370px;
        }

        .welcome-visual-glow {
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(147,197,253,.15);
            filter: blur(15px);
        }

        .welcome-visual-card {
            position: relative;
            width: min(100%, 380px);
            padding: 38px 25px;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 28px;
            background: rgba(255,255,255,.13);
            box-shadow: 0 30px 60px rgba(0,0,0,.16);
            backdrop-filter: blur(12px);
            text-align: center;
        }

        .welcome-visual-emoji {
            font-size: 105px;
            line-height: 1.5;
        }

        .welcome-visual-card h2 {
            margin: 15px 0 8px;
            font-size: 25px;
            font-weight: 900;
        }

        .welcome-visual-card p {
            margin: 0;
            color: #dbeafe;
            font-size: 14px;
            line-height: 1.7;
        }

        /* SECCIONES */

        .welcome-section {
            padding: 85px 0;
        }

        .welcome-section-heading {
            max-width: 650px;
            margin: 0 auto 43px;
            text-align: center;
        }

        .welcome-section-label {
            color: #2563eb;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }

        .welcome-section-heading h2 {
            margin: 12px 0;
            color: #0f172a;
            font-size: clamp(27px, 4vw, 37px);
            font-weight: 900;
            letter-spacing: -.7px;
        }

        .welcome-section-heading p {
            color: #64748b;
            font-size: 15px;
            line-height: 1.8;
        }

        .welcome-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .welcome-feature {
            padding: 30px;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            background: white;
            box-shadow: 0 5px 20px rgba(15,23,42,.035);
        }

        .welcome-feature-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            margin-bottom: 22px;
            border-radius: 15px;
            background: #eff6ff;
            font-size: 28px;
        }

        .welcome-feature h3 {
            margin: 0 0 12px;
            color: #0f172a;
            font-size: 18px;
            font-weight: 900;
        }

        .welcome-feature p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.9;
        }

        /* LLAMADO A LA ACCIÓN */

        .welcome-cta-section {
            padding: 0 0 85px;
        }

        .welcome-cta {
            padding: 60px 35px;
            border-radius: 24px;
            background: linear-gradient(135deg, #1e40af, #2563eb);
            color: white;
            text-align: center;
        }

        .welcome-cta h2 {
            margin: 0 0 15px;
            font-size: clamp(27px, 4vw, 37px);
            font-weight: 900;
        }

        .welcome-cta p {
            max-width: 570px;
            margin: 0 auto 28px;
            color: #dbeafe;
            font-size: 15px;
            line-height: 1.8;
        }

        .welcome-cta-buttons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 13px;
        }

        /* FOOTER */

        .welcome-footer {
            padding: 30px 0;
            border-top: 1px solid #e2e8f0;
            background: white;
        }

        .welcome-footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }

        .welcome-footer strong {
            color: #0f172a;
            font-size: 14px;
        }

        .welcome-footer p {
            margin: 5px 0 0;
            color: #64748b;
            font-size: 12px;
        }

        .welcome-footer-copy {
            color: #64748b;
            font-size: 12px;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .welcome-hero-inner {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .welcome-hero {
                padding: 65px 0;
            }

            .welcome-hero-visual {
                min-height: 300px;
            }

            .welcome-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 600px) {
            .welcome-container {
                width: min(100% - 30px, 1200px);
            }

            .welcome-navbar-inner {
                flex-direction: column;
                justify-content: center;
                padding: 17px 0;
                gap: 15px;
            }

            .welcome-nav-actions {
                justify-content: center;
            }

            .welcome-hero {
                padding: 55px 0;
            }

            .welcome-hero h1 {
                letter-spacing: -.8px;
            }

            .welcome-hero-description {
                font-size: 14px;
            }

            .welcome-hero-buttons,
            .welcome-cta-buttons {
                flex-direction: column;
            }

            .welcome-btn {
                width: 100%;
            }

            .welcome-hero-visual {
                min-height: 260px;
            }

            .welcome-visual-card {
                padding: 22px;
            }

            .welcome-visual-emoji {
                font-size: 75px;
            }

            .welcome-section {
                padding: 60px 0;
            }

            .welcome-feature {
                padding: 25px;
            }

            .welcome-cta-section {
                padding-bottom: 60px;
            }

            .welcome-cta {
                padding: 42px 22px;
            }

            .welcome-footer-inner {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
</head>

<body>

    {{-- NAVEGACIÓN PRINCIPAL --}}
    <header class="welcome-navbar">

        <div class="welcome-container welcome-navbar-inner">

            <a href="{{ url('/') }}" class="welcome-brand">

                <span class="welcome-brand-icon">
                    <img
                        src="{{ asset('images/logo-laravenos.jpeg') }}"
                        alt="Logo de Los Laraveños"
                        width="46"
                        height="46"
                    >
                </span>

                <span>
                    <span class="welcome-brand-name" style="display:block;">
                        Los <span>Laraveños</span>
                    </span>

                    <span class="welcome-brand-caption" style="display:block;">
                        Tu tienda de moda en línea
                    </span>
                </span>

            </a>

            <nav class="welcome-nav-actions" aria-label="Navegación principal">

                {{-- El catálogo se muestra a todos --}}
                <a
                    href="{{ route('catalogo.index') }}"
                    class="welcome-nav-primary"
                >
                    🛍️ Ver catálogo
                </a>

                @auth
                    <a
                        href="{{ route('dashboard') }}"
                        class="welcome-nav-link"
                    >
                        Mi panel
                    </a>
                @else

                    @if(Route::has('login'))
                        <a
                            href="{{ route('login') }}"
                            class="welcome-nav-link"
                        >
                            Iniciar sesión
                        </a>
                    @endif

                    @if(Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="welcome-nav-link"
                        >
                            Crear cuenta
                        </a>
                    @endif

                @endauth

            </nav>

        </div>

    </header>

    {{-- PRESENTACIÓN PRINCIPAL --}}
    <main>

        <section class="welcome-hero">

            <div class="welcome-container welcome-hero-inner">

                <div>

                    <span class="welcome-eyebrow">
                        ✨ Bienvenido a Los Laraveños
                    </span>

                    <h1>
                        Tu estilo comienza
                        <span>aquí.</span>
                    </h1>

                    <p class="welcome-hero-description">
                        Descubre una nueva forma de comprar ropa
                        desde la comodidad de tu hogar.
                        En Los Laraveños encontrarás un espacio
                        pensado para explorar prendas, elegir
                        tus favoritas y realizar tus pedidos
                        de forma sencilla.
                    </p>

                    <div class="welcome-hero-buttons">

                        {{-- Botón público: disponible para visitantes y usuarios --}}
                        <a
                            href="{{ route('catalogo.index') }}"
                            class="welcome-btn welcome-btn-white"
                        >
                            🛍️ Explorar catálogo
                        </a>

                        @auth

                            <a
                                href="{{ route('dashboard') }}"
                                class="welcome-btn welcome-btn-outline"
                            >
                                🏠 Ir a mi panel
                            </a>

                        @else

                            @if(Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="welcome-btn welcome-btn-outline"
                                >
                                    👤 Crear mi cuenta
                                </a>
                            @elseif(Route::has('login'))
                                <a
                                    href="{{ route('login') }}"
                                    class="welcome-btn welcome-btn-outline"
                                >
                                    🔐 Iniciar sesión
                                </a>
                            @endif

                        @endauth

                    </div>

                </div>

                <div class="welcome-hero-visual">

                    <div class="welcome-visual-glow"></div>

                    <div class="welcome-visual-card">

                        <div class="welcome-visual-emoji">
                            👕 🛍️
                        </div>

                        <h2>
                            Moda para tu día a día
                        </h2>

                        <p>
                            Explora prendas de vestir
                            y encuentra opciones
                            que se adapten a tu estilo.
                        </p>

                    </div>

                </div>

            </div>

        </section>

        {{-- CARACTERÍSTICAS --}}
        <section class="welcome-section">

            <div class="welcome-container">

                <div class="welcome-section-heading">

                    <span class="welcome-section-label">
                        Nuestra tienda
                    </span>

                    <h2>
                        Comprar ropa ahora es más sencillo
                    </h2>

                    <p>
                        Los Laraveños es una tienda en línea
                        creada para facilitar la búsqueda
                        de productos y la realización
                        de pedidos desde un solo lugar.
                    </p>

                </div>

                <div class="welcome-grid">

                    <article class="welcome-feature">

                        <div class="welcome-feature-icon">
                            👕
                        </div>

                        <h3>
                            Explora nuestro catálogo
                        </h3>

                        <p>
                            Consulta las prendas disponibles,
                            conoce sus características
                            y encuentra los productos
                            que más te interesen.
                        </p>

                    </article>

                    <article class="welcome-feature">

                        <div class="welcome-feature-icon">
                            🛒
                        </div>

                        <h3>
                            Organiza tus compras
                        </h3>

                        <p>
                            Agrega productos al carrito,
                            revisa tus selecciones
                            y prepara tus pedidos
                            de manera organizada.
                        </p>

                    </article>

                    <article class="welcome-feature">

                        <div class="welcome-feature-icon">
                            📦
                        </div>

                        <h3>
                            Consulta tus pedidos
                        </h3>

                        <p>
                            Accede al historial
                            de tus compras y consulta
                            la información de tus pedidos
                            desde tu cuenta.
                        </p>

                    </article>

                </div>

            </div>

        </section>

        {{-- INVITACIÓN A EXPLORAR EL CATÁLOGO --}}
        <section class="welcome-cta-section">

            <div class="welcome-container">

                <div class="welcome-cta">

                    <h2>
                        Descubre tu próximo estilo
                    </h2>

                    <p>
                        Explora las prendas de Los Laraveños
                        sin necesidad de iniciar sesión.
                        Cuando estés listo para comprar,
                        podrás crear tu cuenta y gestionar
                        tus pedidos.
                    </p>

                    <div class="welcome-cta-buttons">

                        <a
                            href="{{ route('catalogo.index') }}"
                            class="welcome-btn welcome-btn-white"
                        >
                            🛍️ Ver productos
                        </a>

                        @guest

                            @if(Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="welcome-btn welcome-btn-outline"
                                >
                                    Crear mi cuenta
                                </a>
                            @elseif(Route::has('login'))
                                <a
                                    href="{{ route('login') }}"
                                    class="welcome-btn welcome-btn-outline"
                                >
                                    Iniciar sesión
                                </a>
                            @endif

                        @endguest

                    </div>

                </div>

            </div>

        </section>

    </main>

    {{-- PIE DE PÁGINA --}}
    <footer class="welcome-footer">

        <div class="welcome-container welcome-footer-inner">

            <div>
                <strong>🛍️ Los Laraveños</strong>

                <p>
                    Tu tienda de moda en línea
                </p>
            </div>

            <div class="welcome-footer-copy">
                &copy; {{ date('Y') }} Los Laraveños.
                Todos los derechos reservados.
            </div>

        </div>

    </footer>

</body>

</html>
