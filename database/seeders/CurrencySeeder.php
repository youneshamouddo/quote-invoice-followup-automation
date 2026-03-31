<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    public function run(): void
    {
        $currencies = [
            ['code' => 'EUR', 'name' => 'Euro',               'symbol' => '€',    'position' => 'after'],
            ['code' => 'USD', 'name' => 'Dollar américain',   'symbol' => '$',    'position' => 'before'],
            ['code' => 'GBP', 'name' => 'Livre sterling',     'symbol' => '£',    'position' => 'before'],
            ['code' => 'MAD', 'name' => 'Dirham marocain',    'symbol' => 'MAD',  'position' => 'after'],
            ['code' => 'CAD', 'name' => 'Dollar canadien',    'symbol' => 'CA$',  'position' => 'before'],
            ['code' => 'CHF', 'name' => 'Franc suisse',       'symbol' => 'CHF',  'position' => 'after'],
            ['code' => 'TND', 'name' => 'Dinar tunisien',     'symbol' => 'TND',  'position' => 'after'],
            ['code' => 'DZD', 'name' => 'Dinar algérien',     'symbol' => 'DZD',  'position' => 'after'],
            ['code' => 'XOF', 'name' => 'Franc CFA (BCEAO)', 'symbol' => 'FCFA', 'position' => 'after'],
            ['code' => 'XAF', 'name' => 'Franc CFA (BEAC)',  'symbol' => 'FCFA', 'position' => 'after'],
            ['code' => 'SAR', 'name' => 'Riyal saoudien',    'symbol' => 'SAR',  'position' => 'after'],
            ['code' => 'AED', 'name' => 'Dirham émirati',    'symbol' => 'AED',  'position' => 'after'],
        ];

        foreach ($currencies as $currency) {
            Currency::updateOrCreate(['code' => $currency['code']], $currency);
        }
    }
}
