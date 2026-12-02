<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeetingMinute extends Model
{
    protected $guarded = [];

    protected $casts = ['approved_at' => 'datetime'];

    public function meeting()
    {
        return $this->belongsTo(OrganizationMeeting::class, 'organization_meeting_id');
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
