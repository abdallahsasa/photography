<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('package_addons')) {
            Schema::create('package_addons', function (Blueprint $table) {
                $table->id();
                $table->json('name');
                $table->json('description')->nullable();
                // Stored in OLD SYP (internal base currency), matching services.starting_price & service_packages.price
                $table->decimal('price', 10, 2);
                $table->boolean('supports_quantity')->default(false);
                $table->unsignedTinyInteger('max_quantity')->default(10);
                $table->boolean('is_active')->default(true);
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('package_addon_service_package')) {
            Schema::create('package_addon_service_package', function (Blueprint $table) {
                $table->id();
                $table->foreignId('package_addon_id')->constrained('package_addons')->cascadeOnDelete();
                $table->foreignId('service_package_id')->constrained('service_packages')->cascadeOnDelete();
                $table->timestamps();

                $table->unique(['package_addon_id', 'service_package_id'], 'pkg_addon_service_pkg_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('package_addon_service_package');
        Schema::dropIfExists('package_addons');
    }
};
