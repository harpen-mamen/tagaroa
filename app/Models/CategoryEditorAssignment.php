<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryEditorAssignment extends Model
{
    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
