<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('website_settings', 'exchange_rate_mode')) {
                $table->string('exchange_rate_mode', 20)->default('manual')->after('usd_exchange_rate_updated_at');
            }

            if (! Schema::hasColumn('website_settings', 'manual_usd_exchange_rate')) {
                $table->decimal('manual_usd_exchange_rate', 16, 4)->nullable()->after('exchange_rate_mode');
            }

            if (! Schema::hasColumn('website_settings', 'auto_usd_exchange_rate')) {
                $table->decimal('auto_usd_exchange_rate', 16, 4)->nullable()->after('manual_usd_exchange_rate');
            }

            if (! Schema::hasColumn('website_settings', 'exchange_rate_source')) {
                $table->string('exchange_rate_source', 32)->default('market')->after('auto_usd_exchange_rate');
            }

            if (! Schema::hasColumn('website_settings', 'exchange_rate_type')) {
                $table->string('exchange_rate_type', 16)->default('mid')->after('exchange_rate_source');
            }

            if (! Schema::hasColumn('website_settings', 'exchange_rate_update_frequency')) {
                $table->unsignedInteger('exchange_rate_update_frequency')->default(60)->after('exchange_rate_type');
            }

            if (! Schema::hasColumn('website_settings', 'exchange_rate_last_fetched_at')) {
                $table->timestamp('exchange_rate_last_fetched_at')->nullable()->after('exchange_rate_update_frequency');
            }

            if (! Schema::hasColumn('website_settings', 'exchange_rate_last_attempted_at')) {
                $table->timestamp('exchange_rate_last_attempted_at')->nullable()->after('exchange_rate_last_fetched_at');
            }

            if (! Schema::hasColumn('website_settings', 'exchange_rate_provider_timestamp')) {
                $table->timestamp('exchange_rate_provider_timestamp')->nullable()->after('exchange_rate_last_attempted_at');
            }

            if (! Schema::hasColumn('website_settings', 'exchange_rate_last_status')) {
                $table->string('exchange_rate_last_status', 32)->nullable()->after('exchange_rate_provider_timestamp');
            }

            if (! Schema::hasColumn('website_settings', 'exchange_rate_last_error')) {
                $table->text('exchange_rate_last_error')->nullable()->after('exchange_rate_last_status');
            }
        });

        // Non-destructively preserve existing manually configured exchange rates in manual mode
        if (Schema::hasColumn('website_settings', 'usd_exchange_rate') && Schema::hasColumn('website_settings', 'manual_usd_exchange_rate')) {
            DB::table('website_settings')
                ->whereNotNull('usd_exchange_rate')
                ->where('usd_exchange_rate', '>', 0)
                ->whereNull('manual_usd_exchange_rate')
                ->update([
                    'exchange_rate_mode' => 'manual',
                    'manual_usd_exchange_rate' => DB::raw('usd_exchange_rate'),
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('website_settings', function (Blueprint $table) {
            $columns = array_filter([
                'exchange_rate_mode',
                'manual_usd_exchange_rate',
                'auto_usd_exchange_rate',
                'exchange_rate_source',
                'exchange_rate_type',
                'exchange_rate_update_frequency',
                'exchange_rate_last_fetched_at',
                'exchange_rate_last_attempted_at',
                'exchange_rate_provider_timestamp',
                'exchange_rate_last_status',
                'exchange_rate_last_error',
            ], fn (string $col) => Schema::hasColumn('website_settings', $col));

            if (! empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};
