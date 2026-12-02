<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $guarded = [];

    protected $hidden = [
        'contact_email',
        'phone',
        'notes',
    ];

    protected $casts = [
        'joined_at' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function periodAssignments()
    {
        return $this->hasMany(MemberPeriodAssignment::class);
    }
}
