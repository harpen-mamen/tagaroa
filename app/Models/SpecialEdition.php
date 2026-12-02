<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SpecialEdition extends Model
{
    protected $guarded = [];

    protected $casts = ['published_at' => 'datetime'];

    public function semester()
    {
        return $this->belongsTo(AcademicSemester::class, 'academic_semester_id');
    }

    public function articles()
    {
        return $this->belongsToMany(Article::class, 'special_edition_articles')->withPivot('display_order')->orderByPivot('display_order');
    }
}
