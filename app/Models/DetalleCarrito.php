<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetalleCarrito extends Model
{
    protected $table = 'detalle_carritos';

    /*
    |--------------------------------------------------------------------------
    | Campos permitidos para asignación masiva
    |--------------------------------------------------------------------------
    |
    | Cada detalle identifica:
    | - El carrito al que pertenece.
    | - El producto seleccionado.
    | - La variante exacta (talla y color).
    | - La cantidad solicitada.
    |
    */
    protected $fillable = [
        'carrito_id',
        'producto_id',
        'variante_id',
        'cantidad',
    ];

    /*
    |--------------------------------------------------------------------------
    | Conversión de tipos
    |--------------------------------------------------------------------------
    */
    protected function casts(): array
    {
        return [
            'carrito_id' => 'integer',
            'producto_id' => 'integer',
            'variante_id' => 'integer',
            'cantidad' => 'integer',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relación con el carrito
    |--------------------------------------------------------------------------
    */
    public function carrito(): BelongsTo
    {
        return $this->belongsTo(Carrito::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relación con el producto
    |--------------------------------------------------------------------------
    |
    | Se conserva porque el precio y la información
    | general siguen perteneciendo al producto.
    |
    */
    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relación con la variante
    |--------------------------------------------------------------------------
    |
    | Permite conocer la talla, el color y las
    | existencias específicas del artículo.
    |
    */
    public function variante(): BelongsTo
    {
        return $this->belongsTo(
            ProductoVariante::class,
            'variante_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Calcular subtotal
    |--------------------------------------------------------------------------
    |
    | El precio continúa obteniéndose del producto.
    | Las variantes únicamente identifican talla,
    | color y existencias.
    |
    */
    public function getSubtotalAttribute()
    {
        return $this->producto
            ? $this->producto->precio * $this->cantidad
            : 0;
    }
}