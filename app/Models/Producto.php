<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo Producto.
 * Representa un producto del catálogo (pinturas y accesorios).
 */
class Producto extends Model
{
    // Nombre de la tabla en la base de datos
    protected $table = 'productos';

    // Campos que se pueden llenar de forma masiva (create / update)
    protected $fillable = [
        'categoria_id',
        'nombre',
        'descripcion',
        'precio',
        'imagen',
        'activo',
    ];

    // Conversión automática de tipos al leer los datos
    protected $casts = [
        'precio' => 'decimal:2',
        'activo' => 'boolean',
    ];

    /**
     * Relación: un producto pertenece a una categoría.
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }
}