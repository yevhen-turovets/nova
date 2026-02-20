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
        Schema::table('customisation_forms', function (Blueprint $table) {
            $table->json('json')->default(json_encode([]))->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customisation_forms', function (Blueprint $table) {
            $table->json('json')->nullable(false)->change();
        });
    }
};
