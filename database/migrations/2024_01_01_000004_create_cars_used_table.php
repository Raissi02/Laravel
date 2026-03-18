<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars_used', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->string('model');
            $table->integer('year');
            $table->integer('mileage');
            $table->decimal('price', 10, 2);
            $table->enum('fuel_type', ['Essence', 'Diesel', 'Hybride', 'Électrique', 'GPL']);
            $table->text('description')->nullable();
            $table->string('city')->nullable();
            $table->string('phone')->nullable();
            $table->string('seller_name')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('main_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars_used');
    }
};
