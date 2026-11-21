
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Registrar Nueva Categoría
        </h2>
    </x-slot>

    <style>
        .crear-cat-contenedor {
            max-width: 900px;
            margin: 35px auto 70px;
            padding: 0 20px;
            font-family: Arial, Helvetica, sans-serif;
            color: #1e293b;
        }

        .crear-cat-contenedor * {
            box-sizing: border-box;
        }

        .crear-cat-migas {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            font-size: 13px;
            color: #64748b;
        }

        .crear-cat-migas a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .crear-cat-encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 28px;
        }

        .crear-cat-encabezado h1 {
            margin: 0 0 10px;
            font-size: 30px;
            font-weight: 800;
            color: #0f172a;
        }

        .crear-cat-encabezado p {
            margin: 0;
            font-size: 14px;
            color: #64748b;
            line-height: 1.7;
        }

        .crear-cat-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 13px 20px;
            border-radius: 8px;
            border: none;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s;
        }

        .crear-cat-btn-claro {
            background: white;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .crear-cat-btn-claro:hover {
            background: #f1f5f9;
        }

        .crear-cat-btn-azul {
            background: #2563eb;
            color: white;
        }

        .crear-cat-btn-azul:hover {
            background: #1d4ed8;
        }

        .crear-cat-tarjeta {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(15,23,42,.05);
        }

        .crear-cat-tarjeta-header {
            padding: 25px 30px;
            border-bottom: 1px solid #e2e8f0;
        }

        .crear-cat-tarjeta-header h2 {
            margin: 0 0 9px;
            font-size: 21px;
            font-weight: 800;
            color: #0f172a;
        }

        .crear-cat-tarjeta-header p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .crear-cat-formulario {
            padding: 30px;
        }

        .crear-cat-seccion {
            margin-bottom: 30px;
        }

        .crear-cat-seccion-titulo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        .crear-cat-seccion-titulo span {
            font-size: 22px;
        }

        .crear-cat-seccion-titulo h3 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
        }

        .crear-cat-campo {
            margin-bottom: 25px;
        }

        .crear-cat-campo:last-child {
            margin-bottom: 0;
        }

        .crear-cat-campo label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .crear-cat-obligatorio {
            color: #dc2626;
        }

        .crear-cat-campo input,
        .crear-cat-campo textarea {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: white;
            color: #1e293b;
            padding: 13px 14px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color .2s, box-shadow .2s;
        }

        .crear-cat-campo input:focus,
        .crear-cat-campo textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,.12);
        }

        .crear-cat-campo textarea {
            resize: vertical;
            min-height: 140px;
        }

        .crear-cat-ayuda {
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
            margin-top: 8px;
        }

        .crear-cat-contador {
            display: block;
            text-align: right;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 7px;
        }

        .crear-cat-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 7px;
        }

        .crear-cat-invalido {
            border-color: #dc2626 !important;
        }

        .crear-cat-nota {
            background: #eff6ff;
            color: #1e40af;
            border-radius: 10px;
            padding: 17px 20px;
            font-size: 13px;
            line-height: 1.8;
        }

        .crear-cat-botones {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            border-top: 1px solid #e2e8f0;
            padding-top: 25px;
            margin-top: 30px;
        }

        @media (max-width: 650px) {
            .crear-cat-contenedor {
                margin-top: 25px;
                padding: 0 13px;
            }

            .crear-cat-encabezado h1 {
                font-size: 25px;
            }

            .crear-cat-tarjeta-header,
            .crear-cat-formulario {
                padding: 20px;
            }

            .crear-cat-encabezado .crear-cat-btn {
                width: 100%;
            }

            .crear-cat-botones {
                flex-direction: column-reverse;
            }

            .crear-cat-botones .crear-cat-btn {
                width: 100%;
            }
        }
    </style>

    <main class="crear-cat-contenedor">

        {{-- Navegación --}}
        <div class="crear-cat-migas">

            <a href="{{ route('admin.index') }}">
                Administración
            </a>

            <span>/</span>

            <a href="{{ route('categorias.index') }}">
                Categorías
            </a>

            <span>/</span>

            <span>Nueva categoría</span>

        </div>

        {{-- Encabezado --}}
        <div class="crear-cat-encabezado">

            <div>

                <h1>🏷️ Registrar nueva categoría</h1>

                <p>
                    Crea una categoría para organizar
                    las prendas de Los Laraveños.
                </p>

            </div>

            <a
                href="{{ route('categorias.index') }}"
                class="crear-cat-btn crear-cat-btn-claro">

                ← Volver a categorías

            </a>

        </div>

        {{--
            Los errores generales de validación
            ahora se muestran desde layouts/app.blade.php.

            Se conservan los mensajes específicos
            debajo de cada campo.
        --}}

        <section class="crear-cat-tarjeta">

            <div class="crear-cat-tarjeta-header">

                <h2>Información de la categoría</h2>

                <p>
                    Completa los datos para agregar
                    una nueva categoría al sistema.
                    Los campos marcados con * son obligatorios.
                </p>

            </div>

            {{--
                Confirmación centralizada con SweetAlert2.

                El formulario utiliza data-confirm
                y el evento submit se administra
                desde layouts/app.blade.php.
            --}}
            <form
                id="formulario-crear-categoria"
                action="{{ route('categorias.store') }}"
                method="POST"
                class="crear-cat-formulario"
                data-confirm="Verifica que el nombre y la descripción sean correctos antes de registrar esta categoría en Los Laraveños."
                data-confirm-title="¿Registrar nueva categoría?"
                data-confirm-button="Sí, guardar categoría"
                data-confirm-cancel="Revisar datos"
                data-confirm-icon="question"
                data-confirm-color="#2563eb">

                @csrf

                <div class="crear-cat-seccion">

                    <div class="crear-cat-seccion-titulo">

                        <span>📋</span>

                        <h3>Datos generales</h3>

                    </div>

                    {{-- Nombre --}}
                    <div class="crear-cat-campo">

                        <label for="nombre">
                            Nombre de la categoría
                            <span class="crear-cat-obligatorio">*</span>
                        </label>

                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            maxlength="100"
                            value="{{ old('nombre') }}"
                            placeholder="Ejemplo: Pantalones"
                            class="@error('nombre') crear-cat-invalido @enderror"
                            oninput="actualizarContador('nombre', 'contadorNombre', 100)"
                            required>

                        <span
                            id="contadorNombre"
                            class="crear-cat-contador">
                            0 / 100 caracteres
                        </span>

                        <p class="crear-cat-ayuda">
                            Escribe un nombre claro y fácil de identificar,
                            como Camisas, Pantalones, Zapatos o Accesorios.
                        </p>

                        @error('nombre')
                            <p class="crear-cat-error">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Descripción --}}
                    <div class="crear-cat-campo">

                        <label for="descripcion">
                            Descripción (opcional)
                        </label>

                        <textarea
                            id="descripcion"
                            name="descripcion"
                            rows="5"
                            maxlength="1000"
                            placeholder="Describe qué tipo de prendas o artículos pertenecerán a esta categoría..."
                            class="@error('descripcion') crear-cat-invalido @enderror"
                            oninput="actualizarContador('descripcion', 'contadorDescripcion', 1000)">{{ old('descripcion') }}</textarea>

                        <span
                            id="contadorDescripcion"
                            class="crear-cat-contador">
                            0 / 1000 caracteres
                        </span>

                        <p class="crear-cat-ayuda">
                            Puedes explicar brevemente qué productos
                            se encontrarán dentro de esta categoría.
                        </p>

                        @error('descripcion')
                            <p class="crear-cat-error">{{ $message }}</p>
                        @enderror

                    </div>

                </div>

                {{-- Información --}}
                <div class="crear-cat-nota">

                    ℹ️ Una vez registrada, podrás utilizar esta
                    categoría al agregar nuevos productos a la tienda.
                    También podrás editar su nombre y descripción
                    posteriormente desde la administración de categorías.

                </div>

                {{-- Botones --}}
                <div class="crear-cat-botones">

                    <a
                        href="{{ route('categorias.index') }}"
                        class="crear-cat-btn crear-cat-btn-claro">

                        Cancelar

                    </a>

                    <button
                        type="submit"
                        class="crear-cat-btn crear-cat-btn-azul">

                        ✓ Guardar categoría

                    </button>

                </div>

            </form>

        </section>

    </main>

    <script>
        /*
         * Actualizar el contador de caracteres
         * de cada campo del formulario.
         */
        function actualizarContador(campoId, contadorId, maximo) {

            const campo = document.getElementById(campoId);
            const contador = document.getElementById(contadorId);

            if (!campo || !contador) {
                return;
            }

            contador.textContent =
                campo.value.length + ' / ' + maximo + ' caracteres';
        }

        /*
         * Inicializar los contadores al cargar la página.
         *
         * Esto también permite mostrar correctamente
         * los caracteres cuando Laravel recupera
         * los valores con old().
         */
        document.addEventListener('DOMContentLoaded', function() {

            actualizarContador(
                'nombre',
                'contadorNombre',
                100
            );

            actualizarContador(
                'descripcion',
                'contadorDescripcion',
                1000
            );

        });

        /*
         * La confirmación de guardado se administra
         * desde layouts/app.blade.php.
         *
         * No se agrega un listener submit local
         * para evitar confirmaciones duplicadas.
         */
    </script>

</x-app-layout>
