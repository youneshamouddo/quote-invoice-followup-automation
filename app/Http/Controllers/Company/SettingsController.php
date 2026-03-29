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

        return back()->with('profile_saved', true);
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

        return back()->with('whatsapp_saved', true);
    }
}
