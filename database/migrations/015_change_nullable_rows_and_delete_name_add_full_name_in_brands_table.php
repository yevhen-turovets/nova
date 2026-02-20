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
            if (Schema::hasColumn('brands', 'name')) {
                $table->dropColumn('name');
            }
            if (Schema::hasColumn('brands', 'email_signature_template')) {
                $table->text('email_signature_template')->nullable()->change();
            }
            if (Schema::hasColumn('brands', 'business_description')) {
                $table->text('business_description')->nullable()->change();
            }
            if (Schema::hasColumn('brands', 'theme_color')) {
                $table->string('theme_color')->nullable()->change();
            }
            $table->string('full_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('brands', function (Blueprint $table) {
            if (Schema::hasColumn('brands', 'email_signature_template')) {
                $table->text('email_signature_template')->nullable(false)->change();
            }
            if (Schema::hasColumn('brands', 'business_description')) {
                $table->text('business_description')->nullable(false)->change();
            }
            if (Schema::hasColumn('brands', 'theme_color')) {
                $table->string('theme_color')->nullable(false)->change();
            }
            $table->string('name')->nullable();
            if (Schema::hasColumn('brands', 'full_name')) {
                $table->dropColumn('full_name');
            }
         });
    }
};
