<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    protected $table = 'productos';

    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'categoria_id',
        'precio',
        'talla',
        'color',
        'existencia',
        'imagen',
        'estado',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'existencia' => 'integer',
        ];
    }

    // Categoría a la que pertenece el producto
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    // Variantes disponibles: talla, color y existencia
    public function variantes(): HasMany
    {
        return $this->hasMany(
            ProductoVariante::class,
            'producto_id'
        );
    }

    // Productos agregados a los carritos
    public function detallesCarrito()
    {
        return $this->hasMany(DetalleCarrito::class);
    }

    // Historial de productos incluidos en pedidos
    public function detallesPedido()
    {
        return $this->hasMany(DetallePedido::class);
    }
}