
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Agregar variante_id si todavía no existe
        |--------------------------------------------------------------------------
        |
        | En nuestro caso, MySQL ya creó esta columna
        | antes de que fallara la migración.
        |
        | Esta comprobación evita crearla dos veces.
        |
        */

        if (!Schema::hasColumn('detalle_carritos', 'variante_id')) {

            Schema::table('detalle_carritos', function (Blueprint $table) {

                $table->foreignId('variante_id')
                    ->nullable()
                    ->after('producto_id')
                    ->constrained('producto_variantes')
                    ->restrictOnDelete();

            });
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Vincular los detalles antiguos con sus variantes
        |--------------------------------------------------------------------------
        |
        | Los registros anteriores pueden tener
        | variante_id en NULL.
        |
        | Se busca una variante del mismo producto
        | para conservar esos artículos.
        |
        */

        DB::table('detalle_carritos')
            ->whereNull('variante_id')
            ->orderBy('id')
            ->chunkById(100, function ($detalles) {

                foreach ($detalles as $detalle) {

                    $variante = DB::table('producto_variantes')
                        ->where('producto_id', $detalle->producto_id)
                        ->orderBy('id')
                        ->first();

                    if ($variante) {

                        DB::table('detalle_carritos')
                            ->where('id', $detalle->id)
                            ->update([
                                'variante_id' => $variante->id,
                            ]);
                    }
                }
            });

        /*
        |--------------------------------------------------------------------------
        | 3. Crear un índice independiente para carrito_id
        |--------------------------------------------------------------------------
        |
        | MySQL necesita un índice para mantener
        | la clave foránea de carrito_id.
        |
        | Primero creamos este índice y después
        | eliminamos el índice único antiguo.
        |
        */

        $indiceCarritoExiste = collect(
            DB::select("SHOW INDEX FROM detalle_carritos")
        )->contains(function ($indice) {

            return $indice->Key_name ===
                'detalle_carritos_carrito_id_idx';
        });

        if (!$indiceCarritoExiste) {

            Schema::table('detalle_carritos', function (Blueprint $table) {

                $table->index(
                    'carrito_id',
                    'detalle_carritos_carrito_id_idx'
                );

            });
        }

        /*
        |--------------------------------------------------------------------------
        | 4. Eliminar la restricción única anterior
        |--------------------------------------------------------------------------
        |
        | Antes:
        | carrito_id + producto_id
        |
        | Esto impedía guardar dos variantes
        | diferentes del mismo producto.
        |
        */

        $indiceAnteriorExiste = collect(
            DB::select("SHOW INDEX FROM detalle_carritos")
        )->contains(function ($indice) {

            return $indice->Key_name ===
                'detalle_carritos_carrito_id_producto_id_unique';
        });

        if ($indiceAnteriorExiste) {

            Schema::table('detalle_carritos', function (Blueprint $table) {

                $table->dropUnique(
                    'detalle_carritos_carrito_id_producto_id_unique'
                );

            });
        }

        /*
        |--------------------------------------------------------------------------
        | 5. Crear la nueva restricción única
        |--------------------------------------------------------------------------
        |
        | Ahora cada carrito puede guardar:
        |
        | Producto 1 - Talla M - Negro
        | Producto 1 - Talla L - Azul
        |
        | Pero no puede duplicar la misma variante
        | en dos filas diferentes del mismo carrito.
        |
        */

        $indiceNuevoExiste = collect(
            DB::select("SHOW INDEX FROM detalle_carritos")
        )->contains(function ($indice) {

            return $indice->Key_name ===
                'detalle_carritos_carrito_variante_unique';
        });

        if (!$indiceNuevoExiste) {

            Schema::table('detalle_carritos', function (Blueprint $table) {

                $table->unique(
                    ['carrito_id', 'variante_id'],
                    'detalle_carritos_carrito_variante_unique'
                );

            });
        }
    }

    public function down(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Reversión de la migración
        |--------------------------------------------------------------------------
        |
        | La estructura antigua no permite varias
        | variantes del mismo producto en un carrito.
        |
        | Antes de revertir, verificamos que no
        | existan registros incompatibles.
        |
        */

        $duplicados = DB::table('detalle_carritos')
            ->select('carrito_id', 'producto_id')
            ->groupBy('carrito_id', 'producto_id')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicados) {

            throw new \RuntimeException(
                'No se puede revertir esta migración porque '
                . 'existen varias variantes del mismo producto '
                . 'en un carrito.'
            );
        }

        /*
         * Eliminar el índice nuevo si existe.
         */

        $indiceNuevoExiste = collect(
            DB::select("SHOW INDEX FROM detalle_carritos")
        )->contains(function ($indice) {

            return $indice->Key_name ===
                'detalle_carritos_carrito_variante_unique';
        });

        if ($indiceNuevoExiste) {

            Schema::table('detalle_carritos', function (Blueprint $table) {

                $table->dropUnique(
                    'detalle_carritos_carrito_variante_unique'
                );

            });
        }

        /*
         * Restaurar el índice único original.
         */

        $indiceAnteriorExiste = collect(
            DB::select("SHOW INDEX FROM detalle_carritos")
        )->contains(function ($indice) {

            return $indice->Key_name ===
                'detalle_carritos_carrito_id_producto_id_unique';
        });

        if (!$indiceAnteriorExiste) {

            Schema::table('detalle_carritos', function (Blueprint $table) {

                $table->unique(
                    ['carrito_id', 'producto_id'],
                    'detalle_carritos_carrito_id_producto_id_unique'
                );

            });
        }

        /*
         * Eliminar la columna y su clave foránea.
         */

        if (Schema::hasColumn('detalle_carritos', 'variante_id')) {

            Schema::table('detalle_carritos', function (Blueprint $table) {

                $table->dropConstrainedForeignId('variante_id');

            });
        }

        /*
         * Eliminar el índice auxiliar.
         */

        $indiceCarritoExiste = collect(
            DB::select("SHOW INDEX FROM detalle_carritos")
        )->contains(function ($indice) {

            return $indice->Key_name ===
                'detalle_carritos_carrito_id_idx';
        });

        if ($indiceCarritoExiste) {

            Schema::table('detalle_carritos', function (Blueprint $table) {

                $table->dropIndex(
                    'detalle_carritos_carrito_id_idx'
                );

            });
        }
    }
};
