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
            $table->unsignedSmallInteger('invoice_relance_before_days')->default(3)->after('relance_2_delay_days');
            $table->unsignedSmallInteger('invoice_relance_after_days')->default(7)->after('invoice_relance_before_days');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['invoice_relance_before_days', 'invoice_relance_after_days']);
        });
    }
};
