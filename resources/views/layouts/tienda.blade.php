<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Pintura Lab') - Pintura Lab</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Nunito:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root { --borgona: #6B1D2F; --marfil: #F2EFE9; --crema: #F8F6F2; }

        body { margin: 0; font-family: 'Plus Jakarta Sans', 'Nunito', sans-serif; background: var(--crema); color: #2b2b2b; }
        h1, h2, h3 { font-family: 'Montserrat', sans-serif; color: var(--borgona); }

        .tienda-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
                         gap: 12px; padding: 14px 40px; border-bottom: 1px solid #e3ddd1; }
        .marca { font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 1.5rem; color: var(--borgona); text-decoration: none; }
        .menu a, .menu span { margin-left: 20px; font-family: 'Nunito', sans-serif; font-weight: 600; color: #333; text-decoration: none; }
        .menu a:hover { color: var(--borgona); }
        .menu .pronto { color: #999; cursor: default; }

        main { min-height: 60vh; }
        footer { text-align: center; color: #666; padding: 16px; font-size: .85rem; }

        .hero { background: var(--borgona); color: var(--marfil); padding: 48px 40px; }
        .hero h2 { color: var(--marfil); font-size: 2rem; margin: 0 0 8px; }
        .hero p { margin: 0 0 20px; }
        .btn { display: inline-block; padding: 8px 16px; border-radius: 4px; border: 1px solid var(--marfil);
               background: var(--marfil); color: var(--borgona); text-decoration: none;
               font-family: 'Nunito', sans-serif; font-weight: 700; }

        .seccion { padding: 32px 40px; }
        .seccion h2 { text-align: center; }
        .categorias { display: flex; flex-wrap: wrap; gap: 16px; justify-content: center; margin-top: 20px; }
        .categoria { min-width: 180px; padding: 18px 22px; background: var(--marfil); border: 1px solid var(--borgona);
                     border-radius: 8px; text-align: center; font-family: 'Nunito', sans-serif; font-weight: 700; color: var(--borgona); }
        .categoria small { display: block; font-weight: 400; color: #555; margin-top: 4px; }
        .aviso { text-align: center; color: #666; }
/* ---------- Catálogo de productos ---------- */

/* Botones de filtro por categoría */
.filtros { display: flex; flex-wrap: wrap; gap: 10px; justify-content: center; margin: 20px 0 8px; }
.filtro { padding: 8px 16px; border: 1px solid var(--borgona); border-radius: 999px; background: var(--marfil);
          color: var(--borgona); text-decoration: none; font-family: 'Nunito', sans-serif; font-weight: 600; }
.filtro:hover { background: #e9e2d6; }
.filtro.activo { background: var(--borgona); color: var(--marfil); }

/* Contador de productos */
.contador { text-align: center; color: #666; margin: 8px 0 24px; }

/* Cuadrícula de tarjetas: se adapta al ancho de la pantalla */
.productos { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 24px; }

/* Tarjeta de producto */
.producto { display: flex; flex-direction: column; background: #fff; border: 1px solid #e3ddd1;
            border-radius: 10px; padding: 16px; transition: box-shadow .2s, transform .2s; }
.producto:hover { box-shadow: 0 6px 18px rgba(107, 29, 47, .15); transform: translateY(-3px); }
.producto-imagen { height: 140px; display: flex; align-items: center; justify-content: center; border-radius: 8px;
                   background: var(--marfil); color: var(--borgona); font-family: 'Montserrat', sans-serif;
                   font-size: 3rem; font-weight: 700; }
.producto-categoria { margin-top: 12px; font-size: .8rem; font-weight: 600; color: #777;
                      text-transform: uppercase; letter-spacing: .04em; }
.producto h3 { margin: 6px 0; font-size: 1.05rem; }
.producto-descripcion { flex: 1; margin: 0 0 12px; color: #555; font-size: .92rem; }
.producto-precio { margin: 0; font-family: 'Nunito', sans-serif; font-weight: 700; font-size: 1.2rem; color: var(--borgona); }
/* Botón «Agregar al carrito» (solo diseño) */
.btn-carrito { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%;
               margin-top: 12px; padding: 9px 12px; border: 0; border-radius: 6px;
               background: var(--borgona); color: var(--marfil); cursor: pointer;
               font-family: 'Nunito', sans-serif; font-weight: 700; transition: background .2s; }
.btn-carrito:hover { background: #521624; }

/* Pantallas pequeñas (celular): menos margen a los lados */
@media (max-width: 600px) {
    .tienda-header, .seccion, .hero { padding-left: 16px; padding-right: 16px; }
}
/* ---------- Encabezado (según el mock-up) ---------- */
.marca { display: flex; align-items: center; gap: 8px; }

/* Menú: la página actual aparece como una "píldora" de color */
.menu a { padding: 6px 16px; border-radius: 999px; margin-left: 4px; }
.menu a.activo { background: var(--borgona); color: var(--marfil); }
.menu span { margin-left: 4px; padding: 6px 12px; }

/* Buscador e iconos de la derecha */
.acciones { display: flex; align-items: center; gap: 14px; }
.buscador { display: flex; align-items: center; background: #fff; border: 1px solid #333;
            border-radius: 8px; padding: 2px 8px; }
.buscador input { width: 150px; padding: 6px 4px; border: 0; outline: 0; background: transparent;
                  font-family: 'Nunito', sans-serif; }
.buscador button { display: flex; padding: 4px; border: 0; background: transparent;
                   color: var(--borgona); cursor: pointer; }
.icono { display: flex; color: var(--borgona); cursor: default; }
/* ---------- Banner del catálogo ---------- */
.banner-catalogo { display: flex; flex-direction: column; justify-content: center; align-items: flex-start;
                   min-height: 360px; padding: 40px; border-bottom: 1px solid #e3ddd1;
                   background: url('{{ asset('img/banner-catalogo.png') }}') center 65% / cover no-repeat, var(--marfil); }
.banner-catalogo h1 { margin: 0 0 12px; font-size: 2.4rem; color: #000; }
.banner-catalogo h1 span { color: var(--borgona); }
.banner-catalogo p { margin: 0 0 8px; }
.banner-lema { font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 1.3rem; color: var(--borgona); }
.btn-banner { display: inline-block; margin-top: 12px; padding: 10px 22px; border-radius: 999px;
              background: var(--borgona); color: var(--marfil); text-decoration: none;
              font-family: 'Nunito', sans-serif; font-weight: 700; }
.btn-banner:hover { background: #521624; }

/* Celular: banner más compacto */
@media (max-width: 600px) {
    .banner-catalogo { padding: 28px 16px; min-height: 300px; background-position: 70% center; }
    .banner-catalogo h1 { font-size: 1.8rem; }
}
/* ---------- Panel de filtros del catálogo ---------- */
.catalogo { display: grid; grid-template-columns: 260px 1fr; gap: 28px; align-items: start; }
.panel-filtros { background: var(--marfil); border: 1px solid #e3ddd1; border-radius: 10px; padding: 18px; }
.panel-filtros h3 { margin: 0 0 8px; font-size: 1.1rem; }
.panel-filtros h4 { margin: 16px 0 6px; font-family: 'Montserrat', sans-serif; font-size: .95rem; color: var(--borgona); }
.opcion { display: flex; align-items: center; gap: 8px; padding: 4px 0; font-size: .92rem; cursor: pointer; }
.opcion input { accent-color: var(--borgona); }
.btn-filtrar { width: 100%; margin-top: 18px; padding: 10px; border: 0; border-radius: 6px;
               background: var(--borgona); color: var(--marfil); cursor: pointer;
               font-family: 'Nunito', sans-serif; font-weight: 700; }
.btn-filtrar:hover { background: #521624; }
.limpiar { display: block; margin-top: 10px; text-align: center; font-size: .85rem; color: var(--borgona); }
.resultados .contador { text-align: left; margin: 0 0 16px; }

/* Pantallas pequeñas: el panel de filtros pasa arriba de los productos */
@media (max-width: 800px) {
    .catalogo { grid-template-columns: 1fr; }
}
    </style>
</head>
<body>
<header class="tienda-header">
    {{-- Logo: icono de rodillo + nombre de la tienda --}}
    <a class="marca" href="{{ route('home') }}">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor"
             stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="3" y="3" width="14" height="6" rx="1.5"></rect>
            <path d="M17 6h3v6H11v3"></path>
            <rect x="9" y="15" width="4" height="6" rx="1"></rect>
        </svg>
        <span>Pintura Lab</span>
    </a>

    {{-- Menú: la página actual se marca con la clase "activo" --}}
    <nav class="menu" aria-label="Navegación principal">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'activo' : '' }}">Inicio</a>
        <a href="{{ route('catalogo.index') }}" class="{{ request()->routeIs('catalogo.*') ? 'activo' : '' }}">Catálogo</a>
        <span class="pronto" title="Próximamente">Ofertas</span>
        <span class="pronto" title="Próximamente">Nosotros</span>
        <span class="pronto" title="Próximamente">Contacto</span>
    </nav>

    {{-- Buscador (GET) e iconos de usuario y carrito --}}
    <div class="acciones">
        <form class="buscador" method="GET" action="{{ route('catalogo.index') }}" role="search">
            <input type="search" name="buscar" value="{{ request('buscar') }}"
                   placeholder="Buscar producto" aria-label="Buscar producto">
            <button type="submit" aria-label="Buscar">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="M21 21l-4.3-4.3"></path>
                </svg>
            </button>
        </form>

        <span class="icono" title="Próximamente: iniciar sesión">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="8" r="4"></circle>
                <path d="M4 21c0-4 4-6 8-6s8 2 8 6"></path>
            </svg>
        </span>
        <span class="icono" title="Próximamente: carrito">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"></path>
            </svg>
        </span>
    </div>
</header>

    <main>
        @yield('contenido')
    </main>

    <footer>
        <p>Proyecto formativo de desarrollo web - SENA ADSO</p>
    </footer>
</body>
</html>