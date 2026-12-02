<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleRevision extends Model
{
    protected $guarded = [];

    protected $casts = ['approved_at' => 'datetime'];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function format()
    {
        return $this->belongsTo(ContentFormat::class, 'content_format_id');
    }

    public function media()
    {
        return $this->belongsToMany(Media::class, 'article_revision_media', 'revision_id')->withPivot(['display_order', 'caption', 'credit', 'alt_text'])->orderByPivot('display_order');
    }
}
