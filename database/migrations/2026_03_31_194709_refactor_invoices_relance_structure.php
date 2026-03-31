<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn([
                'relances_count',
                'relance_1_message',
                'relance_2_message',
                'relance_1_scheduled_at',
                'relance_2_scheduled_at',
                'relance_1_sent_at',
                'relance_2_sent_at',
                'relance_1_whatsapp_status',
                'relance_2_whatsapp_status',
            ]);
        });

        \Illuminate\Support\Facades\DB::statement("ALTER TABLE invoices MODIFY COLUMN status ENUM(
            'brouillon','en_attente',
            'relance_avant','relance_echeance','relance_apres',
            'payee','impayee','litige'
        ) NOT NULL DEFAULT 'brouillon'");

        Schema::table('invoices', function (Blueprint $table) {
            $table->boolean('relance_avant_enabled')->default(false)->after('currency');
            $table->boolean('relance_echeance_enabled')->default(false)->after('relance_avant_enabled');
            $table->boolean('relance_apres_enabled')->default(false)->after('relance_echeance_enabled');
            $table->text('relance_avant_message')->nullable()->after('relance_apres_enabled');
            $table->text('relance_echeance_message')->nullable()->after('relance_avant_message');
            $table->text('relance_apres_message')->nullable()->after('relance_echeance_message');
            $table->timestamp('relance_avant_scheduled_at')->nullable()->after('relance_apres_message');
            $table->timestamp('relance_echeance_scheduled_at')->nullable()->after('relance_avant_scheduled_at');
            $table->timestamp('relance_apres_scheduled_at')->nullable()->after('relance_echeance_scheduled_at');
            $table->timestamp('relance_avant_sent_at')->nullable()->after('relance_apres_scheduled_at');
            $table->timestamp('relance_echeance_sent_at')->nullable()->after('relance_avant_sent_at');
            $table->timestamp('relance_apres_sent_at')->nullable()->after('relance_echeance_sent_at');
            $table->string('relance_avant_whatsapp_status')->nullable()->after('relance_apres_sent_at');
            $table->string('relance_echeance_whatsapp_status')->nullable()->after('relance_avant_whatsapp_status');
            $table->string('relance_apres_whatsapp_status')->nullable()->after('relance_echeance_whatsapp_status');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropColumn([
                'relance_avant_enabled','relance_echeance_enabled','relance_apres_enabled',
                'relance_avant_message','relance_echeance_message','relance_apres_message',
                'relance_avant_scheduled_at','relance_echeance_scheduled_at','relance_apres_scheduled_at',
                'relance_avant_sent_at','relance_echeance_sent_at','relance_apres_sent_at',
                'relance_avant_whatsapp_status','relance_echeance_whatsapp_status','relance_apres_whatsapp_status',
            ]);
        });

        \Illuminate\Support\Facades\DB::statement("ALTER TABLE invoices MODIFY COLUMN status ENUM(
            'brouillon','en_attente','relance_1','relance_2','payee','impayee','litige'
        ) NOT NULL DEFAULT 'brouillon'");

        Schema::table('invoices', function (Blueprint $table) {
            $table->tinyInteger('relances_count')->default(1)->after('currency');
            $table->text('relance_1_message')->nullable();
            $table->text('relance_2_message')->nullable();
            $table->timestamp('relance_1_scheduled_at')->nullable();
            $table->timestamp('relance_2_scheduled_at')->nullable();
            $table->timestamp('relance_1_sent_at')->nullable();
            $table->timestamp('relance_2_sent_at')->nullable();
            $table->string('relance_1_whatsapp_status')->nullable();
            $table->string('relance_2_whatsapp_status')->nullable();
        });
    }
};
