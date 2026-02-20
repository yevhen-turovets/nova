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
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'long_description')) {
                $table->text('long_description')->nullable()->change();
            }
            if (Schema::hasColumn('products', 'short_description')) {
                $table->text('short_description')->nullable()->change();
            }
            if (Schema::hasColumn('products', 'limit_per_order')) {
                $table->boolean('limit_per_order')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'long_description')) {
                $table->text('long_description')->nullable(false)->change();
            }
            if (Schema::hasColumn('products', 'short_description')) {
                $table->text('short_description')->nullable(false)->change();
            }
            if (Schema::hasColumn('products', 'limit_per_order')) {
                $table->boolean('limit_per_order')->nullable(false)->change();
            }
        });
    }
};
