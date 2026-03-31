<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quote extends Model
{
    protected $fillable = [
        'user_id',
        'file_path',
        'original_filename',
        'client_name',
        'client_email',
        'client_phone',
        'products_summary',
        'total_amount',
        'currency',
        'relances_count',
        'status',
        'relance_1_sent_at',
        'relance_2_sent_at',
        'relance_1_message',
        'relance_2_message',
        'relance_1_scheduled_at',
        'relance_2_scheduled_at',
        'relance_1_whatsapp_status',
        'relance_2_whatsapp_status',
        'ocr_processed',
    ];

    protected function casts(): array
    {
        return [
            'total_amount'           => 'decimal:2',
            'ocr_processed'          => 'boolean',
            'relance_1_sent_at'      => 'datetime',
            'relance_2_sent_at'      => 'datetime',
            'relance_1_scheduled_at' => 'datetime',
            'relance_2_scheduled_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            'draft'      => 'Brouillon',
            'en_attente' => 'En attente',
            'relance_1'  => 'Relancé',
            'relance_2'  => '2ème relance',
            'accepte'    => 'Accepté',
            'refuse'     => 'Refusé',
            'sans_suite' => 'Sans suite',
            default      => $status,
        };
    }

    public static function statusColor(string $status): string
    {
        return match ($status) {
            'draft'      => 'bg-gray-100 text-gray-500',
            'en_attente' => 'bg-amber-50 text-amber-600 border border-amber-200',
            'relance_1'  => 'bg-blue-50 text-blue-600 border border-blue-200',
            'relance_2'  => 'bg-purple-50 text-purple-600 border border-purple-200',
            'accepte'    => 'bg-vert-succes/10 text-vert-profond border border-vert-succes/20',
            'refuse'     => 'bg-red-50 text-red-600 border border-red-200',
            'sans_suite' => 'bg-gray-100 text-gray-500 border border-gray-200',
            default      => 'bg-gray-100 text-gray-500',
        };
    }
}
