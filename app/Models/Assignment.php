<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $guarded = [];

    protected $casts = [
        'assigned_at' => 'datetime',
        'due_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'editor_user_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    public function members()
    {
        return $this->belongsToMany(Member::class, 'assignment_members')->withPivot('role')->withTimestamps();
    }

    public function reports()
    {
        return $this->hasMany(AssignmentReport::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(AssignmentStatusHistory::class)->latest();
    }
}
