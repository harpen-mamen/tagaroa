<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EditorialPlan extends Model
{
    protected $guarded = [];

    protected $casts = ['planned_publish_at' => 'datetime'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function format()
    {
        return $this->belongsTo(ContentFormat::class, 'content_format_id');
    }

    public function responsibleUser()
    {
        return $this->belongsTo(User::class, 'responsible_user_id');
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
