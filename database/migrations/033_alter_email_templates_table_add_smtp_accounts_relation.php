<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ensure smtp_accounts table exists before adding foreign key
        if (Schema::hasTable('smtp_accounts')) {
            Schema::table('email_templates', function (Blueprint $table) {
                $table->foreignId('smtp_account_id')->constrained('smtp_accounts');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('email_templates', function (Blueprint $table) {
            $table->dropForeign(['smtp_account_id']);
        });
    }
};