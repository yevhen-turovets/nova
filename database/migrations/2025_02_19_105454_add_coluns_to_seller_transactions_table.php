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
        Schema::table('seller_transactions', function (Blueprint $table) {
            $table->string('currency', 10)->default('USD');
            $table->string('payout_type')->default('paypal')->checkIn(['paypal', 'crypto', 'swift']);
            $table->string('payout_destination')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('processed_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seller_transactions', function (Blueprint $table) {
            $table->dropColumn('currency');
            $table->dropColumn('payout_type');
            $table->dropColumn('payout_destination');
            $table->dropColumn('admin_notes');
            $table->dropColumn('processed_at');
        });
    }
};
