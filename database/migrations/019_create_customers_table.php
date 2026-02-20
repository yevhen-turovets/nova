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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('country');
            $table->string('city');
            $table->string('post_code');
            $table->enum('customer_type', ['guest', 'registered']);
            $table->decimal('total_spent', 10, 2)->default(0);
            $table->string('readable_id')->unique();
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade'); // Add brand_id column
            $table->string('phone_number')->nullable(); // Add phone_number column
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
        });

        Schema::dropIfExists('customers');
    }
};