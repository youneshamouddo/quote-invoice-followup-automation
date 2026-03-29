<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use App\Services\OcrService;
use Illuminate\Http\Request;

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

        // Create draft record
        $quote = Quote::create([
            'user_id'           => auth()->id(),
            'file_path'         => $path,
            'original_filename' => $file->getClientOriginalName(),
            'status'            => 'draft',
        ]);

        // Run OCR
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

        $quote->update(array_merge($validated, ['status' => 'en_attente']));

        return redirect()->route('company.quotes.index')
            ->with('success', 'Devis enregistré avec succès.');
    }

    public function updateStatus(Request $request, Quote $quote)
    {
        abort_unless($quote->user_id === auth()->id(), 403);

        $request->validate([
            'status' => ['required', 'in:accepte,refuse'],
        ]);

        $quote->update(['status' => $request->status]);

        return back()->with('success', 'Statut mis à jour.');
    }

    public function destroy(Quote $quote)
    {
        abort_unless($quote->user_id === auth()->id(), 403);

        \Illuminate\Support\Facades\Storage::disk('public')->delete($quote->file_path);
        $quote->delete();

        return back()->with('success', 'Devis supprimé.');
    }
}
