<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleStatusHistory extends Model
{
    protected $guarded = [];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
