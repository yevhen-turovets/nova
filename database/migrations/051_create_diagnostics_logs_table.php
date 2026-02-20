<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diagnostics_logs', function (Blueprint $table) {
            $table->id();
            $table->timestamp('created_on')->useCurrent();
            $table->enum('level', ['fatal', 'error', 'vip', 'info', 'verbose']);
            $table->string('author_service');
            $table->string('short_message');
            $table->text('full_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnostics_logs');
    }
};