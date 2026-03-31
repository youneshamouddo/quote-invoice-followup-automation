<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Quote;
use Illuminate\Support\Facades\Log;
use WasenderApi\WasenderClient;
use WasenderApi\Exceptions\WasenderApiException;

class WhatsappService
{
    /**
     * Send a relance WhatsApp message for a given quote.
     * Returns 'sent', 'failed', or 'skipped' (no credentials).
     */
    public function sendRelance(Quote $quote, int $relance): string
    {
        $company = $quote->user;

        if (!$company->whatsapp_enabled || !$company->wasender_api_key) {
            return 'skipped';
        }

        if (empty($quote->client_phone)) {
            return 'skipped';
        }

        $message = $relance === 1 ? $quote->relance_1_message : $quote->relance_2_message;

        if (empty($message)) {
            return 'skipped';
        }

        $phone = $this->normalizePhone($quote->client_phone);

        try {
            $client = new WasenderClient($company->wasender_api_key);
            $client->sendText($phone, $message);

            return 'sent';
        } catch (WasenderApiException $e) {
            Log::error("WaSender failed for quote #{$quote->id} relance {$relance}: " . $e->getMessage());
            return 'failed';
        } catch (\Throwable $e) {
            Log::error("WaSender unexpected error for quote #{$quote->id}: " . $e->getMessage());
            return 'failed';
        }
    }

    /**
     * Send a relance WhatsApp message for a given invoice.
     * @param  string  $type  'avant' | 'echeance' | 'apres'
     * Returns 'sent', 'failed', or 'skipped' (no credentials).
     */
    public function sendInvoiceRelance(Invoice $invoice, string $type): string
    {
        $company = $invoice->user;

        if (!$company->whatsapp_enabled || !$company->wasender_api_key) {
            return 'skipped';
        }

        if (empty($invoice->client_phone)) {
            return 'skipped';
        }

        $message = $invoice->{"relance_{$type}_message"};

        if (empty($message)) {
            return 'skipped';
        }

        $phone = $this->normalizePhone($invoice->client_phone);

        try {
            $client = new WasenderClient($company->wasender_api_key);
            $client->sendText($phone, $message);

            return 'sent';
        } catch (WasenderApiException $e) {
            Log::error("WaSender failed for invoice #{$invoice->id} relance {$type}: " . $e->getMessage());
            return 'failed';
        } catch (\Throwable $e) {
            Log::error("WaSender unexpected error for invoice #{$invoice->id}: " . $e->getMessage());
            return 'failed';
        }
    }

    /**
     * Strip all non-digits (spaces, +, dashes) for WaSender format.
     */
    private function normalizePhone(string $phone): string
    {
        return preg_replace('/[^0-9]/', '', $phone);
    }
}
