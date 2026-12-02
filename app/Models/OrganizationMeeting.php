<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrganizationMeeting extends Model
{
    protected $guarded = [];

    protected $casts = ['starts_at' => 'datetime'];

    public function period()
    {
        return $this->belongsTo(OrganizationPeriod::class, 'organization_period_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function minutes()
    {
        return $this->hasOne(MeetingMinute::class);
    }
}
