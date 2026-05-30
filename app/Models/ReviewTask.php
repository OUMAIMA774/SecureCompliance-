<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewTask extends Model
{
    protected $fillable = [
    'analysis_id',
    'created_by',
    'assigned_to',
    'title',
    'issue_type',
    'priority',
    'status',
    'description',
    'analyst_response',
    'admin_feedback',
    'analyst_closed_seen_at',
];

    public function analysis()
    {
        return $this->belongsTo(Analysis::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
    public function comments()
{
    return $this->hasMany(ReviewTaskComment::class, 'review_task_id');
}
}