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
        Schema::create('seller_transaction_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('system_name')->unique();
            $table->string('display_name');
            $table->string('description')->nullable();
            $table->timestamps();
        });


        Schema::table('seller_transactions', function (Blueprint $table) {
            $table->foreignId('status_id')->nullable()->constrained('seller_transaction_statuses')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('seller_transactions', function (Blueprint $table) {
            $table->dropForeign(['status_id']);
            $table->dropColumn('status_id');
        });

        Schema::dropIfExists('seller_transaction_statuses');
    }
};
