<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('shipping_zones', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('states')->nullable(); // Provincias/estados separados por coma
            $table->decimal('base_price', 10, 2);
            $table->decimal('price_per_kg', 10, 2)->default(0);
            $table->integer('min_days')->default(1);
            $table->integer('max_days')->default(5);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_zones');
    }
};
