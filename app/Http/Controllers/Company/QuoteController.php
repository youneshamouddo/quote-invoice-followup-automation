<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Jobs\SendRelanceJob;
use App\Models\Currency;
use App\Models\Quote;
use App\Services\OcrService;
use App\Services\WhatsappService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuoteController extends Controller
{
    public function index()
    {
        $quotes = Quote::where('user_id', auth()->id())
            ->where('status', '!=', 'draft')
            ->latest()
            ->get();

        return view('company.quotes.index', compact('quotes'));
    }

    public function create()
    {
        return view('company.quotes.create');
    }

    public function store(Request $request, OcrService $ocr)
    {
        $request->validate([
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $file = $request->file('document');
        $path = $file->store('quotes/' . auth()->id(), 'public');

        $quote = Quote::create([
            'user_id'           => auth()->id(),
            'file_path'         => $path,
            'original_filename' => $file->getClientOriginalName(),
            'status'            => 'draft',
        ]);

        $extracted = $ocr->extract($path);
        $quote->update($extracted);

        return redirect()->route('company.quotes.verify', $quote);
    }

    public function verify(Quote $quote)
    {
        abort_unless($quote->user_id === auth()->id() && $quote->isDraft(), 403);

        return view('company.quotes.verify', compact('quote'));
    }

    public function confirm(Request $request, Quote $quote)
    {
        abort_unless($quote->user_id === auth()->id() && $quote->isDraft(), 403);

        $validated = $request->validate([
            'client_name'      => ['required', 'string', 'max:255'],
            'client_email'     => ['required', 'email', 'max:255'],
            'client_phone'     => ['nullable', 'string', 'max:30'],
            'products_summary' => ['nullable', 'string', 'max:2000'],
            'total_amount'     => ['nullable', 'numeric', 'min:0'],
            'relances_count'   => ['required', 'integer', 'in:1,2'],
        ]);

        $company = auth()->user();
        $delay1  = max(1, (int) ($company->relance_1_delay_days ?? 15));

        $quote->update(array_merge($validated, [
            'status'                 => 'en_attente',
            'relance_1_scheduled_at' => now()->addDays($delay1),
        ]));

        return redirect()->route('company.quotes.show', $quote)
            ->with('success', 'Devis enregistré. Configurez vos relances ci-dessous.');
    }

    public function show(Quote $quote)
    {
        abort_unless($quote->user_id === auth()->id(), 403);
        abort_if($quote->isDraft(), 404);

        // Auto-generate default messages if not yet set
        if (empty($quote->relance_1_message)) {
            $quote->relance_1_message = $this->defaultMessage($quote, 1);
        }
        if ($quote->relances_count >= 2 && empty($quote->relance_2_message)) {
            $quote->relance_2_message = $this->defaultMessage($quote, 2);
        }

        $isPdf      = str_ends_with(strtolower($quote->file_path), '.pdf');
        $currencies = Currency::orderBy('code')->get();

        return view('company.quotes.show', compact('quote', 'isPdf', 'currencies'));
    }

    public function updateRelanceConfig(Request $request, Quote $quote)
    {
        abort_unless($quote->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'relance_1_message' => ['required', 'string'],
            'relance_2_message' => ['nullable', 'string'],
        ]);

        $updates = ['relance_1_message' => $validated['relance_1_message']];

        if ($quote->relances_count >= 2) {
            $updates['relance_2_message'] = $validated['relance_2_message'] ?? null;
        }

        $quote->update($updates);

        return back()->with('config_saved', true);
    }

    public function sendRelanceNow(Request $request, Quote $quote, int $relance)
    {
        abort_unless($quote->user_id === auth()->id(), 403);
        abort_unless(in_array($relance, [1, 2]), 400);

        $sentAtField = "relance_{$relance}_sent_at";
        abort_if($quote->$sentAtField !== null, 400);

        // Save message if provided
        $messageField = "relance_{$relance}_message";
        if ($request->filled($messageField)) {
            $quote->update([$messageField => $request->$messageField]);
            $quote->refresh();
        }

        // Dispatch immediately (sync if no queue configured)
        SendRelanceJob::dispatchSync($quote, $relance);

        $quote->refresh();

        return back()->with("relance_{$relance}_sent", true);
    }

    public function updateClientInfo(Request $request, Quote $quote)
    {
        abort_unless($quote->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'client_name'      => ['required', 'string', 'max:255'],
            'client_email'     => ['required', 'email', 'max:255'],
            'client_phone'     => ['nullable', 'string', 'max:30'],
            'products_summary' => ['nullable', 'string', 'max:2000'],
            'total_amount'     => ['nullable', 'numeric', 'min:0'],
            'currency'         => ['nullable', 'string', 'max:10'],
            'relances_count'   => ['required', 'integer', 'in:1,2'],
        ]);

        if (isset($validated['currency'])) {
            $validated['currency'] = strtoupper($validated['currency']);
        }

        $quote->update($validated);

        return back()->with('client_info_saved', true);
    }

    public function regenerateMessage(Request $request, Quote $quote)
    {
        abort_unless($quote->user_id === auth()->id(), 403);

        $relance = (int) $request->input('relance', 1);
        abort_unless(in_array($relance, [1, 2]), 400);

        $message = $this->defaultMessage($quote->fresh(), $relance);

        return response()->json(['message' => $message]);
    }

    public function updateStatus(Request $request, Quote $quote)
    {
        abort_unless($quote->user_id === auth()->id(), 403);

        $request->validate([
            'status' => ['required', 'in:accepte,refuse,sans_suite'],
        ]);

        $quote->update(['status' => $request->status]);

        return back()->with('success', 'Statut mis à jour.');
    }

    public function destroy(Quote $quote)
    {
        abort_unless($quote->user_id === auth()->id(), 403);

        Storage::disk('public')->delete($quote->file_path);
        $quote->delete();

        return redirect()->route('company.quotes.index')->with('success', 'Devis supprimé.');
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────────

    private function defaultMessage(Quote $quote, int $relance): string
    {
        $company     = $quote->user;
        $companyName = $company->company_name ?? $company->name ?? '';
        $clientName  = $quote->client_name ?? 'Madame/Monsieur';
        $description = $company->description ?? '';

        $body = "Bonjour {$clientName},\n\n";

        if ($relance === 1) {
            $body .= "Nous revenons vers vous suite au devis que nous vous avons transmis récemment et souhaitions savoir si vous avez eu l'occasion d'en prendre connaissance.\n\n";

            if ($quote->products_summary) {
                $body .= "Rappel de notre offre : {$quote->products_summary}\n\n";
            }

            if ($quote->total_amount) {
                $body .= "Montant : " . $this->formatAmount($quote->total_amount, $quote->currency) . "\n\n";
            }

            if ($description) {
                $body .= "Comme vous le savez, {$description}\n\n";
            }

            $body .= "Afin de faciliter votre décision, nous sommes ouverts à discuter des modalités de cette offre et à l'adapter à votre situation. N'hésitez pas à nous faire part de vos questions ou remarques.\n\n";

        } else {
            $body .= "Nous nous permettons de vous recontacter suite à notre précédent message resté sans réponse concernant notre devis.\n\n";

            if ($quote->products_summary) {
                $body .= "Offre concernée : {$quote->products_summary}\n\n";
            }

            if ($quote->total_amount) {
                $original   = (float) $quote->total_amount;
                $discounted = $original * 0.90;
                $body .= "Montant initial : " . $this->formatAmount($original, $quote->currency) . "\n";
                $body .= "Offre spéciale : nous vous proposons une réduction de 10%, soit " . $this->formatAmount($discounted, $quote->currency) . " pour faciliter votre décision.\n\n";
            } else {
                $body .= "Pour vous encourager à avancer, nous vous proposons une offre préférentielle valable pour une durée limitée.\n\n";
            }

            $body .= "Cette offre est valable sous réserve de votre confirmation rapide. N'hésitez pas à nous contacter directement pour en discuter.\n\n";
        }

        $body .= "Cordialement,\n{$companyName}";

        return $body;
    }

    private function formatAmount(float $amount, ?string $currencyCode): string
    {
        static $currencyMap = null;
        if ($currencyMap === null) {
            $currencyMap = Currency::all()->keyBy('code');
        }

        $code = strtoupper($currencyCode ?? 'EUR');
        $curr = $currencyMap->get($code);

        if (!$curr) {
            // Unknown currency — just append the code
            return number_format($amount, 2, ',', ' ') . ' ' . $code;
        }

        return $curr->format($amount);
    }
}
