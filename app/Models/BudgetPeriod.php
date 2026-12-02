<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BudgetPeriod extends Model
{
    protected $guarded = [];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at' => 'date',
    ];

    public function transactions()
    {
        return $this->hasMany(FinancialTransaction::class);
    }
}
