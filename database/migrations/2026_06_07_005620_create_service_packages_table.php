<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->json('title'); // translatable
            $table->decimal('price', 10, 2)->nullable();
            $table->json('duration')->nullable(); // translatable
            $table->integer('edited_photos_count')->nullable();
            $table->json('delivery_time')->nullable(); // translatable
            $table->json('features')->nullable(); // translatable array/repeater
            $table->boolean('is_featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_packages');
    }
};