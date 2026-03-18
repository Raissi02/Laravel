<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars_new', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->string('model');
            $table->integer('year');
            $table->enum('fuel_type', ['Essence', 'Diesel', 'Hybride', 'Électrique', 'GPL']);
            $table->integer('horsepower');
            $table->decimal('price', 10, 2);
            $table->text('description')->nullable();
            $table->decimal('consumption', 4, 1)->nullable(); // L/100km
            $table->integer('torque')->nullable(); // Nm
            $table->enum('transmission', ['Manuelle', 'Automatique'])->default('Manuelle');
            $table->integer('doors')->nullable();
            $table->integer('seats')->nullable();
            $table->integer('trunk_volume')->nullable(); // liters
            $table->string('color')->nullable();
            $table->integer('mileage')->default(0);
            $table->integer('warranty_years')->nullable();
            $table->json('options')->nullable(); // ["GPS", "Caméra de recul", ...]
            $table->string('main_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars_new');
    }
};
