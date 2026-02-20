<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('email_templates', function (Blueprint $table) {
            $table->dropForeign(['parent_template_id']);

            $table->renameColumn('parent_template_id', 'parent_id');
        });

        Schema::table('email_templates', function (Blueprint $table) {
            $table->foreign('parent_id')->references('id')->on('email_templates')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('email_templates', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);

            $table->renameColumn('parent_id', 'parent_template_id');
        });

        Schema::table('email_templates', function (Blueprint $table) {
            $table->foreign('parent_template_id')->references('id')->on('email_templates')->onDelete('cascade');
        });
    }
};
