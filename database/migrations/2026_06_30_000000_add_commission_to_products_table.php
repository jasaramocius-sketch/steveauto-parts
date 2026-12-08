<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add a commission column to products. Stored as a percentage value
     * (e.g. 10.00 = 10%). Defaults to 10 for every product.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'commission')) {
                $table->decimal('commission', 8, 2)->default(10)->after('unit_price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'commission')) {
                $table->dropColumn('commission');
            }
        });
    }
};
