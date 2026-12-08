<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Persistent slug cache used by the global vehicle (Year/Make/Model) filter
     * in SearchController::index(). Missing table caused a 500 on hero-banner
     * vehicle searches. Created idempotently so it is safe on all environments.
     */
    public function up(): void
    {
        if (Schema::hasTable('vehicle_slug_cache')) {
            return;
        }

        Schema::create('vehicle_slug_cache', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->char('filter_key', 32);
            $table->string('slug', 255)->charset('utf8mb4')->collation('utf8mb4_general_ci');
            $table->unique(['filter_key', 'slug'], 'uniq_filter_slug');
            $table->index('filter_key', 'idx_filter_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_slug_cache');
    }
};
