<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * FULLTEXT index on products.name — required by the admin product search
     * (applyProductSearch uses MATCH(name) AGAINST(...)). Without it MySQL throws
     * error 1191 and search breaks. Idempotent so it's safe to run anywhere.
     */
    public function up(): void
    {
        $exists = collect(DB::select("SHOW INDEX FROM products WHERE Key_name = 'ft_prod_name'"))->isNotEmpty();
        if (!$exists) {
            DB::statement('ALTER TABLE products ADD FULLTEXT INDEX ft_prod_name (name)');
        }
    }

    public function down(): void
    {
        $exists = collect(DB::select("SHOW INDEX FROM products WHERE Key_name = 'ft_prod_name'"))->isNotEmpty();
        if ($exists) {
            DB::statement('ALTER TABLE products DROP INDEX ft_prod_name');
        }
    }
};
