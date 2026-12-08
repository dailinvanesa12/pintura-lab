@extends('layouts.tienda')

@section('titulo', 'Catálogo')

@section('contenido')
    <section class="seccion">
        <h2>Catálogo de productos</h2>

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
                </article>
            @empty
                <p class="aviso">No hay productos en esta categoría por ahora.</p>
            @endforelse
        </div>
    </section>
@endsection
