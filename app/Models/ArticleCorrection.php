<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleCorrection extends Model
{
    protected $guarded = [];

    protected $casts = ['published_at' => 'datetime'];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function correctedBy()
    {
        return $this->belongsTo(User::class, 'corrected_by');
    }
}
