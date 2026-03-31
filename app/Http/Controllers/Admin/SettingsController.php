<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $hasOpenaiKey = ! empty(Setting::get('openai_api_key'));
        $currencies   = Currency::orderBy('code')->get();

        return view('admin.settings', compact('hasOpenaiKey', 'currencies'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'openai_api_key' => ['nullable', 'string'],
        ]);

        if ($request->filled('openai_api_key')) {
            Setting::set('openai_api_key', $request->openai_api_key);
        }

        return back()->with('success', 'Paramètres enregistrés.');
    }
}
