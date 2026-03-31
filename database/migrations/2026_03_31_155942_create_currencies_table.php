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
        Schema::create('currencies', function (Blueprint $table) {
            $table->string('code', 10)->primary(); // ISO 4217 code: EUR, USD, MAD…
            $table->string('name', 100);           // Display name: Euro, Dollar américain…
            $table->string('symbol', 20);          // Symbol: €, $, MAD…
            $table->enum('position', ['before', 'after'])->default('after'); // symbol position relative to amount
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};
