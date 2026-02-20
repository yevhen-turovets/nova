<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_providers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::table('brands', function (Blueprint $table) {
            $table->foreignId('payment_provider_id')->nullable()->constrained('payment_providers');
        });
    }

    public function down(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->dropForeign(['payment_provider_id']);
            $table->dropColumn('payment_provider_id');
        });

        Schema::dropIfExists('payment_providers');
    }
};