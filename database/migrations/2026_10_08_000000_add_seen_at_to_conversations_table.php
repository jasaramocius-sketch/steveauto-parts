<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // When each side last opened the conversation. A message shows as seen
    // (double tick) once the other side's *_seen_at is at or after it.
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            if (!Schema::hasColumn('conversations', 'sender_seen_at')) {
                $table->timestamp('sender_seen_at')->nullable();
            }
            if (!Schema::hasColumn('conversations', 'receiver_seen_at')) {
                $table->timestamp('receiver_seen_at')->nullable();
            }
        });
        // Existing conversations already marked viewed count as seen.
        DB::table('conversations')->where('sender_viewed', 1)->whereNull('sender_seen_at')->update(['sender_seen_at' => DB::raw('NOW()')]);
        DB::table('conversations')->where('receiver_viewed', 1)->whereNull('receiver_seen_at')->update(['receiver_seen_at' => DB::raw('NOW()')]);
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropColumn(['sender_seen_at', 'receiver_seen_at']);
        });
    }
};
