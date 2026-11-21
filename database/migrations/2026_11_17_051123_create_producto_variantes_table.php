<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('producto_variantes', function (Blueprint $table) {

            $table->id();

            // Producto al que pertenece la variante
            $table->foreignId('producto_id')
                ->constrained('productos')
                ->cascadeOnDelete();

            // Talla disponible
            $table->string('talla', 20);

            // Color disponible
            $table->string('color', 50);

            // Unidades disponibles de esta combinación
            $table->unsignedInteger('existencia')->default(0);

            $table->timestamps();

            // No permitir repetir la misma talla y color
            // dentro de un mismo producto
            $table->unique(
                ['producto_id', 'talla', 'color'],
                'producto_variante_unica'
            );

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producto_variantes');
    }
};
