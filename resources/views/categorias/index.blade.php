
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Administración de Categorías
        </h2>
    </x-slot>

    <style>
        .cat-contenedor {
            max-width: 1200px;
            margin: 35px auto 70px;
            padding: 0 20px;
            font-family: Arial, Helvetica, sans-serif;
            color: #1e293b;
        }

        .cat-contenedor * {
            box-sizing: border-box;
        }

        .cat-migas {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            font-size: 13px;
            color: #64748b;
        }

        .cat-migas a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .cat-encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin-bottom: 28px;
        }

        .cat-encabezado h1 {
            margin: 0 0 10px;
            font-size: 30px;
            font-weight: 800;
            color: #0f172a;
        }

        .cat-encabezado p {
            margin: 0;
            font-size: 14px;
            line-height: 1.7;
            color: #64748b;
        }

        .cat-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: background .2s;
        }

        .cat-btn-azul {
            background: #2563eb;
            color: white;
        }

        .cat-btn-azul:hover {
            background: #1d4ed8;
        }

        .cat-btn-claro {
            background: white;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        .cat-btn-claro:hover {
            background: #f1f5f9;
        }

        .cat-resumen {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .cat-resumen-tarjeta {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 13px;
            padding: 23px;
            display: flex;
            align-items: center;
            gap: 18px;
            box-shadow: 0 4px 15px rgba(15,23,42,.04);
        }

        .cat-resumen-icono {
            width: 56px;
            height: 56px;
            min-width: 56px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #dbeafe;
            font-size: 26px;
        }

        .cat-resumen-icono.verde {
            background: #dcfce7;
        }

        .cat-resumen-info p {
            margin: 0 0 8px;
            font-size: 13px;
            color: #64748b;
        }

        .cat-resumen-info strong {
            display: block;
            font-size: 28px;
            font-weight: 800;
            color: #0f172a;
        }

        .cat-tarjeta {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(15,23,42,.05);
        }

        .cat-tarjeta-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 25px 28px;
            border-bottom: 1px solid #e2e8f0;
        }

        .cat-tarjeta-header h2 {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 20px;
            font-weight: 800;
        }

        .cat-tarjeta-header p {
            margin: 0;
            color: #64748b;
            font-size: 13px;
        }

        .cat-etiqueta {
            background: #eff6ff;
            color: #1d4ed8;
            padding: 8px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: bold;
        }

        .cat-tabla-contenedor {
            width: 100%;
            overflow-x: auto;
        }

        .cat-tabla {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        .cat-tabla thead {
            background: #1e293b;
        }

        .cat-tabla th {
            color: white;
            padding: 17px 20px;
            font-size: 12px;
            font-weight: bold;
            text-align: left;
            white-space: nowrap;
        }

        .cat-tabla td {
            padding: 18px 20px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
            color: #475569;
            vertical-align: middle;
        }

        .cat-tabla tbody tr:hover {
            background: #f8fafc;
        }

        .cat-id {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #f1f5f9;
            color: #475569;
            border-radius: 7px;
            padding: 8px 11px;
            font-weight: bold;
            font-size: 12px;
        }

        .cat-nombre {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: bold;
            color: #0f172a;
        }

        .cat-nombre-icono {
            width: 38px;
            height: 38px;
            min-width: 38px;
            background: #eff6ff;
            border-radius: 9px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 19px;
        }

        .cat-descripcion {
            color: #64748b;
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .cat-sin-descripcion {
            color: #94a3b8;
            font-style: italic;
        }

        .cat-acciones {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .cat-btn-editar {
            background: #eff6ff;
            color: #1d4ed8;
            padding: 10px 14px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .cat-btn-editar:hover {
            background: #dbeafe;
        }

        .cat-btn-eliminar {
            background: #fef2f2;
            color: #dc2626;
            padding: 10px 14px;
            border: none;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .cat-btn-eliminar:hover {
            background: #fee2e2;
        }

        .cat-btn-eliminar:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        .cat-vacio {
            text-align: center;
            padding: 55px 20px !important;
        }

        .cat-vacio-icono {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .cat-vacio h3 {
            color: #0f172a;
            font-size: 18px;
            font-weight: bold;
            margin: 0 0 10px;
        }

        .cat-vacio p {
            color: #64748b;
            margin: 0 0 20px;
        }

        .cat-paginacion {
            padding: 20px 28px;
        }

        .cat-nota {
            margin-top: 23px;
            padding: 17px 20px;
            background: #eff6ff;
            border-radius: 10px;
            color: #1e40af;
            font-size: 13px;
            line-height: 1.8;
        }

        @media (max-width: 650px) {
            .cat-contenedor {
                margin-top: 25px;
                padding: 0 13px;
            }

            .cat-encabezado h1 {
                font-size: 25px;
            }

            .cat-encabezado .cat-btn {
                width: 100%;
            }

            .cat-resumen {
                grid-template-columns: 1fr;
            }

            .cat-resumen-tarjeta {
                padding: 18px;
            }

            .cat-tarjeta-header {
                padding: 20px;
            }

            .cat-paginacion {
                padding: 18px;
            }
        }
    </style>

    <main class="cat-contenedor">

        {{-- Navegación --}}
        <div class="cat-migas">

            <a href="{{ route('admin.index') }}">
                Administración
            </a>

            <span>/</span>

            <span>Categorías</span>

        </div>

        {{-- Encabezado --}}
        <div class="cat-encabezado">

            <div>

                <h1>🏷️ Administración de categorías</h1>

                <p>
                    Organiza y administra las categorías
                    de productos de Los Laraveños.
                </p>

            </div>

            <a
                href="{{ route('categorias.create') }}"
                class="cat-btn cat-btn-azul">

                + Nueva categoría

            </a>

        </div>

        {{-- Resumen --}}
        <div class="cat-resumen">

            <div class="cat-resumen-tarjeta">

                <div class="cat-resumen-icono">
                    🏷️
                </div>

                <div class="cat-resumen-info">

                    <p>Total de categorías</p>

                    <strong>
                        {{ $categorias->total() }}
                    </strong>

                </div>

            </div>

            <div class="cat-resumen-tarjeta">

                <div class="cat-resumen-icono verde">
                    📋
                </div>

                <div class="cat-resumen-info">

                    <p>Categorías en esta página</p>

                    <strong>
                        {{ $categorias->count() }}
                    </strong>

                </div>

            </div>

        </div>

        {{-- Tabla --}}
        <section class="cat-tarjeta">

            <div class="cat-tarjeta-header">

                <div>

                    <h2>Listado de categorías</h2>

                    <p>
                        Consulta, edita o elimina
                        las categorías registradas.
                    </p>

                </div>

                <span class="cat-etiqueta">
                    {{ $categorias->total() }} registradas
                </span>

            </div>

            {{--
                Los mensajes de éxito y error
                se muestran automáticamente desde
                layouts/app.blade.php con SweetAlert2.
            --}}

            <div class="cat-tabla-contenedor">

                <table class="cat-tabla">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($categorias as $categoria)

                            <tr>

                                {{-- ID --}}
                                <td>
                                    <span class="cat-id">
                                        #{{ $categoria->id }}
                                    </span>
                                </td>

                                {{-- Nombre --}}
                                <td>

                                    <div class="cat-nombre">

                                        <span class="cat-nombre-icono">
                                            🏷️
                                        </span>

                                        <span>
                                            {{ $categoria->nombre }}
                                        </span>

                                    </div>

                                </td>

                                {{-- Descripción --}}
                                <td>

                                    @if($categoria->descripcion)

                                        <span class="cat-descripcion">
                                            {{ $categoria->descripcion }}
                                        </span>

                                    @else

                                        <span class="cat-sin-descripcion">
                                            Sin descripción
                                        </span>

                                    @endif

                                </td>

                                {{-- Acciones --}}
                                <td>

                                    <div class="cat-acciones">

                                        <a
                                            href="{{ route('categorias.edit', $categoria) }}"
                                            class="cat-btn-editar">

                                            ✏️ Editar

                                        </a>

                                        {{--
                                            Confirmación global SweetAlert2.

                                            Se elimina el antiguo onsubmit
                                            con confirm() para evitar
                                            confirmaciones duplicadas.
                                        --}}
                                        <form
                                            action="{{ route('categorias.destroy', $categoria) }}"
                                            method="POST"
                                            data-confirm="Se eliminará la categoría «{{ $categoria->nombre }}». Esta acción no se puede deshacer. Verifica que no tenga productos asociados."
                                            data-confirm-title="¿Eliminar categoría?"
                                            data-confirm-button="Sí, eliminar"
                                            data-confirm-cancel="Cancelar"
                                            data-confirm-icon="warning"
                                            data-confirm-color="#dc2626">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="cat-btn-eliminar">

                                                🗑️ Eliminar

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="4" class="cat-vacio">

                                    <div class="cat-vacio-icono">
                                        🏷️
                                    </div>

                                    <h3>
                                        No hay categorías registradas
                                    </h3>

                                    <p>
                                        Comienza agregando una categoría
                                        para organizar los productos de tu tienda.
                                    </p>

                                    <a
                                        href="{{ route('categorias.create') }}"
                                        class="cat-btn cat-btn-azul">

                                        + Registrar categoría

                                    </a>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Paginación --}}
            @if($categorias->hasPages())

                <div class="cat-paginacion">
                    {{ $categorias->links() }}
                </div>

            @endif

        </section>

        {{-- Información --}}
        <div class="cat-nota">

            ℹ️ Las categorías permiten organizar
            los productos de la tienda y facilitan
            que los clientes encuentren las prendas
            que buscan. Antes de eliminar una categoría,
            verifica que no tenga productos asociados.

        </div>

    </main>

</x-app-layout>
