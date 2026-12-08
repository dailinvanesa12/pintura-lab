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

/* Pantallas pequeñas (celular): menos margen a los lados */
@media (max-width: 600px) {
    .tienda-header, .seccion, .hero { padding-left: 16px; padding-right: 16px; }
}

    </style>
</head>
<body>
    <header class="tienda-header">
        <a class="marca" href="{{ url('/') }}">Pintura Lab</a>
        <nav class="menu" aria-label="Navegación principal">
            <a href="{{ url('/') }}">Inicio</a>
            <a href="{{ route('catalogo.index') }}">Catálogo</a>
            <span class="pronto" title="Próximamente">Ofertas</span>
            <span class="pronto" title="Próximamente">Nosotros</span>
            <span class="pronto" title="Próximamente">Contacto</span>
        </nav>
    </header>

    <main>
        @yield('contenido')
    </main>

    <footer>
        <p>Proyecto formativo de desarrollo web - SENA ADSO</p>
    </footer>
</body>
</html>