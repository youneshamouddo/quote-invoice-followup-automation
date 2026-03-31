<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public function index()
    {
        return view('company.settings');
    }

    public function updateProfile(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'phone'        => ['required', 'string', 'max:30'],
            'niche'        => ['required', 'string', 'max:255'],
            'logo'         => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            if (auth()->user()->logo) {
                Storage::disk('public')->delete(auth()->user()->logo);
            }
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        } else {
            unset($validated['logo']);
        }

        auth()->user()->update($validated);

        return redirect()->route('company.settings', ['tab' => 'profil'])->with('profile_saved', true);
    }

    public function updateWhatsapp(Request $request)
    {
        $request->validate([
            'wasender_api_key' => ['nullable', 'string'],
        ]);

        $data = ['whatsapp_enabled' => $request->boolean('whatsapp_enabled')];

        if ($request->filled('wasender_api_key')) {
            $data['wasender_api_key'] = $request->wasender_api_key;
        }

        auth()->user()->update($data);

        return redirect()->route('company.settings', ['tab' => 'whatsapp'])->with('whatsapp_saved', true);
    }

    public function updateRelanceDelays(Request $request)
    {
        $request->validate([
            'relance_1_delay_days' => ['required', 'integer', 'min:1', 'max:365'],
            'relance_2_delay_days' => ['required', 'integer', 'min:1', 'max:365'],
        ]);

        auth()->user()->update([
            'relance_1_delay_days' => $request->relance_1_delay_days,
            'relance_2_delay_days' => $request->relance_2_delay_days,
        ]);

        return redirect()->route('company.settings', ['tab' => 'relances'])->with('delays_saved', true);
    }

    public function updateInvoiceDelays(Request $request)
    {
        $request->validate([
            'invoice_relance_before_days' => ['required', 'integer', 'min:1', 'max:365'],
            'invoice_relance_after_days'  => ['required', 'integer', 'min:1', 'max:365'],
        ]);

        auth()->user()->update([
            'invoice_relance_before_days' => $request->invoice_relance_before_days,
            'invoice_relance_after_days'  => $request->invoice_relance_after_days,
        ]);

        return redirect()->route('company.settings', ['tab' => 'factures'])->with('invoice_delays_saved', true);
    }
}
