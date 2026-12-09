@extends('layouts.tienda')

@section('titulo', 'Catálogo')

@section('contenido')
    {{-- Banner superior del catálogo --}}
    <section class="banner-catalogo">
        <h1>Catálogo <span>de Pinturas</span></h1>
        <p class="banner-lema">Dale color a tus ideas</p>
        <p>Pinturas de alta calidad para transformar tus espacios</p>
        <a class="btn-banner" href="#productos">Explorar catálogo</a>
    </section>

    <section class="seccion catalogo" id="productos">

        {{-- Panel de filtros (formulario GET) --}}
        <aside class="panel-filtros">
            <form method="GET" action="{{ route('catalogo.index') }}">
                <h3>Filtros</h3>

                {{-- Conserva la búsqueda del encabezado al aplicar filtros --}}
                @if ($buscar !== '')
                    <input type="hidden" name="buscar" value="{{ $buscar }}">
                @endif

                <h4>Categoría</h4>
                @foreach ($categorias as $categoria)
                    <label class="opcion">
                        <input type="checkbox" name="categorias[]" value="{{ $categoria->id }}"
                               {{ in_array($categoria->id, $categoriasSel) ? 'checked' : '' }}>
                        {{ $categoria->nombre }}
                    </label>
                @endforeach

                <h4>Precio</h4>
                @foreach ([0 => 'Todos', 50000 => 'Desde $50.000', 100000 => 'Desde $100.000', 150000 => 'Desde $150.000'] as $valor => $texto)
                    <label class="opcion">
                        <input type="radio" name="precio_min" value="{{ $valor }}"
                               {{ $precioMin === $valor ? 'checked' : '' }}>
                        {{ $texto }}
                    </label>
                @endforeach

                <button type="submit" class="btn-filtrar">Aplicar filtros</button>
                <a class="limpiar" href="{{ route('catalogo.index') }}">Limpiar filtros</a>
            </form>
        </aside>

        {{-- Resultados --}}
        <div class="resultados">
            {{-- Contador de productos, en singular o plural --}}
            <p class="contador">
                {{ $productos->count() }} {{ $productos->count() === 1 ? 'producto' : 'productos' }}
            </p>

            {{-- Si hay una búsqueda activa, la muestra con un enlace para limpiarla --}}
            @if ($buscar !== '')
                <p class="contador">
                    Resultados para «{{ $buscar }}» ·
                    <a href="{{ route('catalogo.index') }}">Limpiar búsqueda</a>
                </p>
            @endif

            {{-- Tarjetas de productos --}}
            <div class="productos">
                @forelse ($productos as $producto)
                    <article class="producto">
                        {{-- Muestra la inicial del nombre mientras no hay fotos --}}
                        <div class="producto-imagen" aria-hidden="true">
                            {{ mb_substr($producto->nombre, 0, 1) }}
                        </div>
                        <span class="producto-categoria">{{ $producto->categoria->nombre }}</span>
                        <h3>{{ $producto->nombre }}</h3>
                        <p class="producto-descripcion">{{ $producto->descripcion }}</p>
                        <p class="producto-precio">${{ number_format($producto->precio, 0, ',', '.') }}</p>

                        {{-- Botón de diseño: el carrito de compras se implementará en otro módulo --}}
                        <button type="button" class="btn-carrito" title="Próximamente">
                            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="9" cy="21" r="1"></circle>
                                <circle cx="20" cy="21" r="1"></circle>
                                <path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"></path>
                            </svg>
                            Agregar al carrito
                        </button>
                    </article>
                @empty
                    <p class="aviso">No hay productos con esos filtros.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection