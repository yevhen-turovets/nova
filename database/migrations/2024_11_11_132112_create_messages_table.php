<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete(); // Link to orders
            $table->foreignId('customer_id')->nullable()->constrained()->cascadeOnDelete(); // Link to customers
            $table->foreignId('seller_id')->nullable()->constrained('sellers')->cascadeOnDelete(); // Link to sellers from users table
            $table->text('content'); // Message content
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
