
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Registrar Nuevo Producto
        </h2>
    </x-slot>

    <style>
        .registro-contenedor {
            max-width: 1050px;
            margin: 35px auto 70px;
            padding: 0 20px;
            font-family: Arial, Helvetica, sans-serif;
            color: #1e293b;
        }

        .registro-contenedor * {
            box-sizing: border-box;
        }

        .registro-migas {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            font-size: 13px;
            color: #64748b;
        }

        .registro-migas a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .registro-encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 28px;
        }

        .registro-encabezado h1 {
            margin: 0 0 10px;
            font-size: 30px;
            font-weight: 800;
            color: #0f172a;
        }

        .registro-encabezado p {
            margin: 0;
            font-size: 14px;
            color: #64748b;
            line-height: 1.7;
        }

        .registro-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            border: none;
            border-radius: 8px;
            padding: 13px 20px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            transition: background .2s;
        }

        .registro-btn-claro {
            background: white;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .registro-btn-claro:hover {
            background: #f1f5f9;
        }

        .registro-btn-azul {
            background: #2563eb;
            color: white;
        }

        .registro-btn-azul:hover {
            background: #1d4ed8;
        }

        .registro-btn-azul:disabled {
            background: #93c5fd;
            cursor: not-allowed;
        }

        .registro-tarjeta {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(15, 23, 42, .05);
        }

        .registro-tarjeta-header {
            padding: 25px 30px;
            border-bottom: 1px solid #e2e8f0;
        }

        .registro-tarjeta-header h2 {
            margin: 0 0 9px;
            color: #0f172a;
            font-size: 21px;
            font-weight: 800;
        }

        .registro-tarjeta-header p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .registro-formulario {
            padding: 30px;
        }

        .registro-seccion {
            margin-bottom: 32px;
        }

        .registro-seccion-titulo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        .registro-seccion-titulo h3 {
            margin: 0;
            color: #0f172a;
            font-size: 17px;
            font-weight: 800;
        }

        .registro-seccion-titulo span {
            font-size: 21px;
        }

        .registro-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .registro-completo {
            grid-column: 1 / -1;
        }

        .registro-campo label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .registro-obligatorio {
            color: #dc2626;
        }

        .registro-campo input,
        .registro-campo select,
        .registro-campo textarea {
            width: 100%;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: #fff;
            color: #1e293b;
            padding: 13px 14px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color .2s, box-shadow .2s;
        }

        .registro-campo input:focus,
        .registro-campo select:focus,
        .registro-campo textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
        }

        .registro-campo textarea {
            resize: vertical;
            min-height: 110px;
        }

        .registro-campo input[type="file"] {
            cursor: pointer;
            background: #f8fafc;
        }

        .registro-ayuda {
            margin-top: 8px;
            color: #64748b;
            font-size: 12px;
            line-height: 1.6;
        }

        .registro-error {
            color: #dc2626;
            font-size: 12px;
            margin: 7px 0 0;
            line-height: 1.5;
        }

        .registro-invalido {
            border-color: #dc2626 !important;
        }

        .registro-imagen-area {
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 25px;
            background: #f8fafc;
            text-align: center;
        }

        .registro-imagen-icono {
            font-size: 37px;
            margin-bottom: 12px;
        }

        .registro-imagen-area h4 {
            color: #0f172a;
            font-size: 15px;
            margin: 0 0 10px;
        }

        .registro-imagen-area p {
            color: #64748b;
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 18px;
        }

        .registro-preview {
            display: none;
            margin: 20px auto 0;
            max-width: 250px;
            width: 100%;
            max-height: 290px;
            object-fit: contain;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: white;
        }

        .registro-preview-texto {
            display: none;
            color: #475569;
            font-size: 12px;
            margin-top: 12px;
        }

        .registro-nota {
            background: #eff6ff;
            color: #1e40af;
            border-radius: 10px;
            padding: 17px 20px;
            font-size: 13px;
            line-height: 1.8;
            margin-top: 5px;
        }

        .registro-botones {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            border-top: 1px solid #e2e8f0;
            padding-top: 25px;
            margin-top: 30px;
        }

        /* NUEVO: estilos para las combinaciones */
        .registro-variantes-intro {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
            margin: 0 0 20px;
        }

        .registro-variante {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            align-items: end;
            gap: 14px;
            padding: 18px;
            margin-bottom: 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .registro-variante .registro-campo {
            min-width: 0;
        }

        .registro-quitar-variante {
            border: 1px solid #fecaca;
            background: #fff1f2;
            color: #b91c1c;
            border-radius: 8px;
            padding: 13px 15px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            white-space: nowrap;
        }

        .registro-quitar-variante:hover {
            background: #ffe4e6;
        }

        .registro-agregar-variante {
            border: 1px dashed #2563eb;
            background: #eff6ff;
            color: #1d4ed8;
            border-radius: 8px;
            padding: 13px 18px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .registro-agregar-variante:hover {
            background: #dbeafe;
        }

        .registro-resumen-inventario {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
            padding: 17px 20px;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            background: #f0fdf4;
            color: #166534;
            font-size: 14px;
        }

        .registro-resumen-inventario strong {
            font-size: 18px;
        }

        @media (max-width: 850px) {
            .registro-variante {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .registro-quitar-variante {
                width: 100%;
            }
        }

        @media (max-width: 650px) {
            .registro-contenedor {
                padding: 0 13px;
                margin-top: 25px;
            }

            .registro-encabezado h1 {
                font-size: 25px;
            }

            .registro-grid,
            .registro-variante {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .registro-completo {
                grid-column: auto;
            }

            .registro-tarjeta-header,
            .registro-formulario {
                padding: 20px;
            }

            .registro-botones {
                flex-direction: column-reverse;
            }

            .registro-botones .registro-btn {
                width: 100%;
            }

            .registro-agregar-variante {
                width: 100%;
            }
        }
    </style>

    <main class="registro-contenedor">

        {{-- Navegación --}}
        <div class="registro-migas">
            <a href="{{ route('admin.index') }}">
                Administración
            </a>

            <span>/</span>

            <a href="{{ route('productos.index') }}">
                Productos
            </a>

            <span>/</span>

            <span>Registrar producto</span>
        </div>

        {{-- Encabezado --}}
        <div class="registro-encabezado">
            <div>
                <h1>👕 Registrar nuevo producto</h1>

                <p>
                    Agrega una nueva prenda al inventario
                    de Los Laraveños.
                </p>
            </div>

            <a
                href="{{ route('productos.index') }}"
                class="registro-btn registro-btn-claro">
                ← Volver a productos
            </a>
        </div>

        {{--
            Los errores generales se muestran mediante
            SweetAlert2 desde layouts/app.blade.php.

            Conservamos los mensajes individuales
            debajo de cada campo.
        --}}

        <section class="registro-tarjeta">

            <div class="registro-tarjeta-header">
                <h2>Información del producto</h2>

                <p>
                    Completa los datos de la prenda.
                    Los campos marcados con * son obligatorios.
                </p>
            </div>

            {{-- FORMULARIO CON CONFIRMACIÓN GLOBAL --}}
            <form
                id="formulario-crear-producto"
                action="{{ route('productos.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="registro-formulario"
                data-confirm="Verifica que la información de la prenda sea correcta antes de registrarla en el inventario."
                data-confirm-title="¿Registrar nuevo producto?"
                data-confirm-button="Sí, guardar producto"
                data-confirm-cancel="Revisar datos"
                data-confirm-icon="question"
                data-confirm-color="#2563eb">

                @csrf

                {{-- Información básica --}}
                <div class="registro-seccion">

                    <div class="registro-seccion-titulo">
                        <span>📋</span>
                        <h3>Información básica</h3>
                    </div>

                    <div class="registro-grid">

                        {{-- Código --}}
                        <div class="registro-campo">
                            <label for="codigo">
                                Código
                                <span class="registro-obligatorio">*</span>
                            </label>

                            <input
                                type="text"
                                id="codigo"
                                name="codigo"
                                maxlength="50"
                                value="{{ old('codigo') }}"
                                placeholder="Ejemplo: CAM001"
                                class="@error('codigo') registro-invalido @enderror"
                                required>

                            <p class="registro-ayuda">
                                Utiliza un código único para identificar la prenda.
                            </p>

                            @error('codigo')
                                <p class="registro-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Nombre --}}
                        <div class="registro-campo">
                            <label for="nombre">
                                Nombre del producto
                                <span class="registro-obligatorio">*</span>
                            </label>

                            <input
                                type="text"
                                id="nombre"
                                name="nombre"
                                maxlength="150"
                                value="{{ old('nombre') }}"
                                placeholder="Ejemplo: Camiseta deportiva"
                                class="@error('nombre') registro-invalido @enderror"
                                required>

                            @error('nombre')
                                <p class="registro-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Descripción --}}
                        <div class="registro-campo registro-completo">
                            <label for="descripcion">
                                Descripción
                            </label>

                            <textarea
                                id="descripcion"
                                name="descripcion"
                                rows="4"
                                placeholder="Describe las características de la prenda..."
                                class="@error('descripcion') registro-invalido @enderror">{{ old('descripcion') }}</textarea>

                            <p class="registro-ayuda">
                                Puedes incluir detalles sobre el material,
                                diseño o características del producto.
                            </p>

                            @error('descripcion')
                                <p class="registro-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Características --}}
                <div class="registro-seccion">

                    <div class="registro-seccion-titulo">
                        <span>🏷️</span>
                        <h3>Características de la prenda</h3>
                    </div>

                    <div class="registro-grid">

                        {{-- Categoría --}}
                        <div class="registro-campo">
                            <label for="categoria_id">
                                Categoría
                                <span class="registro-obligatorio">*</span>
                            </label>

                            <select
                                id="categoria_id"
                                name="categoria_id"
                                class="@error('categoria_id') registro-invalido @enderror"
                                required>

                                <option value="">
                                    Seleccione una categoría
                                </option>

                                @foreach($categorias as $categoria)
                                    <option
                                        value="{{ $categoria->id }}"
                                        {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>

                            @error('categoria_id')
                                <p class="registro-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Precio --}}
                        <div class="registro-campo">
                            <label for="precio">
                                Precio ($)
                                <span class="registro-obligatorio">*</span>
                            </label>

                            <input
                                type="number"
                                id="precio"
                                name="precio"
                                step="0.01"
                                min="0"
                                value="{{ old('precio') }}"
                                placeholder="0.00"
                                class="@error('precio') registro-invalido @enderror"
                                required>

                            @error('precio')
                                <p class="registro-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- NUEVO: Inventario por talla y color --}}
                <div class="registro-seccion">

                    <div class="registro-seccion-titulo">
                        <span>📦</span>
                        <h3>Inventario por talla y color</h3>
                    </div>

                    <p class="registro-variantes-intro">
                        Registra cada combinación de talla y color
                        con su propia cantidad de unidades.
                        Puedes agregar todas las combinaciones
                        que necesites.
                    </p>

                    @error('variantes')
                        <p class="registro-error">
                            {{ $message }}
                        </p>
                    @enderror

                    <div id="contenedor-variantes">

                        @php
                            $variantesAnteriores = old('variantes', [
                                [
                                    'talla' => '',
                                    'color' => '',
                                    'existencia' => 0,
                                ],
                            ]);
                        @endphp

                        @foreach($variantesAnteriores as $indice => $variante)

                            <div class="registro-variante">

                                {{-- Talla --}}
                                <div class="registro-campo">
                                    <label for="variante-talla-{{ $indice }}">
                                        Talla
                                        <span class="registro-obligatorio">*</span>
                                    </label>

                                    <select
                                        id="variante-talla-{{ $indice }}"
                                        name="variantes[{{ $indice }}][talla]"
                                        class="campo-variante-talla @error('variantes.'.$indice.'.talla') registro-invalido @enderror"
                                        required>

                                        <option value="">
                                            Seleccione una talla
                                        </option>

                                        @foreach(['XS', 'S', 'M', 'L', 'XL', 'XXL', 'Única'] as $talla)
                                            <option
                                                value="{{ $talla }}"
                                                {{ ($variante['talla'] ?? '') === $talla ? 'selected' : '' }}>
                                                {{ $talla }}
                                            </option>
                                        @endforeach

                                    </select>

                                    @error('variantes.'.$indice.'.talla')
                                        <p class="registro-error">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Color --}}
                                <div class="registro-campo">
                                    <label for="variante-color-{{ $indice }}">
                                        Color
                                        <span class="registro-obligatorio">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="variante-color-{{ $indice }}"
                                        name="variantes[{{ $indice }}][color]"
                                        maxlength="50"
                                        value="{{ $variante['color'] ?? '' }}"
                                        placeholder="Ejemplo: Negro"
                                        class="campo-variante-color @error('variantes.'.$indice.'.color') registro-invalido @enderror"
                                        required>

                                    @error('variantes.'.$indice.'.color')
                                        <p class="registro-error">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Cantidad --}}
                                <div class="registro-campo">
                                    <label for="variante-existencia-{{ $indice }}">
                                        Cantidad
                                        <span class="registro-obligatorio">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        id="variante-existencia-{{ $indice }}"
                                        name="variantes[{{ $indice }}][existencia]"
                                        min="0"
                                        step="1"
                                        value="{{ $variante['existencia'] ?? 0 }}"
                                        class="campo-variante-existencia @error('variantes.'.$indice.'.existencia') registro-invalido @enderror"
                                        required>

                                    @error('variantes.'.$indice.'.existencia')
                                        <p class="registro-error">
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Quitar combinación --}}
                                <button
                                    type="button"
                                    class="registro-quitar-variante"
                                    onclick="quitarVariante(this)">
                                    ✕ Quitar
                                </button>

                            </div>

                        @endforeach

                    </div>

                    <button
                        type="button"
                        class="registro-agregar-variante"
                        onclick="agregarVariante()">
                        + Agregar otra combinación
                    </button>

                    <div class="registro-resumen-inventario">
                        <span>
                            📦 Total de unidades registradas
                        </span>

                        <strong id="total-existencias">
                            0
                        </strong>
                    </div>

                    <p class="registro-ayuda">
                        Si una combinación tiene 0 unidades,
                        quedará registrada como agotada.
                        No repitas la misma talla y color.
                    </p>

                </div>

                {{-- Estado --}}
                <div class="registro-seccion">

                    <div class="registro-seccion-titulo">
                        <span>⚙️</span>
                        <h3>Disponibilidad del producto</h3>
                    </div>

                    <div class="registro-grid">

                        <div class="registro-campo">
                            <label for="estado">
                                Estado del producto
                                <span class="registro-obligatorio">*</span>
                            </label>

                            <select
                                id="estado"
                                name="estado"
                                class="@error('estado') registro-invalido @enderror"
                                required>

                                <option
                                    value="activo"
                                    {{ old('estado', 'activo') == 'activo' ? 'selected' : '' }}>
                                    Activo
                                </option>

                                <option
                                    value="inactivo"
                                    {{ old('estado') == 'inactivo' ? 'selected' : '' }}>
                                    Inactivo
                                </option>
                            </select>

                            <p class="registro-ayuda">
                                Los productos activos podrán aparecer
                                en el catálogo de la tienda.
                            </p>

                            @error('estado')
                                <p class="registro-error">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Fotografía --}}
                <div class="registro-seccion">

                    <div class="registro-seccion-titulo">
                        <span>📷</span>
                        <h3>Fotografía del producto</h3>
                    </div>

                    <div class="registro-imagen-area">

                        <div class="registro-imagen-icono">
                            🖼️
                        </div>

                        <h4>Selecciona una fotografía</h4>

                        <p>
                            Puedes agregar una imagen de la prenda
                            para mostrarla en el catálogo.
                            Formatos: JPG, JPEG, PNG o WEBP.
                        </p>

                        <div class="registro-campo">

                            <label for="imagen">
                                Imagen del producto (opcional)
                            </label>

                            <input
                                type="file"
                                id="imagen"
                                name="imagen"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="@error('imagen') registro-invalido @enderror"
                                onchange="mostrarVistaPrevia(event)">

                            @error('imagen')
                                <p class="registro-error">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                        <img
                            id="vistaPrevia"
                            class="registro-preview"
                            alt="Vista previa del producto">

                        <p
                            id="textoVistaPrevia"
                            class="registro-preview-texto">
                            Vista previa de la fotografía seleccionada
                        </p>

                    </div>
                </div>

                {{-- Nota --}}
                <div class="registro-nota">
                    ℹ️ Verifica que el código, el precio,
                    las combinaciones de talla y color,
                    y las cantidades sean correctos antes de guardar.
                    Podrás modificar estos datos posteriormente
                    desde la administración de productos.
                </div>

                {{-- Botones --}}
                <div class="registro-botones">

                    <a
                        href="{{ route('productos.index') }}"
                        class="registro-btn registro-btn-claro">
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        id="boton-guardar-producto"
                        class="registro-btn registro-btn-azul">
                        ✓ Guardar producto
                    </button>

                </div>

            </form>

        </section>

    </main>

    <script>
        /*
         * Vista previa de la fotografía.
         * Conservamos la función original.
         */
        function mostrarVistaPrevia(event) {

            const archivo = event.target.files[0];

            const imagen = document.getElementById(
                'vistaPrevia'
            );

            const texto = document.getElementById(
                'textoVistaPrevia'
            );

            if (!archivo || !archivo.type.startsWith('image/')) {

                imagen.removeAttribute('src');
                imagen.style.display = 'none';
                texto.style.display = 'none';

                return;
            }

            const lector = new FileReader();

            lector.onload = function(e) {
                imagen.src = e.target.result;
                imagen.style.display = 'block';
                texto.style.display = 'block';
            };

            lector.readAsDataURL(archivo);
        }

        /*
         * Contador de variantes.
         *
         * Usamos un índice creciente para que cada
         * combinación tenga nombres de campos únicos.
         */
        let siguienteIndiceVariante = {{ count($variantesAnteriores) }};

        /*
         * Crear una nueva combinación de talla,
         * color y cantidad.
         */
        function agregarVariante() {

            const contenedor = document.getElementById(
                'contenedor-variantes'
            );

            const indice = siguienteIndiceVariante++;

            const fila = document.createElement('div');

            fila.className = 'registro-variante';

            fila.innerHTML = `
                <div class="registro-campo">
                    <label for="variante-talla-${indice}">
                        Talla
                        <span class="registro-obligatorio">*</span>
                    </label>

                    <select
                        id="variante-talla-${indice}"
                        name="variantes[${indice}][talla]"
                        class="campo-variante-talla"
                        required>

                        <option value="">
                            Seleccione una talla
                        </option>

                        <option value="XS">XS</option>
                        <option value="S">S</option>
                        <option value="M">M</option>
                        <option value="L">L</option>
                        <option value="XL">XL</option>
                        <option value="XXL">XXL</option>
                        <option value="Única">Única</option>
                    </select>
                </div>

                <div class="registro-campo">
                    <label for="variante-color-${indice}">
                        Color
                        <span class="registro-obligatorio">*</span>
                    </label>

                    <input
                        type="text"
                        id="variante-color-${indice}"
                        name="variantes[${indice}][color]"
                        maxlength="50"
                        placeholder="Ejemplo: Azul"
                        class="campo-variante-color"
                        required>
                </div>

                <div class="registro-campo">
                    <label for="variante-existencia-${indice}">
                        Cantidad
                        <span class="registro-obligatorio">*</span>
                    </label>

                    <input
                        type="number"
                        id="variante-existencia-${indice}"
                        name="variantes[${indice}][existencia]"
                        min="0"
                        step="1"
                        value="0"
                        class="campo-variante-existencia"
                        required>
                </div>

                <button
                    type="button"
                    class="registro-quitar-variante"
                    onclick="quitarVariante(this)">
                    ✕ Quitar
                </button>
            `;

            contenedor.appendChild(fila);

            actualizarTotalExistencias();

            fila.querySelector('.campo-variante-talla').focus();
        }

        /*
         * Quitar una combinación.
         *
         * Siempre dejamos al menos una fila.
         */
        function quitarVariante(boton) {

            const contenedor = document.getElementById(
                'contenedor-variantes'
            );

            const filas = contenedor.querySelectorAll(
                '.registro-variante'
            );

            if (filas.length <= 1) {

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Se necesita una combinación',
                        text: 'El producto debe tener al menos una combinación de talla y color.',
                        confirmButtonColor: '#2563eb'
                    });
                } else {
                    alert(
                        'El producto debe tener al menos una combinación de talla y color.'
                    );
                }

                return;
            }

            boton.closest('.registro-variante').remove();

            actualizarTotalExistencias();
        }

        /*
         * Sumar las cantidades de todas
         * las combinaciones registradas.
         */
        function actualizarTotalExistencias() {

            const cantidades = document.querySelectorAll(
                '.campo-variante-existencia'
            );

            let total = 0;

            cantidades.forEach(function(campo) {

                const cantidad = Number(campo.value);

                if (
                    Number.isInteger(cantidad) &&
                    cantidad >= 0
                ) {
                    total += cantidad;
                }
            });

            document.getElementById(
                'total-existencias'
            ).textContent = total;
        }

        /*
         * Comprobar que no se repitan combinaciones.
         *
         * Esta validación ayuda al administrador.
         * El controlador también valida los duplicados.
         */
        function buscarCombinacionDuplicada() {

            const filas = document.querySelectorAll(
                '#contenedor-variantes .registro-variante'
            );

            const combinaciones = new Set();

            for (const fila of filas) {

                const talla = fila.querySelector(
                    '.campo-variante-talla'
                ).value.trim().toLocaleLowerCase();

                const color = fila.querySelector(
                    '.campo-variante-color'
                ).value.trim().toLocaleLowerCase();

                if (!talla || !color) {
                    continue;
                }

                const clave = JSON.stringify([talla, color]);

                if (combinaciones.has(clave)) {
                    return {
                        talla: talla.toUpperCase(),
                        color: color
                    };
                }

                combinaciones.add(clave);
            }

            return null;
        }

        /*
         * Validación adicional antes de confirmar.
         *
         * Se usa la fase de captura para comprobar
         * duplicados antes del manejador global de
         * confirmación de layouts/app.blade.php.
         *
         * No agregamos una segunda confirmación.
         */
        document.getElementById(
            'formulario-crear-producto'
        ).addEventListener('submit', function(event) {

            const duplicada = buscarCombinacionDuplicada();

            if (duplicada) {

                event.preventDefault();

                event.stopImmediatePropagation();

                if (typeof Swal !== 'undefined') {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Combinación repetida',
                        text:
                            'Ya agregaste la talla ' +
                            duplicada.talla +
                            ' en color ' +
                            duplicada.color +
                            '. Cada combinación debe aparecer una sola vez.',
                        confirmButtonColor: '#2563eb'
                    });

                } else {

                    alert(
                        'No puedes repetir la misma combinación de talla y color.'
                    );
                }

                return;
            }

        }, true);

        /*
         * Actualizar el total cuando cambien
         * las cantidades.
         */
        document.getElementById(
            'contenedor-variantes'
        ).addEventListener('input', function(event) {

            if (
                event.target.classList.contains(
                    'campo-variante-existencia'
                )
            ) {
                actualizarTotalExistencias();
            }
        });

        /*
         * Calcular las existencias al abrir
         * el formulario, incluso si Laravel
         * restauró datos anteriores.
         */
        actualizarTotalExistencias();

        /*
         * La confirmación del formulario se realiza
         * desde layouts/app.blade.php mediante
         * el atributo data-confirm.
         *
         * No agregamos otra ventana de confirmación.
         */
    </script>

</x-app-layout>
