<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCompanies  = User::where('role', 'company')->count();
        $recentCompanies = User::where('role', 'company')->latest()->take(8)->get();

        $totalQuotes    = Quote::where('status', '!=', 'draft')->count();
        $totalRelances  = Quote::whereIn('status', ['relance_1', 'relance_2'])->count();
        $totalAcceptes  = Quote::where('status', 'accepte')->count();

        return view('admin.dashboard', compact(
            'totalCompanies',
            'recentCompanies',
            'totalQuotes',
            'totalRelances',
            'totalAcceptes'
        ));
    }
}
