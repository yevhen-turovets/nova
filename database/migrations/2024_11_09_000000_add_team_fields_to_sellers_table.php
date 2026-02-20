<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sellers', function (Blueprint $table) {
            $table->boolean('owns_team')->default(false)->after('telegram_username');
            $table->string('team_name')->nullable()->after('owns_team');
            $table->foreignId('works_for_supplier_id')->nullable()->constrained('sellers')->after('team_name');
        });
    }

    public function down(): void
    {
        Schema::table('sellers', function (Blueprint $table) {
            $table->dropColumn(['owns_team', 'team_name', 'works_for_supplier_id']);
        });
    }
};