
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Categoría
        </h2>
    </x-slot>

    <style>
        .editar-cat-contenedor {
            max-width: 900px;
            margin: 35px auto 70px;
            padding: 0 20px;
            font-family: Arial, Helvetica, sans-serif;
            color: #1e293b;
        }

        .editar-cat-contenedor * {
            box-sizing: border-box;
        }

        .editar-cat-migas {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            font-size: 13px;
            color: #64748b;
        }

        .editar-cat-migas a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .editar-cat-encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 28px;
        }

        .editar-cat-encabezado h1 {
            margin: 0 0 10px;
            font-size: 30px;
            font-weight: 800;
            color: #0f172a;
        }

        .editar-cat-encabezado p {
            margin: 0;
            font-size: 14px;
            color: #64748b;
            line-height: 1.7;
        }

        .editar-cat-btn {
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

        .editar-cat-btn-claro {
            background: white;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .editar-cat-btn-claro:hover {
            background: #f1f5f9;
        }

        .editar-cat-btn-azul {
            background: #2563eb;
            color: white;
        }

        .editar-cat-btn-azul:hover {
            background: #1d4ed8;
        }

        .editar-cat-tarjeta {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(15,23,42,.05);
        }

        .editar-cat-tarjeta-header {
            padding: 25px 30px;
            border-bottom: 1px solid #e2e8f0;
        }

        .editar-cat-tarjeta-header h2 {
            margin: 0 0 9px;
            font-size: 21px;
            font-weight: 800;
            color: #0f172a;
        }

        .editar-cat-tarjeta-header p {
            margin: 0;
            font-size: 13px;
            color: #64748b;
            line-height: 1.7;
        }

        .editar-cat-formulario {
            padding: 30px;
        }

        .editar-cat-seccion {
            margin-bottom: 30px;
        }

        .editar-cat-seccion-titulo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 22px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        .editar-cat-seccion-titulo span {
            font-size: 22px;
        }

        .editar-cat-seccion-titulo h3 {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            color: #0f172a;
        }

        .editar-cat-campo {
            margin-bottom: 25px;
        }

        .editar-cat-campo:last-child {
            margin-bottom: 0;
        }

        .editar-cat-campo label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .editar-cat-obligatorio {
            color: #dc2626;
        }

        .editar-cat-campo input,
        .editar-cat-campo textarea {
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

        .editar-cat-campo input:focus,
        .editar-cat-campo textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,.12);
        }

        .editar-cat-campo textarea {
            resize: vertical;
            min-height: 140px;
        }

        .editar-cat-ayuda {
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
            margin-top: 8px;
        }

        .editar-cat-contador {
            display: block;
            text-align: right;
            color: #94a3b8;
            font-size: 12px;
            margin-top: 7px;
        }

        .editar-cat-error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 7px;
        }

        .editar-cat-invalido {
            border-color: #dc2626 !important;
        }

        .editar-cat-identificador {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            background: #f1f5f9;
            color: #475569;
            border-radius: 8px;
            padding: 10px 14px;
            margin-bottom: 25px;
            font-size: 13px;
        }

        .editar-cat-identificador strong {
            color: #0f172a;
        }

        .editar-cat-nota {
            background: #eff6ff;
            color: #1e40af;
            border-radius: 10px;
            padding: 17px 20px;
            font-size: 13px;
            line-height: 1.8;
        }

        .editar-cat-botones {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            border-top: 1px solid #e2e8f0;
            padding-top: 25px;
            margin-top: 30px;
        }

        @media (max-width: 650px) {
            .editar-cat-contenedor {
                margin-top: 25px;
                padding: 0 13px;
            }

            .editar-cat-encabezado h1 {
                font-size: 25px;
            }

            .editar-cat-tarjeta-header,
            .editar-cat-formulario {
                padding: 20px;
            }

            .editar-cat-encabezado .editar-cat-btn {
                width: 100%;
            }

            .editar-cat-botones {
                flex-direction: column-reverse;
            }

            .editar-cat-botones .editar-cat-btn {
                width: 100%;
            }
        }
    </style>

    <main class="editar-cat-contenedor">

        {{-- Navegación --}}
        <div class="editar-cat-migas">

            <a href="{{ route('admin.index') }}">
                Administración
            </a>

            <span>/</span>

            <a href="{{ route('categorias.index') }}">
                Categorías
            </a>

            <span>/</span>

            <span>Editar categoría</span>

        </div>

        {{-- Encabezado --}}
        <div class="editar-cat-encabezado">

            <div>

                <h1>✏️ Editar categoría</h1>

                <p>
                    Modifica la información de
                    <strong>{{ $categoria->nombre }}</strong>.
                </p>

            </div>

            <a
                href="{{ route('categorias.index') }}"
                class="editar-cat-btn editar-cat-btn-claro">

                ← Volver a categorías

            </a>

        </div>

        {{--
            Los errores generales de validación
            se muestran desde layouts/app.blade.php.

            Se conservan los mensajes de error
            individuales de cada campo.
        --}}

        <section class="editar-cat-tarjeta">

            <div class="editar-cat-tarjeta-header">

                <h2>Modificar información de la categoría</h2>

                <p>
                    Actualiza los datos de esta categoría.
                    Los campos marcados con * son obligatorios.
                </p>

            </div>

            {{--
                Confirmación global de SweetAlert2.
                No se necesita un listener submit local.
            --}}
            <form
                id="formulario-editar-categoria"
                action="{{ route('categorias.update', $categoria) }}"
                method="POST"
                class="editar-cat-formulario"
                data-confirm="¿Deseas guardar los cambios de esta categoría? Se actualizarán su nombre y descripción, y los productos asociados conservarán su relación con ella."
                data-confirm-title="¿Actualizar categoría?"
                data-confirm-button="Sí, guardar cambios"
                data-confirm-cancel="Seguir editando"
                data-confirm-icon="question"
                data-confirm-color="#2563eb">

                @csrf
                @method('PUT')

                {{-- Identificador --}}
                <div class="editar-cat-identificador">

                    🏷️ Identificador de categoría:

                    <strong>
                        #{{ $categoria->id }}
                    </strong>

                </div>

                <div class="editar-cat-seccion">

                    <div class="editar-cat-seccion-titulo">

                        <span>📋</span>

                        <h3>Datos generales</h3>

                    </div>

                    {{-- Nombre --}}
                    <div class="editar-cat-campo">

                        <label for="nombre">
                            Nombre de la categoría
                            <span class="editar-cat-obligatorio">*</span>
                        </label>

                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            maxlength="100"
                            value="{{ old('nombre', $categoria->nombre) }}"
                            placeholder="Ejemplo: Pantalones"
                            class="@error('nombre') editar-cat-invalido @enderror"
                            oninput="actualizarContadorEdicion('nombre', 'contadorNombre', 100)"
                            required>

                        <span
                            id="contadorNombre"
                            class="editar-cat-contador">
                            0 / 100 caracteres
                        </span>

                        <p class="editar-cat-ayuda">
                            Puedes modificar el nombre de la categoría
                            para identificar mejor sus productos.
                        </p>

                        @error('nombre')
                            <p class="editar-cat-error">{{ $message }}</p>
                        @enderror

                    </div>

                    {{-- Descripción --}}
                    <div class="editar-cat-campo">

                        <label for="descripcion">
                            Descripción (opcional)
                        </label>

                        <textarea
                            id="descripcion"
                            name="descripcion"
                            rows="5"
                            maxlength="1000"
                            placeholder="Describe los productos que pertenecen a esta categoría..."
                            class="@error('descripcion') editar-cat-invalido @enderror"
                            oninput="actualizarContadorEdicion('descripcion', 'contadorDescripcion', 1000)">{{ old('descripcion', $categoria->descripcion) }}</textarea>

                        <span
                            id="contadorDescripcion"
                            class="editar-cat-contador">
                            0 / 1000 caracteres
                        </span>

                        <p class="editar-cat-ayuda">
                            La descripción ayuda a explicar
                            qué tipo de prendas o artículos
                            forman parte de esta categoría.
                        </p>

                        @error('descripcion')
                            <p class="editar-cat-error">{{ $message }}</p>
                        @enderror

                    </div>

                </div>

                {{-- Nota informativa --}}
                <div class="editar-cat-nota">

                    ℹ️ Al actualizar el nombre o la descripción
                    de esta categoría, los productos que ya
                    están asociados a ella conservarán
                    su relación con la categoría.

                </div>

                {{-- Botones --}}
                <div class="editar-cat-botones">

                    <a
                        href="{{ route('categorias.index') }}"
                        class="editar-cat-btn editar-cat-btn-claro">

                        Cancelar

                    </a>

                    <button
                        type="submit"
                        class="editar-cat-btn editar-cat-btn-azul">

                        ✓ Actualizar categoría

                    </button>

                </div>

            </form>

        </section>

    </main>

    <script>
        /*
         * Actualizar el contador de caracteres
         * del nombre y la descripción.
         */
        function actualizarContadorEdicion(campoId, contadorId, maximo) {

            const campo = document.getElementById(campoId);
            const contador = document.getElementById(contadorId);

            if (!campo || !contador) {
                return;
            }

            contador.textContent =
                campo.value.length + ' / ' + maximo + ' caracteres';
        }

        /*
         * Inicializar contadores con los valores
         * actuales de la categoría o con old().
         */
        document.addEventListener('DOMContentLoaded', function() {

            actualizarContadorEdicion(
                'nombre',
                'contadorNombre',
                100
            );

            actualizarContadorEdicion(
                'descripcion',
                'contadorDescripcion',
                1000
            );

        });

        /*
         * La confirmación antes de actualizar
         * se administra desde layouts/app.blade.php.
         */
    </script>

</x-app-layout>
