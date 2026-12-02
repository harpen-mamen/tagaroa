<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ExternalNewsItem extends Model
{
    protected $guarded = [];

    protected $casts = ['published_at' => 'datetime', 'discovered_at' => 'datetime', 'metadata' => 'array'];

    public function source()
    {
        return $this->belongsTo(ExternalNewsSource::class, 'external_news_source_id');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('status', 'visible')->where('rights_mode', 'metadata_link_only');
    }
}
