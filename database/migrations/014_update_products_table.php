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
            // Видалення непотрібних полів
            $table->dropColumn(['is_enabled', 'description', 'images', 'availability']);

            // Зміна поля sku на обов'язкове
            $table->string('sku')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Повернення видалених полів
            $table->boolean('is_enabled')->default(true);
            $table->text('description')->nullable();
            $table->string('images')->nullable();
            $table->boolean('availability')->default(true);

            // Повернення nullable для поля sku
            $table->string('sku')->unique()->nullable()->change();
        });
    }
};
