<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationPeriod extends Model
{
    protected $guarded = [];

    protected $casts = [
        'starts_at' => 'date',
        'ends_at' => 'date',
    ];

    public function assignments()
    {
        return $this->hasMany(MemberPeriodAssignment::class);
    }

    public function programs()
    {
        return $this->hasMany(WorkProgram::class);
    }

    public function meetings()
    {
        return $this->hasMany(OrganizationMeeting::class);
    }

    public function documents()
    {
        return $this->hasMany(OrganizationDocument::class);
    }
}
