<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Alert extends Model
{
    use HasFactory;

    protected $fillable = [
        'result_id',
        'message',
        'level',
        'is_resolved',
    ];

    public function result()
    {
        return $this->belongsTo(Result::class);
    }
}