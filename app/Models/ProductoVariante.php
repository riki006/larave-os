<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductoVariante extends Model
{
    protected $table = 'producto_variantes';

    protected $fillable = [
        'producto_id',
        'talla',
        'color',
        'existencia',
    ];

    protected function casts(): array
    {
        return [
            'existencia' => 'integer',
        ];
    }

    // Producto al que pertenece esta variante
    public function producto(): BelongsTo
    {
        return $this->belongsTo(
            Producto::class,
            'producto_id'
        );
    }
}