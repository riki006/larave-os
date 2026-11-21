
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Producto
        </h2>
    </x-slot>

    <style>
        .editar-contenedor {
            max-width: 1050px;
            margin: 35px auto 70px;
            padding: 0 20px;
            font-family: Arial, Helvetica, sans-serif;
            color: #1e293b;
        }

        .editar-contenedor * {
            box-sizing: border-box;
        }

        .editar-migas {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            font-size: 13px;
            color: #64748b;
        }

        .editar-migas a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .editar-encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 28px;
        }

        .editar-encabezado h1 {
            margin: 0 0 10px;
            color: #0f172a;
            font-size: 30px;
            font-weight: 800;
        }

        .editar-encabezado p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        .editar-btn {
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

        .editar-btn-claro {
            background: white;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .editar-btn-claro:hover {
            background: #f1f5f9;
        }

        .editar-btn-azul {
            background: #2563eb;
            color: white;
        }

        .editar-btn-azul:hover {
            background: #1d4ed8;
        }

        .editar-btn-azul:disabled {
            background: #93c5fd;
            cursor: not-allowed;
        }

        .editar-tarjeta {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(15,23,42,.05);
        }

        .editar-tarjeta-header {
            padding: 25px 30px;
            border-bottom: 1px solid #e2e8f0;
        }

        .editar-tarjeta-header h2 {
            margin: 0 0 9px;
            font-size: 21px;
            font-weight: 800;
            color: #0f172a;
        }

        .editar-tarjeta-header p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .editar-formulario {
            padding: 30px;
        }

        .editar-seccion {
            margin-bottom: 32px;
        }

        .editar-seccion-titulo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        .editar-seccion-titulo h3 {
            margin: 0;
            color: #0f172a;
            font-size: 17px;
            font-weight: 800;
        }

        .editar-seccion-titulo span {
            font-size: 21px;
        }

        .editar-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .editar-completo {
            grid-column: 1 / -1;
        }

        .editar-campo label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .editar-obligatorio {
            color: #dc2626;
        }

        .editar-campo input,
        .editar-campo select,
        .editar-campo textarea {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background: white;
            color: #1e293b;
            font-size: 14px;
            font-family: inherit;
            transition: border-color .2s, box-shadow .2s;
        }

        .editar-campo input:focus,
        .editar-campo select:focus,
        .editar-campo textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,.12);
        }

        .editar-campo textarea {
            resize: vertical;
            min-height: 110px;
        }

        .editar-campo input[type="file"] {
            cursor: pointer;
            background: #f8fafc;
        }

        .editar-ayuda {
            color: #64748b;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 8px;
        }

        .editar-error {
            color: #dc2626;
            font-size: 12px;
            margin: 7px 0 0;
            line-height: 1.5;
        }

        .editar-invalido {
            border-color: #dc2626 !important;
        }

        .editar-imagen-area {
            background: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 25px;
        }

        .editar-imagen-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
            margin-bottom: 25px;
        }

        .editar-imagen-bloque {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 11px;
            padding: 20px;
            text-align: center;
        }

        .editar-imagen-bloque h4 {
            margin: 0 0 15px;
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
        }

        .editar-imagen {
            width: 100%;
            max-width: 210px;
            height: 230px;
            object-fit: contain;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #fff;
            margin: 0 auto;
        }

        .editar-sin-imagen {
            height: 230px;
            max-width: 210px;
            margin: 0 auto;
            border-radius: 10px;
            background: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 10px;
            color: #64748b;
            font-size: 13px;
        }

        .editar-preview {
            display: none;
        }

        .editar-preview-vacio {
            height: 230px;
            max-width: 210px;
            margin: 0 auto;
            border-radius: 10px;
            border: 1px dashed #cbd5e1;
            background: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 10px;
            color: #64748b;
            font-size: 13px;
        }

        .editar-imagen-nota {
            color: #64748b;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 12px;
        }

        .editar-nota {
            background: #eff6ff;
            color: #1e40af;
            border-radius: 10px;
            padding: 17px 20px;
            font-size: 13px;
            line-height: 1.8;
        }

        .editar-botones {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
        }

        /* NUEVO: variantes de inventario */
        .editar-variantes-intro {
            margin: 0 0 20px;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .editar-variante {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 14px;
            align-items: end;
            padding: 18px;
            margin-bottom: 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        .editar-variante .editar-campo {
            min-width: 0;
        }

        .editar-quitar-variante {
            padding: 13px 15px;
            border: 1px solid #fecaca;
            border-radius: 8px;
            background: #fff1f2;
            color: #b91c1c;
            font-size: 13px;
            font-weight: bold;
            white-space: nowrap;
            cursor: pointer;
        }

        .editar-quitar-variante:hover {
            background: #ffe4e6;
        }

        .editar-agregar-variante {
            padding: 13px 18px;
            border: 1px dashed #2563eb;
            border-radius: 8px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
        }

        .editar-agregar-variante:hover {
            background: #dbeafe;
        }

        .editar-resumen-inventario {
            display: flex;
            align-items: center;
            justify-content: space-between;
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

        .editar-resumen-inventario strong {
            font-size: 18px;
        }

        .editar-aviso-variantes {
            margin-top: 15px;
            padding: 14px 17px;
            border-radius: 9px;
            background: #fff7ed;
            color: #9a3412;
            font-size: 12px;
            line-height: 1.7;
        }

        @media (max-width: 850px) {
            .editar-variante {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .editar-quitar-variante {
                width: 100%;
            }
        }

        @media (max-width: 650px) {
            .editar-contenedor {
                margin-top: 25px;
                padding: 0 13px;
            }

            .editar-encabezado h1 {
                font-size: 25px;
            }

            .editar-grid,
            .editar-imagen-grid,
            .editar-variante {
                grid-template-columns: 1fr;
            }

            .editar-completo {
                grid-column: auto;
            }

            .editar-tarjeta-header,
            .editar-formulario {
                padding: 20px;
            }

            .editar-botones {
                flex-direction: column-reverse;
            }

            .editar-botones .editar-btn,
            .editar-agregar-variante {
                width: 100%;
            }
        }
    </style>

    <main class="editar-contenedor">

        {{-- Navegación --}}
        <div class="editar-migas">

            <a href="{{ route('admin.index') }}">
                Administración
            </a>

            <span>/</span>

            <a href="{{ route('productos.index') }}">
                Productos
            </a>

            <span>/</span>

            <span>Editar producto</span>

        </div>

        {{-- Encabezado --}}
        <div class="editar-encabezado">

            <div>
                <h1>✏️ Editar producto</h1>

                <p>
                    Actualiza la información de
                    <strong>{{ $producto->nombre }}</strong>.
                </p>
            </div>

            <a
                href="{{ route('productos.index') }}"
                class="editar-btn editar-btn-claro">
                ← Volver a productos
            </a>

        </div>

        {{--
            Los errores generales de validación
            se muestran desde layouts/app.blade.php.

            Los mensajes específicos se conservan
            debajo de cada campo.
        --}}

        <section class="editar-tarjeta">

            <div class="editar-tarjeta-header">
                <h2>Modificar información del producto</h2>

                <p>
                    Edita los datos necesarios.
                    Los campos marcados con * son obligatorios.
                </p>
            </div>

            <form
                id="formulario-editar-producto"
                action="{{ route('productos.update', $producto) }}"
                method="POST"
                enctype="multipart/form-data"
                class="editar-formulario"
                data-confirm="¿Deseas guardar los cambios de este producto? Se actualizarán sus datos, precio, combinaciones de talla y color, existencias, estado y fotografía si seleccionaste una nueva."
                data-confirm-title="¿Actualizar producto?"
                data-confirm-button="Sí, guardar cambios"
                data-confirm-cancel="Seguir editando"
                data-confirm-icon="question"
                data-confirm-color="#2563eb">

                @csrf
                @method('PUT')

                {{-- Información básica --}}
                <div class="editar-seccion">

                    <div class="editar-seccion-titulo">
                        <span>📋</span>
                        <h3>Información básica</h3>
                    </div>

                    <div class="editar-grid">

                        {{-- Código --}}
                        <div class="editar-campo">
                            <label for="codigo">
                                Código
                                <span class="editar-obligatorio">*</span>
                            </label>

                            <input
                                type="text"
                                id="codigo"
                                name="codigo"
                                maxlength="50"
                                value="{{ old('codigo', $producto->codigo) }}"
                                class="@error('codigo') editar-invalido @enderror"
                                required>

                            <p class="editar-ayuda">
                                Código único que identifica el producto.
                            </p>

                            @error('codigo')
                                <p class="editar-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Nombre --}}
                        <div class="editar-campo">
                            <label for="nombre">
                                Nombre del producto
                                <span class="editar-obligatorio">*</span>
                            </label>

                            <input
                                type="text"
                                id="nombre"
                                name="nombre"
                                maxlength="150"
                                value="{{ old('nombre', $producto->nombre) }}"
                                class="@error('nombre') editar-invalido @enderror"
                                required>

                            @error('nombre')
                                <p class="editar-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Descripción --}}
                        <div class="editar-campo editar-completo">
                            <label for="descripcion">
                                Descripción
                            </label>

                            <textarea
                                id="descripcion"
                                name="descripcion"
                                rows="4"
                                class="@error('descripcion') editar-invalido @enderror">{{ old('descripcion', $producto->descripcion) }}</textarea>

                            @error('descripcion')
                                <p class="editar-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Características --}}
                <div class="editar-seccion">

                    <div class="editar-seccion-titulo">
                        <span>🏷️</span>
                        <h3>Características de la prenda</h3>
                    </div>

                    <div class="editar-grid">

                        {{-- Categoría --}}
                        <div class="editar-campo">
                            <label for="categoria_id">
                                Categoría
                                <span class="editar-obligatorio">*</span>
                            </label>

                            <select
                                id="categoria_id"
                                name="categoria_id"
                                class="@error('categoria_id') editar-invalido @enderror"
                                required>

                                <option value="">
                                    Seleccione una categoría
                                </option>

                                @foreach($categorias as $categoria)
                                    <option
                                        value="{{ $categoria->id }}"
                                        {{ old('categoria_id', $producto->categoria_id) == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>

                            @error('categoria_id')
                                <p class="editar-error">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Precio --}}
                        <div class="editar-campo">
                            <label for="precio">
                                Precio ($)
                                <span class="editar-obligatorio">*</span>
                            </label>

                            <input
                                type="number"
                                id="precio"
                                name="precio"
                                step="0.01"
                                min="0"
                                value="{{ old('precio', $producto->precio) }}"
                                class="@error('precio') editar-invalido @enderror"
                                required>

                            @error('precio')
                                <p class="editar-error">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Inventario por variantes --}}
                <div class="editar-seccion">

                    <div class="editar-seccion-titulo">
                        <span>📦</span>
                        <h3>Inventario por talla y color</h3>
                    </div>

                    <p class="editar-variantes-intro">
                        Modifica las cantidades existentes o agrega
                        nuevas combinaciones de talla y color.
                        Cada combinación tiene su propio inventario.
                    </p>

                    @error('variantes')
                        <p class="editar-error">
                            {{ $message }}
                        </p>
                    @enderror

                    @php
                        /*
                         * Primero utilizamos los valores anteriores
                         * si hubo errores de validación.
                         *
                         * En caso contrario, cargamos las variantes
                         * guardadas del producto.
                         */
                        $variantesGuardadas = $producto->variantes
                            ->map(function ($variante) {
                                return [
                                    'talla' => $variante->talla,
                                    'color' => $variante->color,
                                    'existencia' => $variante->existencia,
                                ];
                            })
                            ->values()
                            ->all();

                        /*
                         * Compatibilidad con productos antiguos
                         * que todavía no tengan variantes.
                         */
                        if (count($variantesGuardadas) === 0) {
                            $variantesGuardadas = [
                                [
                                    'talla' => $producto->talla,
                                    'color' => $producto->color,
                                    'existencia' => $producto->existencia,
                                ],
                            ];
                        }

                        $variantesFormulario = old(
                            'variantes',
                            $variantesGuardadas
                        );
                    @endphp

                    <div id="contenedor-variantes">

                        @foreach($variantesFormulario as $indice => $variante)

                            <div class="editar-variante">

                                {{-- Talla --}}
                                <div class="editar-campo">

                                    <label for="variante-talla-{{ $indice }}">
                                        Talla
                                        <span class="editar-obligatorio">*</span>
                                    </label>

                                    <select
                                        id="variante-talla-{{ $indice }}"
                                        name="variantes[{{ $indice }}][talla]"
                                        class="campo-variante-talla @error('variantes.'.$indice.'.talla') editar-invalido @enderror"
                                        required>

                                        <option value="">
                                            Seleccione una talla
                                        </option>

                                        @foreach(['XS','S','M','L','XL','XXL','Única'] as $talla)
                                            <option
                                                value="{{ $talla }}"
                                                {{ ($variante['talla'] ?? '') === $talla ? 'selected' : '' }}>
                                                {{ $talla }}
                                            </option>
                                        @endforeach

                                    </select>

                                    @error('variantes.'.$indice.'.talla')
                                        <p class="editar-error">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                {{-- Color --}}
                                <div class="editar-campo">

                                    <label for="variante-color-{{ $indice }}">
                                        Color
                                        <span class="editar-obligatorio">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="variante-color-{{ $indice }}"
                                        name="variantes[{{ $indice }}][color]"
                                        maxlength="50"
                                        value="{{ $variante['color'] ?? '' }}"
                                        placeholder="Ejemplo: Negro"
                                        class="campo-variante-color @error('variantes.'.$indice.'.color') editar-invalido @enderror"
                                        required>

                                    @error('variantes.'.$indice.'.color')
                                        <p class="editar-error">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                {{-- Existencia --}}
                                <div class="editar-campo">

                                    <label for="variante-existencia-{{ $indice }}">
                                        Cantidad
                                        <span class="editar-obligatorio">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        id="variante-existencia-{{ $indice }}"
                                        name="variantes[{{ $indice }}][existencia]"
                                        min="0"
                                        step="1"
                                        value="{{ $variante['existencia'] ?? 0 }}"
                                        class="campo-variante-existencia @error('variantes.'.$indice.'.existencia') editar-invalido @enderror"
                                        required>

                                    @error('variantes.'.$indice.'.existencia')
                                        <p class="editar-error">
                                            {{ $message }}
                                        </p>
                                    @enderror

                                </div>

                                {{-- Quitar combinación --}}
                                <button
                                    type="button"
                                    class="editar-quitar-variante"
                                    onclick="quitarVarianteEdicion(this)">
                                    ✕ Quitar
                                </button>

                            </div>

                        @endforeach

                    </div>

                    <button
                        type="button"
                        class="editar-agregar-variante"
                        onclick="agregarVarianteEdicion()">
                        + Agregar otra combinación
                    </button>

                    <div class="editar-resumen-inventario">

                        <span>
                            📦 Total de unidades del producto
                        </span>

                        <strong id="total-existencias">
                            0
                        </strong>

                    </div>

                    <div class="editar-aviso-variantes">
                        ⚠️ Si estableces una combinación en
                        <strong>0 unidades</strong>, quedará agotada.

                        Si quitas una combinación y guardas,
                        el controlador también dejará su
                        existencia en 0, conservando el registro
                        de la variante.
                    </div>

                </div>

                {{-- Disponibilidad --}}
                <div class="editar-seccion">

                    <div class="editar-seccion-titulo">
                        <span>⚙️</span>
                        <h3>Disponibilidad del producto</h3>
                    </div>

                    <div class="editar-grid">

                        <div class="editar-campo">

                            <label for="estado">
                                Estado del producto
                                <span class="editar-obligatorio">*</span>
                            </label>

                            <select
                                id="estado"
                                name="estado"
                                class="@error('estado') editar-invalido @enderror"
                                required>

                                <option
                                    value="activo"
                                    {{ old('estado', $producto->estado) == 'activo' ? 'selected' : '' }}>
                                    Activo
                                </option>

                                <option
                                    value="inactivo"
                                    {{ old('estado', $producto->estado) == 'inactivo' ? 'selected' : '' }}>
                                    Inactivo
                                </option>

                            </select>

                            <p class="editar-ayuda">
                                Los productos inactivos no aparecerán
                                en el catálogo público.
                            </p>

                            @error('estado')
                                <p class="editar-error">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>
                </div>

                {{-- Fotografías --}}
                <div class="editar-seccion">

                    <div class="editar-seccion-titulo">
                        <span>📷</span>
                        <h3>Fotografía del producto</h3>
                    </div>

                    <div class="editar-imagen-area">

                        <div class="editar-imagen-grid">

                            {{-- Fotografía actual --}}
                            <div class="editar-imagen-bloque">

                                <h4>Fotografía actual</h4>

                                @if($producto->imagen)

                                    <img
                                        src="{{ asset('storage/' . $producto->imagen) }}"
                                        alt="{{ $producto->nombre }}"
                                        class="editar-imagen">

                                @else

                                    <div class="editar-sin-imagen">
                                        <span style="font-size:32px;">🖼️</span>
                                        Sin imagen registrada
                                    </div>

                                @endif

                                <p class="editar-imagen-nota">
                                    Esta es la imagen guardada
                                    actualmente en el sistema.
                                </p>

                            </div>

                            {{-- Nueva fotografía --}}
                            <div class="editar-imagen-bloque">

                                <h4>Nueva fotografía</h4>

                                <div
                                    id="previewVacio"
                                    class="editar-preview-vacio">

                                    <span style="font-size:32px;">📷</span>

                                    Selecciona una imagen

                                </div>

                                <img
                                    id="vistaPrevia"
                                    class="editar-imagen editar-preview"
                                    alt="Vista previa de la nueva fotografía">

                                <p class="editar-imagen-nota">
                                    Aquí aparecerá la imagen
                                    que selecciones para reemplazar la actual.
                                </p>

                            </div>

                        </div>

                        {{-- Seleccionar nueva fotografía --}}
                        <div class="editar-campo">

                            <label for="imagen">
                                Cambiar fotografía (opcional)
                            </label>

                            <input
                                type="file"
                                id="imagen"
                                name="imagen"
                                accept=".jpg,.jpeg,.png,.webp"
                                class="@error('imagen') editar-invalido @enderror"
                                onchange="mostrarVistaPrevia(event)">

                            <p class="editar-ayuda">
                                Formatos permitidos: JPG, JPEG, PNG o WEBP.
                                Si no seleccionas una nueva imagen,
                                se conservará la fotografía actual.
                            </p>

                            @error('imagen')
                                <p class="editar-error">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>

                    </div>
                </div>

                {{-- Nota --}}
                <div class="editar-nota">
                    ℹ️ Los cambios en el precio, las combinaciones
                    de talla y color, las existencias y el estado
                    se guardarán al actualizar el producto.

                    Si no cambias la fotografía, se conservará
                    la que ya está registrada.
                </div>

                {{-- Botones --}}
                <div class="editar-botones">

                    <a
                        href="{{ route('productos.index') }}"
                        class="editar-btn editar-btn-claro">
                        Cancelar
                    </a>

                    <button
                        type="submit"
                        id="boton-actualizar-producto"
                        class="editar-btn editar-btn-azul">
                        ✓ Actualizar producto
                    </button>

                </div>

            </form>

        </section>

    </main>

    <script>
        /*
         * Mostrar la nueva fotografía seleccionada.
         * Conservamos el funcionamiento original.
         */
        function mostrarVistaPrevia(event) {

            const archivo = event.target.files[0];

            const imagen = document.getElementById(
                'vistaPrevia'
            );

            const vacio = document.getElementById(
                'previewVacio'
            );

            if (!archivo || !archivo.type.startsWith('image/')) {

                imagen.removeAttribute('src');

                imagen.style.display = 'none';

                vacio.style.display = 'flex';

                return;
            }

            const lector = new FileReader();

            lector.onload = function(e) {

                imagen.src = e.target.result;

                imagen.style.display = 'block';

                vacio.style.display = 'none';
            };

            lector.readAsDataURL(archivo);
        }

        /*
         * Índice único para cada nueva variante.
         *
         * Usamos el índice máximo existente + 1,
         * porque Laravel puede restaurar índices
         * no consecutivos después de una validación.
         */
        let siguienteIndiceVarianteEdicion = {{ count($variantesFormulario) > 0 ? max(array_map('intval', array_keys($variantesFormulario))) + 1 : 0 }};

        /*
         * Agregar una combinación nueva.
         */
        function agregarVarianteEdicion() {

            const contenedor = document.getElementById(
                'contenedor-variantes'
            );

            const indice = siguienteIndiceVarianteEdicion++;

            const fila = document.createElement('div');

            fila.className = 'editar-variante';

            fila.innerHTML = `
                <div class="editar-campo">

                    <label for="variante-talla-${indice}">
                        Talla
                        <span class="editar-obligatorio">*</span>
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

                <div class="editar-campo">

                    <label for="variante-color-${indice}">
                        Color
                        <span class="editar-obligatorio">*</span>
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

                <div class="editar-campo">

                    <label for="variante-existencia-${indice}">
                        Cantidad
                        <span class="editar-obligatorio">*</span>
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
                    class="editar-quitar-variante"
                    onclick="quitarVarianteEdicion(this)">
                    ✕ Quitar
                </button>
            `;

            contenedor.appendChild(fila);

            actualizarTotalExistenciasEdicion();

            fila.querySelector('.campo-variante-talla').focus();
        }

        /*
         * Quitar una combinación del formulario.
         *
         * Al guardar, el controlador pondrá en 0
         * las variantes existentes que no aparezcan
         * en el envío.
         */
        function quitarVarianteEdicion(boton) {

            const contenedor = document.getElementById(
                'contenedor-variantes'
            );

            const filas = contenedor.querySelectorAll(
                '.editar-variante'
            );

            if (filas.length <= 1) {

                if (typeof Swal !== 'undefined') {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Se necesita una combinación',
                        text: 'El producto debe conservar al menos una combinación de talla y color.',
                        confirmButtonColor: '#2563eb'
                    });

                } else {

                    alert(
                        'El producto debe conservar al menos una combinación de talla y color.'
                    );
                }

                return;
            }

            boton.closest('.editar-variante').remove();

            actualizarTotalExistenciasEdicion();
        }

        /*
         * Calcular el total de unidades.
         */
        function actualizarTotalExistenciasEdicion() {

            const cantidades = document.querySelectorAll(
                '#contenedor-variantes .campo-variante-existencia'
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
         * Detectar combinaciones repetidas.
         */
        function buscarCombinacionDuplicadaEdicion() {

            const filas = document.querySelectorAll(
                '#contenedor-variantes .editar-variante'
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
         * Validar duplicados antes de la confirmación
         * global SweetAlert2.
         *
         * No creamos otra confirmación de guardado.
         */
        document.getElementById(
            'formulario-editar-producto'
        ).addEventListener('submit', function(event) {

            const duplicada = buscarCombinacionDuplicadaEdicion();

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
            }

        }, true);

        /*
         * Actualizar el total cuando cambien
         * las cantidades de las variantes.
         */
        document.getElementById(
            'contenedor-variantes'
        ).addEventListener('input', function(event) {

            if (
                event.target.classList.contains(
                    'campo-variante-existencia'
                )
            ) {
                actualizarTotalExistenciasEdicion();
            }
        });

        /*
         * Calcular el total inicial usando las
         * variantes existentes del producto.
         */
        actualizarTotalExistenciasEdicion();

        /*
         * La confirmación de actualización se
         * administra desde layouts/app.blade.php
         * mediante data-confirm.
         *
         * Se conserva el envío multipart/form-data
         * junto con @method('PUT').
         */
    </script>

</x-app-layout>
