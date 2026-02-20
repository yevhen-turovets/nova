<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('influencer_name');
            $table->decimal('influencer_cut', 5, 2);
            $table->decimal('product_discount', 5, 2);
            $table->enum('status', ['draft', 'active', 'inactive']);
            $table->timestamps();
        });

        Schema::create('promo_code_category', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promo_code_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_code_category');
        Schema::dropIfExists('promo_codes');
    }
};