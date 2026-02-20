<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ensure payment_providers table exists before adding foreign key
        if (Schema::hasTable('payment_providers')) {
            Schema::table('payment_methods', function (Blueprint $table) {
                $table->foreign('payment_provider_id')->references('id')->on('payment_providers');
            });
        }
    }

    public function down(): void
    {
        Schema::table('payment_methods', function (Blueprint $table) {
            $table->dropForeign(['payment_provider_id']);
        });
    }
};