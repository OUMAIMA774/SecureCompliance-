<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Analysis extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'title',
    'content',
    'data_type',
    'status',
    'file_path',  // ✅ NOUVEAU
];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function result()
{
    return $this->hasOne(Result::class);
}
public function reviewTasks()
{
    return $this->hasMany(\App\Models\ReviewTask::class);
}
}