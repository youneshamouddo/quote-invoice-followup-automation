<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Jobs\SendInvoiceRelanceJob;
use App\Models\Currency;
use App\Models\Invoice;
use App\Services\OcrService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::where('user_id', auth()->id())
            ->where('status', '!=', 'brouillon')
            ->latest()
            ->get();

        return view('company.invoices.index', compact('invoices'));
    }

    public function create()
    {
        return view('company.invoices.create');
    }

    public function store(Request $request, OcrService $ocr)
    {
        $request->validate([
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $file = $request->file('document');
        $path = $file->store('invoices/' . auth()->id(), 'public');

        $invoice = Invoice::create([
            'user_id'           => auth()->id(),
            'file_path'         => $path,
            'original_filename' => $file->getClientOriginalName(),
            'status'            => 'brouillon',
        ]);

        $extracted = $ocr->extractInvoice($path);
        $invoice->update($extracted);

        return redirect()->route('company.invoices.verify', $invoice);
    }

    public function verify(Invoice $invoice)
    {
        abort_unless($invoice->user_id === auth()->id() && $invoice->isDraft(), 403);

        $company = auth()->user();

        return view('company.invoices.verify', compact('invoice', 'company'));
    }

    public function confirm(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->user_id === auth()->id() && $invoice->isDraft(), 403);

        $validated = $request->validate([
            'invoice_number'          => ['nullable', 'string', 'max:100'],
            'due_date'                => ['nullable', 'date'],
            'client_name'             => ['required', 'string', 'max:255'],
            'client_email'            => ['required', 'email', 'max:255'],
            'client_phone'            => ['nullable', 'string', 'max:30'],
            'products_summary'        => ['nullable', 'string', 'max:2000'],
            'total_amount'            => ['nullable', 'numeric', 'min:0'],
            'relance_avant_enabled'   => ['boolean'],
            'relance_echeance_enabled'=> ['boolean'],
            'relance_apres_enabled'   => ['boolean'],
        ]);

        $company    = auth()->user();
        $beforeDays = max(1, (int) ($company->invoice_relance_before_days ?? 3));
        $afterDays  = max(1, (int) ($company->invoice_relance_after_days ?? 7));

        $dueDate = isset($validated['due_date']) && $validated['due_date']
            ? \Carbon\Carbon::parse($validated['due_date'])
            : null;

        // Booleans from checkboxes
        $avantEnabled    = $request->boolean('relance_avant_enabled');
        $echeanceEnabled = $request->boolean('relance_echeance_enabled');
        $apresEnabled    = $request->boolean('relance_apres_enabled');

        $updates = array_merge($validated, [
            'status'                  => 'en_attente',
            'relance_avant_enabled'   => $avantEnabled,
            'relance_echeance_enabled'=> $echeanceEnabled,
            'relance_apres_enabled'   => $apresEnabled,
        ]);

        // Auto-schedule based on due_date
        if ($dueDate) {
            $updates['relance_avant_scheduled_at']    = $avantEnabled    ? $dueDate->copy()->subDays($beforeDays) : null;
            $updates['relance_echeance_scheduled_at'] = $echeanceEnabled ? $dueDate->copy()->startOfDay()         : null;
            $updates['relance_apres_scheduled_at']    = $apresEnabled    ? $dueDate->copy()->addDays($afterDays)  : null;
        }

        $invoice->update($updates);

        return redirect()->route('company.invoices.show', $invoice)
            ->with('success', 'Facture enregistrée. Configurez vos messages de relance ci-dessous.');
    }

    public function show(Invoice $invoice)
    {
        abort_unless($invoice->user_id === auth()->id(), 403);
        abort_if($invoice->isDraft(), 404);

        // Auto-generate default messages if not yet set
        foreach (['avant', 'echeance', 'apres'] as $type) {
            $field = "relance_{$type}_message";
            $enabled = "relance_{$type}_enabled";
            if ($invoice->$enabled && empty($invoice->$field)) {
                $invoice->$field = $this->defaultMessage($invoice, $type);
            }
        }

        $isPdf      = str_ends_with(strtolower($invoice->file_path), '.pdf');
        $currencies = Currency::orderBy('code')->get();

        return view('company.invoices.show', compact('invoice', 'isPdf', 'currencies'));
    }

    public function updateRelanceConfig(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->user_id === auth()->id(), 403);

        $request->validate([
            'relance_avant_message'    => ['nullable', 'string'],
            'relance_echeance_message' => ['nullable', 'string'],
            'relance_apres_message'    => ['nullable', 'string'],
        ]);

        $invoice->update([
            'relance_avant_message'    => $request->relance_avant_message,
            'relance_echeance_message' => $request->relance_echeance_message,
            'relance_apres_message'    => $request->relance_apres_message,
        ]);

        return back()->with('config_saved', true);
    }

    public function updateClientInfo(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->user_id === auth()->id(), 403);

        $validated = $request->validate([
            'invoice_number'          => ['nullable', 'string', 'max:100'],
            'due_date'                => ['nullable', 'date'],
            'client_name'             => ['required', 'string', 'max:255'],
            'client_email'            => ['required', 'email', 'max:255'],
            'client_phone'            => ['nullable', 'string', 'max:30'],
            'products_summary'        => ['nullable', 'string', 'max:2000'],
            'total_amount'            => ['nullable', 'numeric', 'min:0'],
            'currency'                => ['nullable', 'string', 'max:10'],
            'relance_avant_enabled'   => ['boolean'],
            'relance_echeance_enabled'=> ['boolean'],
            'relance_apres_enabled'   => ['boolean'],
        ]);

        if (isset($validated['currency'])) {
            $validated['currency'] = strtoupper($validated['currency']);
        }

        $company    = auth()->user();
        $beforeDays = max(1, (int) ($company->invoice_relance_before_days ?? 3));
        $afterDays  = max(1, (int) ($company->invoice_relance_after_days ?? 7));

        $avantEnabled    = $request->boolean('relance_avant_enabled');
        $echeanceEnabled = $request->boolean('relance_echeance_enabled');
        $apresEnabled    = $request->boolean('relance_apres_enabled');

        $validated['relance_avant_enabled']    = $avantEnabled;
        $validated['relance_echeance_enabled'] = $echeanceEnabled;
        $validated['relance_apres_enabled']    = $apresEnabled;

        $dueDate = isset($validated['due_date']) && $validated['due_date']
            ? \Carbon\Carbon::parse($validated['due_date'])
            : null;

        // Recalculate scheduled_ats for unsent relances when due_date or enabled flags change
        if ($dueDate) {
            if ($avantEnabled && !$invoice->relance_avant_sent_at) {
                $validated['relance_avant_scheduled_at'] = $dueDate->copy()->subDays($beforeDays);
            }
            if ($echeanceEnabled && !$invoice->relance_echeance_sent_at) {
                $validated['relance_echeance_scheduled_at'] = $dueDate->copy()->startOfDay();
            }
            if ($apresEnabled && !$invoice->relance_apres_sent_at) {
                $validated['relance_apres_scheduled_at'] = $dueDate->copy()->addDays($afterDays);
            }
        }

        // If a relance was disabled, clear its scheduled_at (if not yet sent)
        if (!$avantEnabled && !$invoice->relance_avant_sent_at) {
            $validated['relance_avant_scheduled_at'] = null;
        }
        if (!$echeanceEnabled && !$invoice->relance_echeance_sent_at) {
            $validated['relance_echeance_scheduled_at'] = null;
        }
        if (!$apresEnabled && !$invoice->relance_apres_sent_at) {
            $validated['relance_apres_scheduled_at'] = null;
        }

        $invoice->update($validated);

        return back()->with('client_info_saved', true);
    }

    public function regenerateMessage(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->user_id === auth()->id(), 403);

        $type = $request->input('type', 'avant');
        abort_unless(in_array($type, ['avant', 'echeance', 'apres']), 400);

        $message = $this->defaultMessage($invoice->fresh(), $type);

        return response()->json(['message' => $message]);
    }

    public function sendRelanceNow(Request $request, Invoice $invoice, string $type)
    {
        abort_unless($invoice->user_id === auth()->id(), 403);
        abort_unless(in_array($type, ['avant', 'echeance', 'apres']), 400);

        $sentAtField = "relance_{$type}_sent_at";
        abort_if($invoice->$sentAtField !== null, 400);

        $messageField = "relance_{$type}_message";
        if ($request->filled($messageField)) {
            $invoice->update([$messageField => $request->$messageField]);
            $invoice->refresh();
        }

        SendInvoiceRelanceJob::dispatchSync($invoice, $type);

        return back()->with("relance_{$type}_sent", true);
    }

    public function updateStatus(Request $request, Invoice $invoice)
    {
        abort_unless($invoice->user_id === auth()->id(), 403);

        $request->validate([
            'status' => ['required', 'in:payee,impayee,litige'],
        ]);

        $invoice->update(['status' => $request->status]);

        return back()->with('success', 'Statut mis à jour.');
    }

    public function destroy(Invoice $invoice)
    {
        abort_unless($invoice->user_id === auth()->id(), 403);

        Storage::disk('public')->delete($invoice->file_path);
        $invoice->delete();

        return redirect()->route('company.invoices.index')->with('success', 'Facture supprimée.');
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────────

    private function defaultMessage(Invoice $invoice, string $type): string
    {
        $company     = $invoice->user;
        $companyName = $company->company_name ?? $company->name ?? '';
        $clientName  = $invoice->client_name ?? 'Madame/Monsieur';
        $invoiceRef  = $invoice->invoice_number ? " n° {$invoice->invoice_number}" : '';
        $dueStr      = $invoice->due_date ? $invoice->due_date->format('d/m/Y') : null;

        $body = "Bonjour {$clientName},\n\n";

        switch ($type) {
            case 'avant':
                $body .= "Nous vous contactons au sujet de la facture{$invoiceRef}";
                if ($dueStr) {
                    $body .= " dont l'échéance approche le {$dueStr}";
                }
                $body .= ".\n\n";
                if ($invoice->total_amount) {
                    $body .= "Montant à régler : " . $this->formatAmount($invoice->total_amount, $invoice->currency) . "\n\n";
                }
                $body .= "Afin de vous permettre d'organiser votre règlement, nous vous rappelons cette échéance à venir. N'hésitez pas à nous contacter si vous avez des questions.\n\n";
                break;

            case 'echeance':
                $body .= "Nous vous rappelons que la facture{$invoiceRef}";
                if ($dueStr) {
                    $body .= " arrive à échéance aujourd'hui, le {$dueStr}";
                }
                $body .= ".\n\n";
                if ($invoice->total_amount) {
                    $body .= "Montant dû : " . $this->formatAmount($invoice->total_amount, $invoice->currency) . "\n\n";
                }
                $body .= "Nous vous remercions de bien vouloir procéder au règlement aujourd'hui. Contactez-nous si vous avez besoin d'un arrangement.\n\n";
                break;

            case 'apres':
                $body .= "Malgré notre précédent rappel, la facture{$invoiceRef}";
                if ($dueStr) {
                    $body .= " échue le {$dueStr}";
                }
                $body .= " reste impayée à ce jour.\n\n";
                if ($invoice->total_amount) {
                    $body .= "Montant dû : " . $this->formatAmount($invoice->total_amount, $invoice->currency) . "\n\n";
                }
                $body .= "Sans règlement de votre part sous 48h, nous serons contraints de transmettre ce dossier à notre service contentieux. Nous restons disponibles pour trouver un arrangement à l'amiable.\n\n";
                break;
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
            return number_format($amount, 2, ',', ' ') . ' ' . $code;
        }

        return $curr->format($amount);
    }
}
