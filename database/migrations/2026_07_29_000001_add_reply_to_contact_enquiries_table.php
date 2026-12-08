<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contact_enquiries', function (Blueprint $table) {
            $table->text('reply_message')->nullable()->after('message');
            $table->timestamp('replied_at')->nullable()->after('reply_message');
            $table->unsignedBigInteger('replied_by')->nullable()->after('replied_at');
        });

        if (DB::table('permissions')->where('name', 'reply_contact_enquiry')->doesntExist()) {
            DB::table('permissions')->insert([
                'name'       => 'reply_contact_enquiry',
                'section'    => 'website_setup',
                'guard_name' => 'web',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('permissions')->where('name', 'reply_contact_enquiry')->delete();

        Schema::table('contact_enquiries', function (Blueprint $table) {
            $table->dropColumn(['reply_message', 'replied_at', 'replied_by']);
        });
    }
};
