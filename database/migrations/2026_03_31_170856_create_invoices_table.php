<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('file_path');
            $table->string('original_filename');
            $table->string('invoice_number')->nullable();
            $table->date('due_date')->nullable();
            $table->string('client_name')->nullable();
            $table->string('client_email')->nullable();
            $table->string('client_phone')->nullable();
            $table->text('products_summary')->nullable();
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->string('currency', 10)->default('EUR');
            $table->tinyInteger('relances_count')->default(1);
            $table->enum('status', [
                'brouillon',
                'en_attente',
                'relance_1',
                'relance_2',
                'payee',
                'impayee',
                'litige',
            ])->default('brouillon');
            $table->text('relance_1_message')->nullable();
            $table->text('relance_2_message')->nullable();
            $table->timestamp('relance_1_scheduled_at')->nullable();
            $table->timestamp('relance_2_scheduled_at')->nullable();
            $table->timestamp('relance_1_sent_at')->nullable();
            $table->timestamp('relance_2_sent_at')->nullable();
            $table->string('relance_1_whatsapp_status')->nullable();
            $table->string('relance_2_whatsapp_status')->nullable();
            $table->boolean('ocr_processed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
