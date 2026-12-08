<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

/**
 * Carga productos de ejemplo para el catálogo de Pintura Lab.
 */
class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        // Categoría adicional para brochas, rodillos y demás accesorios.
        // firstOrCreate: si ya existe no la duplica, si no existe la crea.
        Categoria::firstOrCreate(
            ['nombre' => 'Accesorios'],
            ['descripcion' => 'Brochas, rodillos y herramientas de aplicación', 'activa' => true]
        );

        // Lista de productos: cada uno indica el nombre de su categoría.
        $productos = [
            ['categoria' => 'Pinturas para interiores', 'nombre' => 'Vinilo lavable blanco 1 galón',
                'descripcion' => 'Acabado mate, fácil de limpiar, ideal para paredes y techos.', 'precio' => 89900],
            ['categoria' => 'Pinturas para interiores', 'nombre' => 'Vinilo color arena 1 galón',
                'descripcion' => 'Color cálido para salas y habitaciones, de bajo olor.', 'precio' => 94900],
            ['categoria' => 'Pinturas para exteriores', 'nombre' => 'Pintura para fachadas 1 galón',
                'descripcion' => 'Resiste el sol y la lluvia, protege el muro por más tiempo.', 'precio' => 109900],
            ['categoria' => 'Pinturas para exteriores', 'nombre' => 'Impermeabilizante para terrazas 1 galón',
                'descripcion' => 'Evita filtraciones de agua en techos y terrazas.', 'precio' => 124900],
            ['categoria' => 'Pinturas a base de agua', 'nombre' => 'Esmalte al agua blanco 1/4 de galón',
                'descripcion' => 'Secado rápido y sin olor fuerte, para madera y metal.', 'precio' => 49900],
            ['categoria' => 'Pinturas de aceite', 'nombre' => 'Esmalte sintético negro 1/4 de galón',
                'descripcion' => 'Acabado duro y brillante para madera y metal.', 'precio' => 52900],
            ['categoria' => 'Pinturas especiales', 'nombre' => 'Pintura tipo tablero 1/4 de galón',
                'descripcion' => 'Convierte una pared en tablero para escribir con tiza.', 'precio' => 59900],
            ['categoria' => 'Accesorios', 'nombre' => 'Brocha de 3 pulgadas',
                'descripcion' => 'Cerdas suaves para esmaltes y barnices.', 'precio' => 12900],
            ['categoria' => 'Accesorios', 'nombre' => 'Rodillo de espuma 9 pulgadas',
                'descripcion' => 'Acabado liso para paredes y techos.', 'precio' => 16900],
        ];

        foreach ($productos as $item) {
            // Busca la categoría por su nombre para obtener su id
            $categoria = Categoria::where('nombre', $item['categoria'])->first();

            // updateOrCreate: crea el producto o lo actualiza si ya existe
            // (así el seeder se puede correr varias veces sin duplicar).
            Producto::updateOrCreate(
                ['nombre' => $item['nombre']],
                [
                    'categoria_id' => $categoria?->id,
                    'descripcion'  => $item['descripcion'],
                    'precio'       => $item['precio'],
                    'activo'       => true,
                ]
            );
        }
    }
}