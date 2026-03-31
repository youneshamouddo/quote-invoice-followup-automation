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
        Schema::table('quotes', function (Blueprint $table) {
            $table->text('relance_1_message')->nullable()->after('relance_2_sent_at');
            $table->text('relance_2_message')->nullable()->after('relance_1_message');
            $table->timestamp('relance_1_scheduled_at')->nullable()->after('relance_2_message');
            $table->timestamp('relance_2_scheduled_at')->nullable()->after('relance_1_scheduled_at');
            $table->string('relance_1_whatsapp_status')->nullable()->after('relance_2_scheduled_at'); // pending|sent|failed
            $table->string('relance_2_whatsapp_status')->nullable()->after('relance_1_whatsapp_status');
        });
    }

    public function down(): void
    {
        Schema::table('quotes', function (Blueprint $table) {
            $table->dropColumn([
                'relance_1_message', 'relance_2_message',
                'relance_1_scheduled_at', 'relance_2_scheduled_at',
                'relance_1_whatsapp_status', 'relance_2_whatsapp_status',
            ]);
        });
    }
};
