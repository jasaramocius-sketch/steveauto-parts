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
        Schema::create('contact_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 30)->nullable();
            $table->string('subject');
            $table->text('message');
            $table->string('ip_address', 45)->nullable();
            $table->boolean('mail_sent')->default(0);
            $table->boolean('viewed')->default(0);
            $table->timestamps();

            $table->index('viewed');
            $table->index('created_at');
        });

        // Staff permissions - Super Admin gets these implicitly via Gate::before
        foreach (['view_contact_enquiries', 'delete_contact_enquiry'] as $permission) {
            if (DB::table('permissions')->where('name', $permission)->doesntExist()) {
                DB::table('permissions')->insert([
                    'name'       => $permission,
                    'section'    => 'website_setup',
                    'guard_name' => 'web',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('permissions')->whereIn('name', ['view_contact_enquiries', 'delete_contact_enquiry'])->delete();
        Schema::dropIfExists('contact_enquiries');
    }
};
