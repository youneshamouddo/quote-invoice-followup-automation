<?php

namespace App\Jobs;

use App\Models\Quote;
use App\Services\WhatsappService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendRelanceJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly Quote $quote,
        public readonly int   $relance, // 1 or 2
    ) {}

    public function handle(WhatsappService $whatsapp): void
    {
        $quote = $this->quote->fresh();

        if (!$quote) {
            return;
        }

        // Guard: don't re-send if already sent
        $sentAtField = "relance_{$this->relance}_sent_at";
        if ($quote->$sentAtField !== null) {
            return;
        }

        // Send WhatsApp
        $whatsappStatus = $whatsapp->sendRelance($quote, $this->relance);

        // Update quote
        $newStatus = $this->relance === 1 ? 'relance_1' : 'relance_2';

        $updates = [
            $sentAtField                              => now(),
            "relance_{$this->relance}_whatsapp_status" => $whatsappStatus === 'skipped' ? null : $whatsappStatus,
            'status'                                  => $newStatus,
        ];

        // If relance 1 was just sent and company configured 2 relances,
        // schedule relance 2 using company's relance_2_delay_days setting
        if ($this->relance === 1 && $quote->relances_count >= 2 && $quote->relance_2_scheduled_at === null) {
            $delay = max(1, (int) ($quote->user->relance_2_delay_days ?? 15));
            $updates['relance_2_scheduled_at'] = now()->addDays($delay);
        }

        $quote->update($updates);

        Log::info("Relance {$this->relance} sent for quote #{$quote->id}. WhatsApp: {$whatsappStatus}");
    }
}
