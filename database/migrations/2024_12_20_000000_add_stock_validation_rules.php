<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stocks', function (Blueprint $table) {
            // No schema changes needed, validation will be handled in the model
        });
    }

    public function down(): void
    {
        // No schema changes to revert
    }
};