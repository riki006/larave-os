<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetallePedido extends Model
{
    protected $table = 'detalle_pedidos';

    protected $fillable = [
        'pedido_id',
        'producto_id',
        'variante_id',
        'cantidad',
        'precio_unitario',
        'subtotal',
    ];

    protected $casts = [
        'pedido_id' => 'integer',
        'producto_id' => 'integer',
        'variante_id' => 'integer',
        'cantidad' => 'integer',
        'precio_unitario' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | Pedido al que pertenece
    |--------------------------------------------------------------------------
    */
    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Producto comprado
    |--------------------------------------------------------------------------
    */
    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Variante comprada
    |--------------------------------------------------------------------------
    |
    | Permite identificar la talla y el color
    | exactos que seleccionó el cliente.
    |
    */
    public function variante(): BelongsTo
    {
        return $this->belongsTo(
            ProductoVariante::class,
            'variante_id'
        );
    }
}