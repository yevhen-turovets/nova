<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('seller_payout_settings', function (Blueprint $table) {
            $table->string('payout_destination')->nullable()->change();
            $table->string('crypto_name')->nullable();
            $table->string('swift_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seller_payout_settings', function (Blueprint $table) {
            $table->string('payout_destination')->nullable(false)->change();
            $table->dropColumn('crypto_name');
            $table->dropColumn('swift_code');
        });
    }
};
