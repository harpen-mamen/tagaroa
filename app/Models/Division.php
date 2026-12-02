<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function assignments()
    {
        return $this->hasMany(MemberPeriodAssignment::class);
    }

    public function programs()
    {
        return $this->hasMany(WorkProgram::class);
    }
}
