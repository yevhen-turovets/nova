<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('org_type')->nullable();
            $table->string('contact_number')->nullable(); // Added contact number field
            $table->string('admin_email')->nullable(); // Added admin email field
            $table->foreignId('admin_id')->nullable()->constrained('users');
            $table->string('citizenship')->nullable();
            $table->string('business_name');
            $table->text('business_description');
            $table->string('company_name')->nullable();
            $table->string('company_address')->nullable();
            $table->string('company_tax_id')->nullable();
            $table->string('country_of_incorporation')->nullable();
            $table->string('business_website')->nullable();
            $table->string('business_logo')->nullable();
            $table->string('theme_color');
            $table->string('acronym');
            $table->text('email_signature_template');
            $table->string('tax_id')->nullable();
            $table->foreignId('tax_class_id')->nullable()->constrained('tax_classes');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('brands');
    }
};