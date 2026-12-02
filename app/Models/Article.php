<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $guarded = [];

    protected $casts = ['first_published_at' => 'datetime', 'scheduled_at' => 'datetime'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function publishedRevision()
    {
        return $this->belongsTo(ArticleRevision::class, 'published_revision_id');
    }

    public function workingRevision()
    {
        return $this->belongsTo(ArticleRevision::class, 'working_revision_id');
    }

    public function revisions()
    {
        return $this->hasMany(ArticleRevision::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(ArticleStatusHistory::class)->latest();
    }

    public function authors()
    {
        return $this->hasMany(ArticleAuthor::class)->orderBy('display_order');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    public function corrections()
    {
        return $this->hasMany(ArticleCorrection::class)->latest('published_at');
    }

    public function scopePublished(Builder $q): Builder
    {
        return $q->where('status', 'published')->whereNotNull('published_revision_id')->whereNotNull('first_published_at')->where('first_published_at', '<=', now());
    }
}
