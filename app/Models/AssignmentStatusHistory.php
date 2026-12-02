<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignmentStatusHistory extends Model
{
    protected $guarded = [];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    public function changedBy()
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
