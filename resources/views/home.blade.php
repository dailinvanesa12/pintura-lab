@extends('layouts.tienda')

@section('titulo', 'Inicio')

@section('contenido')
    <section class="hero">
        <h2>Dale color a tus ideas</h2>
        <p>Pinturas de alta calidad para transformar tus espacios</p>
        <a class="btn" href="{{ route('catalogo.index') }}">Explorar catálogo</a>
    </section>

    <section class="seccion" id="categorias">
        <h2>Nuestras categorías</h2>

        <div class="categorias">
            @forelse ($categorias as $categoria)
                <div class="categoria">
                    {{ $categoria->nombre }}
                    @if ($categoria->descripcion)
                        <small>{{ $categoria->descripcion }}</small>
                    @endif
                </div>
            @empty
                <p class="aviso">Pronto tendremos categorías disponibles.</p>
            @endforelse
        </div>
    </section>
@endsection