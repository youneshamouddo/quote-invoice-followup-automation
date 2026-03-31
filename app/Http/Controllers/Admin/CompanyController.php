<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = User::where('role', 'company')
            ->withCount([
                'quotes as total_quotes'    => fn ($q) => $q->where('status', '!=', 'draft'),
                'quotes as accepted_quotes' => fn ($q) => $q->where('status', 'accepte'),
                'quotes as pending_quotes'  => fn ($q) => $q->where('status', 'en_attente'),
                'invoices as total_invoices'  => fn ($q) => $q->where('status', '!=', 'brouillon'),
                'invoices as paid_invoices'   => fn ($q) => $q->where('status', 'payee'),
                'invoices as unpaid_invoices' => fn ($q) => $q->whereIn('status', ['impayee', 'litige']),
            ])
            ->latest()
            ->get();

        return view('admin.companies.index', compact('companies'));
    }

    public function edit(User $company)
    {
        abort_unless($company->role === 'company', 404);
        return view('admin.companies.edit', compact('company'));
    }

    public function update(Request $request, User $company)
    {
        abort_unless($company->role === 'company', 404);

        $validated = $request->validate([
            'company_name'    => ['required', 'string', 'max:255'],
            'email'           => ['required', 'email', 'unique:users,email,' . $company->id],
            'phone'           => ['nullable', 'string', 'max:30'],
            'niche'           => ['nullable', 'string', 'max:255'],
            'description'     => ['nullable', 'string', 'max:2000'],
            'wasender_api_key' => ['nullable', 'string'],
            'logo'            => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        } else {
            unset($validated['logo']);
        }

        $validated['whatsapp_enabled'] = $request->boolean('whatsapp_enabled');

        if (empty($validated['wasender_api_key'])) {
            unset($validated['wasender_api_key']);
        }

        $company->update($validated);

        return redirect()->route('admin.companies.index')
            ->with('success', 'Entreprise mise à jour.');
    }

    public function toggleStatus(User $company)
    {
        abort_unless($company->role === 'company', 404);

        $company->update([
            'is_active' => !$company->is_active,
        ]);

        $status = $company->is_active ? 'activée' : 'désactivée';
        return redirect()->back()->with('success', "Le compte de l'entreprise a été {$status} avec succès.");
    }
}
