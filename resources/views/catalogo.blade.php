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
    <section class="seccion" id="productos">

        {{-- Filtro por categoría: cada enlace envía ?categoria=ID por GET --}}
        <nav class="filtros" aria-label="Filtrar por categoría">
            <a class="filtro {{ $categoriaId == 0 ? 'activo' : '' }}"
               href="{{ route('catalogo.index') }}">Todas</a>

            @foreach ($categorias as $categoria)
                <a class="filtro {{ $categoriaId == $categoria->id ? 'activo' : '' }}"
                   href="{{ route('catalogo.index', ['categoria' => $categoria->id]) }}">
                    {{ $categoria->nombre }}
                </a>
            @endforeach
        </nav>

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
                <p class="aviso">No hay productos en esta categoría por ahora.</p>
            @endforelse
        </div>
    </section>
@endsection
