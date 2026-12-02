<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExternalNewsSource extends Model
{
    protected $guarded = [];

    protected $casts = ['is_active' => 'boolean', 'last_synced_at' => 'datetime'];

    public function items()
    {
        return $this->hasMany(ExternalNewsItem::class);
    }
}
