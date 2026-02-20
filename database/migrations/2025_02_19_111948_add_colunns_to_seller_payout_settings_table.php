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
        Schema::table('seller_payout_settings', function (Blueprint $table) {
            $table->string('payout_type')->default('paypal')->checkIn(['paypal', 'crypto', 'swift']);
            $table->string('payout_destination');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seller_payout_settings', function (Blueprint $table) {
            $table->dropColumn('payout_type');
            $table->dropColumn('payout_destination');
        });
    }
};
