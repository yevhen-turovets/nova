<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price', 8, 2);
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            $table->text('long_description')->nullable();
            $table->text('short_description')->nullable();
            $table->string('icon')->nullable();
            $table->boolean('is_enabled')->default(true);
            $table->boolean('is_taxable')->default(false);
            $table->string('tax_class')->nullable();
            $table->string('sku')->unique()->nullable();
            $table->enum('stock_status', ['in_stock', 'out_of_stock', 'disabled', 'draft'])->default('draft');
            $table->boolean('limit_per_order')->default(false);
            $table->string('link')->nullable();
            $table->text('description')->nullable();
            $table->string('images')->nullable();
            $table->boolean('availability')->default(true);
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('tax_class_id')->nullable()->constrained('tax_classes')->onDelete('set null');
        });

        Schema::create('category_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('category_product');
        Schema::dropIfExists('products');
    }
};
