<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Invoice extends Model
{
    protected $fillable = [
        'user_id',
        'file_path',
        'original_filename',
        'invoice_number',
        'due_date',
        'client_name',
        'client_email',
        'client_phone',
        'products_summary',
        'total_amount',
        'currency',
        'status',
        'relance_avant_enabled',
        'relance_echeance_enabled',
        'relance_apres_enabled',
        'relance_avant_message',
        'relance_echeance_message',
        'relance_apres_message',
        'relance_avant_scheduled_at',
        'relance_echeance_scheduled_at',
        'relance_apres_scheduled_at',
        'relance_avant_sent_at',
        'relance_echeance_sent_at',
        'relance_apres_sent_at',
        'relance_avant_whatsapp_status',
        'relance_echeance_whatsapp_status',
        'relance_apres_whatsapp_status',
        'ocr_processed',
    ];

    protected function casts(): array
    {
        return [
            'total_amount'               => 'decimal:2',
            'ocr_processed'              => 'boolean',
            'due_date'                   => 'date',
            'relance_avant_enabled'      => 'boolean',
            'relance_echeance_enabled'   => 'boolean',
            'relance_apres_enabled'      => 'boolean',
            'relance_avant_scheduled_at'    => 'datetime',
            'relance_echeance_scheduled_at' => 'datetime',
            'relance_apres_scheduled_at'    => 'datetime',
            'relance_avant_sent_at'         => 'datetime',
            'relance_echeance_sent_at'      => 'datetime',
            'relance_apres_sent_at'         => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isDraft(): bool
    {
        return $this->status === 'brouillon';
    }

    /** Returns the 3 relance types that are enabled on this invoice */
    public function enabledRelanceTypes(): array
    {
        $types = [];
        if ($this->relance_avant_enabled)    $types[] = 'avant';
        if ($this->relance_echeance_enabled) $types[] = 'echeance';
        if ($this->relance_apres_enabled)    $types[] = 'apres';
        return $types;
    }

    public static function relanceLabel(string $type): string
    {
        return match ($type) {
            'avant'    => 'Avant échéance',
            'echeance' => 'À l\'échéance',
            'apres'    => 'Après échéance',
            default    => $type,
        };
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            'brouillon'       => 'Brouillon',
            'en_attente'      => 'En attente',
            'relance_avant'   => 'Relancé (avant)',
            'relance_echeance'=> 'Relancé (échéance)',
            'relance_apres'   => 'Relancé (après)',
            'payee'           => 'Payée',
            'impayee'         => 'Impayée',
            'litige'          => 'Litige',
            default           => $status,
        };
    }

    public static function statusColor(string $status): string
    {
        return match ($status) {
            'brouillon'       => 'bg-gray-100 text-gray-500',
            'en_attente'      => 'bg-amber-50 text-amber-600 border border-amber-200',
            'relance_avant'   => 'bg-blue-50 text-blue-600 border border-blue-200',
            'relance_echeance'=> 'bg-purple-50 text-purple-600 border border-purple-200',
            'relance_apres'   => 'bg-orange-50 text-orange-600 border border-orange-200',
            'payee'           => 'bg-vert-succes/10 text-vert-profond border border-vert-succes/20',
            'impayee'         => 'bg-red-50 text-red-600 border border-red-200',
            'litige'          => 'bg-rose-50 text-rose-600 border border-rose-200',
            default           => 'bg-gray-100 text-gray-500',
        };
    }
}
