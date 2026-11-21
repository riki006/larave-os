
{{-- Listado de productos --}}
@if($productos->count() > 0)

    <div class="productos-grid">

        @foreach($productos as $producto)

            <article class="producto-card">

                <div class="imagen-contenedor">

                    @if($producto->imagen)

                        <img
                            src="{{ asset('storage/' . $producto->imagen) }}"
                            alt="{{ $producto->nombre }}"
                            class="producto-imagen"
                            loading="lazy">

                    @else

                        <div class="sin-imagen">
                            <span>👕</span>
                            Sin imagen disponible
                        </div>

                    @endif

                    @if($producto->existencia > 0)

                        <span class="etiqueta-stock">
                            Disponible
                        </span>

                    @else

                        <span class="etiqueta-stock agotado">
                            Agotado
                        </span>

                    @endif

                </div>

                <div class="producto-info">

                    <span class="categoria">
                        {{ $producto->categoria->nombre ?? 'Sin categoría' }}
                    </span>

                    <h3 class="producto-nombre">
                        {{ $producto->nombre }}
                    </h3>

                    <div class="atributos">

                        @if($producto->talla)

                            <span class="atributo">
                                Talla: {{ $producto->talla }}
                            </span>

                        @endif

                        @if($producto->color)

                            <span class="atributo">
                                Color: {{ $producto->color }}
                            </span>

                        @endif

                    </div>

                    <div class="precio">
                        ${{ number_format($producto->precio, 2) }}
                    </div>

                    @if($producto->existencia > 0)

                        <p class="existencia">
                            ● {{ $producto->existencia }}
                            unidades disponibles
                        </p>

                    @else

                        <p class="existencia agotado">
                            ● Sin existencias
                        </p>

                    @endif

                    <a
                        href="{{ route('catalogo.show', $producto) }}"
                        class="btn-detalles">

                        Ver producto →

                    </a>

                </div>

            </article>

        @endforeach

    </div>

    {{-- Paginación --}}
    <div class="paginacion">
        {{ $productos->withQueryString()->links() }}
    </div>

@else

    <div class="sin-productos">

        <h3>
            No encontramos productos
        </h3>

        <p>
            Intenta buscar con otro nombre
            o selecciona una categoría diferente.
        </p>

        <a
            href="{{ route('catalogo.index') }}"
            class="btn-buscar"
            style="margin-top:15px;">

            Ver todos los productos

        </a>

    </div>

@endif
