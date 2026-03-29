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
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->string('original_filename');
            $table->string('client_name')->nullable();
            $table->string('client_email')->nullable();
            $table->string('client_phone')->nullable();
            $table->text('products_summary')->nullable();
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->tinyInteger('relances_count')->default(1);
            $table->enum('status', [
                'draft',
                'en_attente',
                'relance_1',
                'relance_2',
                'accepte',
                'refuse',
                'sans_suite',
            ])->default('draft');
            $table->timestamp('relance_1_sent_at')->nullable();
            $table->timestamp('relance_2_sent_at')->nullable();
            $table->boolean('ocr_processed')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
