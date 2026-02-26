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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique(); // codigo del material
            $table->string('name');
            $table->string('description')->nullable(); // descripcion del material
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade'); // categoria del material
            $table->string('unit'); // unidad de medida
            $table->decimal('price', 10, 2); // costo unitario en $
            $table->integer('stock'); // stock actual en unidades
            $table->integer('min_stock'); // stock mínimo en unidades
            $table->boolean('is_active')->default(true); // estado del material true = activo, false = inactivo
            $table->timestamps(); // fecha de creacion y actualizacion

            // index para mejorar la performance de la consulta
            $table->index('sku');
            $table->index('name');
            $table->index('category_id');
            $table->index('is_active');
            $table->index('created_at');
            $table->index('updated_at');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
