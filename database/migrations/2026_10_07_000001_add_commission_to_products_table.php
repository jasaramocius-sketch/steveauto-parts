<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Per-product commission (%) added on top of unit_price on the storefront,
    // in the cart and in orders — see apply_commission() in app/Http/Helpers.php.
    // Editable from the admin product list; every product starts at 10%.
    public function up(): void
    {
        if (!Schema::hasColumn('products', 'commission')) {
            Schema::table('products', function (Blueprint $table) {
                $table->decimal('commission', 5, 2)->default(10.00);
            });
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('commission');
        });
    }
};
