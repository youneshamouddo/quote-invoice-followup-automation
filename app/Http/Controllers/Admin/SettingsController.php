<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $openaiKey     = Setting::get('openai_api_key');
        $hasOpenaiKey  = ! empty($openaiKey);

        return view('admin.settings', compact('hasOpenaiKey'));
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
