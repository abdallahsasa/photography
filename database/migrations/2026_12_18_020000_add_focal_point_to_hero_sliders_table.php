<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hero_sliders', function (Blueprint $table) {
            if (! Schema::hasColumn('hero_sliders', 'focal_point')) {
                $table->string('focal_point', 32)->default('center')->after('button_url');
            }
        });
    }

    public function down(): void
    {
        Schema::table('hero_sliders', function (Blueprint $table) {
            if (Schema::hasColumn('hero_sliders', 'focal_point')) {
                $table->dropColumn('focal_point');
            }
        });
    }
};
