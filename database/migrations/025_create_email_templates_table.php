<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('email_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('active')->default(true);
            $table->foreignId('parent_template_id')->nullable()->constrained('email_templates');
            $table->string('email_subject')->nullable();
            $table->string('email_bcc')->nullable();
            $table->string('email_attachments')->nullable();
            $table->foreignId('assign_order_status_id')->nullable()->constrained('order_statuses');
            $table->json('custom_restriction')->nullable();
            $table->text('html_heading')->nullable();
            $table->text('html_main_section')->nullable();
            $table->text('html_bottom_section')->nullable();
            $table->timestamps();
        });

        Schema::create('email_template_category', function (Blueprint $table) {
            $table->id();
            $table->foreignId('email_template_id')->constrained('email_templates')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
        });

        Schema::create('email_template_product', function (Blueprint $table) {
            $table->id();
            $table->foreignId('email_template_id')->constrained('email_templates')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_template_product');
        Schema::dropIfExists('email_template_category');
        Schema::dropIfExists('email_templates');
    }
};
