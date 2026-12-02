<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContributorSubmission extends Model
{
    protected $guarded = [];

    protected $hidden = ['contributor_email', 'editorial_notes'];

    protected $casts = ['consented_at' => 'datetime', 'reviewed_at' => 'datetime'];
}
