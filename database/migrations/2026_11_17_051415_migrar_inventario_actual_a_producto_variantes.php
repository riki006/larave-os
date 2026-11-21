
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Copiar el inventario actual de productos
     * a la nueva tabla de variantes.
     */
    public function up(): void
    {
        DB::table('productos')
            ->select([
                'id',
                'talla',
                'color',
                'existencia',
            ])
            ->orderBy('id')
            ->chunk(100, function ($productos) {

                foreach ($productos as $producto) {

                    // Evitar duplicar una variante existente.
                    $existe = DB::table('producto_variantes')
                        ->where('producto_id', $producto->id)
                        ->where('talla', $producto->talla)
                        ->where('color', $producto->color)
                        ->exists();

                    if ($existe) {
                        continue;
                    }

                    DB::table('producto_variantes')->insert([
                        'producto_id' => $producto->id,
                        'talla' => $producto->talla,
                        'color' => $producto->color,
                        'existencia' => $producto->existencia,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });
    }

    /**
     * No eliminamos las variantes al revertir
     * para evitar perder inventario actualizado.
     */
    public function down(): void
    {
        // Intencionalmente vacío.
    }
};
