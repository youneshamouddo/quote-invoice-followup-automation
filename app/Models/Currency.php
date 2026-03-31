<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    public $incrementing = false;
    protected $keyType   = 'string';
    protected $primaryKey = 'code';

    protected $fillable = ['code', 'name', 'symbol', 'position'];

    public function format(float $amount): string
    {
        $formatted = number_format($amount, 2, ',', ' ');

        return $this->position === 'before'
            ? $this->symbol . $formatted
            : $formatted . ' ' . $this->symbol;
    }
}
