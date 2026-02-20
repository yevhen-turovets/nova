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
        Schema::table('brands', function (Blueprint $table) {
            if (!Schema::hasColumn('brands', 'org_type')) {
                $table->text('org_type')->nullable();
            }
            if (!Schema::hasColumn('brands', 'citizenship')) {
                $table->text('citizenship')->nullable();
            }
            if (!Schema::hasColumn('brands', 'tax_id')) {
                $table->text('tax_id')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            if (Schema::hasColumn('brands', 'org_type')) {
                $table->dropColumn('org_type');
            }
            if (Schema::hasColumn('brands', 'citizenship')) {
                $table->dropColumn('citizenship');
            }
            if (Schema::hasColumn('brands', 'tax_id')) {
                $table->dropColumn('tax_id');
            }
        });
    }
};