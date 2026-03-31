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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedSmallInteger('relance_1_delay_days')->default(15)->after('whatsapp_enabled');
            $table->unsignedSmallInteger('relance_2_delay_days')->default(15)->after('relance_1_delay_days');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['relance_1_delay_days', 'relance_2_delay_days']);
        });
    }
};
