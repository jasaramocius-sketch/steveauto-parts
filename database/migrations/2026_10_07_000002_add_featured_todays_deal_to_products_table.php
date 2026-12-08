<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Admin "Featured" / "Today's Deal" flags (product list toggles + product
    // form checkboxes). Drive the storefront Featured Products section and
    // the Today's Deal strip / page. Indexed: the storefront filters on them.
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'featured')) {
                $table->tinyInteger('featured')->default(0)->index('idx_products_featured');
            }
            if (!Schema::hasColumn('products', 'todays_deal')) {
                $table->tinyInteger('todays_deal')->default(0)->index('idx_products_todays_deal');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_featured');
            $table->dropIndex('idx_products_todays_deal');
            $table->dropColumn(['featured', 'todays_deal']);
        });
    }
};
