<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionApproval extends Model
{
    protected $guarded = [];

    protected $casts = ['decided_at' => 'datetime'];

    public function transaction()
    {
        return $this->belongsTo(FinancialTransaction::class, 'financial_transaction_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
