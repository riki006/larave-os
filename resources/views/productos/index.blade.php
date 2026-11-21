
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Administración de Productos
        </h2>
    </x-slot>

    <style>
        .contenedor-productos {
            max-width: 1350px;
            margin: 35px auto 70px;
            padding: 0 20px;
            font-family: Arial, Helvetica, sans-serif;
            color: #1e293b;
        }

        .contenedor-productos * {
            box-sizing: border-box;
        }

        .migas-productos {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            font-size: 13px;
            color: #64748b;
            margin-bottom: 25px;
        }

        .migas-productos a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .encabezado-productos {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 28px;
        }

        .encabezado-productos h1 {
            margin: 0 0 10px;
            color: #0f172a;
            font-size: 30px;
            font-weight: 800;
        }

        .encabezado-productos p {
            margin: 0;
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
        }

        .acciones-superiores {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-producto {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 12px 17px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: background .2s;
            white-space: nowrap;
        }

        .btn-azul {
            background: #2563eb;
            color: white;
        }

        .btn-azul:hover {
            background: #1d4ed8;
            color: white;
        }

        .btn-claro {
            background: white;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .btn-claro:hover {
            background: #f1f5f9;
        }

        .resumen-productos {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 28px;
        }

        .resumen-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 23px;
            box-shadow: 0 5px 20px rgba(15,23,42,.04);
        }

        .resumen-icono {
            font-size: 27px;
            margin-bottom: 13px;
        }

        .resumen-card small {
            display: block;
            color: #64748b;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .resumen-card strong {
            display: block;
            color: #0f172a;
            font-size: 27px;
            font-weight: 800;
        }

        .tarjeta-productos {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(15,23,42,.04);
        }

        .tarjeta-encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 24px;
            border-bottom: 1px solid #e2e8f0;
        }

        .tarjeta-encabezado h2 {
            margin: 0 0 8px;
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
        }

        .tarjeta-encabezado p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .contador-productos {
            background: #eff6ff;
            color: #1d4ed8;
            padding: 9px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .tabla-contenedor {
            width: 100%;
            overflow-x: auto;
        }

        .tabla-productos {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        .tabla-productos th {
            background: #f8fafc;
            color: #475569;
            padding: 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .tabla-productos td {
            padding: 17px 16px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
            font-size: 13px;
        }

        .tabla-productos tbody tr:last-child td {
            border-bottom: none;
        }

        .tabla-productos tbody tr:hover {
            background: #f8fafc;
        }

        .id-producto {
            font-weight: bold;
            color: #64748b;
        }

        .imagen-producto {
            width: 68px;
            height: 75px;
            object-fit: cover;
            border-radius: 9px;
            border: 1px solid #e2e8f0;
        }

        .sin-imagen {
            width: 68px;
            height: 75px;
            background: #e2e8f0;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 11px;
            text-align: center;
        }

        .codigo-producto {
            color: #2563eb;
            font-weight: 800;
        }

        .nombre-producto {
            font-weight: bold;
            color: #0f172a;
            white-space: normal;
            min-width: 150px;
            line-height: 1.5;
        }

        .categoria-producto {
            color: #475569;
        }

        .precio-producto {
            font-weight: 800;
            color: #0f172a;
        }

        .etiqueta {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .estado-activo,
        .stock-disponible {
            background: #dcfce7;
            color: #166534;
        }

        .estado-inactivo,
        .stock-agotado {
            background: #fee2e2;
            color: #991b1b;
        }

        .stock-bajo {
            background: #fef3c7;
            color: #92400e;
        }

        .variantes-tabla {
            width: 100%;
            min-width: 320px;
            border-collapse: separate;
            border-spacing: 0;
            table-layout: fixed;
        }

        .variantes-tabla td {
            padding: 10px 12px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
            background: transparent;
            font-size: 13px;
        }

        .variantes-tabla tr:last-child td {
            border-bottom: none;
        }

        .variantes-tabla td:nth-child(1) {
            width: 22%;
            font-weight: 800;
            color: #0f172a;
        }

        .variantes-tabla td:nth-child(2) {
            width: 32%;
            color: #475569;
        }

        .variantes-tabla td:nth-child(3) {
            width: 46%;
            text-align: center;
        }

        .variantes-tabla .etiqueta {
            white-space: nowrap;
        }

        .celda-variantes {
            padding: 10px 12px !important;
            min-width: 350px;
        }

        .total-existencias {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
            padding: 12px 4px 2px;
            border-top: 1px solid #e2e8f0;
            background: transparent;
            border-radius: 0;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
        }

        .total-existencias strong {
            font-size: 13px;
            font-weight: 800;
            color: #0f172a;
        }

        .acciones-productos {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-editar {
            background: #fef3c7;
            color: #92400e;
            padding: 10px 13px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
        }

        .btn-editar:hover {
            background: #fde68a;
        }

        .btn-eliminar {
            background: #fee2e2;
            color: #991b1b;
            border: none;
            padding: 10px 13px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-eliminar:hover {
            background: #fecaca;
        }

        .btn-eliminar:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .sin-registros {
            text-align: center;
            padding: 55px 20px !important;
            color: #64748b;
        }

        .sin-registros strong {
            display: block;
            color: #0f172a;
            font-size: 19px;
            margin-bottom: 12px;
        }

        .sin-registros p {
            font-size: 13px;
            margin-bottom: 20px;
        }

        .paginacion {
            padding: 22px 24px;
            border-top: 1px solid #e2e8f0;
        }

        .nota-inventario {
            background: #eff6ff;
            color: #1e40af;
            border-radius: 10px;
            padding: 17px 20px;
            margin-top: 25px;
            font-size: 13px;
            line-height: 1.8;
        }

        @media (max-width: 1100px) {
            .resumen-productos {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .contenedor-productos {
                padding: 0 13px;
                margin-top: 25px;
            }

            .encabezado-productos h1 {
                font-size: 25px;
            }

            .resumen-productos {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .resumen-card {
                padding: 20px;
            }

            .tarjeta-encabezado {
                padding: 18px;
            }

            .paginacion {
                padding: 18px;
            }

            .acciones-superiores {
                width: 100%;
            }

            .acciones-superiores .btn-producto {
                flex: 1;
            }
        }
    </style>

    <main class="contenedor-productos">

        <div class="migas-productos">
            <a href="{{ route('admin.index') }}">
                Administración
            </a>

            <span>/</span>
            <span>Productos</span>
        </div>

        <div class="encabezado-productos">

            <div>
                <h1>👕 Administración de productos</h1>

                <p>
                    Gestiona las prendas, precios, existencias
                    y productos disponibles en Los Laraveños.
                </p>
            </div>

            <div class="acciones-superiores">

                <a
                    href="{{ route('admin.index') }}"
                    class="btn-producto btn-claro">
                    ← Panel principal
                </a>

                <a
                    href="{{ route('productos.create') }}"
                    class="btn-producto btn-azul">
                    + Nuevo producto
                </a>

            </div>
        </div>

        @php
            $productosPagina = $productos->getCollection();

            $obtenerVariantesDisponibles = function ($producto) {
                return $producto->variantes
                    ->filter(fn ($variante) => (int) $variante->existencia > 0)
                    ->sortBy('id')
                    ->values();
            };

            $obtenerTotal = function ($producto) use ($obtenerVariantesDisponibles) {
                return (int) $obtenerVariantesDisponibles($producto)
                    ->sum('existencia');
            };
        @endphp

        <section class="resumen-productos">

            <div class="resumen-card">
                <div class="resumen-icono">👕</div>
                <small>Total de productos registrados</small>
                <strong>{{ $productos->total() }}</strong>
            </div>

            <div class="resumen-card">
                <div class="resumen-icono">✅</div>
                <small>Activos en esta página</small>
                <strong>
                    {{ $productosPagina->where('estado', 'activo')->count() }}
                </strong>
            </div>

            <div class="resumen-card">
                <div class="resumen-icono">⚠️</div>
                <small>Stock bajo en esta página (1 a 5)</small>
                <strong>
                    {{
                        $productosPagina->filter(
                            fn ($producto) =>
                                $obtenerTotal($producto) > 0 &&
                                $obtenerTotal($producto) <= 5
                        )->count()
                    }}
                </strong>
            </div>

            <div class="resumen-card">
                <div class="resumen-icono">🚫</div>
                <small>Agotados en esta página</small>
                <strong>
                    {{
                        $productosPagina->filter(
                            fn ($producto) =>
                                $obtenerTotal($producto) === 0
                        )->count()
                    }}
                </strong>
            </div>

        </section>

        <section class="tarjeta-productos">

            <div class="tarjeta-encabezado">

                <div>
                    <h2>Inventario de productos</h2>

                    <p>
                        Consulta y administra todos
                        los productos de la tienda.
                    </p>
                </div>

                <span class="contador-productos">
                    {{ $productos->total() }} productos
                </span>

            </div>

            <div class="tabla-contenedor">

                <table class="tabla-productos">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Imagen</th>
                            <th>Código</th>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Variantes disponibles</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($productos as $producto)

                            @php
                                $variantes = $obtenerVariantesDisponibles($producto);
                                $totalExistencias = $obtenerTotal($producto);
                            @endphp

                            <tr>

                                <td>
                                    <span class="id-producto">
                                        #{{ $producto->id }}
                                    </span>
                                </td>

                                <td>
                                    @if($producto->imagen)

                                        <img
                                            src="{{ asset('storage/' . $producto->imagen) }}"
                                            alt="{{ $producto->nombre }}"
                                            class="imagen-producto">

                                    @else

                                        <div class="sin-imagen">
                                            Sin imagen
                                        </div>

                                    @endif
                                </td>

                                <td>
                                    <span class="codigo-producto">
                                        {{ $producto->codigo }}
                                    </span>
                                </td>

                                <td>
                                    <span class="nombre-producto">
                                        {{ $producto->nombre }}
                                    </span>
                                </td>

                                <td>
                                    <span class="categoria-producto">
                                        {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="precio-producto">
                                        ${{ number_format($producto->precio, 2) }}
                                    </span>
                                </td>

                                <td class="celda-variantes">

                                    @if($variantes->isNotEmpty())

                                        <table class="variantes-tabla">
                                            <tbody>

                                                @foreach($variantes as $variante)

                                                    @php
                                                        $existencia = (int) $variante->existencia;
                                                    @endphp

                                                    <tr>
                                                        <td>
                                                            {{ $variante->talla ?: 'N/D' }}
                                                        </td>

                                                        <td>
                                                            {{ $variante->color ?: 'N/D' }}
                                                        </td>

                                                        <td>
                                                            @if($existencia <= 5)

                                                                <span class="etiqueta stock-bajo">
                                                                    {{ $existencia }} disponibles
                                                                </span>

                                                            @else

                                                                <span class="etiqueta stock-disponible">
                                                                    {{ $existencia }} disponibles
                                                                </span>

                                                            @endif
                                                        </td>
                                                    </tr>

                                                @endforeach

                                            </tbody>
                                        </table>

                                        <div class="total-existencias">
                                            <span>Total disponible</span>
                                            <strong>
                                                {{ $totalExistencias }} unidades
                                            </strong>
                                        </div>

                                    @else

                                        <span class="etiqueta stock-agotado">
                                            Agotado — 0 unidades
                                        </span>

                                    @endif

                                </td>

                                <td>
                                    @if($producto->estado == 'activo')

                                        <span class="etiqueta estado-activo">
                                            Activo
                                        </span>

                                    @else

                                        <span class="etiqueta estado-inactivo">
                                            Inactivo
                                        </span>

                                    @endif
                                </td>

                                <td>

                                    <div class="acciones-productos">

                                        <a
                                            href="{{ route('productos.edit', $producto) }}"
                                            class="btn-editar">
                                            Editar
                                        </a>

                                        <form
                                            action="{{ route('productos.destroy', $producto) }}"
                                            method="POST"
                                            data-confirm="Se eliminará el producto «{{ $producto->nombre }}». Esta acción no se puede deshacer."
                                            data-confirm-title="¿Eliminar producto?"
                                            data-confirm-button="Sí, eliminar"
                                            data-confirm-cancel="Cancelar"
                                            data-confirm-icon="warning"
                                            data-confirm-color="#dc2626">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn-eliminar">
                                                Eliminar
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="sin-registros">

                                    <strong>
                                        No hay productos registrados
                                    </strong>

                                    <p>
                                        Comienza agregando las primeras
                                        prendas al inventario de Los Laraveños.
                                    </p>

                                    <a
                                        href="{{ route('productos.create') }}"
                                        class="btn-producto btn-azul">
                                        + Registrar producto
                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="paginacion">
                {{ $productos->links() }}
            </div>

        </section>

        <div class="nota-inventario">
            ℹ️ El inventario muestra únicamente las variantes
            con unidades disponibles.
            Las tallas y colores agotados se ocultan de esta tabla,
            pero permanecen registrados para que puedas
            reponerlos desde <strong>Editar</strong>.
            El total se calcula sumando las existencias
            de todas las variantes disponibles.
        </div>

    </main>

</x-app-layout>
