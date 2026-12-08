<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Crea la tabla "productos" del catálogo de Pintura Lab.
     */
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();

            // Categoría a la que pertenece el producto. Si se elimina la
            // categoría, el producto se conserva con categoria_id en NULL.
            $table->foreignId('categoria_id')
                ->nullable()
                ->constrained('categorias')
                ->nullOnDelete();

            $table->string('nombre', 120);
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2);          // Ej: 45900.00
            $table->string('imagen')->nullable();      // Ruta de la foto (opcional)
            $table->boolean('activo')->default(true);  // Solo los activos se muestran

            $table->timestamps();
        });
    }

    /**
     * Revierte la migración eliminando la tabla.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};