<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Quote;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $quotes = Quote::where('user_id', $userId)
            ->where('status', '!=', 'draft')
            ->get();

        $invoices = Invoice::where('user_id', $userId)
            ->where('status', '!=', 'brouillon')
            ->get();

        $totalDocuments   = $quotes->count() + $invoices->count();

        // Quote stats
        $quotesEnAttente  = $quotes->whereIn('status', ['en_attente'])->count();
        $quotesRelances   = $quotes->whereIn('status', ['relance_1', 'relance_2'])->count();
        $quotesAcceptes   = $quotes->where('status', 'accepte')->count();
        $quotesSansSuite  = $quotes->whereIn('status', ['refuse', 'sans_suite'])->count();

        // Invoice stats
        $invoicesEnAttente = $invoices->where('status', 'en_attente')->count();
        $invoicesRelances  = $invoices->whereIn('status', ['relance_avant', 'relance_echeance', 'relance_apres'])->count();
        $invoicesPayees    = $invoices->where('status', 'payee')->count();
        $invoicesImpayees  = $invoices->whereIn('status', ['impayee', 'litige'])->count();

        // Recent documents (latest 5 of each)
        $recentQuotes   = Quote::where('user_id', $userId)->where('status', '!=', 'draft')->latest()->take(5)->get();
        $recentInvoices = Invoice::where('user_id', $userId)->where('status', '!=', 'brouillon')->latest()->take(5)->get();

        return view('company.dashboard', compact(
            'totalDocuments',
            'quotesEnAttente', 'quotesRelances', 'quotesAcceptes', 'quotesSansSuite',
            'invoicesEnAttente', 'invoicesRelances', 'invoicesPayees', 'invoicesImpayees',
            'recentQuotes', 'recentInvoices'
        ));
    }

    public function updateDescription(Request $request)
    {
        $request->validate([
            'description' => ['required', 'string', 'max:2000'],
        ]);

        $request->user()->update(['description' => $request->description]);

        return back()->with('description_saved', true);
    }
}
