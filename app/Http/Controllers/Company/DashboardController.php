<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $quotes = \App\Models\Quote::where('user_id', $userId)
            ->where('status', '!=', 'draft')
            ->get();

        $totalDocuments   = $quotes->count();
        $quotesEnAttente  = $quotes->whereIn('status', ['en_attente'])->count();
        $quotesRelances   = $quotes->whereIn('status', ['relance_1', 'relance_2'])->count();
        $quotesAcceptes   = $quotes->where('status', 'accepte')->count();
        $quotesSansSuite  = $quotes->whereIn('status', ['refuse', 'sans_suite'])->count();

        return view('company.dashboard', compact(
            'totalDocuments',
            'quotesEnAttente',
            'quotesRelances',
            'quotesAcceptes',
            'quotesSansSuite'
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
