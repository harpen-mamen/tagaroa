<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryLoanItem extends Model
{
    protected $guarded = [];

    public function loan()
    {
        return $this->belongsTo(InventoryLoan::class, 'inventory_loan_id');
    }

    public function item()
    {
        return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }
}
