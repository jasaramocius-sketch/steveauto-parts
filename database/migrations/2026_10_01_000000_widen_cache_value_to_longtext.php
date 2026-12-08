<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // The categories table has grown to 21k+ rows, and caching the full
        // Category collection ('categories_by_id') now serializes past
        // mediumtext's 16,777,215-byte limit. MySQL silently truncates the
        // write, and every subsequent read fails to unserialize() the
        // truncated payload, 500ing the category/product pages. longtext
        // matches the sessions.payload column and has no practical size
        // ceiling (max_allowed_packet on this server is 512MB).
        Schema::table('cache', function ($table) {
            $table->longText('value')->change();
        });
    }

    public function down()
    {
        Schema::table('cache', function ($table) {
            $table->mediumText('value')->change();
        });
    }
};
