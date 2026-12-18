<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('website_settings', 'usd_exchange_rate')) {
                $table->decimal('usd_exchange_rate', 16, 4)->nullable()->after('is_coming_soon');
            }

            if (! Schema::hasColumn('website_settings', 'usd_exchange_rate_updated_at')) {
                $table->timestamp('usd_exchange_rate_updated_at')->nullable()->after('usd_exchange_rate');
            }
        });
    }

    public function down(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $columns = array_filter(
                ['usd_exchange_rate', 'usd_exchange_rate_updated_at'],
                fn (string $col) => Schema::hasColumn('website_settings', $col)
            );

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
