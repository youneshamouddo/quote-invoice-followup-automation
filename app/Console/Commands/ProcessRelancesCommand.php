<?php

namespace App\Console\Commands;

use App\Jobs\SendInvoiceRelanceJob;
use App\Jobs\SendRelanceJob;
use App\Models\Invoice;
use App\Models\Quote;
use Illuminate\Console\Command;

class ProcessRelancesCommand extends Command
{
    protected $signature   = 'relance:process';
    protected $description = 'Dispatch relance jobs for all quotes and invoices whose scheduled time has passed.';

    public function handle(): void
    {
        $now = now();
        $dispatched = 0;

        // ── Quotes ────────────────────────────────────────────────────────────

        Quote::where('status', 'en_attente')
            ->whereNotNull('relance_1_scheduled_at')
            ->where('relance_1_scheduled_at', '<=', $now)
            ->whereNull('relance_1_sent_at')
            ->each(function (Quote $quote) use (&$dispatched) {
                SendRelanceJob::dispatch($quote, 1);
                $dispatched++;
            });

        Quote::where('status', 'relance_1')
            ->where('relances_count', '>=', 2)
            ->whereNotNull('relance_2_scheduled_at')
            ->where('relance_2_scheduled_at', '<=', $now)
            ->whereNull('relance_2_sent_at')
            ->each(function (Quote $quote) use (&$dispatched) {
                SendRelanceJob::dispatch($quote, 2);
                $dispatched++;
            });

        // ── Invoices — 3 relance types ────────────────────────────────────────

        foreach (['avant', 'echeance', 'apres'] as $type) {
            Invoice::where("relance_{$type}_enabled", true)
                ->whereNotNull("relance_{$type}_scheduled_at")
                ->where("relance_{$type}_scheduled_at", '<=', $now)
                ->whereNull("relance_{$type}_sent_at")
                ->whereNotIn('status', ['payee', 'litige'])
                ->each(function (Invoice $invoice) use ($type, &$dispatched) {
                    SendInvoiceRelanceJob::dispatch($invoice, $type);
                    $dispatched++;
                });
        }

        $this->info("Dispatched {$dispatched} relance job(s).");
    }
}
