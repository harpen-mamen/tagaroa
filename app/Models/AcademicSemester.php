<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicSemester extends Model
{
    protected $guarded = [];

    public function editions()
    {
        return $this->hasMany(SpecialEdition::class);
    }
}
