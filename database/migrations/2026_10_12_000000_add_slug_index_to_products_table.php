<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Index on products.slug — backs the admin "Search By: Slug" filter
     * (exact / prefix lookups). Idempotent so it's safe to run anywhere.
     */
    public function up(): void
    {
        $exists = collect(DB::select("SHOW INDEX FROM products WHERE Key_name = 'idx_products_slug'"))->isNotEmpty();
        if (!$exists) {
            DB::statement('ALTER TABLE products ADD INDEX idx_products_slug (slug)');
        }
    }

    public function down(): void
    {
        $exists = collect(DB::select("SHOW INDEX FROM products WHERE Key_name = 'idx_products_slug'"))->isNotEmpty();
        if ($exists) {
            DB::statement('ALTER TABLE products DROP INDEX idx_products_slug');
        }
    }
};
