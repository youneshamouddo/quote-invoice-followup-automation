<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'code'     => ['required', 'string', 'max:10', 'unique:currencies,code'],
            'name'     => ['required', 'string', 'max:100'],
            'symbol'   => ['required', 'string', 'max:20'],
            'position' => ['required', 'in:before,after'],
        ]);

        Currency::create([
            'code'     => strtoupper(trim($request->code)),
            'name'     => trim($request->name),
            'symbol'   => trim($request->symbol),
            'position' => $request->position,
        ]);

        return redirect()->route('admin.settings', ['tab' => 'devises'])->with('currency_added', true);
    }

    public function destroy(Currency $currency)
    {
        $currency->delete();

        return redirect()->route('admin.settings', ['tab' => 'devises'])->with('currency_deleted', true);
    }
}
