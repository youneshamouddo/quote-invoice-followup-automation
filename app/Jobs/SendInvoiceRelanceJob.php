<?php

namespace App\Jobs;

use App\Models\Invoice;
use App\Services\WhatsappService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendInvoiceRelanceJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @param  string  $type  'avant' | 'echeance' | 'apres'
     */
    public function __construct(
        public readonly Invoice $invoice,
        public readonly string  $type,
    ) {}

    public function handle(WhatsappService $whatsapp): void
    {
        $invoice = $this->invoice->fresh();

        if (!$invoice) {
            return;
        }

        $sentAtField = "relance_{$this->type}_sent_at";

        // Guard: don't re-send if already sent
        if ($invoice->$sentAtField !== null) {
            return;
        }

        $whatsappStatus = $whatsapp->sendInvoiceRelance($invoice, $this->type);

        $newStatus = "relance_{$this->type}";

        $invoice->update([
            $sentAtField                                    => now(),
            "relance_{$this->type}_whatsapp_status"         => $whatsappStatus === 'skipped' ? null : $whatsappStatus,
            'status'                                        => $newStatus,
        ]);

        Log::info("Invoice relance '{$this->type}' sent for invoice #{$invoice->id}. WhatsApp: {$whatsappStatus}");
    }
}
