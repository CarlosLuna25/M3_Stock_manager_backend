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
        Schema::create('inventory_movements', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['entrada', 'salida', 'transferencia', 'ajuste']);
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('project_id')->nullable()->constrained('projects')->onDelete('set null');
            $table->foreignId('material_id')->constrained('materials')->onDelete('cascade');
            $table->integer('quantity'); // positivo para entrada/ajuste positivo, negativo para salida/transferencia
            $table->decimal('unit_cost', 10, 2)->nullable(); // costo unitario al momento del movimiento (trazabilidad)
            $table->text('note')->nullable();
            $table->date('movement_date');
            $table->timestamps();

            $table->index('type');
            $table->index('user_id');
            $table->index('project_id');
            $table->index('material_id');
            $table->index('movement_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
    }
};
