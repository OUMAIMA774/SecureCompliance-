<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReviewTaskComment extends Model
{
    protected $fillable = [
        'review_task_id',
        'user_id',
        'role',
        'message',
    ];

    public function task()
    {
        return $this->belongsTo(ReviewTask::class, 'review_task_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}