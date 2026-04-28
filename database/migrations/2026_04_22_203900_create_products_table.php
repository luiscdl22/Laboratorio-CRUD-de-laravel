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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            
            // Crea una columna para guardar el nombre del producto
            $table->string('nombre');
            
            // Crea una columna para el precio, con 8 dígitos y 2 decimales
            $table->decimal('precio', 8, 2);
            
            // Crea una columna para guardar la cantidad en stock
            $table->integer('stock');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
