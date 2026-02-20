<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customisation_forms', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('form_category', ['variation', 'login_details']);
            $table->enum('form_status', ['disabled', 'enabled', 'draft']);
            $table->json('json');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customisation_forms');
    }
};