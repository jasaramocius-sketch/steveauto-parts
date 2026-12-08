<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Category image fields used by the storefront (featured categories, all
    // categories page, home category tiles, category menu). Values are either an
    // Upload id (admin upload) or an s3:// product image path — render them with
    // product_asset(), which handles both.
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            foreach (['banner', 'icon', 'cover_image'] as $column) {
                if (!Schema::hasColumn('categories', $column)) {
                    $table->string($column, 255)->nullable();
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['banner', 'icon', 'cover_image']);
        });
    }
};
