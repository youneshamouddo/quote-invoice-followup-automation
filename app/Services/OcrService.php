<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser as PdfParser;

class OcrService
{
    private const OPENAI_ENDPOINT = 'https://api.openai.com/v1/chat/completions';

    private const EXTRACTION_PROMPT = <<<'PROMPT'
Tu es un assistant d'extraction de données. Analyse ce devis et extrais les informations suivantes en JSON strict.

Réponds UNIQUEMENT avec ce JSON, sans texte supplémentaire :
{
  "client_name": "nom de l'entreprise ou du client destinataire",
  "client_email": "adresse email du client",
  "client_phone": "numéro de téléphone du client",
  "products_summary": "résumé des produits/services proposés en 2-3 phrases (DOIT STRICTEMENT ÊTRE RÉDIGÉ EN FRANÇAIS même si le document est dans une autre langue)",
  "total_amount": 0.00,
  "currency": "EUR"
}

Si une information est introuvable, utilise null. Pour total_amount, retourne uniquement le nombre (ex: 1500.00). Pour currency, retourne le code ISO 4217 détecté sur le document (EUR, USD, MAD, GBP, CAD, CHF…). Si aucune devise n'est détectable, retourne "EUR".
PROMPT;

    private const INVOICE_EXTRACTION_PROMPT = <<<'PROMPT'
Tu es un assistant d'extraction de données. Analyse cette facture et extrais les informations suivantes en JSON strict.

Réponds UNIQUEMENT avec ce JSON, sans texte supplémentaire :
{
  "invoice_number": "numéro de la facture",
  "due_date": "date d'échéance au format YYYY-MM-DD",
  "client_name": "nom de l'entreprise ou du client destinataire",
  "client_email": "adresse email du client",
  "client_phone": "numéro de téléphone du client",
  "products_summary": "résumé des produits/services facturés en 2-3 phrases (DOIT STRICTEMENT ÊTRE RÉDIGÉ EN FRANÇAIS même si le document est dans une autre langue)",
  "total_amount": 0.00,
  "currency": "EUR"
}

Si une information est introuvable, utilise null. Pour total_amount, retourne uniquement le nombre (ex: 1500.00). Pour currency, retourne le code ISO 4217 détecté sur le document (EUR, USD, MAD, GBP, CAD, CHF…). Si aucune devise n'est détectable, retourne "EUR".
PROMPT;

    public function extract(string $filePath): array
    {
        return $this->run($filePath, self::EXTRACTION_PROMPT, 'quote');
    }

    public function extractInvoice(string $filePath): array
    {
        return $this->run($filePath, self::INVOICE_EXTRACTION_PROMPT, 'invoice');
    }

    private function run(string $filePath, string $prompt, string $type): array
    {
        $apiKey = Setting::get('openai_api_key');

        if (! $apiKey) {
            return $this->emptyResult($type);
        }

        try {
            $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
            $fullPath  = Storage::disk('public')->path($filePath);

            if ($extension === 'pdf') {
                return $this->extractFromPdf($fullPath, $apiKey, $prompt, $type);
            }

            return $this->extractFromImage($fullPath, $extension, $apiKey, $prompt, $type);
        } catch (\Exception $e) {
            Log::error('OCR extraction failed: ' . $e->getMessage());
            return $this->emptyResult($type);
        }
    }

    private function extractFromImage(string $fullPath, string $extension, string $apiKey, string $prompt, string $type): array
    {
        $mimeType = match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png'         => 'image/png',
            'webp'        => 'image/webp',
            default       => 'image/jpeg',
        };

        $base64 = base64_encode(file_get_contents($fullPath));

        $response = Http::withToken($apiKey)
            ->timeout(30)
            ->post(self::OPENAI_ENDPOINT, [
                'model'      => 'gpt-4o',
                'max_tokens' => 600,
                'messages'   => [
                    [
                        'role'    => 'user',
                        'content' => [
                            ['type' => 'text',      'text'      => $prompt],
                            ['type' => 'image_url', 'image_url' => ['url' => "data:{$mimeType};base64,{$base64}"]],
                        ],
                    ],
                ],
            ]);

        return $this->parseResponse($response, $type);
    }

    private function extractFromPdf(string $fullPath, string $apiKey, string $prompt, string $type): array
    {
        $parser = new PdfParser();
        $pdf    = $parser->parseFile($fullPath);
        $text   = $pdf->getText();

        if (empty(trim($text))) {
            return $this->emptyResult($type);
        }

        $fullPrompt = $prompt . "\n\nContenu du document :\n" . mb_substr($text, 0, 4000);

        $response = Http::withToken($apiKey)
            ->timeout(30)
            ->post(self::OPENAI_ENDPOINT, [
                'model'      => 'gpt-4o',
                'max_tokens' => 600,
                'messages'   => [
                    ['role' => 'user', 'content' => $fullPrompt],
                ],
            ]);

        return $this->parseResponse($response, $type);
    }

    private function parseResponse($response, string $type): array
    {
        if (! $response->successful()) {
            Log::error('OpenAI OCR error: ' . $response->body());
            return $this->emptyResult($type);
        }

        $content = $response->json('choices.0.message.content', '');
        $content = preg_replace('/^```json\s*|\s*```$/m', '', trim($content));

        $data = json_decode($content, true);

        if (! is_array($data)) {
            return $this->emptyResult($type);
        }

        $base = [
            'client_name'      => $data['client_name'] ?? null,
            'client_email'     => $data['client_email'] ?? null,
            'client_phone'     => $data['client_phone'] ?? null,
            'products_summary' => $data['products_summary'] ?? null,
            'total_amount'     => is_numeric($data['total_amount'] ?? null) ? (float) $data['total_amount'] : null,
            'currency'         => strtoupper(trim($data['currency'] ?? 'EUR')),
            'ocr_processed'    => true,
        ];

        if ($type === 'invoice') {
            $base['invoice_number'] = $data['invoice_number'] ?? null;
            $base['due_date']       = $data['due_date'] ?? null;
        }

        return $base;
    }

    private function emptyResult(string $type = 'quote'): array
    {
        $base = [
            'client_name'      => null,
            'client_email'     => null,
            'client_phone'     => null,
            'products_summary' => null,
            'total_amount'     => null,
            'currency'         => 'EUR',
            'ocr_processed'    => false,
        ];

        if ($type === 'invoice') {
            $base['invoice_number'] = null;
            $base['due_date']       = null;
        }

        return $base;
    }
}
