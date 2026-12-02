<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryMaintenance extends Model
{
    protected $guarded = [];

    protected $casts = ['started_at' => 'date', 'completed_at' => 'date', 'cost' => 'decimal:2'];

    public function item()
    {
        return $this->belongsTo(InventoryItem::class, 'inventory_item_id');
    }
}
