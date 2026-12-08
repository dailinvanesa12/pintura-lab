<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modelo Categoria.
 * Representa una categoría de productos (interiores, exteriores, etc.).
 */
class Categoria extends Model
{
    // Nombre de la tabla en la base de datos
    protected $table = 'categorias';

    // Campos que se pueden llenar de forma masiva
    protected $fillable = [
        'nombre',
        'descripcion',
        'activa',
    ];

    // Conversión automática: activa se lee como verdadero o falso
    protected $casts = [
        'activa' => 'boolean',
    ];

    /**
     * Relación: una categoría tiene muchos productos.
     */
    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class);
    }
}