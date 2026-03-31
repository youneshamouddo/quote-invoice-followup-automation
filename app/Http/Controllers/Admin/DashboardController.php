<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ── KPIs ──────────────────────────────────────────────────────────────
        $totalCompanies      = User::where('role', 'company')->count();
        $whatsappActive      = User::where('role', 'company')->where('whatsapp_enabled', true)->whereNotNull('wasender_api_key')->count();
        $newThisMonth        = User::where('role', 'company')->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();

        $totalQuotes         = Quote::where('status', '!=', 'draft')->count();
        $totalAcceptes       = Quote::where('status', 'accepte')->count();
        $quoteRelancesSent   = Quote::whereNotNull('relance_1_sent_at')->count();

        $totalInvoices       = Invoice::where('status', '!=', 'brouillon')->count();
        $invoicesPaid        = Invoice::where('status', 'payee')->count();
        $invoicesUnpaid      = Invoice::whereIn('status', ['impayee', 'litige'])->count();
        $invoiceRelancesSent = Invoice::where(function ($q) {
            $q->whereNotNull('relance_avant_sent_at')
              ->orWhereNotNull('relance_echeance_sent_at')
              ->orWhereNotNull('relance_apres_sent_at');
        })->count();

        $totalRelancesSent   = $quoteRelancesSent + $invoiceRelancesSent;

        // ── Quotes by status (donut) ──────────────────────────────────────────
        $quotesByStatus = Quote::where('status', '!=', 'draft')
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // ── Invoices by status (donut) ────────────────────────────────────────
        $invoicesByStatus = Invoice::where('status', '!=', 'brouillon')
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // ── Companies registered last 7 months (bar) ─────────────────────────
        $companiesPerMonth = User::where('role', 'company')
            ->where('created_at', '>=', now()->subMonths(6)->startOfMonth())
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"), DB::raw('count(*) as total'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        // Fill missing months with 0
        $months = collect();
        for ($i = 6; $i >= 0; $i--) {
            $key = now()->subMonths($i)->format('Y-m');
            $months[$key] = $companiesPerMonth[$key] ?? 0;
        }

        // ── Relances sent last 7 months (quote relance_1_sent_at) ─────────────
        $quoteRelancesPerMonth = Quote::whereNotNull('relance_1_sent_at')
            ->where('relance_1_sent_at', '>=', now()->subMonths(6)->startOfMonth())
            ->select(DB::raw("DATE_FORMAT(relance_1_sent_at, '%Y-%m') as month"), DB::raw('count(*) as total'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $relancesPerMonth = collect();
        for ($i = 6; $i >= 0; $i--) {
            $key = now()->subMonths($i)->format('Y-m');
            $relancesPerMonth[$key] = $quoteRelancesPerMonth[$key] ?? 0;
        }

        // ── Invoice relances sent last 7 months (any of the 3 types) ─────────
        $invoiceRelancesPerMonthRaw = Invoice::where(function ($q) {
                $q->whereNotNull('relance_avant_sent_at')
                  ->orWhereNotNull('relance_echeance_sent_at')
                  ->orWhereNotNull('relance_apres_sent_at');
            })
            ->where(function ($q) {
                $q->where('relance_avant_sent_at', '>=', now()->subMonths(6)->startOfMonth())
                  ->orWhere('relance_echeance_sent_at', '>=', now()->subMonths(6)->startOfMonth())
                  ->orWhere('relance_apres_sent_at', '>=', now()->subMonths(6)->startOfMonth());
            })
            ->get()
            ->flatMap(function ($invoice) {
                $months = [];
                foreach (['relance_avant_sent_at', 'relance_echeance_sent_at', 'relance_apres_sent_at'] as $field) {
                    if ($invoice->$field) {
                        $months[] = $invoice->$field->format('Y-m');
                    }
                }
                return $months;
            })
            ->countBy()
            ->toArray();

        $invoiceRelancesPerMonth = collect();
        for ($i = 6; $i >= 0; $i--) {
            $key = now()->subMonths($i)->format('Y-m');
            $invoiceRelancesPerMonth[$key] = $invoiceRelancesPerMonthRaw[$key] ?? 0;
        }

        $recentCompanies = User::where('role', 'company')->latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalCompanies', 'whatsappActive', 'newThisMonth',
            'totalQuotes', 'totalAcceptes', 'quoteRelancesSent',
            'totalInvoices', 'invoicesPaid', 'invoicesUnpaid',
            'totalRelancesSent',
            'quotesByStatus', 'invoicesByStatus',
            'months', 'relancesPerMonth', 'invoiceRelancesPerMonth',
            'recentCompanies'
        ));
    }
}
