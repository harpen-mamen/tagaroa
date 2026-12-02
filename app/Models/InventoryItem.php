<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryItem extends Model
{
    protected $guarded = [];

    protected $casts = [
        'acquired_at' => 'date',
        'acquisition_value' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(InventoryCategory::class, 'inventory_category_id');
    }

    public function loanItems()
    {
        return $this->hasMany(InventoryLoanItem::class, 'inventory_item_id');
    }

    public function maintenanceRecords()
    {
        return $this->hasMany(InventoryMaintenance::class);
    }
}
