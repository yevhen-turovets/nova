<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('province')->nullable()->after('country');
            $table->string('billing_address_line1')->nullable()->after('post_code');
            $table->string('billing_address_line2')->nullable()->after('billing_address_line1');
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn(['province', 'billing_address_line1', 'billing_address_line2']);
        });
    }
};