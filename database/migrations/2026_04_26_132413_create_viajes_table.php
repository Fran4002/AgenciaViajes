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
        Schema::create('viajes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('transporte_id')->constrained('transportes')->restrictOnDelete();
            $table->foreignId('destino_id')->constrained('destinos')->restrictOnDelete();
            $table->foreignId('hospedaje_id')->constrained('hospedajes')->restrictOnDelete();
            $table->date('inicio');
            $table->date('fin');
            $table->enum('tipo', ['redondo', 'normal']);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('viajes');
    }
};
