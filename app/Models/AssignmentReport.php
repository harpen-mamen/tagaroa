<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignmentReport extends Model
{
    protected $guarded = [];

    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
