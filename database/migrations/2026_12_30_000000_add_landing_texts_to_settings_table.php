<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->text('client_description')->nullable();
            $table->text('client_promotion')->nullable();
            $table->text('platform_description')->nullable();
            $table->text('platform_promotion')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['client_description', 'client_promotion', 'platform_description', 'platform_promotion']);
        });
    }
};
