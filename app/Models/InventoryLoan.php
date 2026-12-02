<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryLoan extends Model
{
    protected $guarded = [];

    protected $casts = [
        'borrowed_at' => 'datetime',
        'due_at' => 'datetime',
        'returned_at' => 'datetime',
    ];

    public function borrower()
    {
        return $this->belongsTo(User::class, 'borrower_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function items()
    {
        return $this->hasMany(InventoryLoanItem::class, 'inventory_loan_id');
    }
}
